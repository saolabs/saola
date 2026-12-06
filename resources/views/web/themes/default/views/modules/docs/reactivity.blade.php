
@useState($demoCount, 5)
@useState($demoName, 'Saola')
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.reactivity.meta.title'))
    @section('meta:description', trans('docs.reactivity.meta.description'))
    @section('meta:keywords', trans('docs.reactivity.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>05</span> {{ trans('docs.reactivity.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.reactivity.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.reactivity.hero.desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>REACTIVITY</span> {{ trans('docs.reactivity.hero.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.reactivity.s1_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.reactivity.s1_desc') !!}@endMarker('output', 'sdoc-23o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2411'])>Setter</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('docs.reactivity.c1_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2413'])>@startMarker('output', 'sdoc-2413o1'){!! trans('docs.reactivity.c1_desc') !!}@endMarker('output', 'sdoc-2413o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-242', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2421'])>Batching</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2422'])>{{ trans('docs.reactivity.c2_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2423'])>@startMarker('output', 'sdoc-2423o1'){!! trans('docs.reactivity.c2_desc') !!}@endMarker('output', 'sdoc-2423o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-243', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2431'])>Same-ref</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('docs.reactivity.c3_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2433'])>@startMarker('output', 'sdoc-2433o1'){!! trans('docs.reactivity.c3_desc') !!}@endMarker('output', 'sdoc-2433o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-244', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2441'])>Computed</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2442'])>{{ trans('docs.reactivity.c4_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2443'])>@startMarker('output', 'sdoc-2443o1'){!! trans('docs.reactivity.c4_desc') !!}@endMarker('output', 'sdoc-2443o1')</p>
                </div>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-25', 'ov-note'])>
                @startMarker('output', 'sdoc-25o1'){!! trans('docs.reactivity.note_deep') !!}@endMarker('output', 'sdoc-25o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-26', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-261'])>{{ trans('docs.reactivity.demo_kicker') }}</span> {{ trans('docs.reactivity.demo_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-27'])>{{ trans('docs.reactivity.demo_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-28'])>{{ trans('docs.reactivity.demo_desc') }}</p>

            <div @class([$__VIEW_ID__ . '-sdoc-29', 'ov-card']) @attr(['style' => 'margin-bottom: 2rem; border-color: var(--primary, #0284c7); padding: 1.5rem;'])>
                <div @class([$__VIEW_ID__ . '-sdoc-291']) @attr(['style' => 'display: flex; flex-wrap: wrap; gap: 2rem; align-items: flex-start;'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2911']) @attr(['style' => 'flex: 1; min-width: 260px;'])>
                        <span @class([$__VIEW_ID__ . '-sdoc-29111']) @attr(['style' => 'display: block; font-size: 0.75rem; font-weight: 700; color: var(--primary, #0284c7); margin-bottom: 0.5rem; text-transform: uppercase;'])>Live Component Sandbox</span>
                        <div @class([$__VIEW_ID__ . '-sdoc-29112']) @attr(['style' => 'margin-bottom: 1.25rem;'])>
                            <label @class([$__VIEW_ID__ . '-sdoc-291121']) @attr(['style' => 'display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;'])>{{ trans('docs.reactivity.demo_counter_label') }}:</label>
                            <div @class([$__VIEW_ID__ . '-sdoc-291122']) @attr(['style' => 'display: flex; align-items: center; gap: 0.75rem;'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2911221', 'sao-stepper'])>
                                    <button @class([$__VIEW_ID__ . '-sdoc-29112211', 'sao-stepper-btn']) @attr(['type' => 'button', 'aria-label' => trans('docs.reactivity.demo_counter_dec')])>−</button>
                                    <span @class([$__VIEW_ID__ . '-sdoc-29112212', 'sao-stepper-val'])>@startMarker('output', 'sdoc-29112212o1'){{ $demoCount }}@endMarker('output', 'sdoc-29112212o1')</span>
                                    <button @class([$__VIEW_ID__ . '-sdoc-29112213', 'sao-stepper-btn']) @attr(['type' => 'button', 'aria-label' => trans('docs.reactivity.demo_counter_inc')])>+</button>
                                </div>
                                <button @class([$__VIEW_ID__ . '-sdoc-2911222', 'button', 'button-sm', 'button-light']) @attr(['type' => 'button'])>{{ trans('docs.reactivity.demo_counter_reset') }}</button>
                            </div>
                        </div>

                        <div @class([$__VIEW_ID__ . '-sdoc-29113'])>
                            <label @class([$__VIEW_ID__ . '-sdoc-291131']) @attr(['style' => 'display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.35rem;'])>{{ trans('docs.reactivity.demo_bind_label') }}:</label>
                            <input @class([$__VIEW_ID__ . '-sdoc-291132']) @attr(['type' => 'text', 'placeholder' => trans('docs.reactivity.demo_bind_ph'), 'style' => 'width: 100%; max-width: 320px; padding: 0.5rem 0.75rem; border: 1px solid var(--border, #ccc); border-radius: 6px; margin-bottom: 0.5rem; font-size: 0.9rem;']) @bind($demoName) />
                            <p @class([$__VIEW_ID__ . '-sdoc-291133']) @attr(['style' => 'margin: 0; font-size: 0.95rem;'])>@startMarker('output', 'sdoc-291133o1'){{ trans('docs.reactivity.demo_greet', ['name' => $demoName]) }}@endMarker('output', 'sdoc-291133o1')</p>
                        </div>
                    </div>

                    <div @class([$__VIEW_ID__ . '-sdoc-2912']) @attr(['style' => 'flex: 1; min-width: 280px;'])>
                        <span @class([$__VIEW_ID__ . '-sdoc-29121']) @attr(['style' => 'display: block; font-size: 0.75rem; font-weight: 700; color: #6b7280; margin-bottom: 0.5rem; text-transform: uppercase;'])>{{ trans('docs.reactivity.demo.source_label') }}</span>
                        @startMarker('component', 'sdoc-2912c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&#64;states({ demoCount: 5, demoName: 'Saola' })

&lt;template&gt;
    &lt;!-- 1. Cập nhật state --&gt;
    &lt;button &#64;click(setDemoCount(demoCount - 1))&gt;−&lt;/button&gt;
    &lt;span&gt;{{ demoCount }}&lt;/span&gt;
    &lt;button &#64;click(setDemoCount(demoCount + 1))&gt;+&lt;/button&gt;

    &lt;!-- 2. Two-way binding --&gt;
    &lt;input type="text" &#64;bind(demoName) /&gt;
    &lt;p&gt;Xin chào, {{ demoName }}! 👋&lt;/p&gt;
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'sdoc-2912c1')
                    </div>
                </div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e10_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_1'])>RUNTIME</span> Element API</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e11_'])>{{ trans('docs.reactivity.runtime_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e12_'])>{{ trans('docs.reactivity.runtime_desc') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e13_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_111'])>this.wrapper()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_12'])>{{ trans('docs.reactivity.methods.wrapper') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_13'])>container</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_211'])>this.html()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_22'])>{{ trans('docs.reactivity.methods.html') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_23'])>dom</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_311'])>this.text()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_32'])>{{ trans('docs.reactivity.methods.text') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_33'])>dom</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_411'])>this.output()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_42'])>{{ trans('docs.reactivity.methods.output') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_43'])>reactive</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_5'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_51', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_511'])>this.reactive()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_52'])>@startMarker('output', 'sdoc-2e13_52o1'){!! trans('docs.reactivity.methods.reactive') !!}@endMarker('output', 'sdoc-2e13_52o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_53'])>reactive</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_6'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_61', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_611'])>this.__foreach()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_62'])>@startMarker('output', 'sdoc-2e13_62o1'){!! trans('docs.reactivity.methods.foreach') !!}@endMarker('output', 'sdoc-2e13_62o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_63'])>loop</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_7'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_71', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_711'])>this.include()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_72'])>@startMarker('output', 'sdoc-2e13_72o1'){!! trans('docs.reactivity.methods.include') !!}@endMarker('output', 'sdoc-2e13_72o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_73'])>component</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_8'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_81', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_811'])>this.extendView()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_82'])>{{ trans('docs.reactivity.methods.extend_view') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_83'])>layout</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_9'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_91', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_911'])>this.block()</code> / <code @class([$__VIEW_ID__ . '-sdoc-2e13_912'])>this.blockOutlet()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_92'])>{{ trans('docs.reactivity.methods.block') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_93'])>layout</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_e10_'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_e10_1', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_e10_11'])>this.section()</code> / <code @class([$__VIEW_ID__ . '-sdoc-2e13_e10_12'])>this.yield()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_e10_2'])>{{ trans('docs.reactivity.methods.section') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_e10_3'])>layout</b></div>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-2e14_', 'ov-sub'])>{{ trans('docs.reactivity.rules_title') }}</p>
            <ul @class([$__VIEW_ID__ . '-sdoc-2e15_', 'check-list'])>
                <li @class([$__VIEW_ID__ . '-sdoc-2e15_1'])>@startMarker('output', 'sdoc-2e15_1o1'){!! trans('docs.reactivity.rule1') !!}@endMarker('output', 'sdoc-2e15_1o1')</li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e15_2'])>@startMarker('output', 'sdoc-2e15_2o1'){!! trans('docs.reactivity.rule2') !!}@endMarker('output', 'sdoc-2e15_2o1')</li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e15_3'])>@startMarker('output', 'sdoc-2e15_3o1'){!! trans('docs.reactivity.rule3') !!}@endMarker('output', 'sdoc-2e15_3o1')</li>
            </ul>
            <div @class([$__VIEW_ID__ . '-sdoc-2e16_', 'ov-note', 'ov-note--warn'])>
                @startMarker('output', 'sdoc-2e16_o1'){!! trans('docs.reactivity.foreach_constraint') !!}@endMarker('output', 'sdoc-2e16_o1')
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/lifecycle')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.reactivity.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.reactivity.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.reactivity.next.button') }}</span>
        </a>
    @endblock
