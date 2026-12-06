
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.admin.meta.title'))
    @section('meta:description', trans('docs.admin.meta.description'))
    @section('meta:keywords', trans('docs.admin.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>04</span> {{ trans('docs.admin.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.admin.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.admin.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
                <dl @class([$__VIEW_ID__ . '-sdoc-122'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-1221'])><dt @class([$__VIEW_ID__ . '-sdoc-12211'])>Composer</dt><dd @class([$__VIEW_ID__ . '-sdoc-12212'])>{{ trans('docs.admin.hero.composer_pkg') }}</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1222'])><dt @class([$__VIEW_ID__ . '-sdoc-12221'])>Frontend</dt><dd @class([$__VIEW_ID__ . '-sdoc-12222'])>{{ trans('docs.admin.hero.frontend_style') }}</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1223'])><dt @class([$__VIEW_ID__ . '-sdoc-12231'])>Protocol</dt><dd @class([$__VIEW_ID__ . '-sdoc-12232'])>{{ trans('docs.admin.hero.protocol') }}</dd></div>
                </dl>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <div @class([$__VIEW_ID__ . '-sdoc-21', 'ov-note'])>
                @startMarker('output', 'sdoc-21o1'){!! trans('docs.admin.demo_note') !!}@endMarker('output', 'sdoc-21o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-22', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-221'])>{{ trans('docs.admin.s1_kicker') }}</span> {{ trans('docs.admin.s1_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-23'])>{{ trans('docs.admin.s1_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-24'])>@startMarker('output', 'sdoc-24o1'){!! trans('docs.admin.s1_desc') !!}@endMarker('output', 'sdoc-24o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-25', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-251', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2511'])>PHP</span><b @class([$__VIEW_ID__ . '-sdoc-2512'])>app/Modules/User/ModuleServiceProvider.php</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-252'])><code @class([$__VIEW_ID__ . '-sdoc-2521', 'language-php'])>use Saola\Core\System;

// Module registration for User
System::context('admin')->module('users', ['prefix' => '/users', 'priority' => 10])
    ->menu([
        'label' => 'Users',
        'icon'  => 'users',
        'route' => 'admin.users.index',
    ])
    ->list([
        'columns' => [
            'id'    => ['label' => 'ID', 'sortable' => true],
            'name'  => ['label' => 'Name', 'searchable' => true],
            'email' => ['label' => 'Email', 'searchable' => true],
        ],
    ])
    ->form([
        'fields' => [
            'name'  => ['type' => 'text', 'label' => 'Name', 'required' => true],
            'email' => ['type' => 'email', 'label' => 'Email', 'required' => true],
        ],
    ]);</code></pre>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-26', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-261', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2611'])>Theme 01</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2612'])>{{ trans('docs.admin.theme1_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2613'])>{{ trans('docs.admin.theme1_desc') }}</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-262', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2621'])>Theme 02</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2622'])>{{ trans('docs.admin.theme2_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2623'])>{{ trans('docs.admin.theme2_desc') }}</p>
                </div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-27'])>{{ trans('docs.admin.cli_title') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-28', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-281', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2811'])>BASH</span><b @class([$__VIEW_ID__ . '-sdoc-2812'])>Terminal</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-282'])><code @class([$__VIEW_ID__ . '-sdoc-2821', 'language-bash'])># Dry run publish check
php artisan admin:publish --dry-run

# Publish admin frontend sources into resources/saola/admin
php artisan admin:publish

# Verify admin configuration, permissions and directories
php artisan admin:doctor

# Build admin context bundle
npm run build:admin</code></pre>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-29', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-291'])>{{ trans('docs.admin.s3_kicker') }}</span> {{ trans('docs.admin.s3_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e10_'])>{{ trans('docs.admin.s3_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e11_'])>@startMarker('output', 'sdoc-2e11_o1'){!! trans('docs.admin.s3_desc') !!}@endMarker('output', 'sdoc-2e11_o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e12_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e12_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e12_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e12_111'])>POST /admin/{module}/_api</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e12_12'])>@startMarker('output', 'sdoc-2e12_12o1'){!! trans('docs.admin.api_post') !!}@endMarker('output', 'sdoc-2e12_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e12_13'])>idempotent</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e12_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e12_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e12_211'])>PUT /admin/{module}/_api/{id}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e12_22'])>@startMarker('output', 'sdoc-2e12_22o1'){!! trans('docs.admin.api_put') !!}@endMarker('output', 'sdoc-2e12_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e12_23'])>optimistic lock</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e12_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e12_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e12_311'])>POST /admin/{module}/_api/bulk</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e12_32'])>{{ trans('docs.admin.api_bulk') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e12_33'])>bulk audit</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e13_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e13_1'])>{{ trans('docs.admin.s4_kicker') }}</span> {{ trans('docs.admin.s4_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e14_'])>{{ trans('docs.admin.s4_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e15_'])>@startMarker('output', 'sdoc-2e15_o1'){!! trans('docs.admin.s4_desc') !!}@endMarker('output', 'sdoc-2e15_o1')</p>
            <ul @class([$__VIEW_ID__ . '-sdoc-2e16_'])>
                <li @class([$__VIEW_ID__ . '-sdoc-2e16_1'])>@startMarker('output', 'sdoc-2e16_1o1'){!! trans('docs.admin.sec_li1') !!}@endMarker('output', 'sdoc-2e16_1o1')</li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e16_2'])>@startMarker('output', 'sdoc-2e16_2o1'){!! trans('docs.admin.sec_li2') !!}@endMarker('output', 'sdoc-2e16_2o1')</li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e16_3'])>@startMarker('output', 'sdoc-2e16_3o1'){!! trans('docs.admin.sec_li3') !!}@endMarker('output', 'sdoc-2e16_3o1')</li>
            </ul>

            <div @class([$__VIEW_ID__ . '-sdoc-2e17_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e17_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e17_11'])>PHP</span><b @class([$__VIEW_ID__ . '-sdoc-2e17_12'])>config/saola-admin.php</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e17_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e17_21', 'language-php'])>return [
    'enabled'      => env('SAOLA_ADMIN_ENABLED', false),
    'prefix'       => 'admin',
    'guard'        => 'web',
    'default_home' => 'users',
    'theme'        => env('SAOLA_ADMIN_THEME', 'classic'), // 'classic' or 'material'
];</code></pre>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e18_', 'doc-next-steps'])>
                <h3 @class([$__VIEW_ID__ . '-sdoc-2e18_1'])>{{ trans('docs.admin.next_title') }}</h3>
                <p @class([$__VIEW_ID__ . '-sdoc-2e18_2'])>{{ trans('docs.admin.next_desc') }}</p>
                <div @class([$__VIEW_ID__ . '-sdoc-2e18_3', 'next-links'])>
                    <a @class([$__VIEW_ID__ . '-sdoc-2e18_31', 'button', 'button-outline']) @attr(['href' => site_url('docs/user-module')])>{{ trans('docs.admin.btn_user_mod') }}</a>
                    <a @class([$__VIEW_ID__ . '-sdoc-2e18_32', 'button', 'button-primary']) @attr(['href' => site_url('examples')])>{{ trans('docs.admin.btn_showcase') }}</a>
                </div>
            </div>
        </div>
    @endblock
