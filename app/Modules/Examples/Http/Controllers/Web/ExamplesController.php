<?php

namespace App\Modules\Examples\Http\Controllers\Web;

use App\Http\Controllers\WebController;

class ExamplesController extends WebController
{
    protected $module = 'examples';

    /**
     * Các trang demo/example con. Giống DocsController::PAGES: mỗi slug là một route
     * TĨNH riêng, không phải một route tham số — router phía client cần bản đồ
     * path → component cố định mới hydrate được (xem /docs/response).
     */
    public const PAGES = ['declarations', 'foreach', 'lifecycle', 'setup'];

    public function index()
    {
        return $this->response([]);
    }

    /** Dùng chung cho các trang ví dụ không cần dữ liệu server. */
    public function page()
    {
        return $this->response([]);
    }

    /**
     * Trang `@await`: cùng method phục vụ cả hai đường.
     *
     *  - Trình duyệt tải thẳng URL  → Blade render với $data (SSR).
     *  - Runtime điều hướng SPA vào → `App.Http.get()` gọi lại CHÍNH URL này
     *    kèm header `X-Sao-Response: json`, `response()` trả $data dưới dạng JSON.
     *
     * `renderedBy` và `generatedAt` khác nhau giữa hai đường, nên nhìn vào trang
     * là biết dữ liệu đang tới từ đâu.
     *
     * stats là mảng OBJECT chứ không phải mảng kết hợp: template viết
     * `row.label`, compiler dịch sang `$row->label` phía Blade — mảng kết hợp
     * sẽ nổ khi SSR trong khi CSR vẫn chạy.
     */
    public function await()
    {
        return $this->response([
            'generatedAt' => now()->format('H:i:s.v'),
            'renderedBy' => $this->wantsJsonResponse(request()) ? 'CSR · fetch JSON' : 'SSR · Blade',
            'stats' => [
                (object) ['label' => 'View .sao trong saola/', 'value' => 64],
                (object) ['label' => 'Helper chạy được cả hai phía', 'value' => 51],
                (object) ['label' => 'Helper lệch giữa hai phía', 'value' => 41],
            ],
        ]);
    }

    public function itemEditor()
    {
        return $this->response([
            'users' => [
                ['id' => 1, 'name' => 'Nguyễn Văn An', 'email' => 'an.nguyen@saola.dev', 'status' => 'active'],
                ['id' => 2, 'name' => 'Trần Thị Bình', 'email' => 'binh.tran@saola.dev', 'status' => 'inactive'],
                ['id' => 3, 'name' => 'Lê Hoàng Cường', 'email' => 'cuong.le@saola.dev', 'status' => 'active'],
            ],
        ]);
    }
}
