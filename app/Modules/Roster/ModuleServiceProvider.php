<?php

namespace App\Modules\Roster;

use App\Modules\Roster\Http\Controllers\Web\RosterController;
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
            $prefix = trim($settings['prefix'] . '/roster', '/');

            System::context('web')->module('roster', ['prefix' => '/' . $prefix, 'priority' => 5])
                ->controller(RosterController::class)
                ->group(function ($module) use ($locale) {
                    $suffix = $locale === 'en' ? '' : '.' . $locale;
                    $module->get('/', 'index')->name('index' . $suffix)->viewModule('index');
                    $module->get('.html', 'index')->name('index.html' . $suffix)->viewModule('index');
                });
        }

        System::context('api')->module('roster', ['prefix' => '/roster', 'priority' => 5])
            ->controller(\App\Modules\Roster\Http\Controllers\Api\RosterController::class)
            ->group(function ($module) {
                $module->get('/', 'index')->name('index');
                $module->post('/', 'store')->name('store');
                $module->put('/{uuid}', 'update')->name('update');
                $module->delete('/{uuid}', 'destroy')->name('destroy');
            });
    }
}
