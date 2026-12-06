<?php

namespace App\Modules\Ping;

use App\Modules\Ping\Http\Controllers\Web\PingController;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        // Module test thuần view → không cần bind service.
    }

    public function routes(): void
    {
        foreach (config('site.locales', ['en' => ['prefix' => '']]) as $locale => $settings) {
            $prefix = trim($settings['prefix'] . '/ping', '/');
            $suffix = $locale === 'en' ? '' : '.' . $locale;

            System::context('web')->module('ping', ['prefix' => '/' . $prefix, 'priority' => 5])
                ->controller(PingController::class)
                ->group(function ($module) use ($suffix) {
                    $module->get('/', 'index')->name('index' . $suffix)->viewModule('index');
                });
        }
    }
}
