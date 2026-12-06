@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@useState($activePhase, 'hydrate')
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.runtime.meta.title'))
    @section('meta:description', trans('docs.runtime.meta.description'))
    @section('meta:keywords', trans('docs.runtime.meta.keywords'))
    @block('doc')
        <section @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero', 'page-hero-runtime'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])><p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>03 / RUNTIME</span> {{ trans('docs.runtime.hero.kicker') }}</p><h1 @class([$__VIEW_ID__ . '-sdoc-112'])>@startMarker('output', 'sdoc-112o1'){!! trans('docs.runtime.hero.title') !!}@endMarker('output', 'sdoc-112o1')</h1></div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])><p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.runtime.hero.desc') }}</p><dl @class([$__VIEW_ID__ . '-sdoc-122'])><div @class([$__VIEW_ID__ . '-sdoc-1221'])><dt @class([$__VIEW_ID__ . '-sdoc-12211'])>FIRST MODE</dt><dd @class([$__VIEW_ID__ . '-sdoc-12212'])>hydrate</dd></div><div @class([$__VIEW_ID__ . '-sdoc-1222'])><dt @class([$__VIEW_ID__ . '-sdoc-12221'])>NEXT MODE</dt><dd @class([$__VIEW_ID__ . '-sdoc-12222'])>client mount</dd></div></dl></div>
        </section>

        <section @class([$__VIEW_ID__ . '-sdoc-2', 'phase-lab'])>
            <div @class([$__VIEW_ID__ . '-sdoc-21', 'phase-tabs']) @attr(['role' => 'group', 'aria-label' => 'Runtime Phases'])>
                <button @class([$__VIEW_ID__ . '-sdoc-211', 'active'=> $activePhase === 'ssr'])><span @class([$__VIEW_ID__ . '-sdoc-2111'])>01</span> SSR</button>
                <button @class([$__VIEW_ID__ . '-sdoc-212', 'active'=> $activePhase === 'hydrate'])><span @class([$__VIEW_ID__ . '-sdoc-2121'])>02</span> Hydrate</button>
                <button @class([$__VIEW_ID__ . '-sdoc-213', 'active'=> $activePhase === 'reactive'])><span @class([$__VIEW_ID__ . '-sdoc-2131'])>03</span> Rerender</button>
                <button @class([$__VIEW_ID__ . '-sdoc-214', 'active'=> $activePhase === 'cache'])><span @class([$__VIEW_ID__ . '-sdoc-2141'])>04</span> Cache</button>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-22', 'phase-display'])>
                @startMarker('reactive', 'sdoc-22r1', ['stateKey' => ['activePhase'], 'type' => 'if'])
                @if($activePhase === 'ssr')
<div @class([$__VIEW_ID__ . '-sdoc-22r1k11'])><span @class([$__VIEW_ID__ . '-sdoc-22r1k111'])>SERVER / COMPLETE</span><h2 @class([$__VIEW_ID__ . '-sdoc-22r1k112'])>{{ trans('docs.runtime.phases.ssr_title') }}</h2><p @class([$__VIEW_ID__ . '-sdoc-22r1k113'])>{{ trans('docs.runtime.phases.ssr_desc') }}</p><code @class([$__VIEW_ID__ . '-sdoc-22r1k114'])>created → DOM ready</code></div>
                @elseif($activePhase === 'reactive')
<div @class([$__VIEW_ID__ . '-sdoc-22r1k21'])><span @class([$__VIEW_ID__ . '-sdoc-22r1k211'])>CLIENT / UPDATE</span><h2 @class([$__VIEW_ID__ . '-sdoc-22r1k212'])>{{ trans('docs.runtime.phases.reactive_title') }}</h2><p @class([$__VIEW_ID__ . '-sdoc-22r1k213'])>{{ trans('docs.runtime.phases.reactive_desc') }}</p><code @class([$__VIEW_ID__ . '-sdoc-22r1k214'])>state change → schedule → patch</code></div>
                @elseif($activePhase === 'cache')
<div @class([$__VIEW_ID__ . '-sdoc-22r1k31'])><span @class([$__VIEW_ID__ . '-sdoc-22r1k311'])>NAVIGATION / RESTORE</span><h2 @class([$__VIEW_ID__ . '-sdoc-22r1k312'])>{{ trans('docs.runtime.phases.cache_title') }}</h2><p @class([$__VIEW_ID__ . '-sdoc-22r1k313'])>{{ trans('docs.runtime.phases.cache_desc') }}</p><code @class([$__VIEW_ID__ . '-sdoc-22r1k314'])>active ⇄ paused → destroyed</code></div>
                @else
<div @class([$__VIEW_ID__ . '-sdoc-22r1k41'])><span @class([$__VIEW_ID__ . '-sdoc-22r1k411'])>CLIENT / CLAIM</span><h2 @class([$__VIEW_ID__ . '-sdoc-22r1k412'])>{{ trans('docs.runtime.phases.claim_title') }}</h2><p @class([$__VIEW_ID__ . '-sdoc-22r1k413'])>{{ trans('docs.runtime.phases.claim_desc') }}</p><code @class([$__VIEW_ID__ . '-sdoc-22r1k414'])>claim → reconcile → start</code></div>
@endif
@endMarker('reactive', 'sdoc-22r1')
                <div @class([$__VIEW_ID__ . '-sdoc-221', 'marker-visual'])><span @class([$__VIEW_ID__ . '-sdoc-2211'])>&lt;!-- view:start --&gt;</span><div @class([$__VIEW_ID__ . '-sdoc-2212'])><i @class([$__VIEW_ID__ . '-sdoc-22121'])></i><i @class([$__VIEW_ID__ . '-sdoc-22122'])></i><i @class([$__VIEW_ID__ . '-sdoc-22123'])></i><strong @class([$__VIEW_ID__ . '-sdoc-22124'])>EXISTING DOM</strong></div><span @class([$__VIEW_ID__ . '-sdoc-2213'])>&lt;!-- view:end --&gt;</span></div>
            </div>
        </section>

        <section @class([$__VIEW_ID__ . '-sdoc-3', 'lifecycle-section'])>
            <div @class([$__VIEW_ID__ . '-sdoc-31', 'section-head', 'compact'])><p @class([$__VIEW_ID__ . '-sdoc-311', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-3111'])>LIFECYCLE</span> {{ trans('docs.runtime.lifecycle.kicker') }}</p><h2 @class([$__VIEW_ID__ . '-sdoc-312'])>@startMarker('output', 'sdoc-312o1'){!! trans('docs.runtime.lifecycle.title') !!}@endMarker('output', 'sdoc-312o1')</h2></div>
            <div @class([$__VIEW_ID__ . '-sdoc-32', 'lifecycle-rail'])><article @class([$__VIEW_ID__ . '-sdoc-321'])><span @class([$__VIEW_ID__ . '-sdoc-3211'])>01</span><strong @class([$__VIEW_ID__ . '-sdoc-3212'])>created</strong><p @class([$__VIEW_ID__ . '-sdoc-3213'])>{{ trans('docs.runtime.lifecycle.created') }}</p></article><i @class([$__VIEW_ID__ . '-sdoc-322'])>→</i><article @class([$__VIEW_ID__ . '-sdoc-323', 'active'])><span @class([$__VIEW_ID__ . '-sdoc-3231'])>02</span><strong @class([$__VIEW_ID__ . '-sdoc-3232'])>active</strong><p @class([$__VIEW_ID__ . '-sdoc-3233'])>{{ trans('docs.runtime.lifecycle.active') }}</p></article><i @class([$__VIEW_ID__ . '-sdoc-324'])>⇄</i><article @class([$__VIEW_ID__ . '-sdoc-325'])><span @class([$__VIEW_ID__ . '-sdoc-3251'])>03</span><strong @class([$__VIEW_ID__ . '-sdoc-3252'])>paused</strong><p @class([$__VIEW_ID__ . '-sdoc-3253'])>{{ trans('docs.runtime.lifecycle.paused') }}</p></article><i @class([$__VIEW_ID__ . '-sdoc-326'])>→</i><article @class([$__VIEW_ID__ . '-sdoc-327'])><span @class([$__VIEW_ID__ . '-sdoc-3271'])>04</span><strong @class([$__VIEW_ID__ . '-sdoc-3272'])>destroyed</strong><p @class([$__VIEW_ID__ . '-sdoc-3273'])>{{ trans('docs.runtime.lifecycle.destroyed') }}</p></article></div>
        </section>

        <section @class([$__VIEW_ID__ . '-sdoc-4', 'runtime-contracts'])>
            <div @class([$__VIEW_ID__ . '-sdoc-41'])><span @class([$__VIEW_ID__ . '-sdoc-411'])>01 / INSERTION</span><h3 @class([$__VIEW_ID__ . '-sdoc-412'])>{{ trans('docs.runtime.contracts.c1_title') }}</h3><p @class([$__VIEW_ID__ . '-sdoc-413'])>{{ trans('docs.runtime.contracts.c1_desc') }}</p></div>
            <div @class([$__VIEW_ID__ . '-sdoc-42'])><span @class([$__VIEW_ID__ . '-sdoc-421'])>02 / OWNERSHIP</span><h3 @class([$__VIEW_ID__ . '-sdoc-422'])>{{ trans('docs.runtime.contracts.c2_title') }}</h3><p @class([$__VIEW_ID__ . '-sdoc-423'])>{{ trans('docs.runtime.contracts.c2_desc') }}</p></div>
            <div @class([$__VIEW_ID__ . '-sdoc-43'])><span @class([$__VIEW_ID__ . '-sdoc-431'])>03 / RECONCILIATION</span><h3 @class([$__VIEW_ID__ . '-sdoc-432'])>{{ trans('docs.runtime.contracts.c3_title') }}</h3><p @class([$__VIEW_ID__ . '-sdoc-433'])>{{ trans('docs.runtime.contracts.c3_desc') }}</p></div>
            <div @class([$__VIEW_ID__ . '-sdoc-44'])><span @class([$__VIEW_ID__ . '-sdoc-441'])>04 / CONTEXT</span><h3 @class([$__VIEW_ID__ . '-sdoc-442'])>{{ trans('docs.runtime.contracts.c4_title') }}</h3><p @class([$__VIEW_ID__ . '-sdoc-443'])>{{ trans('docs.runtime.contracts.c4_desc') }}</p></div>
        </section>
        <a @class([$__VIEW_ID__ . '-sdoc-5', 'doc-next']) @attr(['href' => site_url('docs/lifecycle')])>
            <div @class([$__VIEW_ID__ . '-sdoc-51'])><span @class([$__VIEW_ID__ . '-sdoc-511'])>{{ trans('docs.runtime.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-512'])>{{ trans('docs.runtime.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-52', 'button', 'button-primary'])>{{ trans('docs.runtime.next.button') }}</span>
        </a>
    @endblock
