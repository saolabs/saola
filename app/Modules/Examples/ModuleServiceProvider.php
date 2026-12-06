<?php

namespace App\Modules\Examples;

use App\Modules\Examples\Http\Controllers\Web\ExamplesController;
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
            $prefix = trim($settings['prefix'] . '/examples', '/');

            System::context('web')->module('examples', ['prefix' => '/' . $prefix, 'priority' => 5])
                ->controller(ExamplesController::class)
                ->group(function ($module) use ($locale, $settings) {
                    $suffix = $locale === 'en' ? '' : '.' . $locale;
                    $module->get('/', 'index')->name('index' . $suffix)->viewModule('index');
                    $module->get('.html', 'index')->name('index.html' . $suffix)->viewModule('index');
                    $module->get('/await', 'await')->name('await' . $suffix)->viewModule('await');
                    $module->get('/await.html', 'await')->name('await.html' . $suffix)->viewModule('await');
                    $module->get('/item-editor', 'itemEditor')->name('item-editor' . $suffix)->viewModule('item-editor');
                    $module->get('/item-editor.html', 'itemEditor')->name('item-editor.html' . $suffix)->viewModule('item-editor');

                    foreach (ExamplesController::PAGES as $slug) {
                        $module->get('/' . $slug, 'page')->name($slug . $suffix)->viewModule($slug);
                        $module->get('/' . $slug . '.html', 'page')->name($slug . '.html' . $suffix)->viewModule($slug);
                    }

                    $prefixPath = $settings['prefix'] ? '/' . $settings['prefix'] : '';
                    $module->get('/roster', fn() => redirect($prefixPath . '/roster'))->name('roster' . $suffix);
                    $module->get('/todo', fn() => redirect($prefixPath . '/todo-list'))->name('todo' . $suffix);
                    $module->get('/todo-list', fn() => redirect($prefixPath . '/todo-list'))->name('todo-list' . $suffix);
                });
        }

        // Chuyển hướng dự phòng cho các route cũ tiền tố /demo/...
        System::context('web')->module('demo-redirect', ['prefix' => '/demo', 'priority' => 10])
            ->group(function ($module) {
                $module->get('/', fn() => redirect('/examples'));
                $module->get('/{any}', fn($any) => redirect('/examples/' . $any))->where('any', '.*');
            });
    }
}
