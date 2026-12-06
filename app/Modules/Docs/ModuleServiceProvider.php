<?php

namespace App\Modules\Docs;

use App\Modules\Docs\Http\Controllers\Web\DocsController;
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
            $prefix = trim($settings['prefix'] . '/docs', '/');

            System::context('web')->module('docs', ['prefix' => '/' . $prefix, 'priority' => 2])
                ->controller(DocsController::class)
                ->group(function ($module) use ($locale) {
                    $suffix = $locale === 'en' ? '' : '.' . $locale;
                    $module->get('/', 'index')->name('index' . $suffix)->viewModule('index');
                    $module->get('.html', 'index')->name('index.html' . $suffix)->viewModule('index');

                    $module->get('/rust', 'rustIndex')->name('rust.index' . $suffix)->viewModule('rust.index');
                    $module->get('/rust.html', 'rustIndex')->name('rust.index.html' . $suffix)->viewModule('rust.index');

                    foreach (DocsController::RUST_PAGES as $slug) {
                        $module->get('/rust/' . $slug, 'rustPage')->name('rust.' . $slug . $suffix)->viewModule('rust.' . $slug);
                        $module->get('/rust/' . $slug . '.html', 'rustPage')->name('rust.' . $slug . '.html' . $suffix)->viewModule('rust.' . $slug);
                    }

                    foreach (DocsController::PAGES as $slug) {
                        $module->get('/' . $slug, 'page')->name($slug . $suffix)->viewModule($slug);
                        $module->get('/' . $slug . '.html', 'page')->name($slug . '.html' . $suffix)->viewModule($slug);
                    }
                });
        }
    }
}
