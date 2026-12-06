
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.permission.meta.title'))
    @section('meta:description', trans('docs.permission.meta.description'))
    @section('meta:keywords', trans('docs.permission.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>05</span> {{ trans('docs.permission.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.permission.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.permission.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
                <dl @class([$__VIEW_ID__ . '-sdoc-122'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-1221'])><dt @class([$__VIEW_ID__ . '-sdoc-12211'])>Composer</dt><dd @class([$__VIEW_ID__ . '-sdoc-12212'])>saola/permission</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1222'])><dt @class([$__VIEW_ID__ . '-sdoc-12221'])>Core</dt><dd @class([$__VIEW_ID__ . '-sdoc-12222'])>saola/core ^2.2</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1223'])><dt @class([$__VIEW_ID__ . '-sdoc-12231'])>Directive</dt><dd @class([$__VIEW_ID__ . '-sdoc-12232'])>#permission / canRoute()</dd></div>
                </dl>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>{{ trans('docs.permission.s1_kicker') }}</span> {{ trans('docs.permission.s1_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.permission.s1_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.permission.s1_desc') !!}@endMarker('output', 'sdoc-23o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-24', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2411'])>PHP</span><b @class([$__VIEW_ID__ . '-sdoc-2412'])>Saola\Core\Routing\Permission</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-242'])><code @class([$__VIEW_ID__ . '-sdoc-2421', 'language-php'])>use Saola\Core\Routing\Permission;

Permission::ACCESS;
Permission::READ;
Permission::CREATE;
Permission::UPDATE;
Permission::DELETE;
Permission::RESTORE;
Permission::FORCE_DELETE;
Permission::EXTRA;</code></pre>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-25', 'ov-note'])>
                @startMarker('output', 'sdoc-25o1'){!! trans('docs.permission.s1_note') !!}@endMarker('output', 'sdoc-25o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-26', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-261'])>{{ trans('docs.permission.s2_kicker') }}</span> {{ trans('docs.permission.s2_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-27'])>{{ trans('docs.permission.s2_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-28'])>@startMarker('output', 'sdoc-28o1'){!! trans('docs.permission.s2_desc') !!}@endMarker('output', 'sdoc-28o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-29', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-291', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2911'])>PHP</span><b @class([$__VIEW_ID__ . '-sdoc-2912'])>routes / ModuleServiceProvider.php</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-292'])><code @class([$__VIEW_ID__ . '-sdoc-2921', 'language-php'])>use Saola\Core\Routing\Permission;
use Saola\Core\System;

System::admin([
    'prefix' => 'admin',
    'permission' => Permission::ACCESS,
    'middleware' => ['web', 'auth', 'saola.permission.route'],
])->module('users', ['prefix' => 'people'])
    ->permission(Permission::ACCESS)
    ->group(function ($router) {
        $router->get('/', [UserController::class, 'index'])
            ->name('index')->permission(Permission::READ);
        $router->put('/{id}', [UserController::class, 'update'])
            ->name('update')->permission(Permission::UPDATE);
        $router->post('/export', [UserController::class, 'export'])
            ->name('export')->permission(Permission::EXTRA);
    });</code></pre>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e10_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_111'])>context + module_path + operation</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_12'])>@startMarker('output', 'sdoc-2e10_12o1'){!! trans('docs.permission.rule_scope') !!}@endMarker('output', 'sdoc-2e10_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_13'])>scope</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_211'])>Permission::ACCESS</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_22'])>@startMarker('output', 'sdoc-2e10_22o1'){!! trans('docs.permission.rule_access') !!}@endMarker('output', 'sdoc-2e10_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_23'])>inherit</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_311'])>PermissionRegistry</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_32'])>@startMarker('output', 'sdoc-2e10_32o1'){!! trans('docs.permission.rule_registry') !!}@endMarker('output', 'sdoc-2e10_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_33'])>matrix</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e11_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e11_1'])>{{ trans('docs.permission.s3_kicker') }}</span> {{ trans('docs.permission.s3_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e12_'])>{{ trans('docs.permission.s3_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e13_'])>@startMarker('output', 'sdoc-2e13_o1'){!! trans('docs.permission.s3_desc') !!}@endMarker('output', 'sdoc-2e13_o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e14_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e14_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e14_11'])>CLI</span><b @class([$__VIEW_ID__ . '-sdoc-2e14_12'])>Install & Sync Permissions</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e14_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e14_21', 'language-bash'])>composer require saola/permission
php artisan vendor:publish --tag=saola-permission-config
php artisan vendor:publish --tag=saola-permission-migrations
php artisan migrate
php artisan saola:permission:sync --dry-run
php artisan saola:permission:sync --context=admin</code></pre>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e15_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e15_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e15_11'])>PHP</span><b @class([$__VIEW_ID__ . '-sdoc-2e15_12'])>User & Role API</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e15_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e15_21', 'language-php'])>use Saola\Core\Routing\Permission;
use Saola\Permission\Models\Role;

$editor = Role::firstOrCreate(['name' => 'Editor']);
$editor->grantPermissionTo('admin', [], Permission::ACCESS);
$editor->grantPermissionTo('admin', ['articles'], Permission::READ, Permission::CREATE, Permission::UPDATE);
$user->assignRole($editor);

$user->hasPermissionTo('admin', ['articles'], Permission::READ);</code></pre>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e16_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e16_1'])>{{ trans('docs.permission.s4_kicker') }}</span> {{ trans('docs.permission.s4_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e17_'])>{{ trans('docs.permission.s4_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e18_'])>@startMarker('output', 'sdoc-2e18_o1'){!! trans('docs.permission.s4_desc') !!}@endMarker('output', 'sdoc-2e18_o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e19_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e19_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e19_11'])>SAO</span><b @class([$__VIEW_ID__ . '-sdoc-2e19_12'])>UI Permission Directive & Helper</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e19_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e19_21', 'language-html'])>&lt;button #permission="'admin.roles.destroy'"&gt;Delete&lt;/button&gt;
&lt;a #if="canRoute('admin.mail.index')" href="/admin/mail"&gt;Mail&lt;/a&gt;</code></pre>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e20_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e20_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e20_11'])>PHP</span><b @class([$__VIEW_ID__ . '-sdoc-2e20_12'])>RequirePermission & Gate</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e20_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e20_21', 'language-php'])>use Saola\Permission\Http\Middleware\RequirePermission;
use Saola\Permission\Data\PermissionRequirement;

Route::get('/articles', [ArticleController::class, 'index'])->middleware([
    'auth',
    RequirePermission::using('admin', ['articles'], Permission::READ),
]);

Gate::authorize('saola.permission', new PermissionRequirement('admin', ['articles'], Permission::READ));</code></pre>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e21_', 'next-row'])>
                <a @class([$__VIEW_ID__ . '-sdoc-2e21_1', 'next-card']) @attr(['href' => site_url('docs/user-module')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e21_11'])>{{ trans('docs.permission.next_label') }}</span>
                    <strong @class([$__VIEW_ID__ . '-sdoc-2e21_12'])>{{ trans('docs.permission.next_title') }}</strong>
                </a>
            </div>
        </div>
    @endblock
