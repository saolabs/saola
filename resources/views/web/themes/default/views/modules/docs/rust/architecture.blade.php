
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs", [ 'docsTrack'=> 'rust' ])
    @section('meta:title', trans('docs.rust.architecture.meta.title'))
    @section('meta:description', trans('docs.rust.architecture.meta.description'))
    @section('meta:keywords', trans('docs.rust.architecture.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>03</span> {{ trans('docs.rust.architecture.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.rust.architecture.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.rust.architecture.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>DIRECTORY</span> {{ trans('docs.rust.architecture.s1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.rust.architecture.s1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.rust.architecture.s1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>

            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
├── src/
│   ├── main.rs                  # Entry binary (mimalloc + app::configure().run())
│   ├── app.rs                   # ContextSpec (web/admin/api), Providers, Auth, Routing
│   ├── http/saola.rs            # Page struct, build_boot_config, render_hybrid_page
│   └── modules/<module>/        # Mỗi miền nghiệp vụ là một SaolaModule
│       ├── mod.rs               # Đăng ký routes(ctx) và bảng PAGES cho router client
│       ├── web_handlers.rs      # Tầng trình bày Web (HTML SSR + JSON Envelope)
│       ├── handlers.rs          # Tầng trình bày API (/api/*)
│       ├── service.rs           # Tầng nghiệp vụ & truy vấn DB (độc lập context)
│       └── models.rs            # Model ánh xạ bảng (UUID v7, UTC)
├── resources/
│   ├── saola/                   # AUTHORED: giống 100% cấu trúc PHP
│   │   ├── _app/                # Hệ thống dùng chung (@ / @sao/_app)
│   │   ├── web/                 # Context web (@web)
│   │   └── admin/               # Context admin (@admin)
│   ├── js/saola/                # GENERATED: TypeScript từ rust-saoc view-file
│   └── views/
│       ├── _system/app.html     # Khung HTML gốc cho SSR + Hydration
│       └── {web,admin}/         # GENERATED: MiniJinja HTML từ rust-saoc view-ssr
└── tests/
    ├── architecture.rs          # Cổng kiểm tra: cấm tầng trình bày gọi DB trực tiếp
    └── ssr_pages.rs             # Kiểm tra mọi Page trong PAGES đều render SSR 200
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "DIRECTORY", 'title' => "saola-rust-app/", 'lang' => "none", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')

            <p @class([$__VIEW_ID__ . '-sdoc-24', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-241'])>LAYERS</span> {{ trans('docs.rust.architecture.s2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-25'])>{{ trans('docs.rust.architecture.s2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-26'])>@startMarker('output', 'sdoc-26o1'){!! trans('docs.rust.architecture.s2.desc') !!}@endMarker('output', 'sdoc-26o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-27', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-271'])><div @class([$__VIEW_ID__ . '-sdoc-2711', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27111'])>Presentation</code></div><span @class([$__VIEW_ID__ . '-sdoc-2712'])>@startMarker('output', 'sdoc-2712o1'){!! trans('docs.rust.architecture.s2.items.presentation') !!}@endMarker('output', 'sdoc-2712o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2713'])>web / api / admin</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-272'])><div @class([$__VIEW_ID__ . '-sdoc-2721', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27211'])>Service</code></div><span @class([$__VIEW_ID__ . '-sdoc-2722'])>@startMarker('output', 'sdoc-2722o1'){!! trans('docs.rust.architecture.s2.items.service') !!}@endMarker('output', 'sdoc-2722o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2723'])>domain logic</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-273'])><div @class([$__VIEW_ID__ . '-sdoc-2731', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27311'])>Model / DTO</code></div><span @class([$__VIEW_ID__ . '-sdoc-2732'])>@startMarker('output', 'sdoc-2732o1'){!! trans('docs.rust.architecture.s2.items.model') !!}@endMarker('output', 'sdoc-2732o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2733'])>UUID v7 · UTC</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-274'])><div @class([$__VIEW_ID__ . '-sdoc-2741', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27411'])>architecture.rs</code></div><span @class([$__VIEW_ID__ . '-sdoc-2742'])>@startMarker('output', 'sdoc-2742o1'){!! trans('docs.rust.architecture.s2.items.gate') !!}@endMarker('output', 'sdoc-2742o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2743'])>cargo test</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-28', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-281'])>PAGES &amp; ROUTES</span> {{ trans('docs.rust.architecture.s3.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-29'])>{{ trans('docs.rust.architecture.s3.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e10_'])>@startMarker('output', 'sdoc-2e10_o1'){!! trans('docs.rust.architecture.s3.desc') !!}@endMarker('output', 'sdoc-2e10_o1')</p>

            @startMarker('component', 'sdoc-2c2')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@verbatim
pub const PAGES: &[Page] = &[
    Page::new("web.friends.index", "web.modules.friends.index").auth(),
];

impl SaolaModule for FriendsModule {
    fn routes(&self, ctx: &mut ContextRoutes<'_>) {
        if ctx.is("web") {
            ctx.module("friends", |m| {
                m.middleware(Authenticate::new()).group(|auth| {
                    auth.get("/ban-be", web_handlers::index).name("index");
                });
            });
        }
        if ctx.is("api") {
            ctx.module("friends", |m| {
                m.middleware(Authenticate::via::<SanctumGuard<User>>()).group(|api| {
                    api.get("/", handlers::index).name("index");
                });
            });
        }
    }
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@include($__component__ . 'code-window', ['label' => "RUST", 'title' => "src/modules/friends/mod.rs", 'lang' => "rust", '__ONE_CHILDREN_CONTENT__' => $__code_window__1_content])
@endMarker('component', 'sdoc-2c2')
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/rust/saola-kit')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.rust.architecture.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.rust.architecture.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.rust.architecture.next.button') }}</span>
        </a>
    @endblock
