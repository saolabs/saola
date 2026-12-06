
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs", [ 'docsTrack'=> 'rust' ])
    @section('meta:title', trans('docs.rust.saola_kit.meta.title'))
    @section('meta:description', trans('docs.rust.saola_kit.meta.description'))
    @section('meta:keywords', trans('docs.rust.saola_kit.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>04</span> {{ trans('docs.rust.saola_kit.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.rust.saola_kit.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.rust.saola_kit.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>FEATURES</span> {{ trans('docs.rust.saola_kit.s1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.rust.saola_kit.s1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.rust.saola_kit.s1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-24', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241'])><div @class([$__VIEW_ID__ . '-sdoc-2411', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24111'])>context</code></div><span @class([$__VIEW_ID__ . '-sdoc-2412'])>@startMarker('output', 'sdoc-2412o1'){!! trans('docs.rust.saola_kit.s1.items.context') !!}@endMarker('output', 'sdoc-2412o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2413'])>default</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-242'])><div @class([$__VIEW_ID__ . '-sdoc-2421', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24211'])>envelope</code></div><span @class([$__VIEW_ID__ . '-sdoc-2422'])>@startMarker('output', 'sdoc-2422o1'){!! trans('docs.rust.saola_kit.s1.items.envelope') !!}@endMarker('output', 'sdoc-2422o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2423'])>default</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-243'])><div @class([$__VIEW_ID__ . '-sdoc-2431', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24311'])>view</code></div><span @class([$__VIEW_ID__ . '-sdoc-2432'])>@startMarker('output', 'sdoc-2432o1'){!! trans('docs.rust.saola_kit.s1.items.view') !!}@endMarker('output', 'sdoc-2432o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2433'])>SSR MiniJinja</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-244'])><div @class([$__VIEW_ID__ . '-sdoc-2441', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24411'])>i18n</code></div><span @class([$__VIEW_ID__ . '-sdoc-2442'])>@startMarker('output', 'sdoc-2442o1'){!! trans('docs.rust.saola_kit.s1.items.i18n') !!}@endMarker('output', 'sdoc-2442o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2443'])>default</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-245'])><div @class([$__VIEW_ID__ . '-sdoc-2451', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24511'])>tokens</code></div><span @class([$__VIEW_ID__ . '-sdoc-2452'])>@startMarker('output', 'sdoc-2452o1'){!! trans('docs.rust.saola_kit.s1.items.tokens') !!}@endMarker('output', 'sdoc-2452o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2453'])>Sanctum</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-246'])><div @class([$__VIEW_ID__ . '-sdoc-2461', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24611'])>permission</code></div><span @class([$__VIEW_ID__ . '-sdoc-2462'])>@startMarker('output', 'sdoc-2462o1'){!! trans('docs.rust.saola_kit.s1.items.permission') !!}@endMarker('output', 'sdoc-2462o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2463'])>RBAC</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-247'])><div @class([$__VIEW_ID__ . '-sdoc-2471', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24711'])>smtp</code> · <code @class([$__VIEW_ID__ . '-sdoc-24712'])>masks</code> · <code @class([$__VIEW_ID__ . '-sdoc-24713'])>repository</code></div><span @class([$__VIEW_ID__ . '-sdoc-2472'])>@startMarker('output', 'sdoc-2472o1'){!! trans('docs.rust.saola_kit.s1.items.extras') !!}@endMarker('output', 'sdoc-2472o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2473'])>optional</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-25', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-251'])>SSR &amp; ENVELOPE</span> {{ trans('docs.rust.saola_kit.s2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-26'])>{{ trans('docs.rust.saola_kit.s2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-27'])>@startMarker('output', 'sdoc-27o1'){!! trans('docs.rust.saola_kit.s2.desc') !!}@endMarker('output', 'sdoc-27o1')</p>

            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
use saola_kit::envelope::{render, ClientAuthProjection};

render("web.landing", props)
    .auth(ClientAuthProjection::guest("web"))
    .title("Trang chủ")
    .locale("vi")
    .context("web")
    .shell("_system.app")
    .ssr_document("web.landing")
    .ssr_site(site_object)
    .ssr_system("__layout__", "web.layouts.")
    .ssr_system("__component__", "web.components.")
    .boot_config(boot)
    .into_response_for(&request)
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "RUST", 'title' => "PageResponse SSR + JSON Envelope", 'lang' => "rust", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')

            <div @class([$__VIEW_ID__ . '-sdoc-28', 'ov-note'])>
                @startMarker('output', 'sdoc-28o1'){!! trans('docs.rust.saola_kit.s2.note') !!}@endMarker('output', 'sdoc-28o1')
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/rust/auth-admin')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.rust.saola_kit.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.rust.saola_kit.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.rust.saola_kit.next.button') }}</span>
        </a>
    @endblock
