<?php

namespace App\Modules\Stream;

use App\Modules\Stream\Http\Controllers\Web\StreamController;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
    }

    public function routes(): void
    {
        foreach (config('site.locales', ['en' => ['prefix' => '']]) as $locale => $settings) {
            $prefix = trim($settings['prefix'] . '/examples/stream', '/');

            System::context('web')->module('stream', ['prefix' => '/' . $prefix, 'priority' => 5])
                ->controller(StreamController::class)
                ->group(function ($module) use ($locale) {
                    $suffix = $locale === 'en' ? '' : '.' . $locale;
                    $module->get('/', 'index')->name('index' . $suffix)->viewModule('index');
                    $module->get('.html', 'index')->name('index.html' . $suffix)->viewModule('index');
                    $module->get('/events', 'events')->name('events' . $suffix);
                });
        }
    }
}
