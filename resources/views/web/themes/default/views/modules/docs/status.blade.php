@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.status.meta.title'))
    @section('meta:description', trans('docs.status.meta.description'))
    @section('meta:keywords', trans('docs.status.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>09</span> {{ trans('docs.status.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.status.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.status.hero.desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>STATUS</span> {{ trans('docs.status.section.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.status.section.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>{{ trans('docs.status.section.desc') }}</p>

            <p @class([$__VIEW_ID__ . '-sdoc-24', 'ov-sub'])>{{ trans('docs.status.section.completed_title') }}</p>
            <ul @class([$__VIEW_ID__ . '-sdoc-25', 'check-list'])>
                <li @class([$__VIEW_ID__ . '-sdoc-251'])>{{ trans('docs.status.section.item1') }}</li>
                <li @class([$__VIEW_ID__ . '-sdoc-252'])>{{ trans('docs.status.section.item2') }}</li>
                <li @class([$__VIEW_ID__ . '-sdoc-253'])>{{ trans('docs.status.section.item3') }}</li>
                <li @class([$__VIEW_ID__ . '-sdoc-254'])>{{ trans('docs.status.section.item4') }}</li>
                <li @class([$__VIEW_ID__ . '-sdoc-255'])>{{ trans('docs.status.section.item5') }}</li>
                <li @class([$__VIEW_ID__ . '-sdoc-256'])>{{ trans('docs.status.section.item6') }}</li>
                <li @class([$__VIEW_ID__ . '-sdoc-257'])>@startMarker('output', 'sdoc-257o1'){!! trans('docs.status.section.item7') !!}@endMarker('output', 'sdoc-257o1')</li>
                <li @class([$__VIEW_ID__ . '-sdoc-258'])>@startMarker('output', 'sdoc-258o1'){!! trans('docs.status.section.item8') !!}@endMarker('output', 'sdoc-258o1')</li>
            </ul>

            <p @class([$__VIEW_ID__ . '-sdoc-26', 'ov-sub'])>{{ trans('docs.status.section.limits_title') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-27', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-271'])><div @class([$__VIEW_ID__ . '-sdoc-2711', 'dt-key'])>@startMarker('output', 'sdoc-2711o1'){!! trans('docs.status.limits.l1_key') !!}@endMarker('output', 'sdoc-2711o1')</div><span @class([$__VIEW_ID__ . '-sdoc-2712'])>@startMarker('output', 'sdoc-2712o1'){!! trans('docs.status.limits.l1_desc') !!}@endMarker('output', 'sdoc-2712o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2713'])>runtime</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-272'])><div @class([$__VIEW_ID__ . '-sdoc-2721', 'dt-key'])>@startMarker('output', 'sdoc-2721o1'){!! trans('docs.status.limits.l2_key') !!}@endMarker('output', 'sdoc-2721o1')</div><span @class([$__VIEW_ID__ . '-sdoc-2722'])>@startMarker('output', 'sdoc-2722o1'){!! trans('docs.status.limits.l2_desc') !!}@endMarker('output', 'sdoc-2722o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2723'])>runtime</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-273'])><div @class([$__VIEW_ID__ . '-sdoc-2731', 'dt-key'])>@startMarker('output', 'sdoc-2731o1'){!! trans('docs.status.limits.l3_key') !!}@endMarker('output', 'sdoc-2731o1')</div><span @class([$__VIEW_ID__ . '-sdoc-2732'])>@startMarker('output', 'sdoc-2732o1'){!! trans('docs.status.limits.l3_desc') !!}@endMarker('output', 'sdoc-2732o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2733'])>compiler</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-274'])><div @class([$__VIEW_ID__ . '-sdoc-2741', 'dt-key'])>@startMarker('output', 'sdoc-2741o1'){!! trans('docs.status.limits.l4_key') !!}@endMarker('output', 'sdoc-2741o1')</div><span @class([$__VIEW_ID__ . '-sdoc-2742'])>@startMarker('output', 'sdoc-2742o1'){!! trans('docs.status.limits.l4_desc') !!}@endMarker('output', 'sdoc-2742o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2743'])>runtime</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-275'])><div @class([$__VIEW_ID__ . '-sdoc-2751', 'dt-key'])>@startMarker('output', 'sdoc-2751o1'){!! trans('docs.status.limits.l5_key') !!}@endMarker('output', 'sdoc-2751o1')</div><span @class([$__VIEW_ID__ . '-sdoc-2752'])>@startMarker('output', 'sdoc-2752o1'){!! trans('docs.status.limits.l5_desc') !!}@endMarker('output', 'sdoc-2752o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2753'])>compiler</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-276'])><div @class([$__VIEW_ID__ . '-sdoc-2761', 'dt-key'])>@startMarker('output', 'sdoc-2761o1'){!! trans('docs.status.limits.l6_key') !!}@endMarker('output', 'sdoc-2761o1')</div><span @class([$__VIEW_ID__ . '-sdoc-2762'])>@startMarker('output', 'sdoc-2762o1'){!! trans('docs.status.limits.l6_desc') !!}@endMarker('output', 'sdoc-2762o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2763'])>compiler</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-277'])><div @class([$__VIEW_ID__ . '-sdoc-2771', 'dt-key'])>@startMarker('output', 'sdoc-2771o1'){!! trans('docs.status.limits.l7_key') !!}@endMarker('output', 'sdoc-2771o1')</div><span @class([$__VIEW_ID__ . '-sdoc-2772'])>@startMarker('output', 'sdoc-2772o1'){!! trans('docs.status.limits.l7_desc') !!}@endMarker('output', 'sdoc-2772o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2773'])>compiler</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-278'])><div @class([$__VIEW_ID__ . '-sdoc-2781', 'dt-key'])>@startMarker('output', 'sdoc-2781o1'){!! trans('docs.status.limits.l8_key') !!}@endMarker('output', 'sdoc-2781o1')</div><span @class([$__VIEW_ID__ . '-sdoc-2782'])>@startMarker('output', 'sdoc-2782o1'){!! trans('docs.status.limits.l8_desc') !!}@endMarker('output', 'sdoc-2782o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2783'])>compiler</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-279'])><div @class([$__VIEW_ID__ . '-sdoc-2791', 'dt-key'])>@startMarker('output', 'sdoc-2791o1'){!! trans('docs.status.limits.l9_key') !!}@endMarker('output', 'sdoc-2791o1')</div><span @class([$__VIEW_ID__ . '-sdoc-2792'])>@startMarker('output', 'sdoc-2792o1'){!! trans('docs.status.limits.l9_desc') !!}@endMarker('output', 'sdoc-2792o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2793'])>compiler</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-27e10_'])><div @class([$__VIEW_ID__ . '-sdoc-27e10_1', 'dt-key'])>@startMarker('output', 'sdoc-27e10_1o1'){!! trans('docs.status.limits.l10_key') !!}@endMarker('output', 'sdoc-27e10_1o1')</div><span @class([$__VIEW_ID__ . '-sdoc-27e10_2'])>@startMarker('output', 'sdoc-27e10_2o1'){!! trans('docs.status.limits.l10_desc') !!}@endMarker('output', 'sdoc-27e10_2o1')</span><b @class([$__VIEW_ID__ . '-sdoc-27e10_3'])>compiler</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-27e11_'])><div @class([$__VIEW_ID__ . '-sdoc-27e11_1', 'dt-key'])>@startMarker('output', 'sdoc-27e11_1o1'){!! trans('docs.status.limits.l11_key') !!}@endMarker('output', 'sdoc-27e11_1o1')</div><span @class([$__VIEW_ID__ . '-sdoc-27e11_2'])>@startMarker('output', 'sdoc-27e11_2o1'){!! trans('docs.status.limits.l11_desc') !!}@endMarker('output', 'sdoc-27e11_2o1')</span><b @class([$__VIEW_ID__ . '-sdoc-27e11_3'])>compiler</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-27e12_'])><div @class([$__VIEW_ID__ . '-sdoc-27e12_1', 'dt-key'])>@startMarker('output', 'sdoc-27e12_1o1'){!! trans('docs.status.limits.l12_key') !!}@endMarker('output', 'sdoc-27e12_1o1')</div><span @class([$__VIEW_ID__ . '-sdoc-27e12_2'])>@startMarker('output', 'sdoc-27e12_2o1'){!! trans('docs.status.limits.l12_desc') !!}@endMarker('output', 'sdoc-27e12_2o1')</span><b @class([$__VIEW_ID__ . '-sdoc-27e12_3'])>compiler</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-27e13_'])><div @class([$__VIEW_ID__ . '-sdoc-27e13_1', 'dt-key'])>@startMarker('output', 'sdoc-27e13_1o1'){!! trans('docs.status.limits.l13_key') !!}@endMarker('output', 'sdoc-27e13_1o1')</div><span @class([$__VIEW_ID__ . '-sdoc-27e13_2'])>@startMarker('output', 'sdoc-27e13_2o1'){!! trans('docs.status.limits.l13_desc') !!}@endMarker('output', 'sdoc-27e13_2o1')</span><b @class([$__VIEW_ID__ . '-sdoc-27e13_3'])>runtime</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-27e14_'])><div @class([$__VIEW_ID__ . '-sdoc-27e14_1', 'dt-key'])>@startMarker('output', 'sdoc-27e14_1o1'){!! trans('docs.status.limits.l14_key') !!}@endMarker('output', 'sdoc-27e14_1o1')</div><span @class([$__VIEW_ID__ . '-sdoc-27e14_2'])>@startMarker('output', 'sdoc-27e14_2o1'){!! trans('docs.status.limits.l14_desc') !!}@endMarker('output', 'sdoc-27e14_2o1')</span><b @class([$__VIEW_ID__ . '-sdoc-27e14_3'])>contract</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-27e15_'])><div @class([$__VIEW_ID__ . '-sdoc-27e15_1', 'dt-key'])>@startMarker('output', 'sdoc-27e15_1o1'){!! trans('docs.status.limits.l15_key') !!}@endMarker('output', 'sdoc-27e15_1o1')</div><span @class([$__VIEW_ID__ . '-sdoc-27e15_2'])>@startMarker('output', 'sdoc-27e15_2o1'){!! trans('docs.status.limits.l15_desc') !!}@endMarker('output', 'sdoc-27e15_2o1')</span><b @class([$__VIEW_ID__ . '-sdoc-27e15_3'])>routing</b></div>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-28', 'ov-note', 'ov-note--warn'])>
                {{ trans('docs.status.section.note') }}
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('components')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.status.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.status.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.status.next.button') }}</span>
        </a>
    @endblock
