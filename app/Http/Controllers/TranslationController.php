<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class TranslationController extends Controller
{
    public function scan()
    {
        // Increase execution time limit
        set_time_limit(120);

        $projectPath = base_path();
        $arTranslations = $this->loadArTranslations();
        $missingTranslations = [];

        // Scan only specific directories to avoid timeout
        $scanDirectories = [
            $projectPath . '/app/Http/Controllers',
            $projectPath . '/app/Models',
            $projectPath . '/app/Http/Requests',
            $projectPath . '/resources/views',
            $projectPath . '/routes'
        ];

        foreach ($scanDirectories as $directory) {
            if (!is_dir($directory)) continue;

            // Scan PHP files in directory
            $phpFiles = $this->getPhpFiles($directory);
            foreach ($phpFiles as $file) {
                $content = File::get($file);
                $matches = $this->findTranslationCalls($content);

                foreach ($matches as $match) {
                    $key = $match['key'];
                    if (!isset($arTranslations[$key])) {
                        $missingTranslations[] = [
                            'key' => $key,
                            'file' => str_replace($projectPath, '', $file),
                            'line' => $match['line']
                        ];
                    }
                }
            }

            // Scan Blade files in directory
            $bladeFiles = $this->getBladeFiles($directory);
            foreach ($bladeFiles as $file) {
                $content = File::get($file);
                $matches = $this->findBladeTranslationCalls($content);

                foreach ($matches as $match) {
                    $key = $match['key'];
                    if (!isset($arTranslations[$key])) {
                        $missingTranslations[] = [
                            'key' => $key,
                            'file' => str_replace($projectPath, '', $file),
                            'line' => $match['line']
                        ];
                    }
                }
            }
        }

        // Remove duplicates and get unique keys only
        $uniqueMissingKeys = collect($missingTranslations)
            ->pluck('key')
            ->unique()
            ->sort()
            ->values()
            ->toArray();

        // Create numbered array
        $numberedTranslations = [];
        foreach ($uniqueMissingKeys as $index => $key) {
            $numberedTranslations[$index + 1] = $key;
        }

        return response()->json([
            'missing_count' => count($uniqueMissingKeys),
            'missing_translations' => $numberedTranslations
        ]);
    }

    public function addMissing()
    {
        // Increase execution time limit
        set_time_limit(120);

        $arTranslations = $this->loadArTranslations();
        $missingTranslations = [];

        // Get all missing translations
        $projectPath = base_path();
        $scanDirectories = [
            $projectPath . '/app/Http/Controllers',
            $projectPath . '/app/Models',
            $projectPath . '/app/Http/Requests',
            $projectPath . '/resources/views',
            $projectPath . '/routes'
        ];

        foreach ($scanDirectories as $directory) {
            if (!is_dir($directory)) continue;

            // Scan PHP files
            $phpFiles = $this->getPhpFiles($directory);
            foreach ($phpFiles as $file) {
                $content = File::get($file);
                $matches = $this->findTranslationCalls($content);

                foreach ($matches as $match) {
                    $key = $match['key'];
                    if (!isset($arTranslations[$key])) {
                        $missingTranslations[$key] = $key; // Default to key as translation
                    }
                }
            }

            // Scan Blade files
            $bladeFiles = $this->getBladeFiles($directory);
            foreach ($bladeFiles as $file) {
                $content = File::get($file);
                $matches = $this->findBladeTranslationCalls($content);

                foreach ($matches as $match) {
                    $key = $match['key'];
                    if (!isset($arTranslations[$key])) {
                        $missingTranslations[$key] = $key; // Default to key as translation
                    }
                }
            }
        }

        // Add missing translations to ar.json with numeric keys
        $maxKey = 0;
        foreach ($arTranslations as $key => $value) {
            if (is_numeric($key) && (int)$key > $maxKey) {
                $maxKey = (int)$key;
            }
        }

        $newTranslations = [];
        foreach ($missingTranslations as $translationKey) {
            $maxKey++;
            $newTranslations[$maxKey] = $translationKey;
        }

        // Merge new translations with existing ones
        $arTranslations = array_merge($arTranslations, $newTranslations);

        // Sort by numeric keys
        ksort($arTranslations, SORT_NUMERIC);

        File::put(base_path('lang/ar.json'), json_encode($arTranslations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'added_count' => count($missingTranslations),
            'added_translations' => array_values($missingTranslations),
            'message' => 'Missing translations added to ar.json'
        ]);
    }

    private function loadArTranslations(): array
    {
        $arFile = base_path('lang/ar.json');
        if (!File::exists($arFile)) {
            return [];
        }

        $content = File::get($arFile);
        return json_decode($content, true) ?: [];
    }

    private function getPhpFiles(string $path): array
    {
        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path)
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $filePath = $file->getPathname();
                // Skip vendor directory and other unnecessary directories
                if (strpos($filePath, '/vendor/') === false &&
                    strpos($filePath, '/node_modules/') === false &&
                    strpos($filePath, '/storage/') === false &&
                    strpos($filePath, '/bootstrap/cache/') === false) {
                    $files[] = $filePath;
                }
            }
        }

        return $files;
    }

    private function getBladeFiles(string $path): array
    {
        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path)
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php' &&
                strpos($file->getFilename(), '.blade.php') !== false) {
                $filePath = $file->getPathname();
                // Skip vendor directory and other unnecessary directories
                if (strpos($filePath, '/vendor/') === false &&
                    strpos($filePath, '/node_modules/') === false &&
                    strpos($filePath, '/storage/') === false &&
                    strpos($filePath, '/bootstrap/cache/') === false) {
                    $files[] = $filePath;
                }
            }
        }

        return $files;
    }

    private function findTranslationCalls(string $content): array
    {
        $matches = [];
        $lines = explode("\n", $content);

        foreach ($lines as $lineNumber => $line) {
            // Match __('key') or __("key")
            if (preg_match_all('/__\([\'"]([^\'"]+)[\'"]\)/', $line, $lineMatches, PREG_SET_ORDER)) {
                foreach ($lineMatches as $match) {
                    $matches[] = [
                        'key' => $match[1],
                        'line' => $lineNumber + 1
                    ];
                }
            }
        }

        return $matches;
    }

    private function findBladeTranslationCalls(string $content): array
    {
        $matches = [];
        $lines = explode("\n", $content);

        foreach ($lines as $lineNumber => $line) {
            // Match {{ __('key') }} or {{ __("key") }}
            if (preg_match_all('/\{\{\s*__\([\'"]([^\'"]+)[\'"]\)\s*\}\}/', $line, $lineMatches, PREG_SET_ORDER)) {
                foreach ($lineMatches as $match) {
                    $matches[] = [
                        'key' => $match[1],
                        'line' => $lineNumber + 1
                    ];
                }
            }
        }

        return $matches;
    }
}
