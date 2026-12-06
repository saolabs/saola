@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@useState($hookCount, 1)
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.lifecycle.meta.title'))
    @section('meta:description', trans('docs.lifecycle.meta.description'))
    @section('meta:keywords', trans('docs.lifecycle.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>06</span> {{ trans('docs.lifecycle.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.lifecycle.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.lifecycle.hero.desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>LIFECYCLE</span> {{ trans('docs.lifecycle.section1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.lifecycle.section1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.lifecycle.section1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241'])><div @class([$__VIEW_ID__ . '-sdoc-2411', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24111'])>mounting · mounted</code></div><span @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('docs.lifecycle.section1.mounting') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2413'])>mount</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-242'])><div @class([$__VIEW_ID__ . '-sdoc-2421', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24211'])>starting · started</code></div><span @class([$__VIEW_ID__ . '-sdoc-2422'])>{{ trans('docs.lifecycle.section1.starting') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2423'])>start</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-243'])><div @class([$__VIEW_ID__ . '-sdoc-2431', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24311'])>pausing · paused</code></div><span @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('docs.lifecycle.section1.pausing') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2433'])>pause</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-244'])><div @class([$__VIEW_ID__ . '-sdoc-2441', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24411'])>resuming · resumed</code></div><span @class([$__VIEW_ID__ . '-sdoc-2442'])>{{ trans('docs.lifecycle.section1.resuming') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2443'])>resume</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-245'])><div @class([$__VIEW_ID__ . '-sdoc-2451', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24511'])>stopping · stopped</code></div><span @class([$__VIEW_ID__ . '-sdoc-2452'])>{{ trans('docs.lifecycle.section1.stopping') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2453'])>stop</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-246'])><div @class([$__VIEW_ID__ . '-sdoc-2461', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24611'])>unmounting · unmounted</code></div><span @class([$__VIEW_ID__ . '-sdoc-2462'])>{{ trans('docs.lifecycle.section1.unmounting') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2463'])>unmount</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-247'])><div @class([$__VIEW_ID__ . '-sdoc-2471', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24711'])>destroying · destroyed</code></div><span @class([$__VIEW_ID__ . '-sdoc-2472'])>{{ trans('docs.lifecycle.section1.destroying') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2473'])>destroy</b></div>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-25', 'ov-note'])>
                @startMarker('output', 'sdoc-25o1'){!! trans('docs.lifecycle.section1.note') !!}@endMarker('output', 'sdoc-25o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-26', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-261'])>DEMO</span> {{ trans('docs.lifecycle.demo.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-27'])>{{ trans('docs.lifecycle.demo.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-28'])>@startMarker('output', 'sdoc-28o1'){!! trans('docs.lifecycle.demo.desc') !!}@endMarker('output', 'sdoc-28o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-29', 'ov-card']) @attr(['style' => 'margin-bottom: 2rem; border-color: var(--primary, #0284c7); padding: 1.5rem;'])>
                <span @class([$__VIEW_ID__ . '-sdoc-291']) @attr(['style' => 'display: block; font-size: 0.75rem; font-weight: 700; color: var(--primary, #0284c7); margin-bottom: 0.5rem; text-transform: uppercase;'])>{{ trans('docs.lifecycle.demo.card_tag') }}</span>
                <div @class([$__VIEW_ID__ . '-sdoc-292']) @attr(['style' => 'display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: center; justify-content: space-between;'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2921'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-29211']) @attr(['style' => 'display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;'])>
                            <span @class([$__VIEW_ID__ . '-sdoc-292111']) @attr(['style' => 'display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: #10b981;'])></span>
                            <strong @class([$__VIEW_ID__ . '-sdoc-292112']) @attr(['style' => 'font-size: 1.05rem;'])>@startMarker('output', 'sdoc-292112o1'){!! trans('docs.lifecycle.demo.status') !!}@endMarker('output', 'sdoc-292112o1')</strong>
                            <span @class([$__VIEW_ID__ . '-sdoc-292113']) @attr(['style' => 'font-size: 0.8rem; color: #6b7280;'])>{{ trans('docs.lifecycle.demo.status_sub') }}</span>
                        </div>
                        <p @class([$__VIEW_ID__ . '-sdoc-29212']) @attr(['style' => 'margin: 0; font-size: 0.88rem; color: var(--text-secondary, #4b5563);'])>
                            {{ trans('docs.lifecycle.demo.interactions_prefix') }} <strong @class([$__VIEW_ID__ . '-sdoc-292121'])>@startMarker('output', 'sdoc-292121o1'){{ $hookCount }}@endMarker('output', 'sdoc-292121o1')</strong> · @startMarker('output', 'sdoc-29212o1'){!! trans('docs.lifecycle.demo.interactions_suffix') !!}@endMarker('output', 'sdoc-29212o1')
                        </p>
                    </div>
                    <div @class([$__VIEW_ID__ . '-sdoc-2922'])>
                        <button @class([$__VIEW_ID__ . '-sdoc-29221', 'button', 'button-sm', 'button-primary']) @attr(['type' => 'button'])>
                            <span @class([$__VIEW_ID__ . '-sdoc-292211'])>{{ trans('docs.lifecycle.demo.btn') }}</span>
                        </button>
                    </div>
                </div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e10_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_1'])>HYDRATION</span> {{ trans('docs.lifecycle.hydration.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e11_'])>{{ trans('docs.lifecycle.hydration.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e12_'])>@startMarker('output', 'sdoc-2e12_o1'){!! trans('docs.lifecycle.hydration.desc') !!}@endMarker('output', 'sdoc-2e12_o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e13_', 'code-window', 'code-window-dark'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e13_11'])>MARKER</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_12'])>format</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e13_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_21'])><span @class([$__VIEW_ID__ . '-sdoc-2e13_211', 'code-line'])>&lt;!--s:{type}:{id}-s--&gt;   ...content...   &lt;!--s:{type}:{id}-e--&gt;</span></code></pre>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-2e14_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e14_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e14_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e14_111'])>v</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e14_12'])>@startMarker('output', 'sdoc-2e14_12o1'){!! trans('docs.lifecycle.hydration.m_v') !!}@endMarker('output', 'sdoc-2e14_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e14_13'])>view</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e14_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e14_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e14_211'])>r</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e14_22'])>@startMarker('output', 'sdoc-2e14_22o1'){!! trans('docs.lifecycle.hydration.m_r') !!}@endMarker('output', 'sdoc-2e14_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e14_23'])>reactive</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e14_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e14_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e14_311'])>o</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e14_32'])>@startMarker('output', 'sdoc-2e14_32o1'){!! trans('docs.lifecycle.hydration.m_o') !!}@endMarker('output', 'sdoc-2e14_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e14_33'])>output</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e14_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e14_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e14_411'])>b</code> / <code @class([$__VIEW_ID__ . '-sdoc-2e14_412'])>bo</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e14_42'])>@startMarker('output', 'sdoc-2e14_42o1'){!! trans('docs.lifecycle.hydration.m_b') !!}@endMarker('output', 'sdoc-2e14_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e14_43'])>layout</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e14_5'])><div @class([$__VIEW_ID__ . '-sdoc-2e14_51', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e14_511'])>c</code> / <code @class([$__VIEW_ID__ . '-sdoc-2e14_512'])>frg</code> / <code @class([$__VIEW_ID__ . '-sdoc-2e14_513'])>y</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e14_52'])>@startMarker('output', 'sdoc-2e14_52o1'){!! trans('docs.lifecycle.hydration.m_c') !!}@endMarker('output', 'sdoc-2e14_52o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e14_53'])>structure</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e14_6'])><div @class([$__VIEW_ID__ . '-sdoc-2e14_61', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e14_611'])>fe</code> / <code @class([$__VIEW_ID__ . '-sdoc-2e14_612'])>fls</code> / <code @class([$__VIEW_ID__ . '-sdoc-2e14_613'])>ea</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e14_62'])>@startMarker('output', 'sdoc-2e14_62o1'){!! trans('docs.lifecycle.hydration.m_fe') !!}@endMarker('output', 'sdoc-2e14_62o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e14_63'])>loop</b></div>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-2e15_', 'ov-sub'])>{{ trans('docs.lifecycle.hydration.order_title') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e16_'])>@startMarker('output', 'sdoc-2e16_o1'){!! trans('docs.lifecycle.hydration.order_desc') !!}@endMarker('output', 'sdoc-2e16_o1')</p>
            <ul @class([$__VIEW_ID__ . '-sdoc-2e17_', 'check-list'])>
                <li @class([$__VIEW_ID__ . '-sdoc-2e17_1'])>@startMarker('output', 'sdoc-2e17_1o1'){!! trans('docs.lifecycle.hydration.step1') !!}@endMarker('output', 'sdoc-2e17_1o1')</li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e17_2'])>@startMarker('output', 'sdoc-2e17_2o1'){!! trans('docs.lifecycle.hydration.step2') !!}@endMarker('output', 'sdoc-2e17_2o1')</li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e17_3'])>@startMarker('output', 'sdoc-2e17_3o1'){!! trans('docs.lifecycle.hydration.step3') !!}@endMarker('output', 'sdoc-2e17_3o1')</li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e17_4'])>@startMarker('output', 'sdoc-2e17_4o1'){!! trans('docs.lifecycle.hydration.step4') !!}@endMarker('output', 'sdoc-2e17_4o1')</li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e17_5'])>@startMarker('output', 'sdoc-2e17_5o1'){!! trans('docs.lifecycle.hydration.step5') !!}@endMarker('output', 'sdoc-2e17_5o1')</li>
            </ul>
            <div @class([$__VIEW_ID__ . '-sdoc-2e18_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e18_o1'){!! trans('docs.lifecycle.hydration.note') !!}@endMarker('output', 'sdoc-2e18_o1')
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/router')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.lifecycle.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.lifecycle.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.lifecycle.next.button') }}</span>
        </a>
    @endblock
