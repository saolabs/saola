<?php

namespace App\Modules\TagDirectives;

use App\Modules\TagDirectives\Http\Controllers\Web\TagDirectivesController;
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
            $prefix = trim($settings['prefix'] . '/examples/tag-directives', '/');

            System::context('web')->module('tagdirectives', ['prefix' => '/' . $prefix, 'priority' => 5])
                ->controller(TagDirectivesController::class)
                ->group(function ($module) use ($locale) {
                    $suffix = $locale === 'en' ? '' : '.' . $locale;
                    $module->get('/', 'index')->name('index' . $suffix)->viewModule('index');
                    $module->get('.html', 'index')->name('index.html' . $suffix)->viewModule('index');
                });
        }
    }
}
