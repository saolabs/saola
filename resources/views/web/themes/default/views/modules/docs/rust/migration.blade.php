
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs", [ 'docsTrack'=> 'rust' ])
    @section('meta:title', trans('docs.rust.migration.meta.title'))
    @section('meta:description', trans('docs.rust.migration.meta.description'))
    @section('meta:keywords', trans('docs.rust.migration.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>06</span> {{ trans('docs.rust.migration.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.rust.migration.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.rust.migration.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>PARITY</span> {{ trans('docs.rust.migration.s1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.rust.migration.s1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.rust.migration.s1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-24', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241'])><div @class([$__VIEW_ID__ . '-sdoc-2411', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24111'])>bcrypt ($2y$)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2412'])>@startMarker('output', 'sdoc-2412o1'){!! trans('docs.rust.migration.s1.items.password') !!}@endMarker('output', 'sdoc-2412o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2413'])>auth</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-242'])><div @class([$__VIEW_ID__ . '-sdoc-2421', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24211'])>personal_access_tokens</code></div><span @class([$__VIEW_ID__ . '-sdoc-2422'])>@startMarker('output', 'sdoc-2422o1'){!! trans('docs.rust.migration.s1.items.tokens') !!}@endMarker('output', 'sdoc-2422o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2423'])>sanctum</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-243'])><div @class([$__VIEW_ID__ . '-sdoc-2431', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24311'])>scope_key SHA-256</code></div><span @class([$__VIEW_ID__ . '-sdoc-2432'])>@startMarker('output', 'sdoc-2432o1'){!! trans('docs.rust.migration.s1.items.rbac') !!}@endMarker('output', 'sdoc-2432o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2433'])>4 tables</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-244'])><div @class([$__VIEW_ID__ . '-sdoc-2441', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24411'])>UUID v7 &amp; Legacy ID</code></div><span @class([$__VIEW_ID__ . '-sdoc-2442'])>@startMarker('output', 'sdoc-2442o1'){!! trans('docs.rust.migration.s1.items.uuid') !!}@endMarker('output', 'sdoc-2442o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2443'])>PostgreSQL</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-25', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-251'])>CHECKLIST</span> {{ trans('docs.rust.migration.s2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-26'])>{{ trans('docs.rust.migration.s2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-27'])>@startMarker('output', 'sdoc-27o1'){!! trans('docs.rust.migration.s2.desc') !!}@endMarker('output', 'sdoc-27o1')</p>

            <ul @class([$__VIEW_ID__ . '-sdoc-28', 'check-list'])>
                <li @class([$__VIEW_ID__ . '-sdoc-281'])>{{ trans('docs.rust.migration.s2.c1') }}</li>
                <li @class([$__VIEW_ID__ . '-sdoc-282'])>{{ trans('docs.rust.migration.s2.c2') }}</li>
                <li @class([$__VIEW_ID__ . '-sdoc-283'])>{{ trans('docs.rust.migration.s2.c3') }}</li>
                <li @class([$__VIEW_ID__ . '-sdoc-284'])>{{ trans('docs.rust.migration.s2.c4') }}</li>
            </ul>

            <div @class([$__VIEW_ID__ . '-sdoc-29', 'ov-note'])>
                @startMarker('output', 'sdoc-29o1'){!! trans('docs.rust.migration.s2.note') !!}@endMarker('output', 'sdoc-29o1')
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/sao-file')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.rust.migration.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.rust.migration.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.rust.migration.next.button') }}</span>
        </a>
    @endblock
