@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@extends($__layout__ . "docs")
    @section('meta:title', trans('site.docs.index.meta.title'))
    @section('meta:description', trans('site.docs.index.meta.description'))
    @section('meta:keywords', trans('site.docs.index.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>01</span> {{ trans('site.docs.index.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('site.docs.index.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('site.docs.index.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
                <dl @class([$__VIEW_ID__ . '-sdoc-122'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-1221'])><dt @class([$__VIEW_ID__ . '-sdoc-12211'])>Backend</dt><dd @class([$__VIEW_ID__ . '-sdoc-12212'])>Laravel 13 (PHP)</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1222'])><dt @class([$__VIEW_ID__ . '-sdoc-12221'])>Runtime</dt><dd @class([$__VIEW_ID__ . '-sdoc-12222'])>&#64;saolabs/client</dd></div>
                </dl>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>PACKAGES</span> {{ trans('site.docs.index.packages.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('site.docs.index.packages.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('site.docs.index.packages.desc') !!}@endMarker('output', 'sdoc-23o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2411'])>{{ trans('site.docs.index.package_cards.core.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('site.docs.index.package_cards.core.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2413'])>@startMarker('output', 'sdoc-2413o1'){!! trans('site.docs.index.package_cards.core.desc') !!}@endMarker('output', 'sdoc-2413o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-242', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2421'])>{{ trans('site.docs.index.package_cards.compiler.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2422'])>{{ trans('site.docs.index.package_cards.compiler.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2423'])>@startMarker('output', 'sdoc-2423o1'){!! trans('site.docs.index.package_cards.compiler.desc') !!}@endMarker('output', 'sdoc-2423o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-243', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2431'])>{{ trans('site.docs.index.package_cards.builder.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('site.docs.index.package_cards.builder.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2433'])>@startMarker('output', 'sdoc-2433o1'){!! trans('site.docs.index.package_cards.builder.desc') !!}@endMarker('output', 'sdoc-2433o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-244', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2441'])>{{ trans('site.docs.index.package_cards.client.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2442'])>{{ trans('site.docs.index.package_cards.client.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2443'])>@startMarker('output', 'sdoc-2443o1'){!! trans('site.docs.index.package_cards.client.desc') !!}@endMarker('output', 'sdoc-2443o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-245', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2451'])>{{ trans('site.docs.index.package_cards.admin.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2452'])>{{ trans('site.docs.index.package_cards.admin.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2453'])>@startMarker('output', 'sdoc-2453o1'){!! trans('site.docs.index.package_cards.admin.desc') !!}@endMarker('output', 'sdoc-2453o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-246', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2461'])>{{ trans('site.docs.index.package_cards.permission.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2462'])>{{ trans('site.docs.index.package_cards.permission.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2463'])>@startMarker('output', 'sdoc-2463o1'){!! trans('site.docs.index.package_cards.permission.desc') !!}@endMarker('output', 'sdoc-2463o1')</p>
                </div>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-25', 'ov-note'])>
                <strong @class([$__VIEW_ID__ . '-sdoc-251'])>{{ trans('site.docs.index.packages.note') }}</strong>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-26', 'ov-note'])>
                @startMarker('output', 'sdoc-26o1'){!! trans('site.docs.index.rust_callout', ['url' => site_url('docs/rust')]) !!}@endMarker('output', 'sdoc-26o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-27', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-271'])>REQUEST</span> {{ trans('site.docs.index.request.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-28'])>{{ trans('site.docs.index.request.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-29'])>@startMarker('output', 'sdoc-29o1'){!! trans('site.docs.index.request.desc') !!}@endMarker('output', 'sdoc-29o1')</p>
            <ol @class([$__VIEW_ID__ . '-sdoc-2e10_', 'flow-timeline'])>
                <li @class([$__VIEW_ID__ . '-sdoc-2e10_1'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e10_11'])>01</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e10_12'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e10_121'])>{{ trans('site.docs.index.steps.s1.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e10_122'])>@startMarker('output', 'sdoc-2e10_122o1'){!! trans('site.docs.index.steps.s1.desc') !!}@endMarker('output', 'sdoc-2e10_122o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e10_13'])>GET /roster</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e10_2'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e10_21'])>02</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e10_22'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e10_221'])>{{ trans('site.docs.index.steps.s2.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e10_222'])>@startMarker('output', 'sdoc-2e10_222o1'){!! trans('site.docs.index.steps.s2.desc') !!}@endMarker('output', 'sdoc-2e10_222o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e10_23'])>context: web</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e10_3'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e10_31'])>03</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e10_32'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e10_321'])>{{ trans('site.docs.index.steps.s3.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e10_322'])>@startMarker('output', 'sdoc-2e10_322o1'){!! trans('site.docs.index.steps.s3.desc') !!}@endMarker('output', 'sdoc-2e10_322o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e10_33'])>SSR / READY</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e10_4'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e10_41'])>04</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e10_42'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e10_421'])>{{ trans('site.docs.index.steps.s4.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e10_422'])>@startMarker('output', 'sdoc-2e10_422o1'){!! trans('site.docs.index.steps.s4.desc') !!}@endMarker('output', 'sdoc-2e10_422o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e10_43'])>HYDRATE / CLAIM</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e10_5'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e10_51'])>05</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e10_52'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-2e10_521'])>{{ trans('site.docs.index.steps.s5.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e10_522'])>@startMarker('output', 'sdoc-2e10_522o1'){!! trans('site.docs.index.steps.s5.desc') !!}@endMarker('output', 'sdoc-2e10_522o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2e10_53'])>SPA / ACTIVE</code>
                </li>
            </ol>

            <p @class([$__VIEW_ID__ . '-sdoc-2e11_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e11_1'])>{{ trans('site.docs.index.toc_section.badge') }}</span> {{ trans('site.docs.index.toc_section.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e12_'])>{{ trans('site.docs.index.toc_section.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e13_'])>{{ trans('site.docs.index.toc_section.desc') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e14_', 'ov-grid'])>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_1', 'ov-card']) @attr(['href' => site_url('docs/getting-started')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_11'])>{{ trans('site.docs.index.toc_cards.getting_started.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_12'])>{{ trans('site.docs.index.toc_cards.getting_started.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_13'])>{{ trans('site.docs.index.toc_cards.getting_started.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_2', 'ov-card']) @attr(['href' => site_url('docs/architecture')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_21'])>{{ trans('site.docs.index.toc_cards.architecture.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_22'])>{{ trans('site.docs.index.toc_cards.architecture.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_23'])>{{ trans('site.docs.index.toc_cards.architecture.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_3', 'ov-card']) @attr(['href' => site_url('docs/contexts')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_31'])>{{ trans('site.docs.index.toc_cards.contexts.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_32'])>{{ trans('site.docs.index.toc_cards.contexts.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_33'])>{{ trans('site.docs.index.toc_cards.contexts.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_4', 'ov-card']) @attr(['href' => site_url('docs/compiler')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_41'])>{{ trans('site.docs.index.toc_cards.compiler.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_42'])>{{ trans('site.docs.index.toc_cards.compiler.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_43'])>{{ trans('site.docs.index.toc_cards.compiler.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_5', 'ov-card']) @attr(['href' => site_url('docs/sao-file')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_51'])>{{ trans('site.docs.index.toc_cards.sao_file.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_52'])>{{ trans('site.docs.index.toc_cards.sao_file.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_53'])>{{ trans('site.docs.index.toc_cards.sao_file.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_6', 'ov-card']) @attr(['href' => site_url('docs/directives')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_61'])>{{ trans('site.docs.index.toc_cards.directives.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_62'])>{{ trans('site.docs.index.toc_cards.directives.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_63'])>{{ trans('site.docs.index.toc_cards.directives.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_7', 'ov-card']) @attr(['href' => site_url('docs/tag-directives')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_71'])>{{ trans('site.docs.index.toc_cards.tag_directives.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_72'])>{{ trans('site.docs.index.toc_cards.tag_directives.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_73'])>{{ trans('site.docs.index.toc_cards.tag_directives.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_8', 'ov-card']) @attr(['href' => site_url('docs/reactivity')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_81'])>{{ trans('site.docs.index.toc_cards.reactivity.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_82'])>{{ trans('site.docs.index.toc_cards.reactivity.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_83'])>{{ trans('site.docs.index.toc_cards.reactivity.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_9', 'ov-card']) @attr(['href' => site_url('docs/runtime')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_91'])>{{ trans('site.docs.index.toc_cards.runtime.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_92'])>{{ trans('site.docs.index.toc_cards.runtime.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_93'])>{{ trans('site.docs.index.toc_cards.runtime.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_e10_', 'ov-card']) @attr(['href' => site_url('docs/lifecycle')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_e10_1'])>{{ trans('site.docs.index.toc_cards.lifecycle.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_e10_2'])>{{ trans('site.docs.index.toc_cards.lifecycle.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_e10_3'])>{{ trans('site.docs.index.toc_cards.lifecycle.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_e11_', 'ov-card']) @attr(['href' => site_url('docs/router')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_e11_1'])>{{ trans('site.docs.index.toc_cards.router.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_e11_2'])>{{ trans('site.docs.index.toc_cards.router.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_e11_3'])>{{ trans('site.docs.index.toc_cards.router.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_e12_', 'ov-card']) @attr(['href' => site_url('docs/client-services')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_e12_1'])>{{ trans('site.docs.index.toc_cards.client_services.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_e12_2'])>{{ trans('site.docs.index.toc_cards.client_services.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_e12_3'])>{{ trans('site.docs.index.toc_cards.client_services.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_e13_', 'ov-card']) @attr(['href' => site_url('docs/admin')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_e13_1'])>{{ trans('site.docs.index.toc_cards.admin.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_e13_2'])>{{ trans('site.docs.index.toc_cards.admin.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_e13_3'])>{{ trans('site.docs.index.toc_cards.admin.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_e14_', 'ov-card']) @attr(['href' => site_url('docs/permission')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_e14_1'])>{{ trans('site.docs.index.toc_cards.permission.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_e14_2'])>{{ trans('site.docs.index.toc_cards.permission.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_e14_3'])>{{ trans('site.docs.index.toc_cards.permission.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_e15_', 'ov-card']) @attr(['href' => site_url('docs/user-module')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_e15_1'])>{{ trans('site.docs.index.toc_cards.user_module.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_e15_2'])>{{ trans('site.docs.index.toc_cards.user_module.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_e15_3'])>{{ trans('site.docs.index.toc_cards.user_module.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_e16_', 'ov-card']) @attr(['href' => site_url('docs/language')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_e16_1'])>{{ trans('site.docs.index.toc_cards.language.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_e16_2'])>{{ trans('site.docs.index.toc_cards.language.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_e16_3'])>{{ trans('site.docs.index.toc_cards.language.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_e17_', 'ov-card']) @attr(['href' => site_url('docs/build')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_e17_1'])>{{ trans('site.docs.index.toc_cards.build.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_e17_2'])>{{ trans('site.docs.index.toc_cards.build.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_e17_3'])>{{ trans('site.docs.index.toc_cards.build.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e14_e18_', 'ov-card']) @attr(['href' => site_url('docs/status')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e14_e18_1'])>{{ trans('site.docs.index.toc_cards.status.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e14_e18_2'])>{{ trans('site.docs.index.toc_cards.status.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e14_e18_3'])>{{ trans('site.docs.index.toc_cards.status.desc') }}</p>
                </a>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e15_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e15_1'])>LIVE</span> {{ trans('site.docs.index.live.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e16_'])>{{ trans('site.docs.index.live.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e17_'])>{{ trans('site.docs.index.live.desc') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e18_', 'ov-grid'])>
                <a @class([$__VIEW_ID__ . '-sdoc-2e18_1', 'ov-card']) @attr(['href' => site_url('examples')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e18_11'])>{{ trans('site.docs.index.live_cards.examples.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e18_12'])>{{ trans('site.docs.index.live_cards.examples.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e18_13'])>{{ trans('site.docs.index.live_cards.examples.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e18_2', 'ov-card']) @attr(['href' => site_url('language-demo')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e18_21'])>{{ trans('site.docs.index.live_cards.language_demo.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e18_22'])>{{ trans('site.docs.index.live_cards.language_demo.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e18_23'])>{{ trans('site.docs.index.live_cards.language_demo.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e18_3', 'ov-card']) @attr(['href' => site_url('users/profile')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e18_31'])>{{ trans('site.docs.index.live_cards.profile.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e18_32'])>{{ trans('site.docs.index.live_cards.profile.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e18_33'])>{{ trans('site.docs.index.live_cards.profile.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e18_4', 'ov-card']) @attr(['href' => site_url('todo-list')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e18_41'])>{{ trans('site.docs.index.live_cards.todo.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e18_42'])>{{ trans('site.docs.index.live_cards.todo.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e18_43'])>{{ trans('site.docs.index.live_cards.todo.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e18_5', 'ov-card']) @attr(['href' => site_url('roster')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e18_51'])>{{ trans('site.docs.index.live_cards.roster.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e18_52'])>{{ trans('site.docs.index.live_cards.roster.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e18_53'])>{{ trans('site.docs.index.live_cards.roster.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e18_6', 'ov-card']) @attr(['href' => site_url('ping')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e18_61'])>{{ trans('site.docs.index.live_cards.ping.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e18_62'])>{{ trans('site.docs.index.live_cards.ping.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e18_63'])>{{ trans('site.docs.index.live_cards.ping.desc') }}</p>
                </a>
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/getting-started')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('site.docs.index.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('site.docs.index.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('site.docs.index.next.button') }}</span>
        </a>
    @endblock
