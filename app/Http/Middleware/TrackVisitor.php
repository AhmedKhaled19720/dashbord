<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        // Process the request
        $response = $next($request);

        // Calculate response time
        $responseTime = (microtime(true) - $startTime) * 1000; // Convert to milliseconds

        // Only track if not in dashboard
        if (!str_starts_with($request->path(), 'dashboard')) {
            try {
                // Detect if it's an API request
                $isApi = $request->is('api/*') || $request->expectsJson() || $request->wantsJson();

                // Get user agent info
                $userAgent = $request->userAgent();
                $deviceInfo = $this->parseUserAgent($userAgent);

                // Get IP address
                $ipAddress = $request->ip();

                // Get endpoint
                $endpoint = $request->path();

                // Get API key if exists
                $apiKey = $request->header('X-API-Key')
                    ?? $request->header('Authorization')
                    ?? $request->input('api_key')
                    ?? null;

                // Clean API key (remove Bearer prefix if exists)
                if ($apiKey && str_starts_with($apiKey, 'Bearer ')) {
                    $apiKey = substr($apiKey, 7);
                }

                // Get authenticated user ID
                $userId = Auth::check() ? Auth::id() : null;

                // Prepare request data (limit size to avoid huge payloads)
                $requestData = null;
                if ($isApi && $request->method() !== 'GET') {
                    $requestData = [
                        'body' => $this->sanitizeRequestData($request->all()),
                        'headers' => $this->sanitizeHeaders($request->headers->all()),
                    ];
                }

                // Create visitor record
                Visitor::create([
                    'ip_address' => $ipAddress,
                    'user_agent' => $userAgent,
                    'device_type' => $deviceInfo['device_type'],
                    'browser' => $deviceInfo['browser'],
                    'os' => $deviceInfo['os'],
                    'referrer' => $request->header('referer'),
                    'endpoint' => $endpoint,
                    'method' => $request->method(),
                    'status_code' => $response->getStatusCode(),
                    'response_time' => (int) $responseTime,
                    'request_data' => $requestData,
                    'is_api' => $isApi,
                    'api_key' => $apiKey,
                    'user_id' => $userId,
                    'visited_at' => now(),
                ]);
            } catch (\Exception $e) {
                // Log error but don't break the request
                Log::error('Failed to track visitor: ' . $e->getMessage());
            }
        }

        return $response;
    }

    /**
     * Parse user agent to extract device info
     */
    private function parseUserAgent(?string $userAgent): array
    {
        if (!$userAgent) {
            return [
                'device_type' => 'unknown',
                'browser' => 'unknown',
                'os' => 'unknown',
            ];
        }

        $deviceType = 'desktop';
        $browser = 'unknown';
        $os = 'unknown';

        // Detect device type
        if (preg_match('/mobile|android|iphone|ipad|ipod|blackberry|iemobile|opera mini/i', $userAgent)) {
            if (preg_match('/tablet|ipad|playbook|silk/i', $userAgent)) {
                $deviceType = 'tablet';
            } else {
                $deviceType = 'mobile';
            }
        }

        // Detect browser
        if (preg_match('/chrome/i', $userAgent) && !preg_match('/edg/i', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/firefox/i', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/safari/i', $userAgent) && !preg_match('/chrome/i', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/edg/i', $userAgent)) {
            $browser = 'Edge';
        } elseif (preg_match('/opera|opr/i', $userAgent)) {
            $browser = 'Opera';
        }

        // Detect OS
        if (preg_match('/windows/i', $userAgent)) {
            $os = 'Windows';
        } elseif (preg_match('/macintosh|mac os x/i', $userAgent)) {
            $os = 'macOS';
        } elseif (preg_match('/linux/i', $userAgent)) {
            $os = 'Linux';
        } elseif (preg_match('/android/i', $userAgent)) {
            $os = 'Android';
        } elseif (preg_match('/iphone|ipad|ipod/i', $userAgent)) {
            $os = 'iOS';
        }

        return [
            'device_type' => $deviceType,
            'browser' => $browser,
            'os' => $os,
        ];
    }

    /**
     * Sanitize request data to avoid storing sensitive information
     */
    private function sanitizeRequestData(array $data): array
    {
        $sensitiveKeys = ['password', 'password_confirmation', 'token', 'api_key', 'secret'];

        foreach ($data as $key => $value) {
            if (in_array(strtolower($key), $sensitiveKeys)) {
                $data[$key] = '***HIDDEN***';
            } elseif (is_array($value)) {
                $data[$key] = $this->sanitizeRequestData($value);
            }
        }

        // Limit array size
        if (count($data) > 50) {
            $data = array_slice($data, 0, 50);
            $data['_truncated'] = true;
        }

        return $data;
    }

    /**
     * Sanitize headers
     */
    private function sanitizeHeaders(array $headers): array
    {
        $sensitiveHeaders = ['authorization', 'x-api-key', 'cookie', 'x-csrf-token'];

        foreach ($headers as $key => $value) {
            if (in_array(strtolower($key), $sensitiveHeaders)) {
                $headers[$key] = ['***HIDDEN***'];
            }
        }

        return $headers;
    }
}
