<?php

namespace App\Modules\Components;

use App\Modules\Components\Http\Controllers\Web\ComponentsController;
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
            $prefix = trim($settings['prefix'] . '/components', '/');

            System::context('web')->module('components', ['prefix' => '/' . $prefix, 'priority' => 2])
                ->controller(ComponentsController::class)
                ->group(function ($module) use ($locale) {
                    $suffix = $locale === 'en' ? '' : '.' . $locale;
                    $module->get('/', 'index')->name('index' . $suffix)->viewModule('index');
                    $module->get('.html', 'index')->name('index.html' . $suffix)->viewModule('index');
                });
        }
    }
}
