<?php

namespace App\Modules\Home;

use App\Modules\Home\Http\Controllers\Admin\DashboardController;
use App\Modules\Home\Http\Controllers\Api\HomeController as ApiHomeController;
use App\Modules\Home\Http\Controllers\Web\HomeController;
use App\Modules\Home\Services\HomeService;
use App\Modules\Home\Services\HomeServiceInterface;
use App\Support\Site;
use Saola\Core\Providers\ModuleServiceProvider as CoreModuleServiceProvider;
use Saola\Core\System;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HomeServiceInterface::class, HomeService::class);
    }

    public function routes(): void
    {
        System::context('web')->module(['slug' => 'home', 'prefix' => '/', 'priority' => 1])
            ->controller(HomeController::class)
            ->as('home')
            ->group(function ($module) {
                foreach (config('site.pages') as $slug => $view) {
                    foreach (array_keys(config('site.locales')) as $locale) {
                        $module->get(Site::url($slug, $locale), 'show')
                            ->name($view.'.'.$locale)->viewModule($view);
                    }
                }
                foreach (config('site.locales') as $locale => $settings) {
                    $prefix = $settings['prefix'] ? '/' . $settings['prefix'] : '';
                    $suffix = $locale === 'en' ? '' : '.' . $locale;
                    // viewModule tường minh: tên route có hậu tố (`todo.vi`, `todo.html`) không suy ra được
                    // view, client sẽ không biết component của route và không hydrate trang.
                    $module->get($prefix . '/todo-list', 'todo')->name('todo' . $suffix)->viewModule('todo');
                    $module->get($prefix . '/todo-list.html', 'todo')->name('todo.html' . $suffix)->viewModule('todo');
                    $module->post($prefix . '/todo-list', 'storeTodo')->name('todo.store' . $suffix);
                    $module->delete($prefix . '/todo-list/completed', 'clearCompletedTodos')->name('todo.clear' . $suffix);
                    $module->put($prefix . '/todo-list/{id}', 'updateTodo')->name('todo.update' . $suffix);
                    $module->delete($prefix . '/todo-list/{id}', 'deleteTodo')->name('todo.destroy' . $suffix);
                }
                if (config('sao.i18n.demo_enabled') && class_exists(\Saola\Core\Language\ClientCatalogs::class)) {
                    $module->get('/language-demo', 'languageDemo')->name('language-demo');
                }
            });
    }
}
