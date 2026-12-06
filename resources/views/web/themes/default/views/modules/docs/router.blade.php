@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@extends($__layout__ . "docs")
    @section('meta:title', trans('site.docs_router.meta.title'))
    @section('meta:description', trans('site.docs_router.meta.description'))
    @section('meta:keywords', trans('site.docs_router.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>07</span> {{ trans('site.docs_router.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('site.docs_router.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('site.docs_router.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>ROUTER</span> {{ trans('site.docs_router.section1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('site.docs_router.section1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('site.docs_router.section1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2411'])>Cache</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('site.docs_router.section1.card1_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2413'])>@startMarker('output', 'sdoc-2413o1'){!! trans('site.docs_router.section1.card1_desc') !!}@endMarker('output', 'sdoc-2413o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-242', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2421'])>Layout</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2422'])>{{ trans('site.docs_router.section1.card2_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2423'])>@startMarker('output', 'sdoc-2423o1'){!! trans('site.docs_router.section1.card2_desc') !!}@endMarker('output', 'sdoc-2423o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-243', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2431'])>Guard</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('site.docs_router.section1.card3_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2433'])>@startMarker('output', 'sdoc-2433o1'){!! trans('site.docs_router.section1.card3_desc') !!}@endMarker('output', 'sdoc-2433o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-244', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2441'])>Escape hatch</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2442'])>{{ trans('site.docs_router.section1.card4_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2443'])>@startMarker('output', 'sdoc-2443o1'){!! trans('site.docs_router.section1.card4_desc') !!}@endMarker('output', 'sdoc-2443o1')</p>
                </div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-25', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-251'])>NAVIGATION API</span> {{ trans('site.docs_router.section2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-26'])>@startMarker('output', 'sdoc-26o1'){!! trans('site.docs_router.section2.title') !!}@endMarker('output', 'sdoc-26o1')</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-27'])>@startMarker('output', 'sdoc-27o1'){!! trans('site.docs_router.section2.desc') !!}@endMarker('output', 'sdoc-27o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-28', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-281'])><div @class([$__VIEW_ID__ . '-sdoc-2811', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28111'])>App.Router.push(url)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2812'])>@startMarker('output', 'sdoc-2812o1'){!! trans('site.docs_router.section2.push') !!}@endMarker('output', 'sdoc-2812o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2813'])>navigate</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-282'])><div @class([$__VIEW_ID__ . '-sdoc-2821', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28211'])>App.Router.replace(url)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2822'])>@startMarker('output', 'sdoc-2822o1'){!! trans('site.docs_router.section2.replace') !!}@endMarker('output', 'sdoc-2822o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2823'])>navigate</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-283'])><div @class([$__VIEW_ID__ . '-sdoc-2831', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28311'])>App.Router.href(name, params?, opts?)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2832'])>@startMarker('output', 'sdoc-2832o1'){!! trans('site.docs_router.section2.href') !!}@endMarker('output', 'sdoc-2832o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2833'])>link</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-284'])><div @class([$__VIEW_ID__ . '-sdoc-2841', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28411'])>App.Router.go(name, params?, opts?)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2842'])>@startMarker('output', 'sdoc-2842o1'){!! trans('site.docs_router.section2.go') !!}@endMarker('output', 'sdoc-2842o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2843'])>navigate</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-285'])><div @class([$__VIEW_ID__ . '-sdoc-2851', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28511'])>App.Router.back()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2852'])>@startMarker('output', 'sdoc-2852o1'){!! trans('site.docs_router.section2.back') !!}@endMarker('output', 'sdoc-2852o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2853'])>history</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-286'])><div @class([$__VIEW_ID__ . '-sdoc-2861', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28611'])>App.Router.beforeEach(fn)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2862'])>@startMarker('output', 'sdoc-2862o1'){!! trans('site.docs_router.section2.before_each') !!}@endMarker('output', 'sdoc-2862o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2863'])>guard</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-287'])><div @class([$__VIEW_ID__ . '-sdoc-2871', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28711'])>App.Router.afterEach(fn)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2872'])>@startMarker('output', 'sdoc-2872o1'){!! trans('site.docs_router.section2.after_each') !!}@endMarker('output', 'sdoc-2872o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2873'])>hook</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-288'])><div @class([$__VIEW_ID__ . '-sdoc-2881', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28811'])>App.Router.current()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2882'])>@startMarker('output', 'sdoc-2882o1'){!! trans('site.docs_router.section2.current') !!}@endMarker('output', 'sdoc-2882o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2883'])>state</b></div>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-29', 'ov-note']) @attr(['style' => 'margin-top: 32px;'])>
                <strong @class([$__VIEW_ID__ . '-sdoc-291'])>@startMarker('output', 'sdoc-291o1'){!! trans('site.docs_router.note') !!}@endMarker('output', 'sdoc-291o1')</strong>
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/client-services')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('site.docs_router.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('site.docs_router.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('site.docs_router.next.button') }}</span>
        </a>
    @endblock
