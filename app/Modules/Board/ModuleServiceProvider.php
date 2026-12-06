<?php

namespace App\Modules\Board;

use App\Modules\Board\Http\Controllers\Web\BoardController;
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
            $prefix = trim($settings['prefix'] . '/examples/board', '/');

            System::context('web')->module('board', ['prefix' => '/' . $prefix, 'priority' => 5])
                ->controller(BoardController::class)
                ->group(function ($module) use ($locale) {
                    $suffix = $locale === 'en' ? '' : '.' . $locale;
                    $module->get('/', 'index')->name('index' . $suffix)->viewModule('index');
                    $module->get('.html', 'index')->name('index.html' . $suffix)->viewModule('index');
                    $module->post('/move', 'move')->name('move' . $suffix);
                    $module->post('/cards', 'store')->name('store' . $suffix);
                    $module->put('/cards/{id}', 'rename')->name('update' . $suffix);
                    $module->delete('/cards/{id}', 'destroy')->name('destroy' . $suffix);
                });
        }
    }
}
