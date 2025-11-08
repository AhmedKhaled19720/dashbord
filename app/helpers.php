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
