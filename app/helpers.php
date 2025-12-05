<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

if (!function_exists('checkPermission')) {
    /**
     * Check permission and redirect if user doesn't have permission
     * Returns redirect response that should be returned immediately
     *
     * @param string $permission Permission name (e.g., 'users.create')
     * @param string|null $redirectRoute Optional redirect route (defaults to dashboard.home)
     * @param string|null $message Optional error message
     * @return \Illuminate\Http\RedirectResponse|null
     */
    function checkPermission(string $permission, ?string $redirectRoute = null, ?string $message = null): ?\Illuminate\Http\RedirectResponse
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (!$user || !$user->can($permission)) {
            // Auto-detect index route from permission name if not provided
            if (!$redirectRoute) {
                $parts = explode('.', $permission);
                if (count($parts) >= 2) {
                    $resource = $parts[0]; // e.g., 'users' from 'users.create'
                    $redirectRoute = route("dashboard.{$resource}.index");
                } else {
                    $redirectRoute = route('dashboard.home');
                }
            }

            $message = $message ?? 'You do not have permission to perform this action.';
            return redirect($redirectRoute)->with('error', $message);
        }

        return null;
    }
}

if (!function_exists('generateUserCode')) {
    /**
     * Generate automatic user code starting from 101
     * Returns the next available code (numeric only)
     *
     * @return string
     */
    function generateUserCode(): string
    {
        return generateNextCode('users');
    }
}

if (!function_exists('generateNextCode')) {
    /**
     * Generate automatic code for any table starting from 101
     * Returns the next available code (numeric only)
     *
     * @param string $tableName Table name (e.g., 'users', 'products')
     * @return string
     */
    function generateNextCode(string $tableName): string
    {
        // Get all numeric codes from the specified table
        $codes = DB::table($tableName)
            ->whereNotNull('code')
            ->pluck('code')
            ->filter(function ($code) {
                // Filter only numeric codes
                return is_numeric($code) && ctype_digit((string)$code);
            })
            ->map(function ($code) {
                return (int)$code;
            });

        // If no codes exist, start from 101
        if ($codes->isEmpty()) {
            return '101';
        }

        // Get maximum code
        $maxCode = $codes->max();

        // Ensure it's at least 101
        if ($maxCode < 101) {
            return '101';
        }

        // Increment and return as string
        return (string)($maxCode + 1);
    }
}

if (!function_exists('switchLanguage')) {
    /**
     * Switch application language
     *
     * @param string $locale Language code (e.g., 'en', 'ar')
     * @return void
     */
    function switchLanguage(string $locale): void
    {
        $supportedLocales = ['en', 'ar'];

        if (in_array($locale, $supportedLocales)) {
            Session::put('locale', $locale);
            App::setLocale($locale);
        }
    }
}

if (!function_exists('getCurrentLocale')) {
    /**
     * Get current application locale
     *
     * @return string
     */
    function getCurrentLocale(): string
    {
        return Session::get('locale', App::getLocale());
    }
}

if (!function_exists('getDirection')) {
    /**
     * Get text direction based on current locale
     *
     * @return string 'rtl' or 'ltr'
     */
    function getDirection(): string
    {
        $locale = getCurrentLocale();
        return $locale === 'ar' ? 'rtl' : 'ltr';
    }
}

if (!function_exists('isRTL')) {
    /**
     * Check if current locale is RTL
     *
     * @return bool
     */
    function isRTL(): bool
    {
        return getDirection() === 'rtl';
    }
}

if (!function_exists('dashboard_setting')) {
    /**
     * Get a dashboard setting value by key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function dashboard_setting(string $key, $default = null)
    {
        return \App\Models\DashSetting::get($key, $default);
    }
}

if (!function_exists('dashboard_logo')) {
    /**
     * Get dashboard logo path
     *
     * @param string $type 'sidebar' or 'auth'
     * @return string
     */
    function dashboard_logo(string $type = 'sidebar'): string
    {
        $key = "logo.{$type}";
        $logo = dashboard_setting($key, 'img/default.png');
        
        // Handle storage paths
        if (strpos($logo, 'storage/') === 0) {
            return asset($logo);
        }
        
        if (strpos($logo, 'img/') === 0) {
            return asset($logo);
        }
        
        // If it's a storage path without 'storage/' prefix
        if (strpos($logo, 'img/logos/') === 0) {
            return asset('storage/' . $logo);
        }
        
        return asset($logo);
    }
}

if (!function_exists('dashboard_favicon')) {
    /**
     * Get dashboard favicon path
     *
     * @return string
     */
    function dashboard_favicon(): string
    {
        $favicon = dashboard_setting('favicon', 'img/default.png');
        
        // Handle storage paths
        if (strpos($favicon, 'storage/') === 0) {
            return asset($favicon);
        }
        
        if (strpos($favicon, 'img/') === 0) {
            return asset($favicon);
        }
        
        // If it's a storage path without 'storage/' prefix
        if (strpos($favicon, 'img/logos/') === 0) {
            return asset('storage/' . $favicon);
        }
        
        return asset($favicon);
    }
}

if (!function_exists('dashboard_project_name')) {
    /**
     * Get dashboard project name
     *
     * @return string
     */
    function dashboard_project_name(): string
    {
        return dashboard_setting('project_name', config('app.name', 'Laravel'));
    }
}

if (!function_exists('dashboard_copyright_link')) {
    /**
     * Get dashboard copyright link
     *
     * @return string
     */
    function dashboard_copyright_link(): string
    {
        return dashboard_setting('copyright.link', 'https://inote-tech.com/');
    }
}

if (!function_exists('dashboard_copyright_text')) {
    /**
     * Get dashboard copyright text
     *
     * @return string
     */
    function dashboard_copyright_text(): string
    {
        return dashboard_setting('copyright.text', 'Ahmed Khaled');
    }
}

if (!function_exists('dashboard_color')) {
    /**
     * Get dashboard color value
     *
     * @param string $colorName primary, secondary, success, info, warning, danger
     * @return string
     */
    function dashboard_color(string $colorName): string
    {
        $defaults = [
            'primary' => '#696cff',
            'secondary' => '#8592a3',
            'success' => '#71dd37',
            'info' => '#03c3ec',
            'warning' => '#ffab00',
            'danger' => '#ff3e1d',
        ];
        
        $key = "color.{$colorName}";
        return dashboard_setting($key, $defaults[$colorName] ?? '#696cff');
    }
}

if (!function_exists('dashboard_logo_dimensions')) {
    /**
     * Get recommended logo dimensions
     *
     * @param string $type 'sidebar', 'auth', or 'favicon'
     * @return array ['width' => int, 'height' => int, 'description' => string]
     */
    function dashboard_logo_dimensions(string $type): array
    {
        $dimensions = [
            'sidebar' => [
                'width' => 98,
                'height' => 60,
                'description' => 'المقاس المفضل: 98x60 بكسل (أو نسبة 1.6:1)',
            ],
            'auth' => [
                'width' => 246,
                'height' => 150,
                'description' => 'المقاس المفضل: 246x150 بكسل (أو نسبة 1.6:1)',
            ],
            'favicon' => [
                'width' => 32,
                'height' => 32,
                'description' => 'المقاس المفضل: 32x32 بكسل (مربع)',
            ],
        ];

        return $dimensions[$type] ?? [
            'width' => 200,
            'height' => 100,
            'description' => 'المقاس المفضل: 200x100 بكسل',
        ];
    }
}

if (!function_exists('createNotification')) {
    /**
     * Create a notification
     *
     * @param string $type Notification type (e.g., 'contact_form', 'system')
     * @param string $title Notification title
     * @param string $message Notification message
     * @param array|null $data Additional data (e.g., ['name' => 'John', 'email' => 'john@example.com'])
     * @param int|null $userId User ID (null for general notifications)
     * @return \App\Models\Notification
     */
    function createNotification(string $type, string $title, string $message, ?array $data = null, ?int $userId = null): \App\Models\Notification
    {
        return \App\Models\Notification::create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
            'user_id' => $userId,
            'is_read' => false,
        ]);
    }
}
