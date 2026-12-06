
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.core_kit.meta.title'))
    @section('meta:description', trans('docs.core_kit.meta.description'))
    @section('meta:keywords', trans('docs.core_kit.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>13</span> {{ trans('docs.core_kit.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.core_kit.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.core_kit.hero.desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>ENGINES</span> {{ trans('docs.core_kit.engines.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.core_kit.engines.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.core_kit.engines.desc') !!}@endMarker('output', 'sdoc-23o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241'])><div @class([$__VIEW_ID__ . '-sdoc-2411', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24111'])>ViewContextManager</code></div><span @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('docs.core_kit.engines.vc_manager') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2413'])>view</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-242'])><div @class([$__VIEW_ID__ . '-sdoc-2421', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24211'])>ViewContextRegistry</code></div><span @class([$__VIEW_ID__ . '-sdoc-2422'])>{{ trans('docs.core_kit.engines.vc_registry') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2423'])>view</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-243'])><div @class([$__VIEW_ID__ . '-sdoc-2431', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24311'])>ViewPathResolver</code></div><span @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('docs.core_kit.engines.vp_resolver') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2433'])>view</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-244'])><div @class([$__VIEW_ID__ . '-sdoc-2441', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24411'])>ViewEngine</code> · <code @class([$__VIEW_ID__ . '-sdoc-24412'])>ViewManager</code></div><span @class([$__VIEW_ID__ . '-sdoc-2442'])>{{ trans('docs.core_kit.engines.view_engine') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2443'])>view</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-245'])><div @class([$__VIEW_ID__ . '-sdoc-2451', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24511'])>ViewDataEngine</code></div><span @class([$__VIEW_ID__ . '-sdoc-2452'])>{{ trans('docs.core_kit.engines.view_data') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2453'])>view</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-246'])><div @class([$__VIEW_ID__ . '-sdoc-2461', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24611'])>CacheEngine</code></div><span @class([$__VIEW_ID__ . '-sdoc-2462'])>@startMarker('output', 'sdoc-2462o1'){!! trans('docs.core_kit.engines.cache_engine') !!}@endMarker('output', 'sdoc-2462o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2463'])>cache</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-247'])><div @class([$__VIEW_ID__ . '-sdoc-2471', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24711'])>ShortCode</code></div><span @class([$__VIEW_ID__ . '-sdoc-2472'])>@startMarker('output', 'sdoc-2472o1'){!! trans('docs.core_kit.engines.shortcode') !!}@endMarker('output', 'sdoc-2472o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2473'])>content</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-248'])><div @class([$__VIEW_ID__ . '-sdoc-2481', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24811'])>DCryptEngine</code></div><span @class([$__VIEW_ID__ . '-sdoc-2482'])>{{ trans('docs.core_kit.engines.dcrypt') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2483'])>security</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-249'])><div @class([$__VIEW_ID__ . '-sdoc-2491', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24911'])>JsonData</code></div><span @class([$__VIEW_ID__ . '-sdoc-2492'])>{{ trans('docs.core_kit.engines.jsondata') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2493'])>data</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-25', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-251'])>FOUNDATION</span> {{ trans('docs.core_kit.async.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-26'])>{{ trans('docs.core_kit.async.title') }}</h2>
            <div @class([$__VIEW_ID__ . '-sdoc-27', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-271'])><div @class([$__VIEW_ID__ . '-sdoc-2711', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27111'])>Queue</code></div><span @class([$__VIEW_ID__ . '-sdoc-2712'])>@startMarker('output', 'sdoc-2712o1'){!! trans('docs.core_kit.async.queue') !!}@endMarker('output', 'sdoc-2712o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2713'])>queue</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-272'])><div @class([$__VIEW_ID__ . '-sdoc-2721', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27211'])>QueueWork</code></div><span @class([$__VIEW_ID__ . '-sdoc-2722'])>{{ trans('docs.core_kit.async.queue_work') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2723'])>queue</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-273'])><div @class([$__VIEW_ID__ . '-sdoc-2731', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27311'])>Email</code></div><span @class([$__VIEW_ID__ . '-sdoc-2732'])>@startMarker('output', 'sdoc-2732o1'){!! trans('docs.core_kit.async.email') !!}@endMarker('output', 'sdoc-2732o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2733'])>mail</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-274'])><div @class([$__VIEW_ID__ . '-sdoc-2741', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27411'])>Mailer\Job</code></div><span @class([$__VIEW_ID__ . '-sdoc-2742'])>{{ trans('docs.core_kit.async.mailer_job') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2743'])>mail</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-275'])><div @class([$__VIEW_ID__ . '-sdoc-2751', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27511'])>Await</code></div><span @class([$__VIEW_ID__ . '-sdoc-2752'])>{{ trans('docs.core_kit.async.await') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2753'])>async</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-276'])><div @class([$__VIEW_ID__ . '-sdoc-2761', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27611'])>Promise</code></div><span @class([$__VIEW_ID__ . '-sdoc-2762'])>{{ trans('docs.core_kit.async.promise') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2763'])>async</b></div>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-28', 'ov-note'])>
                @startMarker('output', 'sdoc-28o1'){!! trans('docs.core_kit.async.note') !!}@endMarker('output', 'sdoc-28o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-29', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-291'])>OUTBOUND</span> {{ trans('docs.core_kit.outbound.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e10_'])>{{ trans('docs.core_kit.outbound.title') }}</h2>
            <div @class([$__VIEW_ID__ . '-sdoc-2e11_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_111'])>Http\Client</code> · <code @class([$__VIEW_ID__ . '-sdoc-2e11_112'])>Curl</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_12'])>@startMarker('output', 'sdoc-2e11_12o1'){!! trans('docs.core_kit.outbound.http_client') !!}@endMarker('output', 'sdoc-2e11_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_13'])>network</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_211'])>Http\BaseApi</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_22'])>{{ trans('docs.core_kit.outbound.base_api') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_23'])>network</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_311'])>Crawler</code> · <code @class([$__VIEW_ID__ . '-sdoc-2e11_312'])>Crawl</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_32'])>{{ trans('docs.core_kit.outbound.crawler') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_33'])>network</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_411'])>Files\File</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_42'])>@startMarker('output', 'sdoc-2e11_42o1'){!! trans('docs.core_kit.outbound.file') !!}@endMarker('output', 'sdoc-2e11_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_43'])>file</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_5'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_51', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_511'])>FileConverter</code> · <code @class([$__VIEW_ID__ . '-sdoc-2e11_512'])>FileType</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_52'])>{{ trans('docs.core_kit.outbound.converter') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_53'])>file</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_6'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_61', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_611'])>FileUploaded</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_62'])>@startMarker('output', 'sdoc-2e11_62o1'){!! trans('docs.core_kit.outbound.uploaded') !!}@endMarker('output', 'sdoc-2e11_62o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_63'])>file</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_7'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_71', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_711'])>Locale</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_72'])>@startMarker('output', 'sdoc-2e11_72o1'){!! trans('docs.core_kit.outbound.locale') !!}@endMarker('output', 'sdoc-2e11_72o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_73'])>locale</b></div>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-2e12_'])>@startMarker('output', 'sdoc-2e12_o1'){!! trans('docs.core_kit.outbound.locale_desc') !!}@endMarker('output', 'sdoc-2e12_o1')</p>

            <p @class([$__VIEW_ID__ . '-sdoc-2e13_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e13_o1'){!! trans('docs.core_kit.outbound.note') !!}@endMarker('output', 'sdoc-2e13_o1')
            </p>
        </div>
    @endblock
