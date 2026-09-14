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
        System::context('web')->module('examples', ['prefix' => '/examples', 'priority' => 5])
            ->controller(ExamplesController::class)
            ->group(function ($module) {
                $module->get('/', 'index')->name('index');
                $module->get('/await', 'await')->name('await');
                $module->get('/item-editor', 'itemEditor')->name('item-editor');

                foreach (ExamplesController::PAGES as $slug) {
                    $module->get('/' . $slug, 'page')->name($slug);
                }

                $module->get('/roster', fn() => redirect('/roster'))->name('roster');
                $module->get('/todo', fn() => redirect('/todo-list'))->name('todo');
                $module->get('/todo-list', fn() => redirect('/todo-list'))->name('todo-list');
            });

        // Chuyển hướng dự phòng cho các route cũ tiền tố /demo/...
        System::context('web')->module('demo-redirect', ['prefix' => '/demo', 'priority' => 10])
            ->group(function ($module) {
                $module->get('/', fn() => redirect('/examples'));
                $module->get('/{any}', fn($any) => redirect('/examples/' . $any))->where('any', '.*');
            });
    }
}
