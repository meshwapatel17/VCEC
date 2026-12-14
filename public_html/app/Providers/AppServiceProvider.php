<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\View\FileViewFinder;
use Illuminate\Support\Facades\View;
use InvalidArgumentException;

class CaseInsensitiveFileViewFinder extends FileViewFinder
{
    /**
     * Find the given view in the list of paths with case-insensitive fallback.
     *
     * @param  string  $name
     * @param  array  $paths
     * @return string
     *
     * @throws \InvalidArgumentException
     */
    protected function findInPaths($name, $paths)
    {
        try {
            return parent::findInPaths($name, $paths);
        } catch (InvalidArgumentException $e) {
            // Case-insensitive and alternate casing fallback for Linux hosts
            $segments = explode('.', $name);
            
            foreach ((array) $paths as $basePath) {
                $matchedFile = $this->searchSegmentsCaseInsensitive(rtrim($basePath, '/\\'), $segments);
                if ($matchedFile) {
                    return $matchedFile;
                }

                // If path begins with Admin or admin, also try search directly from views (e.g. views/teacher/...)
                if (count($segments) > 1 && strtolower($segments[0]) === 'admin') {
                    $fallbackSegments = array_slice($segments, 1);
                    $fallbackFile = $this->searchSegmentsCaseInsensitive(rtrim($basePath, '/\\'), $fallbackSegments);
                    if ($fallbackFile) {
                        return $fallbackFile;
                    }
                }
            }

            throw $e;
        }
    }

    /**
     * Recursively traverse path segments with case-insensitive matching.
     *
     * @param  string  $currentPath
     * @param  array   $segments
     * @return string|null
     */
    protected function searchSegmentsCaseInsensitive($currentPath, array $segments)
    {
        if (empty($segments) || !is_dir($currentPath)) {
            return null;
        }

        $segment = array_shift($segments);

        // If this is the last segment (the file name without extension)
        if (empty($segments)) {
            $entries = @scandir($currentPath);
            if ($entries === false) {
                return null;
            }

            foreach ($this->extensions as $ext) {
                $targetFile = strtolower($segment . '.' . $ext);
                foreach ($entries as $entry) {
                    if (strtolower($entry) === $targetFile) {
                        $fullFile = $currentPath . DIRECTORY_SEPARATOR . $entry;
                        if (is_file($fullFile)) {
                            return $fullFile;
                        }
                    }
                }
            }

            return null;
        }

        // Directory segment
        $entries = @scandir($currentPath);
        if ($entries === false) {
            return null;
        }

        $targetDir = strtolower($segment);
        foreach ($entries as $entry) {
            if ($entry !== '.' && $entry !== '..' && strtolower($entry) === $targetDir) {
                $nextPath = $currentPath . DIRECTORY_SEPARATOR . $entry;
                if (is_dir($nextPath)) {
                    $found = $this->searchSegmentsCaseInsensitive($nextPath, $segments);
                    if ($found) {
                        return $found;
                    }
                }
            }
        }

        return null;
    }
}

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('view.finder', function ($app) {
            return new CaseInsensitiveFileViewFinder($app['files'], $app['config']['view.paths']);
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Register additional view locations if present on disk
        $baseViews = resource_path('views');
        $possibleLocations = [
            $baseViews . '/Admin',
            $baseViews . '/admin',
            $baseViews . '/Admin/teacher',
            $baseViews . '/Admin/Teacher',
            $baseViews . '/admin/teacher',
            $baseViews . '/admin/Teacher',
            $baseViews . '/teacher',
            $baseViews . '/Teacher',
        ];

        foreach ($possibleLocations as $loc) {
            if (is_dir($loc)) {
                View::addLocation($loc);
            }
        }
    }
}
