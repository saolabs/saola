@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.build.meta.title'))
    @section('meta:description', trans('docs.build.meta.description'))
    @section('meta:keywords', trans('docs.build.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>08</span> {{ trans('docs.build.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.build.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.build.hero.desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>BUILD</span> {{ trans('docs.build.section1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.build.section1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.build.section1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241'])><div @class([$__VIEW_ID__ . '-sdoc-2411', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24111'])>sao-compile web</code></div><span @class([$__VIEW_ID__ . '-sdoc-2412'])>@startMarker('output', 'sdoc-2412o1'){!! trans('docs.build.commands.sao_compile') !!}@endMarker('output', 'sdoc-2412o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2413'])>stage 1</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-242'])><div @class([$__VIEW_ID__ . '-sdoc-2421', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24211'])>sao-compile all --watch</code></div><span @class([$__VIEW_ID__ . '-sdoc-2422'])>@startMarker('output', 'sdoc-2422o1'){!! trans('docs.build.commands.sao_watch') !!}@endMarker('output', 'sdoc-2422o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2423'])>stage 1</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-243'])><div @class([$__VIEW_ID__ . '-sdoc-2431', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24311'])>npm run build:web</code></div><span @class([$__VIEW_ID__ . '-sdoc-2432'])>@startMarker('output', 'sdoc-2432o1'){!! trans('docs.build.commands.npm_build') !!}@endMarker('output', 'sdoc-2432o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2433'])>stage 2</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-244'])><div @class([$__VIEW_ID__ . '-sdoc-2441', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24411'])>npm run dev:web</code></div><span @class([$__VIEW_ID__ . '-sdoc-2442'])>@startMarker('output', 'sdoc-2442o1'){!! trans('docs.build.commands.npm_dev') !!}@endMarker('output', 'sdoc-2442o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2443'])>dev</b></div>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-25', 'ov-sub'])>{{ trans('docs.build.section1.pipeline_title') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-26'])>@startMarker('output', 'sdoc-26o1'){!! trans('docs.build.section1.pipeline_desc') !!}@endMarker('output', 'sdoc-26o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-27', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-271', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2711'])>PIPELINE</span><b @class([$__VIEW_ID__ . '-sdoc-2712'])>{{ trans('docs.build.pipeline_box_title') }}</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-272'])><code @class([$__VIEW_ID__ . '-sdoc-2721'])><span @class([$__VIEW_ID__ . '-sdoc-27211', 'code-line'])>resources/saola/web/themes/default/views/modules/home/index.sao</span><span @class([$__VIEW_ID__ . '-sdoc-27212', 'code-line', 'code-indent-1'])>├─ resources/views/web/themes/default/views/modules/home/index.blade.php      (SSR)</span><span @class([$__VIEW_ID__ . '-sdoc-27213', 'code-line', 'code-indent-1'])>└─ resources/js/saola/web/views/modules/home/index.ts    (runtime)</span><span @class([$__VIEW_ID__ . '-sdoc-27214', 'code-line', 'code-gap'])></span><span @class([$__VIEW_ID__ . '-sdoc-27215', 'code-line'])>resources/js/saola/web/registry.ts   {{ trans('docs.build.pipeline_map_comment') }}</span><span @class([$__VIEW_ID__ . '-sdoc-27216', 'code-line'])>public/static/saola/web/js/app.js    {{ trans('docs.build.pipeline_bundle_comment') }}</span></code></pre>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-28', 'ov-sub'])>{{ trans('docs.build.section1.config_title') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-29', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-291'])><div @class([$__VIEW_ID__ . '-sdoc-2911', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-29111'])>sao.config.json</code></div><span @class([$__VIEW_ID__ . '-sdoc-2912'])>{{ trans('docs.build.configs.sao_config') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2913'])>compiler</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-292'])><div @class([$__VIEW_ID__ . '-sdoc-2921', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-29211'])>config/sao.php</code></div><span @class([$__VIEW_ID__ . '-sdoc-2922'])>{{ trans('docs.build.configs.config_sao') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2923'])>php</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-293'])><div @class([$__VIEW_ID__ . '-sdoc-2931', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-29311'])>config/spa.php</code></div><span @class([$__VIEW_ID__ . '-sdoc-2932'])>{{ trans('docs.build.configs.config_spa') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2933'])>runtime</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-294'])><div @class([$__VIEW_ID__ . '-sdoc-2941', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-29411'])>vite.config.js</code></div><span @class([$__VIEW_ID__ . '-sdoc-2942'])>@startMarker('output', 'sdoc-2942o1'){!! trans('docs.build.configs.vite_config') !!}@endMarker('output', 'sdoc-2942o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2943'])>bundler</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e10_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_1'])>QUALITY</span> {{ trans('docs.build.section2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e11_'])>{{ trans('docs.build.section2.title') }}</h2>
            <div @class([$__VIEW_ID__ . '-sdoc-2e12_', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e12_1', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e12_11'])>Client</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e12_12'])>{{ trans('docs.build.section2.card1_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e12_13'])>{{ trans('docs.build.section2.card1_desc') }}</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e12_2', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e12_21'])>Contract</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e12_22'])>{{ trans('docs.build.section2.card2_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e12_23'])>@startMarker('output', 'sdoc-2e12_23o1'){!! trans('docs.build.section2.card2_desc') !!}@endMarker('output', 'sdoc-2e12_23o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e12_3', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e12_31'])>Server</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e12_32'])>{{ trans('docs.build.section2.card3_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e12_33'])>{{ trans('docs.build.section2.card3_desc') }}</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e12_4', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e12_41'])>{{ trans('docs.build.section2.card4_tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e12_42'])>{{ trans('docs.build.section2.card4_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e12_43'])>{{ trans('docs.build.section2.card4_desc') }}</p>
                </div>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-2e13_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e13_o1'){!! trans('docs.build.section2.tip') !!}@endMarker('output', 'sdoc-2e13_o1')
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/status')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('site.docs.index.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.status.hero.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('site.docs.index.next.button') }}</span>
        </a>
    @endblock
