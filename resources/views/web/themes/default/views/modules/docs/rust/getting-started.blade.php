
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs", [ 'docsTrack'=> 'rust' ])
    @section('meta:title', trans('docs.rust.getting_started.meta.title'))
    @section('meta:description', trans('docs.rust.getting_started.meta.description'))
    @section('meta:keywords', trans('docs.rust.getting_started.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>02</span> {{ trans('docs.rust.getting_started.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.rust.getting_started.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.rust.getting_started.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>STEP 01</span> {{ trans('docs.rust.getting_started.s1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.rust.getting_started.s1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.rust.getting_started.s1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>

            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
[package]
name = "my-saola-app"
version = "0.1.0"
edition = "2024"

[dependencies]
laravel-rust = { version = "=0.2.0", default-features = false, features = ["minijinja", "database-postgres", "redis"] }
saola-kit = { version = "0.2.0", default-features = false, features = ["context", "envelope", "i18n", "masks", "module", "repository", "smtp", "tokens", "view", "database-postgres"] }
saola-permission = { version = "0.2.0", features = ["database-postgres"] }
saola-admin = { version = "0.1.3", features = ["database-postgres"] }
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "TOML", 'title' => "Cargo.toml", 'lang' => "toml", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')

            <p @class([$__VIEW_ID__ . '-sdoc-24', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-241'])>STEP 02</span> {{ trans('docs.rust.getting_started.s2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-25'])>{{ trans('docs.rust.getting_started.s2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-26'])>@startMarker('output', 'sdoc-26o1'){!! trans('docs.rust.getting_started.s2.desc') !!}@endMarker('output', 'sdoc-26o1')</p>

            @startMarker('component', 'sdoc-2c2')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@verbatim
use laravel::Application;
use saola_kit::SaolaServiceProvider;
use saola_kit::context::{ContextSpec, ContextTarget};
use saola_permission::{PermissionServiceProvider, SubjectKeyType};

pub fn configure() -> laravel::foundation::ApplicationBuilder {
    let provider = modules::register(
        SaolaServiceProvider::new()
            .with_context(ContextSpec::new("web").with_prefix("/").with_target(ContextTarget::WebHydrate))
            .with_context(ContextSpec::new("admin").with_prefix("/admin").with_target(ContextTarget::WebHydrate))
            .with_context(ContextSpec::new("api").with_prefix("/api").with_target(ContextTarget::Api))
            .with_language_store(modules::admin::language::store())
            .with_minijinja_helpers(),
    );

    Application::configure()
        .with_migrations(migrations())
        .with_providers(move |providers| {
            providers.add(provider);
            providers.add(
                PermissionServiceProvider::new()
                    .with_subject_key_type(SubjectKeyType::Uuid)
                    .with_registry(modules::admin::permission_registry()),
            );
        })
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@include($__component__ . 'code-window', ['label' => "RUST", 'title' => "src/app.rs", 'lang' => "rust", '__ONE_CHILDREN_CONTENT__' => $__code_window__1_content])
@endMarker('component', 'sdoc-2c2')

            <p @class([$__VIEW_ID__ . '-sdoc-27', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-271'])>STEP 03</span> {{ trans('docs.rust.getting_started.s3.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-28'])>{{ trans('docs.rust.getting_started.s3.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-29'])>@startMarker('output', 'sdoc-29o1'){!! trans('docs.rust.getting_started.s3.desc') !!}@endMarker('output', 'sdoc-29o1')</p>

            @startMarker('component', 'sdoc-2c3')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@verbatim
# Cài đặt hoặc build rust-saoc từ saola-compiler
cargo install saola-compiler

# Biên dịch một view .sao sang TypeScript (client) và MiniJinja (SSR)
rust-saoc view-file resources/saola/web/themes/default/views/modules/home/index.sao \
  --view-path=web.modules.home.index > resources/js/saola/web/views/modules/home/index.ts

rust-saoc view-ssr resources/saola/web/themes/default/views/modules/home/index.sao \
  > resources/views/web/modules/home/index.html

# Trong dự án: biên dịch toàn bộ và kiểm tra đồng bộ CI
npm run build:sao
scripts/build-sao.sh --check
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@include($__component__ . 'code-window', ['label' => "BASH", 'title' => "scripts/build-sao.sh", 'lang' => "bash", '__ONE_CHILDREN_CONTENT__' => $__code_window__2_content])
@endMarker('component', 'sdoc-2c3')

            <p @class([$__VIEW_ID__ . '-sdoc-2e10_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_1'])>STEP 04</span> {{ trans('docs.rust.getting_started.s4.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e11_'])>{{ trans('docs.rust.getting_started.s4.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e12_'])>@startMarker('output', 'sdoc-2e12_o1'){!! trans('docs.rust.getting_started.s4.desc') !!}@endMarker('output', 'sdoc-2e12_o1')</p>

            @startMarker('component', 'sdoc-2c4')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_3'))
@verbatim
cp .env.example .env
cargo run -- key:generate
cargo run -- migrate
cargo run -- lang:sync

# Chạy đồng thời Rust server, queue worker và Vite watcher
npm run dev

# Chạy kiểm thử toàn bộ (HTTP, SSR pages, ranh giới kiến trúc)
cargo test
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__3_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_3'))
@include($__component__ . 'code-window', ['label' => "BASH", 'title' => "Terminal", 'lang' => "bash", '__ONE_CHILDREN_CONTENT__' => $__code_window__3_content])
@endMarker('component', 'sdoc-2c4')
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/rust/architecture')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.rust.getting_started.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.rust.getting_started.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.rust.getting_started.next.button') }}</span>
        </a>
    @endblock
