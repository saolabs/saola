
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs", [ 'docsTrack'=> 'rust' ])
    @section('meta:title', trans('docs.rust.index.meta.title'))
    @section('meta:description', trans('docs.rust.index.meta.description'))
    @section('meta:keywords', trans('docs.rust.index.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>01</span> {{ trans('docs.rust.index.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.rust.index.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.rust.index.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
                <dl @class([$__VIEW_ID__ . '-sdoc-122'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-1221'])><dt @class([$__VIEW_ID__ . '-sdoc-12211'])>Backend</dt><dd @class([$__VIEW_ID__ . '-sdoc-12212'])>Laravel for Rust (0.2.x)</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1222'])><dt @class([$__VIEW_ID__ . '-sdoc-12221'])>SSR Engine</dt><dd @class([$__VIEW_ID__ . '-sdoc-12222'])>MiniJinja</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1223'])><dt @class([$__VIEW_ID__ . '-sdoc-12231'])>Compiler</dt><dd @class([$__VIEW_ID__ . '-sdoc-12232'])>saola-compiler (rust-saoc)</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1224'])><dt @class([$__VIEW_ID__ . '-sdoc-12241'])>Client</dt><dd @class([$__VIEW_ID__ . '-sdoc-12242'])>&#64;saolabs/client</dd></div>
                </dl>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>CRATES</span> {{ trans('docs.rust.index.crates.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.rust.index.crates.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.rust.index.crates.desc') !!}@endMarker('output', 'sdoc-23o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-24', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2411'])>Cargo · saola/core</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2412'])>saola-kit</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2413'])>@startMarker('output', 'sdoc-2413o1'){!! trans('docs.rust.index.crates.cards.kit') !!}@endMarker('output', 'sdoc-2413o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-242', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2421'])>Cargo + CLI · saola/compiler</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2422'])>saola-compiler</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2423'])>@startMarker('output', 'sdoc-2423o1'){!! trans('docs.rust.index.crates.cards.compiler') !!}@endMarker('output', 'sdoc-2423o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-243', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2431'])>Cargo · saola/permission</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2432'])>saola-permission</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2433'])>@startMarker('output', 'sdoc-2433o1'){!! trans('docs.rust.index.crates.cards.permission') !!}@endMarker('output', 'sdoc-2433o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-244', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2441'])>Cargo · saola/admin</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2442'])>saola-admin</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2443'])>@startMarker('output', 'sdoc-2443o1'){!! trans('docs.rust.index.crates.cards.admin') !!}@endMarker('output', 'sdoc-2443o1')</p>
                </div>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-25', 'ov-note'])>
                @startMarker('output', 'sdoc-25o1'){!! trans('docs.rust.index.crates.note', ['php_url' => site_url('docs')]) !!}@endMarker('output', 'sdoc-25o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-26', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-261'])>FLOW</span> {{ trans('docs.rust.index.flow.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-27'])>{{ trans('docs.rust.index.flow.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-28'])>@startMarker('output', 'sdoc-28o1'){!! trans('docs.rust.index.flow.desc') !!}@endMarker('output', 'sdoc-28o1')</p>

            <ol @class([$__VIEW_ID__ . '-sdoc-29', 'flow-timeline'])>
                <li @class([$__VIEW_ID__ . '-sdoc-291'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2911'])>01</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2912'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-29121'])>{{ trans('docs.rust.index.flow.s1.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-29122'])>@startMarker('output', 'sdoc-29122o1'){!! trans('docs.rust.index.flow.s1.desc') !!}@endMarker('output', 'sdoc-29122o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2913'])>rust-saoc</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-292'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2921'])>02</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2922'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-29221'])>{{ trans('docs.rust.index.flow.s2.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-29222'])>@startMarker('output', 'sdoc-29222o1'){!! trans('docs.rust.index.flow.s2.desc') !!}@endMarker('output', 'sdoc-29222o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2923'])>ContextSpec</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-293'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2931'])>03</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2932'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-29321'])>{{ trans('docs.rust.index.flow.s3.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-29322'])>@startMarker('output', 'sdoc-29322o1'){!! trans('docs.rust.index.flow.s3.desc') !!}@endMarker('output', 'sdoc-29322o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2933'])>MiniJinja SSR</code>
                </li>
                <li @class([$__VIEW_ID__ . '-sdoc-294'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2941'])>04</span>
                    <div @class([$__VIEW_ID__ . '-sdoc-2942'])>
                        <strong @class([$__VIEW_ID__ . '-sdoc-29421'])>{{ trans('docs.rust.index.flow.s4.title') }}</strong>
                        <p @class([$__VIEW_ID__ . '-sdoc-29422'])>@startMarker('output', 'sdoc-29422o1'){!! trans('docs.rust.index.flow.s4.desc') !!}@endMarker('output', 'sdoc-29422o1')</p>
                    </div>
                    <code @class([$__VIEW_ID__ . '-sdoc-2943'])>HYDRATE / SPA</code>
                </li>
            </ol>

            <p @class([$__VIEW_ID__ . '-sdoc-2e10_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_1'])>TOC</span> {{ trans('docs.rust.index.toc.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e11_'])>{{ trans('docs.rust.index.toc.title') }}</h2>
            <div @class([$__VIEW_ID__ . '-sdoc-2e12_', 'ov-grid'])>
                <a @class([$__VIEW_ID__ . '-sdoc-2e12_1', 'ov-card']) @attr(['href' => site_url('docs/rust/getting-started')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e12_11'])>01</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e12_12'])>{{ trans('docs.rust.index.toc.cards.getting_started.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e12_13'])>{{ trans('docs.rust.index.toc.cards.getting_started.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e12_2', 'ov-card']) @attr(['href' => site_url('docs/rust/architecture')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e12_21'])>02</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e12_22'])>{{ trans('docs.rust.index.toc.cards.architecture.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e12_23'])>{{ trans('docs.rust.index.toc.cards.architecture.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e12_3', 'ov-card']) @attr(['href' => site_url('docs/rust/saola-kit')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e12_31'])>03</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e12_32'])>{{ trans('docs.rust.index.toc.cards.saola_kit.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e12_33'])>{{ trans('docs.rust.index.toc.cards.saola_kit.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e12_4', 'ov-card']) @attr(['href' => site_url('docs/rust/auth-admin')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e12_41'])>04</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e12_42'])>{{ trans('docs.rust.index.toc.cards.auth_admin.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e12_43'])>{{ trans('docs.rust.index.toc.cards.auth_admin.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e12_5', 'ov-card']) @attr(['href' => site_url('docs/rust/migration')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e12_51'])>05</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e12_52'])>{{ trans('docs.rust.index.toc.cards.migration.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e12_53'])>{{ trans('docs.rust.index.toc.cards.migration.desc') }}</p>
                </a>
                <a @class([$__VIEW_ID__ . '-sdoc-2e12_6', 'ov-card']) @attr(['href' => site_url('docs/sao-file')])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e12_61'])>Shared</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e12_62'])>{{ trans('docs.rust.index.toc.cards.sao_file.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e12_63'])>{{ trans('docs.rust.index.toc.cards.sao_file.desc') }}</p>
                </a>
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/rust/getting-started')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.rust.index.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.rust.index.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.rust.index.next.button') }}</span>
        </a>
    @endblock
