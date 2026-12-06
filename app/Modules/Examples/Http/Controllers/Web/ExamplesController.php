<?php

namespace App\Modules\Examples\Http\Controllers\Web;

use App\Http\Controllers\WebController;

class ExamplesController extends WebController
{
    protected $module = 'examples';

    public const PAGES = ['declarations', 'foreach', 'lifecycle', 'setup'];

    public function index()
    {
        return $this->responseModule([], 'index');
    }

    public function page()
    {
        $path = trim(request()->path(), '/');
        $slug = basename($path);
        $slug = str_ends_with($slug, '.html') ? substr($slug, 0, -5) : $slug;
        return $this->responseModule([], $slug);
    }

    public function await()
    {
        return $this->responseModule([
            'generatedAt' => now()->format('H:i:s.v'),
            'renderedBy' => $this->wantsJsonResponse(request())
                ? trans('site.await_page.rendered_csr')
                : trans('site.await_page.rendered_ssr'),
            'stats' => [
                (object) ['label' => trans('site.await_page.stat_views'), 'value' => 64],
                (object) ['label' => trans('site.await_page.stat_helpers_ok'), 'value' => 51],
                (object) ['label' => trans('site.await_page.stat_helpers_diff'), 'value' => 41],
            ],
        ], 'await');
    }

    public function itemEditor()
    {
        return $this->responseModule([
            'users' => [
                ['id' => 1, 'name' => 'Nguyễn Văn An', 'email' => 'an.nguyen@saola.dev', 'status' => 'active'],
                ['id' => 2, 'name' => 'Trần Thị Bình', 'email' => 'binh.tran@saola.dev', 'status' => 'inactive'],
                ['id' => 3, 'name' => 'Lê Hoàng Cường', 'email' => 'cuong.le@saola.dev', 'status' => 'active'],
            ],
        ], 'item-editor');
    }
}
