
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.client_services.meta.title'))
    @section('meta:description', trans('docs.client_services.meta.description'))
    @section('meta:keywords', trans('docs.client_services.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>08</span> {{ trans('docs.client_services.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.client_services.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.client_services.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>{{ trans('docs.client_services.table.kicker_badge') }}</span> {{ trans('docs.client_services.table.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.client_services.table.title') }}</h2>
            <div @class([$__VIEW_ID__ . '-sdoc-23', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-231'])><div @class([$__VIEW_ID__ . '-sdoc-2311', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23111'])>App.Event</code></div><span @class([$__VIEW_ID__ . '-sdoc-2312'])>@startMarker('output', 'sdoc-2312o1'){!! trans('docs.client_services.table.event_desc') !!}@endMarker('output', 'sdoc-2312o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2313'])>{{ trans('docs.client_services.table.cat_comm') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-232'])><div @class([$__VIEW_ID__ . '-sdoc-2321', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23211'])>App.Store</code></div><span @class([$__VIEW_ID__ . '-sdoc-2322'])>@startMarker('output', 'sdoc-2322o1'){!! trans('docs.client_services.table.store_desc') !!}@endMarker('output', 'sdoc-2322o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2323'])>{{ trans('docs.client_services.table.cat_state') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-233'])><div @class([$__VIEW_ID__ . '-sdoc-2331', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23311'])>App.Storage</code></div><span @class([$__VIEW_ID__ . '-sdoc-2332'])>@startMarker('output', 'sdoc-2332o1'){!! trans('docs.client_services.table.storage_desc') !!}@endMarker('output', 'sdoc-2332o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2333'])>{{ trans('docs.client_services.table.cat_storage') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-234'])><div @class([$__VIEW_ID__ . '-sdoc-2341', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23411'])>App.Http</code></div><span @class([$__VIEW_ID__ . '-sdoc-2342'])>@startMarker('output', 'sdoc-2342o1'){!! trans('docs.client_services.table.http_desc') !!}@endMarker('output', 'sdoc-2342o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2343'])>{{ trans('docs.client_services.table.cat_net') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-235'])><div @class([$__VIEW_ID__ . '-sdoc-2351', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23511'])>App.API</code></div><span @class([$__VIEW_ID__ . '-sdoc-2352'])>@startMarker('output', 'sdoc-2352o1'){!! trans('docs.client_services.table.api_desc') !!}@endMarker('output', 'sdoc-2352o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2353'])>{{ trans('docs.client_services.table.cat_net') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-236'])><div @class([$__VIEW_ID__ . '-sdoc-2361', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23611'])>App.Router</code></div><span @class([$__VIEW_ID__ . '-sdoc-2362'])>@startMarker('output', 'sdoc-2362o1'){!! trans('docs.client_services.table.router_desc') !!}@endMarker('output', 'sdoc-2362o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2363'])>{{ trans('docs.client_services.table.cat_nav') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-237'])><div @class([$__VIEW_ID__ . '-sdoc-2371', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23711'])>App.View</code></div><span @class([$__VIEW_ID__ . '-sdoc-2372'])>@startMarker('output', 'sdoc-2372o1'){!! trans('docs.client_services.table.view_desc') !!}@endMarker('output', 'sdoc-2372o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2373'])>{{ trans('docs.client_services.table.cat_view') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-238'])><div @class([$__VIEW_ID__ . '-sdoc-2381', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23811'])>App.Registry</code></div><span @class([$__VIEW_ID__ . '-sdoc-2382'])>@startMarker('output', 'sdoc-2382o1'){!! trans('docs.client_services.table.registry_desc') !!}@endMarker('output', 'sdoc-2382o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2383'])>{{ trans('docs.client_services.table.cat_view') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-239'])><div @class([$__VIEW_ID__ . '-sdoc-2391', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23911'])>App.Head</code></div><span @class([$__VIEW_ID__ . '-sdoc-2392'])>@startMarker('output', 'sdoc-2392o1'){!! trans('docs.client_services.table.head_desc') !!}@endMarker('output', 'sdoc-2392o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2393'])>{{ trans('docs.client_services.table.cat_doc') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-23e10_'])><div @class([$__VIEW_ID__ . '-sdoc-23e10_1', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23e10_11'])>App.Marker</code></div><span @class([$__VIEW_ID__ . '-sdoc-23e10_2'])>@startMarker('output', 'sdoc-23e10_2o1'){!! trans('docs.client_services.table.marker_desc') !!}@endMarker('output', 'sdoc-23e10_2o1')</span><b @class([$__VIEW_ID__ . '-sdoc-23e10_3'])>{{ trans('docs.client_services.table.cat_hydrate') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-23e11_'])><div @class([$__VIEW_ID__ . '-sdoc-23e11_1', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23e11_11'])>App.Helper</code></div><span @class([$__VIEW_ID__ . '-sdoc-23e11_2'])>@startMarker('output', 'sdoc-23e11_2o1'){!! trans('docs.client_services.table.helper_desc') !!}@endMarker('output', 'sdoc-23e11_2o1')</span><b @class([$__VIEW_ID__ . '-sdoc-23e11_3'])>{{ trans('docs.client_services.table.cat_util') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-23e12_'])><div @class([$__VIEW_ID__ . '-sdoc-23e12_1', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23e12_11'])>App.Logger</code></div><span @class([$__VIEW_ID__ . '-sdoc-23e12_2'])>@startMarker('output', 'sdoc-23e12_2o1'){!! trans('docs.client_services.table.logger_desc') !!}@endMarker('output', 'sdoc-23e12_2o1')</span><b @class([$__VIEW_ID__ . '-sdoc-23e12_3'])>{{ trans('docs.client_services.table.cat_util') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-23e13_'])><div @class([$__VIEW_ID__ . '-sdoc-23e13_1', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-23e13_11'])>App.Devtools</code></div><span @class([$__VIEW_ID__ . '-sdoc-23e13_2'])>@startMarker('output', 'sdoc-23e13_2o1'){!! trans('docs.client_services.table.devtools_desc') !!}@endMarker('output', 'sdoc-23e13_2o1')</span><b @class([$__VIEW_ID__ . '-sdoc-23e13_3'])>{{ trans('docs.client_services.table.cat_util') }}</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-24', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-241'])>{{ trans('docs.client_services.section2.kicker_badge') }}</span> {{ trans('docs.client_services.section2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-25'])>@startMarker('output', 'sdoc-25o1'){!! trans('docs.client_services.section2.title') !!}@endMarker('output', 'sdoc-25o1')</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-26'])>@startMarker('output', 'sdoc-26o1'){!! trans('docs.client_services.section2.desc') !!}@endMarker('output', 'sdoc-26o1')</p>
            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
let off = [];

function mounted() {
    off = [
        App.Event.on('roster:editing', (uid, on) => { /* … */ }),
        App.Event.on('roster:refresh', () => load()),
    ];
}

function destroyed() {
    off.forEach(dispose => dispose());
    off = [];
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "TS", 'title' => "modules/roster/index.sao — &lt;script setup&gt;", 'lang' => "js", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')
            <div @class([$__VIEW_ID__ . '-sdoc-27', 'ov-note'])>
                @startMarker('output', 'sdoc-27o1'){!! trans('docs.client_services.section2.note') !!}@endMarker('output', 'sdoc-27o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-28', 'ov-sub'])>{{ trans('docs.client_services.comparison.title') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-29', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-291'])><div @class([$__VIEW_ID__ . '-sdoc-2911', 'dt-key'])>{{ trans('docs.client_services.comparison.item1_key') }}</div><span @class([$__VIEW_ID__ . '-sdoc-2912'])>@startMarker('output', 'sdoc-2912o1'){!! trans('docs.client_services.comparison.item1_val') !!}@endMarker('output', 'sdoc-2912o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2913'])>state</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-292'])><div @class([$__VIEW_ID__ . '-sdoc-2921', 'dt-key'])>{{ trans('docs.client_services.comparison.item2_key') }}</div><span @class([$__VIEW_ID__ . '-sdoc-2922'])>@startMarker('output', 'sdoc-2922o1'){!! trans('docs.client_services.comparison.item2_val') !!}@endMarker('output', 'sdoc-2922o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2923'])>store</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-293'])><div @class([$__VIEW_ID__ . '-sdoc-2931', 'dt-key'])>{{ trans('docs.client_services.comparison.item3_key') }}</div><span @class([$__VIEW_ID__ . '-sdoc-2932'])>@startMarker('output', 'sdoc-2932o1'){!! trans('docs.client_services.comparison.item3_val') !!}@endMarker('output', 'sdoc-2932o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2933'])>storage</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-294'])><div @class([$__VIEW_ID__ . '-sdoc-2941', 'dt-key'])>{{ trans('docs.client_services.comparison.item4_key') }}</div><span @class([$__VIEW_ID__ . '-sdoc-2942'])>@startMarker('output', 'sdoc-2942o1'){!! trans('docs.client_services.comparison.item4_val') !!}@endMarker('output', 'sdoc-2942o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2943'])>event</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e10_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_1'])>{{ trans('docs.client_services.internal.kicker_badge') }}</span> {{ trans('docs.client_services.internal.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e11_'])>{{ trans('docs.client_services.internal.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e12_'])>{{ trans('docs.client_services.internal.desc') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e13_', 'tag-cloud'])>
                <span @class([$__VIEW_ID__ . '-sdoc-2e13_1', 'tag'])>@startMarker('output', 'sdoc-2e13_1o1'){!! trans('docs.client_services.internal.asset') !!}@endMarker('output', 'sdoc-2e13_1o1')</span>
                <span @class([$__VIEW_ID__ . '-sdoc-2e13_2', 'tag'])>@startMarker('output', 'sdoc-2e13_2o1'){!! trans('docs.client_services.internal.block') !!}@endMarker('output', 'sdoc-2e13_2o1')</span>
                <span @class([$__VIEW_ID__ . '-sdoc-2e13_3', 'tag'])>@startMarker('output', 'sdoc-2e13_3o1'){!! trans('docs.client_services.internal.section') !!}@endMarker('output', 'sdoc-2e13_3o1')</span>
                <span @class([$__VIEW_ID__ . '-sdoc-2e13_4', 'tag'])>@startMarker('output', 'sdoc-2e13_4o1'){!! trans('docs.client_services.internal.dom') !!}@endMarker('output', 'sdoc-2e13_4o1')</span>
                <span @class([$__VIEW_ID__ . '-sdoc-2e13_5', 'tag'])>@startMarker('output', 'sdoc-2e13_5o1'){!! trans('docs.client_services.internal.foreach') !!}@endMarker('output', 'sdoc-2e13_5o1')</span>
                <span @class([$__VIEW_ID__ . '-sdoc-2e13_6', 'tag'])>@startMarker('output', 'sdoc-2e13_6o1'){!! trans('docs.client_services.internal.element') !!}@endMarker('output', 'sdoc-2e13_6o1')</span>
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/build')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.client_services.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.client_services.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.client_services.next.button') }}</span>
        </a>
    @endblock
