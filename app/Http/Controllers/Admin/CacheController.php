<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

/** One button to clear every Laravel cache (for after an update on the live server). */
class CacheController extends Controller
{
    /** What is cleared, in order: label => [artisan command, plain-language description] */
    private const STEPS = [
        'Application cache' => ['cache:clear', 'Stored data such as settings, menus and product lists.'],
        'Config cache' => ['config:clear', 'Cached configuration and .env values.'],
        'Route cache' => ['route:clear', 'Cached list of website addresses.'],
        'View cache' => ['view:clear', 'Compiled page templates.'],
        'Event cache' => ['event:clear', 'Cached event listeners.'],
        'Compiled files' => ['clear-compiled', 'Compiled framework class files.'],
        'Optimize cache' => ['optimize:clear', 'Bootstrap files created by optimize.'],
    ];

    public function index(): View
    {
        return view('admin.cache.index', [
            'steps' => array_map(fn (array $step): string => $step[1], self::STEPS),
        ]);
    }

    public function clear(): RedirectResponse
    {
        $failed = [];

        foreach (self::STEPS as $label => [$command]) {
            try {
                Artisan::call($command);
            } catch (\Throwable $e) {
                $failed[] = $label;
                Log::warning("Clear cache: {$command} failed: ".$e->getMessage());
            }
        }

        if ($failed) {
            return back()->with('error', 'Some caches could not be cleared: '.implode(', ', $failed).'. Please check the server logs.');
        }

        return back()->with('success', 'All caches cleared. The website will show the latest data now.');
    }
}
