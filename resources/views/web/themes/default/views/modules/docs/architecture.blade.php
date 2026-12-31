
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.architecture.meta.title'))
    @section('meta:description', trans('docs.architecture.meta.description'))
    @section('meta:keywords', trans('docs.architecture.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>01</span> {{ trans('docs.architecture.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.architecture.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.architecture.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
                <dl @class([$__VIEW_ID__ . '-sdoc-122'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-1221'])><dt @class([$__VIEW_ID__ . '-sdoc-12211'])>Backend</dt><dd @class([$__VIEW_ID__ . '-sdoc-12212'])>{{ trans('docs.architecture.hero.backend') }}</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1222'])><dt @class([$__VIEW_ID__ . '-sdoc-12221'])>Compiler</dt><dd @class([$__VIEW_ID__ . '-sdoc-12222'])>{{ trans('docs.architecture.hero.compiler') }}</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1223'])><dt @class([$__VIEW_ID__ . '-sdoc-12231'])>Builder</dt><dd @class([$__VIEW_ID__ . '-sdoc-12232'])>{{ trans('docs.architecture.hero.builder') }}</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1224'])><dt @class([$__VIEW_ID__ . '-sdoc-12241'])>Frontend</dt><dd @class([$__VIEW_ID__ . '-sdoc-12242'])>{{ trans('docs.architecture.hero.frontend') }}</dd></div>
                </dl>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>{{ trans('docs.architecture.s1.kicker') }}</span> {{ trans('docs.architecture.s1.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.architecture.s1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.architecture.s1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-24', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2411'])>Composer</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('docs.architecture.s1.core_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2413'])>@startMarker('output', 'sdoc-2413o1'){!! trans('docs.architecture.s1.core_desc') !!}@endMarker('output', 'sdoc-2413o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-242', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2421'])>Composer</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2422'])>{{ trans('docs.architecture.s1.compiler_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2423'])>@startMarker('output', 'sdoc-2423o1'){!! trans('docs.architecture.s1.compiler_desc') !!}@endMarker('output', 'sdoc-2423o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-243', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2431'])>npm</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('docs.architecture.s1.builder_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2433'])>@startMarker('output', 'sdoc-2433o1'){!! trans('docs.architecture.s1.builder_desc') !!}@endMarker('output', 'sdoc-2433o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-244', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2441'])>npm</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2442'])>{{ trans('docs.architecture.s1.client_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2443'])>@startMarker('output', 'sdoc-2443o1'){!! trans('docs.architecture.s1.client_desc') !!}@endMarker('output', 'sdoc-2443o1')</p>
                </div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-25', 'ov-sub'])>{{ trans('docs.architecture.s1.lifecycles_sub') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-26'])>@startMarker('output', 'sdoc-26o1'){!! trans('docs.architecture.s1.lifecycles_desc') !!}@endMarker('output', 'sdoc-26o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-27', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-271'])><div @class([$__VIEW_ID__ . '-sdoc-2711', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27111'])>{{ trans('docs.architecture.s1.lifecycles.authored.key') }}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2712'])>@startMarker('output', 'sdoc-2712o1'){!! trans('docs.architecture.s1.lifecycles.authored.desc') !!}@endMarker('output', 'sdoc-2712o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2713'])>{{ trans('docs.architecture.s1.lifecycles.authored.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-272'])><div @class([$__VIEW_ID__ . '-sdoc-2721', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27211'])>{{ trans('docs.architecture.s1.lifecycles.generated.key') }}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2722'])>@startMarker('output', 'sdoc-2722o1'){!! trans('docs.architecture.s1.lifecycles.generated.desc') !!}@endMarker('output', 'sdoc-2722o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2723'])>{{ trans('docs.architecture.s1.lifecycles.generated.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-273'])><div @class([$__VIEW_ID__ . '-sdoc-2731', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27311'])>{{ trans('docs.architecture.s1.lifecycles.installed.key') }}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2732'])>@startMarker('output', 'sdoc-2732o1'){!! trans('docs.architecture.s1.lifecycles.installed.desc') !!}@endMarker('output', 'sdoc-2732o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2733'])>{{ trans('docs.architecture.s1.lifecycles.installed.badge') }}</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-28', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-281'])>{{ trans('docs.architecture.s2.kicker') }}</span> {{ trans('docs.architecture.s2.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-29'])>{{ trans('docs.architecture.s2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e10_'])>@startMarker('output', 'sdoc-2e10_o1'){!! trans('docs.architecture.s2.desc') !!}@endMarker('output', 'sdoc-2e10_o1')</p>

            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
saola-project/
├── app/
│   ├── Http/Controllers/          # Base controllers (WebController, AdminController, ApiController)
│   ├── Modules/                   # Các Module nghiệp vụ tự chứa (Auto-discovered đệ quy)
│   │   ├── Home/                  # Module trang chủ
│   │   ├── Docs/                  # Module tài liệu
│   │   ├── Roster/                # Module danh sách nhân sự
│   │   └── User/                  # Module quản lý người dùng (Model, Mask, Repo, Service)
│   ├── Models/                    # Shared Eloquent models
│   └── Providers/
│       ├── AppServiceProvider.php    # Đăng ký view context ứng dụng (configureViews trong booted)
│       └── ModuleServiceProvider.php # Auto-discovery modules đệ quy từ Saola Core
│
├── resources/
│   ├── saola/                     # AUTHORED: Nơi duy nhất con người viết code frontend
│   │   ├── _common/               # LOGIC DÙNG CHUNG TOÀN HỆ THỐNG
│   │   │   ├── bootstrap.ts       # export default defineBundle({...}) - providers, services chung
│   │   │   ├── providers/
│   │   │   ├── services/
│   │   │   └── helpers/
│   │   ├── web/                   # CONTEXT 'web' (Public Website SSR + Hydrate)
│   │   │   ├── app/
│   │   │   │   ├── bootstrap.ts   # export default defineBundle({...}) riêng cho web
│   │   │   │   └── services/
│   │   │   ├── themes/default/views/ # Views .sao: layouts/, modules/, components/, partials/
│   │   │   └── assets/            # CSS, images riêng cho web
│   │   ├── admin/                 # CONTEXT 'admin' (Trang quản trị)
│   │   │   ├── app/bootstrap.ts   # Bundle riêng cho admin
│   │   │   └── views/
│   │   └── mobile/                # CONTEXT 'mobile' (Webview / PWA CSR thuần)
│   │       ├── app/bootstrap.ts
│   │       └── views/
│   │
│   ├── views/                     # BLADE TEMPLATES (Địa hạt Laravel)
│   │   ├── _system/               # Blade hệ thống viết tay (page/begin, page/end, scripts)
│   │   ├── web/                   # GENERATED: Blade templates của context web do saoc sinh
│   │   └── admin/                 # GENERATED: Blade templates của context admin do saoc sinh
│   │
│   ├── js/
│   │   └── saola/                 # GENERATED 100%: TypeScript sinh ra từ .sao (đã gitignore)
│   │       ├── app.web.js         # Entry point sinh tự động: gộp _common + web/app + registry
│   │       ├── views.ts           # Combined view registry
│   │       └── web/               # Registry & compiled views của Web context
│   │
│   └── css/                       # CSS toàn cục & Tailwind
│
├── themes/                        # INSTALLED: CÁC GÓI THEME ĐỘC LẬP (Nằm ngoài outDir của Vite)
│   ├── aurora/                    # Gói theme 'aurora' (build độc lập, nạp động theo request)
│   │   ├── sao.config.json        # Cấu hình compiler riêng của theme
│   │   ├── vite.config.js         # Build asset riêng của theme
│   │   ├── src/                   # Mã nguồn theme: src/views/, src/app/bootstrap.ts
│   │   └── dist/                  # Output biên dịch: dist/views (Blade) & dist/public (JS/CSS bundle)
│   └── demo/                      # Gói theme 'demo'
│
├── public/static/saola/           # BUILD OUTPUT: Tệp tĩnh phục vụ browser
│   ├── web/js/app.web.js          # Bundle JavaScript của Web SPA do Vite đóng gói
│   ├── web/css/app.css            # Stylesheet của Web SPA
│   ├── themes/                    # Symlink hoặc thư mục publish assets của các themes
│   └── manifest.json              # Vite build manifest
│
├── config/
│   ├── sao.php                    # Cấu hình themes path, compiler & options phía PHP
│   └── spa.php                    # Cấu hình runtime SPA (mode, router, debug)
│
├── sao.config.json                # Cấu hình context & đường dẫn cho compiler CLI
└── vite.config.js                 # Cấu hình đóng gói Vite
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "DIRECTORY", 'title' => trans('docs.architecture.s2.cw_title'), 'lang' => "none", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')

            <p @class([$__VIEW_ID__ . '-sdoc-2e11_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e11_1'])>{{ trans('docs.architecture.s3.kicker') }}</span> {{ trans('docs.architecture.s3.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e12_'])>{{ trans('docs.architecture.s3.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e13_'])>@startMarker('output', 'sdoc-2e13_o1'){!! trans('docs.architecture.s3.desc') !!}@endMarker('output', 'sdoc-2e13_o1')</p>

            @startMarker('component', 'sdoc-2c2')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@verbatim
app/Modules/User/
├── ModuleServiceProvider.php        # Khai báo bindings, dependencies & routes đa context
├── Http/
│   ├── Controllers/                 # CONTROLLER PHÂN ĐỊNH RÕ RÀNG THEO CONTEXT
│   │   ├── Admin/                   # Context 'admin' (Trang quản trị, CRUD, phân quyền)
│   │   │   └── UserController.php   # -> extends App\Http\Controllers\AdminController
│   │   ├── Api/                     # Context 'api' (RESTful JSON API chuẩn)
│   │   │   └── UserController.php   # -> extends App\Http\Controllers\ApiController
│   │   └── Web/                     # Context 'web' (Public Website, SSR + SPA)
│   │       └── UserController.php   # -> extends App\Http\Controllers\WebController
│   │
│   └── Requests/                    # Form Requests validate dữ liệu
│       ├── CreateUserRequest.php
│       └── UpdateUserRequest.php
├── Models/                          # THỰC THỂ DỮ LIỆU CƠ SỞ
│   └── User.php                     # Eloquent Model (Cột, bảng, quan hệ database)
├── Masks/                           # MẶT NẠ DỮ LIỆU ĐẦU RA (Data Transformer)
│   ├── UserMask.php                 # Transform & bảo vệ các trường của Model khi ra ngoài
│   └── UserCollection.php           # Collection mask cho danh sách
├── Repositories/                    # TẦNG TRUY VẤN DỮ LIỆU
│   ├── UserRepositoryInterface.php  # Contract truy vấn dữ liệu
│   └── UserRepository.php           # Triển khai Repository pattern với Filter, Scope, OwnerAction
└── Services/                        # TẦNG XỬ LÝ NGHIỆP VỤ
    ├── UserServiceInterface.php     # Contract logic nghiệp vụ
    └── UserService.php              # Xử lý nghiệp vụ, giao dịch, dispatch event
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@include($__component__ . 'code-window', ['label' => "DIRECTORY", 'title' => "app/Modules/{ModuleName}/", 'lang' => "none", '__ONE_CHILDREN_CONTENT__' => $__code_window__1_content])
@endMarker('component', 'sdoc-2c2')

            <div @class([$__VIEW_ID__ . '-sdoc-2e14_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e14_o1'){!! trans('docs.architecture.s3.note') !!}@endMarker('output', 'sdoc-2e14_o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e15_', 'ov-sub'])>{{ trans('docs.architecture.s3.asymmetry_sub') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e16_'])>@startMarker('output', 'sdoc-2e16_o1'){!! trans('docs.architecture.s3.asymmetry_desc') !!}@endMarker('output', 'sdoc-2e16_o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e17_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e17_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e17_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e17_111'])>web</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e17_12'])>@startMarker('output', 'sdoc-2e17_12o1'){!! trans('docs.architecture.s3.contexts.web.desc') !!}@endMarker('output', 'sdoc-2e17_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e17_13'])>{{ trans('docs.architecture.s3.contexts.web.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e17_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e17_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e17_211'])>admin</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e17_22'])>@startMarker('output', 'sdoc-2e17_22o1'){!! trans('docs.architecture.s3.contexts.admin.desc') !!}@endMarker('output', 'sdoc-2e17_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e17_23'])>{{ trans('docs.architecture.s3.contexts.admin.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e17_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e17_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e17_311'])>api</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e17_32'])>@startMarker('output', 'sdoc-2e17_32o1'){!! trans('docs.architecture.s3.contexts.api.desc') !!}@endMarker('output', 'sdoc-2e17_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e17_33'])>{{ trans('docs.architecture.s3.contexts.api.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e17_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e17_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e17_411'])>mobile</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e17_42'])>@startMarker('output', 'sdoc-2e17_42o1'){!! trans('docs.architecture.s3.contexts.mobile.desc') !!}@endMarker('output', 'sdoc-2e17_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e17_43'])>{{ trans('docs.architecture.s3.contexts.mobile.badge') }}</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e18_', 'ov-sub'])>{{ trans('docs.architecture.s3.zero_static_sub') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e19_'])>@startMarker('output', 'sdoc-2e19_o1'){!! trans('docs.architecture.s3.zero_static_desc') !!}@endMarker('output', 'sdoc-2e19_o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e20_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e20_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e20_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e20_111'])>System::context($name)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e20_12'])>@startMarker('output', 'sdoc-2e20_12o1'){!! trans('docs.architecture.s3.registry_items.context.desc') !!}@endMarker('output', 'sdoc-2e20_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e20_13'])>{{ trans('docs.architecture.s3.registry_items.context.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e20_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e20_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e20_211'])>$module->sub($slug, $opts)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e20_22'])>@startMarker('output', 'sdoc-2e20_22o1'){!! trans('docs.architecture.s3.registry_items.sub.desc') !!}@endMarker('output', 'sdoc-2e20_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e20_23'])>{{ trans('docs.architecture.s3.registry_items.sub.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e20_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e20_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e20_311'])>->title() / ->display_name()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e20_32'])>@startMarker('output', 'sdoc-2e20_32o1'){!! trans('docs.architecture.s3.registry_items.meta.desc') !!}@endMarker('output', 'sdoc-2e20_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e20_33'])>{{ trans('docs.architecture.s3.registry_items.meta.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e20_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e20_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e20_411'])>->permission($name)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e20_42'])>@startMarker('output', 'sdoc-2e20_42o1'){!! trans('docs.architecture.s3.registry_items.perm.desc') !!}@endMarker('output', 'sdoc-2e20_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e20_43'])>{{ trans('docs.architecture.s3.registry_items.perm.badge') }}</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e21_', 'ov-sub'])>{{ trans('docs.architecture.s3.routing_sub') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e22_'])>@startMarker('output', 'sdoc-2e22_o1'){!! trans('docs.architecture.s3.routing_desc') !!}@endMarker('output', 'sdoc-2e22_o1')</p>

            @startMarker('component', 'sdoc-2c3')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@verbatim
namespace App\Modules\User;

use Saola\Core\Providers\ModuleServiceProvider as CoreServiceProvider;
use Saola\Core\System;
use App\Modules\User\Http\Controllers\Web\UserController as WebUserController;
use App\Modules\User\Http\Controllers\Admin\UserController as AdminUserController;
use App\Modules\User\Http\Controllers\Api\UserController as ApiUserController;

class ModuleServiceProvider extends CoreServiceProvider
{
    public function routes(): void
    {
        // 1. Web Context (Public Website)
        System::context('web')
            ->module(['slug' => 'user', 'prefix' => '/user', 'priority' => 10])
            ->title('Hồ sơ người dùng')
            ->display_name('Tài khoản')
            ->controller(WebUserController::class)
            ->as('user')
            ->group(function ($module) {
                $module->get('/profile', 'profile')->name('profile');
                $module->get('/settings', 'settings')->name('settings');
            });

        // 2. Admin Context (Quản trị CRUD & Phân quyền)
        System::context('admin')
            ->module('users')
            ->display_name('Quản lý người dùng')
            ->permission('users.manage')
            ->controller(AdminUserController::class)
            ->group(function ($module) {
                $module->get('/', 'viewIndexPage')->name('index')->permission('users.view');
                $module->get('/create', 'viewCreatePage')->name('create')->permission('users.create');
                $module->get('/{id}/edit', 'viewEditPage')->name('edit')->permission('users.edit');
                $module->post('/create', 'create')->name('store')->permission('users.create');
                $module->post('/{id}/edit', 'update')->name('update')->permission('users.edit');
                $module->delete('/{id}', 'destroy')->name('destroy')->permission('users.delete');
            });

        // 3. API Context (RESTful JSON)
        System::context('api')
            ->module(['slug' => 'users', 'prefix' => '/users'])
            ->controller(ApiUserController::class)
            ->as('users')
            ->group(function ($module) {
                $module->get('/', 'index')->name('index');
                $module->get('/{id}', 'show')->name('show');
                $module->post('/', 'store')->name('store');
            });
    }
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/User/ModuleServiceProvider.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__2_content])
@endMarker('component', 'sdoc-2c3')

            <p @class([$__VIEW_ID__ . '-sdoc-2e23_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e23_1'])>{{ trans('docs.architecture.s4.kicker') }}</span> {{ trans('docs.architecture.s4.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e24_'])>{{ trans('docs.architecture.s4.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e25_'])>@startMarker('output', 'sdoc-2e25_o1'){!! trans('docs.architecture.s4.desc') !!}@endMarker('output', 'sdoc-2e25_o1')</p>

            @startMarker('component', 'sdoc-2c4')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_3'))
@verbatim
resources/saola/
├── _common/                       # LOGIC DÙNG CHUNG CỦA TOÀN BỘ ỨNG DỤNG
│   ├── bootstrap.ts               # Khai báo bundle chung cho mọi context: defineBundle({...})
│   ├── providers/                 # Client service providers chung
│   ├── services/                  # Các service client dùng chung (Http, Event, Storage...)
│   └── helpers/                   # Utility helpers
│
├── web/                           # CONTEXT 'web' (Giao diện chính)
│   ├── app/
│   │   ├── bootstrap.ts           # Khai báo bundle riêng cho context web
│   │   └── services/              # HighlightService, NavigationService...
│   ├── themes/default/views/
│   │   ├── layouts/               # base.sao, docs.sao, public.sao, workspace.sao
│   │   ├── modules/               # Page views: home/, docs/, roster/, user/...
│   │   ├── components/            # UI components tái sử dụng: code-window.sao, statcard.sao
│   │   └── partials/              # Snippets nhỏ: head.sao, nav.sao
│   └── assets/                    # Static assets riêng của web
│
├── admin/                         # CONTEXT 'admin'
│   ├── app/bootstrap.ts
│   └── views/
│
└── mobile/                        # CONTEXT 'mobile'
    ├── app/bootstrap.ts
    └── views/

themes/                            # GÓI THEME ĐỘC LẬP (Không đụng vào cây mã nguồn app)
├── aurora/
│   ├── sao.config.json            # Cấu hình compiler riêng của theme
│   ├── vite.config.js             # Build bundle JS/CSS riêng của theme
│   ├── src/
│   │   ├── app/bootstrap.ts       # defineBundle của theme
│   │   └── views/modules/
│   │       └── ping/index.sao     # Chỉ ghi đè view này, các view khác tự fallback về web base
│   └── dist/                      # dist/views (Blade) và dist/public (JS/CSS bundle)
└── demo/
    ├── sao.config.json
    ├── src/views/modules/abc/
    └── dist/
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__3_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_3'))
@include($__component__ . 'code-window', ['label' => "DIRECTORY", 'title' => trans('docs.architecture.s4.cw_title'), 'lang' => "none", '__ONE_CHILDREN_CONTENT__' => $__code_window__3_content])
@endMarker('component', 'sdoc-2c4')

            <p @class([$__VIEW_ID__ . '-sdoc-2e26_', 'ov-sub'])>{{ trans('docs.architecture.s4.bundle_sub') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e27_'])>@startMarker('output', 'sdoc-2e27_o1'){!! trans('docs.architecture.s4.bundle_desc') !!}@endMarker('output', 'sdoc-2e27_o1')</p>

            @startMarker('component', 'sdoc-2c5')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_4'))
@verbatim
import { defineBundle } from '@saolabs/client';

export default defineBundle({
    name: 'app',
    providers: [
        // Đăng ký ServiceProvider client theo thứ tự phụ thuộc topo
    ],
    services: {
        // Đăng ký các service client vào Application container
    },
    helpers: {
        // Đăng ký global helpers
    },
});
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__4_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_4'))
@include($__component__ . 'code-window', ['label' => "TYPESCRIPT", 'title' => "resources/saola/_common/bootstrap.ts", 'lang' => "typescript", '__ONE_CHILDREN_CONTENT__' => $__code_window__4_content])
@endMarker('component', 'sdoc-2c5')

            <p @class([$__VIEW_ID__ . '-sdoc-2e28_', 'ov-sub'])>{{ trans('docs.architecture.s4.view_path_sub') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e29_'])>@startMarker('output', 'sdoc-2e29_o1'){!! trans('docs.architecture.s4.view_path_desc') !!}@endMarker('output', 'sdoc-2e29_o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e30_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e30_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e30_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e30_111'])>__layout__ + 'base'</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e30_12'])>@startMarker('output', 'sdoc-2e30_12o1'){!! trans('docs.architecture.s4.view_path_items.layout.desc') !!}@endMarker('output', 'sdoc-2e30_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e30_13'])>{{ trans('docs.architecture.s4.view_path_items.layout.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e30_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e30_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e30_211'])>&#64;import('web.components.code-window')</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e30_22'])>@startMarker('output', 'sdoc-2e30_22o1'){!! trans('docs.architecture.s4.view_path_items.component_item.desc') !!}@endMarker('output', 'sdoc-2e30_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e30_23'])>{{ trans('docs.architecture.s4.view_path_items.component_item.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e30_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e30_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e30_311'])>&#64;include('web.partials.head')</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e30_32'])>@startMarker('output', 'sdoc-2e30_32o1'){!! trans('docs.architecture.s4.view_path_items.include.desc') !!}@endMarker('output', 'sdoc-2e30_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e30_33'])>{{ trans('docs.architecture.s4.view_path_items.include.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e30_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e30_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e30_411'])>$this->responseModule('user.profile', $data)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e30_42'])>@startMarker('output', 'sdoc-2e30_42o1'){!! trans('docs.architecture.s4.view_path_items.controller.desc') !!}@endMarker('output', 'sdoc-2e30_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e30_43'])>{{ trans('docs.architecture.s4.view_path_items.controller.badge') }}</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e31_', 'ov-sub'])>{{ trans('docs.architecture.s4.precedence_sub') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e32_'])>@startMarker('output', 'sdoc-2e32_o1'){!! trans('docs.architecture.s4.precedence_desc') !!}@endMarker('output', 'sdoc-2e32_o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e33_', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e33_1', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e33_11'])>{{ trans('docs.architecture.s4.precedence_cards.t1.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e33_12'])>{{ trans('docs.architecture.s4.precedence_cards.t1.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e33_13'])>@startMarker('output', 'sdoc-2e33_13o1'){!! trans('docs.architecture.s4.precedence_cards.t1.desc') !!}@endMarker('output', 'sdoc-2e33_13o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e33_2', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e33_21'])>{{ trans('docs.architecture.s4.precedence_cards.t2.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e33_22'])>{{ trans('docs.architecture.s4.precedence_cards.t2.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e33_23'])>@startMarker('output', 'sdoc-2e33_23o1'){!! trans('docs.architecture.s4.precedence_cards.t2.desc') !!}@endMarker('output', 'sdoc-2e33_23o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e33_3', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e33_31'])>{{ trans('docs.architecture.s4.precedence_cards.t3.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e33_32'])>{{ trans('docs.architecture.s4.precedence_cards.t3.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e33_33'])>@startMarker('output', 'sdoc-2e33_33o1'){!! trans('docs.architecture.s4.precedence_cards.t3.desc') !!}@endMarker('output', 'sdoc-2e33_33o1')</p>
                </div>
            </div>

            @startMarker('component', 'sdoc-2c6')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_5'))
@verbatim
public function boot(): void
{
    // booted() luôn chạy sau MỌI provider, tránh tình trạng core merge đè lên app
    $this->app->booted(fn () => $this->configureViews());
}

public function configureViews(): void
{
    // Khai báo base là đủ: sáu thư mục con tự động suy luận theo nó
    app(ViewContextManager::class)->registerContext('web', [
        'base' => 'web',
    ]);

    app(ViewContextManager::class)->registerContext('admin', [
        'base' => 'admin',
    ]);
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__5_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_5'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Providers/AppServiceProvider.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__5_content])
@endMarker('component', 'sdoc-2c6')

            <p @class([$__VIEW_ID__ . '-sdoc-2e34_', 'ov-sub'])>{{ trans('docs.architecture.s4.fallback_sub') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e35_'])>@startMarker('output', 'sdoc-2e35_o1'){!! trans('docs.architecture.s4.fallback_desc') !!}@endMarker('output', 'sdoc-2e35_o1')</p>

            <ol @class([$__VIEW_ID__ . '-sdoc-2e36_', 'flow-timeline'])>
                <li @class([$__VIEW_ID__ . '-sdoc-2e36_1'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e36_11'])>01</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e36_12'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e36_121'])>{{ trans('docs.architecture.s4.fallback_steps.s1.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e36_122'])>@startMarker('output', 'sdoc-2e36_122o1'){!! trans('docs.architecture.s4.fallback_steps.s1.desc') !!}@endMarker('output', 'sdoc-2e36_122o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e36_13'])>SSR FINDER</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e36_2'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e36_21'])>02</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e36_22'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e36_221'])>{{ trans('docs.architecture.s4.fallback_steps.s2.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e36_222'])>@startMarker('output', 'sdoc-2e36_222o1'){!! trans('docs.architecture.s4.fallback_steps.s2.desc') !!}@endMarker('output', 'sdoc-2e36_222o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e36_23'])>ROUTE MAPPING</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e36_3'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e36_31'])>03</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e36_32'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e36_321'])>{{ trans('docs.architecture.s4.fallback_steps.s3.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e36_322'])>@startMarker('output', 'sdoc-2e36_322o1'){!! trans('docs.architecture.s4.fallback_steps.s3.desc') !!}@endMarker('output', 'sdoc-2e36_322o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e36_33'])>VIEW COMPOSER</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e36_4'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e36_41'])>04</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e36_42'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e36_421'])>{{ trans('docs.architecture.s4.fallback_steps.s4.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e36_422'])>@startMarker('output', 'sdoc-2e36_422o1'){!! trans('docs.architecture.s4.fallback_steps.s4.desc') !!}@endMarker('output', 'sdoc-2e36_422o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e36_43'])>CLIENT FALLBACK</code>
                </li>
            </ol>

            <p @class([$__VIEW_ID__ . '-sdoc-2e37_', 'ov-sub'])>{{ trans('docs.architecture.s4.layout_sub') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e38_'])>@startMarker('output', 'sdoc-2e38_o1'){!! trans('docs.architecture.s4.layout_desc') !!}@endMarker('output', 'sdoc-2e38_o1')</p>

            @startMarker('component', 'sdoc-2c7')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_6'))
@verbatim
&#64;props({
    title: 'Danh sách bài viết',
    posts: []
})
&#64;states({
    search: '',
    page: 1
})

&lt;template&gt;
    &#64;extends(__layout__ + "public")

    &#64;block('content')
        &lt;main class="posts-page"&gt;
            &lt;header&gt;
                &lt;h1&gt;&#123;&#123; title &#125;&#125;&lt;/h1&gt;
                &lt;input type="text" placeholder="Tìm kiếm..." &#64;bind(search)&gt;
            &lt;/header&gt;

            &lt;section class="posts-grid"&gt;
                &#64;foreach(posts as post)
                    &#64;key(post['id'])
                    &lt;article class="post-card"&gt;
                        &lt;h2&gt;&#123;&#123; post['title'] &#125;&#125;&lt;/h2&gt;
                        &lt;p&gt;&#123;&#123; post['summary'] &#125;&#125;&lt;/p&gt;
                    &lt;/article&gt;
                &#64;endforeach
            &lt;/section&gt;
        &lt;/main&gt;
    &#64;endblock
&lt;/template&gt;

&lt;script setup lang="ts"&gt;
    function mounted() {
        console.log('Posts list view is active in SPA mode');
    }
&lt;/script&gt;

&lt;style scoped&gt;
    .posts-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }
    .post-card { padding: 20px; border: 1px solid var(--line); border-radius: 8px; background: white; }
&lt;/style&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__6_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_6'))
@include($__component__ . 'code-window', ['label' => "SAOLA", 'title' => "resources/saola/web/themes/default/views/modules/posts/list.sao", 'lang' => "html", '__ONE_CHILDREN_CONTENT__' => $__code_window__6_content])
@endMarker('component', 'sdoc-2c7')

            <p @class([$__VIEW_ID__ . '-sdoc-2e39_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e39_1'])>{{ trans('docs.architecture.s5.kicker') }}</span> {{ trans('docs.architecture.s5.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e40_'])>{{ trans('docs.architecture.s5.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e41_'])>@startMarker('output', 'sdoc-2e41_o1'){!! trans('docs.architecture.s5.desc') !!}@endMarker('output', 'sdoc-2e41_o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e42_', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e42_1', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e42_11'])>{{ trans('docs.architecture.s5.stages.s1.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e42_12'])>{{ trans('docs.architecture.s5.stages.s1.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e42_13'])>@startMarker('output', 'sdoc-2e42_13o1'){!! trans('docs.architecture.s5.stages.s1.desc') !!}@endMarker('output', 'sdoc-2e42_13o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e42_2', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e42_21'])>{{ trans('docs.architecture.s5.stages.s2.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e42_22'])>{{ trans('docs.architecture.s5.stages.s2.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e42_23'])>@startMarker('output', 'sdoc-2e42_23o1'){!! trans('docs.architecture.s5.stages.s2.desc') !!}@endMarker('output', 'sdoc-2e42_23o1')</p>
                </div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e43_', 'ov-sub'])>{{ trans('docs.architecture.s5.lifecycle_sub') }}</p>
            <ol @class([$__VIEW_ID__ . '-sdoc-2e44_', 'flow-timeline'])>
                <li @class([$__VIEW_ID__ . '-sdoc-2e44_1'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e44_11'])>01</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e44_12'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e44_121'])>{{ trans('docs.architecture.s5.lifecycle_steps.s1.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e44_122'])>@startMarker('output', 'sdoc-2e44_122o1'){!! trans('docs.architecture.s5.lifecycle_steps.s1.desc') !!}@endMarker('output', 'sdoc-2e44_122o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e44_13'])>GET /user/profile</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e44_2'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e44_21'])>02</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e44_22'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e44_221'])>{{ trans('docs.architecture.s5.lifecycle_steps.s2.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e44_222'])>@startMarker('output', 'sdoc-2e44_222o1'){!! trans('docs.architecture.s5.lifecycle_steps.s2.desc') !!}@endMarker('output', 'sdoc-2e44_222o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e44_23'])>context: web</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e44_3'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e44_31'])>03</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e44_32'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e44_321'])>{{ trans('docs.architecture.s5.lifecycle_steps.s3.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e44_322'])>@startMarker('output', 'sdoc-2e44_322o1'){!! trans('docs.architecture.s5.lifecycle_steps.s3.desc') !!}@endMarker('output', 'sdoc-2e44_322o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e44_33'])>SSR / READY</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e44_4'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e44_41'])>04</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e44_42'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e44_421'])>{{ trans('docs.architecture.s5.lifecycle_steps.s4.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e44_422'])>@startMarker('output', 'sdoc-2e44_422o1'){!! trans('docs.architecture.s5.lifecycle_steps.s4.desc') !!}@endMarker('output', 'sdoc-2e44_422o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e44_43'])>HYDRATE / CLAIM</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e44_5'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e44_51'])>05</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e44_52'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e44_521'])>{{ trans('docs.architecture.s5.lifecycle_steps.s5.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e44_522'])>@startMarker('output', 'sdoc-2e44_522o1'){!! trans('docs.architecture.s5.lifecycle_steps.s5.desc') !!}@endMarker('output', 'sdoc-2e44_522o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e44_53'])>SPA / ACTIVE</code>
                </li>
            </ol>

            <p @class([$__VIEW_ID__ . '-sdoc-2e45_', 'ov-sub'])>{{ trans('docs.architecture.s5.payload_sub') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e46_'])>@startMarker('output', 'sdoc-2e46_o1'){!! trans('docs.architecture.s5.payload_desc') !!}@endMarker('output', 'sdoc-2e46_o1')</p>

            @startMarker('component', 'sdoc-2c8')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_7'))
@verbatim
&lt;script&gt;
window.APP_CONFIGS = {
    container: "#app-root",
    router: {
        mode: "history",
        base: "/",
        routes: [...] // Một danh sách route duy nhất; route nào có view thì component != null
    },
    bundles: [...],   // Bundle nạp rời: server quyết định theme nào đang kích hoạt
    view: {
        contextViews: { ... },
        revision: "v1",
        systemData: { ... },
        ssrData: { ... }
    }
};
&lt;/script&gt;
{!! $__helper-&gt;renderSSRBoot($__VIEW_PATH__ ?? '', $__VIEW_ID__ ?? '') !!}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__7_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_7'))
@include($__component__ . 'code-window', ['label' => "HTML", 'title' => "resources/views/_system/page/end.blade.php", 'lang' => "html", '__ONE_CHILDREN_CONTENT__' => $__code_window__7_content])
@endMarker('component', 'sdoc-2c8')

            <div @class([$__VIEW_ID__ . '-sdoc-2e47_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e47_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e47_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e47_111'])>router.routes</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e47_12'])>@startMarker('output', 'sdoc-2e47_12o1'){!! trans('docs.architecture.s5.payload_items.routes.desc') !!}@endMarker('output', 'sdoc-2e47_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e47_13'])>{{ trans('docs.architecture.s5.payload_items.routes.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e47_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e47_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e47_211'])>bundles</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e47_22'])>@startMarker('output', 'sdoc-2e47_22o1'){!! trans('docs.architecture.s5.payload_items.bundles.desc') !!}@endMarker('output', 'sdoc-2e47_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e47_23'])>{{ trans('docs.architecture.s5.payload_items.bundles.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e47_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e47_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e47_311'])>csrf-token</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e47_32'])>@startMarker('output', 'sdoc-2e47_32o1'){!! trans('docs.architecture.s5.payload_items.csrf.desc') !!}@endMarker('output', 'sdoc-2e47_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e47_33'])>{{ trans('docs.architecture.s5.payload_items.csrf.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e47_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e47_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e47_411'])>renderSSRBoot</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e47_42'])>@startMarker('output', 'sdoc-2e47_42o1'){!! trans('docs.architecture.s5.payload_items.ssr_boot.desc') !!}@endMarker('output', 'sdoc-2e47_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e47_43'])>{{ trans('docs.architecture.s5.payload_items.ssr_boot.badge') }}</b></div>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e48_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e48_o1'){!! trans('docs.architecture.s5.octane_note') !!}@endMarker('output', 'sdoc-2e48_o1')
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/contexts')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.architecture.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.architecture.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.architecture.next.button') }}</span>
        </a>
    @endblock
