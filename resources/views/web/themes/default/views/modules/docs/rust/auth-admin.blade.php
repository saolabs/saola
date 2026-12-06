
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs", [ 'docsTrack'=> 'rust' ])
    @section('meta:title', trans('docs.rust.auth_admin.meta.title'))
    @section('meta:description', trans('docs.rust.auth_admin.meta.description'))
    @section('meta:keywords', trans('docs.rust.auth_admin.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>05</span> {{ trans('docs.rust.auth_admin.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.rust.auth_admin.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.rust.auth_admin.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>SANCTUM</span> {{ trans('docs.rust.auth_admin.s1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.rust.auth_admin.s1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.rust.auth_admin.s1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>

            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
// Đăng ký SanctumGuard đọc bảng personal_access_tokens (tương thích PHP)
let guard = SanctumGuard::<User>::new(|id| async move { User::find(id).await })
    .with_tokenable_type("App\\Modules\\User\\Models\\User")
    .with_tokenable_type("User");
app.instance(guard);

// Khai báo quyền trực tiếp trên route của context
ctx.enforce_with::<User>();
ctx.module_with("posts", "posts", &[Operation::Access], |m| {
    m.get("/", index).permission(&[Operation::Read]).name("index");
    m.delete("/{id}", destroy).permission(&[Operation::Delete]).name("destroy");
});
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "RUST", 'title' => "SanctumGuard & Route Permissions", 'lang' => "rust", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')

            <p @class([$__VIEW_ID__ . '-sdoc-24', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-241'])>RBAC &amp; SETTINGS</span> {{ trans('docs.rust.auth_admin.s2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-25'])>{{ trans('docs.rust.auth_admin.s2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-26'])>@startMarker('output', 'sdoc-26o1'){!! trans('docs.rust.auth_admin.s2.desc') !!}@endMarker('output', 'sdoc-26o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-27', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-271'])><div @class([$__VIEW_ID__ . '-sdoc-2711', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27111'])>saola-permission</code></div><span @class([$__VIEW_ID__ . '-sdoc-2712'])>@startMarker('output', 'sdoc-2712o1'){!! trans('docs.rust.auth_admin.s2.items.permission') !!}@endMarker('output', 'sdoc-2712o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2713'])>SHA-256</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-272'])><div @class([$__VIEW_ID__ . '-sdoc-2721', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27211'])>saola-admin</code></div><span @class([$__VIEW_ID__ . '-sdoc-2722'])>@startMarker('output', 'sdoc-2722o1'){!! trans('docs.rust.auth_admin.s2.items.admin') !!}@endMarker('output', 'sdoc-2722o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2723'])>__site</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-273'])><div @class([$__VIEW_ID__ . '-sdoc-2731', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27311'])>ClientCatalogs</code></div><span @class([$__VIEW_ID__ . '-sdoc-2732'])>@startMarker('output', 'sdoc-2732o1'){!! trans('docs.rust.auth_admin.s2.items.i18n') !!}@endMarker('output', 'sdoc-2732o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2733'])>vi / en</b></div>
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/rust/migration')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.rust.auth_admin.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.rust.auth_admin.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.rust.auth_admin.next.button') }}</span>
        </a>
    @endblock
