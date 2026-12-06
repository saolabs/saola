<?php

namespace App\Modules\Docs\Http\Controllers\Web;

use App\Http\Controllers\WebController;

/**
 * Một controller cho toàn bộ tài liệu: mỗi mục là một view tĩnh trong
 * resources/saola/web/views/modules/docs/, đăng ký thành route riêng để
 * router phía client có component cố định mà hydrate.
 */
class DocsController extends WebController
{
    protected $module = 'docs';

    public const PAGES = [
        'getting-started', 'architecture', 'contexts', 'context-packages', 'compiler',
        'services', 'repository', 'mask', 'validator', 'response', 'core-kit',
        'sao-file', 'directives', 'tag-directives', 'reactivity', 'system-vars', 'helpers',
        'runtime', 'lifecycle', 'router', 'client-services',
        'build', 'status',
        'admin', 'permission', 'language', 'user-module',
    ];

    public const RUST_PAGES = [
        'getting-started',
        'architecture',
        'saola-kit',
        'auth-admin',
        'migration',
    ];

    public function index()
    {
        return $this->responseModule([], 'index');
    }

    public function rustIndex()
    {
        return $this->responseModule([], 'rust.index');
    }

    public function rustPage()
    {
        $path = trim(request()->path(), '/');
        $slug = basename($path);
        $slug = str_ends_with($slug, '.html') ? substr($slug, 0, -5) : $slug;
        return $this->responseModule([], 'rust.' . $slug);
    }

    /** Dùng chung cho mọi mục — view resolve theo slug trong request. */
    public function page()
    {
        $path = trim(request()->path(), '/');
        $slug = basename($path);
        $slug = str_ends_with($slug, '.html') ? substr($slug, 0, -5) : $slug;
        return $this->responseModule([], $slug);
    }
}
