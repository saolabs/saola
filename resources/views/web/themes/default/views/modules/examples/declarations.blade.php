@addCssLink('/static/saola/declarations.css')

@useState($step, 1)
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block', 'counterobject' => $__module__ . 'examples.counter-object', 'counterflat' => $__module__ . 'examples.counter-flat', 'counterquick' => $__module__ . 'examples.counter-quick']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.declarations_page.meta.title'))
    @section('meta:description', trans('site.declarations_page.meta.description'))
    @section('meta:keywords', trans('site.declarations_page.meta.keywords'))

    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11'])>{{ trans('site.declarations_page.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2'])>{{ trans('site.declarations_page.heading') }}</h1>
        <p @class([$__VIEW_ID__ . '-smain-3', 'lab-lead'])>
            @startMarker('output', 'smain-3o1'){!! trans('site.declarations_page.lead') !!}@endMarker('output', 'smain-3o1')
        </p>

        <div @class([$__VIEW_ID__ . '-smain-4', 'dc-hero-container'])>
            <div @class([$__VIEW_ID__ . '-smain-41', 'dc-step-bar'])>
                <span @class([$__VIEW_ID__ . '-smain-411', 'dc-step-label'])>{{ trans('site.declarations_page.step_label') }}</span>
                <div @class([$__VIEW_ID__ . '-smain-412', 'dc-stepper'])>
                    <button @class([$__VIEW_ID__ . '-smain-4121', 'dc-step-btn']) @attr(['id' => 'dc-slower', 'type' => 'button', 'title' => trans('site.declarations_page.title_slower')])>
                        <span @class([$__VIEW_ID__ . '-smain-41211'])>−</span>
                    </button>
                    <div @class([$__VIEW_ID__ . '-smain-4122', 'dc-step-display'])>
                        <strong @class([$__VIEW_ID__ . '-smain-41221']) @attr(['id' => 'dc-step'])>@startMarker('output', 'smain-41221o1'){{ $step }}@endMarker('output', 'smain-41221o1')</strong>
                    </div>
                    <button @class([$__VIEW_ID__ . '-smain-4123', 'dc-step-btn']) @attr(['id' => 'dc-faster', 'type' => 'button', 'title' => trans('site.declarations_page.title_faster')])>
                        <span @class([$__VIEW_ID__ . '-smain-41231'])>＋</span>
                    </button>
                </div>
            </div>

            <section @class([$__VIEW_ID__ . '-smain-42', 'dc-hero-card']) @attr(['id' => 'dc-object'])>
                <header @class([$__VIEW_ID__ . '-smain-421', 'dc-card-badge'])>
                    <span @class([$__VIEW_ID__ . '-smain-4211', 'badge-recommended'])>{{ trans('site.declarations_page.badge_recommended') }}</span>
                </header>
                @startMarker('component', 'smain-42c1')
                @include($__module__ . 'examples.counter-object', ['step' => $step, 'label' => trans('site.declarations_page.counter_label')])
                @endMarker('component', 'smain-42c1')
                <p @class([$__VIEW_ID__ . '-smain-422', 'dc-col__note'])>@startMarker('output', 'smain-422o1'){!! trans('site.declarations_page.note_object') !!}@endMarker('output', 'smain-422o1')</p>

                <div @class([$__VIEW_ID__ . '-smain-423', 'dc-demo-code'])>
                    <span @class([$__VIEW_ID__ . '-smain-4231', 'dc-code-label'])>{{ trans('site.declarations_page.source_object_label') }}</span>
                    @startMarker('component', 'smain-423c1')
                    @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&lt;script setup lang="ts"&gt;
    &#64;props({label = 'Bộ đếm', step = 1}: {
        label: string;
        step: number;
    })
    &#64;states({count = 0, history = []}: {
        count: number;
        history: number[];
    })
    &#64;computed(doubled: number = count * 2)

    function bump() {
        setCount(count + step);
        setHistory([...history, step]);
    }
    function reset() {
        setCount(0);
        setHistory([]);
    }
&lt;/script&gt;

&lt;template&gt;
    &lt;article class="dc-card"&gt;
        &lt;span class="dc-card__label"&gt;{{ label }}&lt;/span&gt;
        &lt;strong class="dc-num"&gt;{{ count }}&lt;/strong&gt;
        &lt;span class="dc-meta"&gt;×2 = {{ doubled }} · {{ history.length }} lần bấm&lt;/span&gt;
        &lt;div class="dc-actions"&gt;
            &lt;button type="button" class="button button-primary dc-bump" &#64;click(bump())&gt;&lt;span&gt;＋ {{ step }}&lt;/span&gt;&lt;/button&gt;
            &lt;button type="button" class="button button-light dc-reset" &#64;click(reset()) title="Đặt lại về 0"&gt;&lt;span&gt;↺ Đặt lại&lt;/span&gt;&lt;/button&gt;
        &lt;/div&gt;
    &lt;/article&gt;
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'smain-423c1')
                </div>
            </section>
        </div>

        <div @class([$__VIEW_ID__ . '-smain-5', 'dc-reference-section'])>
            <div @class([$__VIEW_ID__ . '-smain-51', 'dc-ref-header'])>
                <h2 @class([$__VIEW_ID__ . '-smain-511'])>{{ trans('site.declarations_page.ref_title') }}</h2>
                <p @class([$__VIEW_ID__ . '-smain-512', 'dc-ref-subtitle'])>
                    {{ trans('site.declarations_page.ref_subtitle') }}
                </p>
            </div>

            <div @class([$__VIEW_ID__ . '-smain-52', 'dc-reference-grid'])>
                <section @class([$__VIEW_ID__ . '-smain-521', 'dc-ref-col']) @attr(['id' => 'dc-flat'])>
                    <header @class([$__VIEW_ID__ . '-smain-5211', 'dc-card-badge'])>
                        <span @class([$__VIEW_ID__ . '-smain-52111', 'badge-alt'])>{{ trans('site.declarations_page.badge_flat') }}</span>
                    </header>
                    @startMarker('component', 'smain-521c1')
                    @include($__module__ . 'examples.counter-flat', ['step' => $step, 'label' => trans('site.declarations_page.counter_flat_label')])
                    @endMarker('component', 'smain-521c1')
                    <p @class([$__VIEW_ID__ . '-smain-5212', 'dc-col__note'])>@startMarker('output', 'smain-5212o1'){!! trans('site.declarations_page.note_flat') !!}@endMarker('output', 'smain-5212o1')</p>

                    <div @class([$__VIEW_ID__ . '-smain-5213', 'dc-demo-code'])>
                        <span @class([$__VIEW_ID__ . '-smain-52131', 'dc-code-label'])>{{ trans('site.declarations_page.source_flat_label') }}</span>
                        @startMarker('component', 'smain-5213c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@verbatim
&lt;script setup lang="ts"&gt;
    &#64;props(label: string = 'Khai báo phẳng', step: number = 1)
    &#64;state(count: number = 0, history: number[] = [])
    &#64;computed(doubled: number = count * 2)

    function bump() {
        setCount(count + step);
        setHistory([...history, step]);
    }
    function reset() {
        setCount(0);
        setHistory([]);
    }
&lt;/script&gt;

&lt;template&gt;
    &lt;article class="dc-card"&gt;
        &lt;span class="dc-card__label"&gt;{{ label }}&lt;/span&gt;
        &lt;strong class="dc-num"&gt;{{ count }}&lt;/strong&gt;
        &lt;span class="dc-meta"&gt;×2 = {{ doubled }} · {{ history.length }} lần bấm&lt;/span&gt;
        &lt;div class="dc-actions"&gt;
            &lt;button type="button" class="button button-primary dc-bump" &#64;click(bump())&gt;&lt;span&gt;＋ {{ step }}&lt;/span&gt;&lt;/button&gt;
            &lt;button type="button" class="button button-light dc-reset" &#64;click(reset()) title="Đặt lại về 0"&gt;&lt;span&gt;↺ Đặt lại&lt;/span&gt;&lt;/button&gt;
        &lt;/div&gt;
    &lt;/article&gt;
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__1_content])
@endMarker('component', 'smain-5213c1')
                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-smain-522', 'dc-ref-col']) @attr(['id' => 'dc-quick'])>
                    <header @class([$__VIEW_ID__ . '-smain-5221', 'dc-card-badge'])>
                        <span @class([$__VIEW_ID__ . '-smain-52211', 'badge-alt'])>{{ trans('site.declarations_page.badge_quick') }}</span>
                    </header>
                    @startMarker('component', 'smain-522c1')
                    @include($__module__ . 'examples.counter-quick', ['step' => $step, 'label' => trans('site.declarations_page.counter_quick_label')])
                    @endMarker('component', 'smain-522c1')
                    <p @class([$__VIEW_ID__ . '-smain-5222', 'dc-col__note'])>@startMarker('output', 'smain-5222o1'){!! trans('site.declarations_page.note_quick') !!}@endMarker('output', 'smain-5222o1')</p>

                    <div @class([$__VIEW_ID__ . '-smain-5223', 'dc-demo-code'])>
                        <span @class([$__VIEW_ID__ . '-smain-52231', 'dc-code-label'])>{{ trans('site.declarations_page.source_quick_label') }}</span>
                        @startMarker('component', 'smain-5223c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_2'))
@verbatim
&#64;props({label: 'Gõ nhanh ngoài script', step: 1})
&#64;states({count: 0, history: []})
&#64;computed(doubled = count * 2)

&lt;template&gt;
    &lt;article class="dc-card"&gt;
        &lt;span class="dc-card__label"&gt;{{ label }}&lt;/span&gt;
        &lt;strong class="dc-num"&gt;{{ count }}&lt;/strong&gt;
        &lt;span class="dc-meta"&gt;×2 = {{ doubled }} · {{ history.length }} lần bấm&lt;/span&gt;
        &lt;div class="dc-actions"&gt;
            &lt;button type="button" class="button button-primary dc-bump" &#64;click(bump())&gt;&lt;span&gt;＋ {{ step }}&lt;/span&gt;&lt;/button&gt;
            &lt;button type="button" class="button button-light dc-reset" &#64;click(reset()) title="Đặt lại về 0"&gt;&lt;span&gt;↺ Đặt lại&lt;/span&gt;&lt;/button&gt;
        &lt;/div&gt;
    &lt;/article&gt;
&lt;/template&gt;

&lt;script setup&gt;
    function bump() {
        setCount(count + step);
        setHistory([...history, step]);
    }
    function reset() {
        setCount(0);
        setHistory([]);
    }
&lt;/script&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_2'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__2_content])
@endMarker('component', 'smain-5223c1')
                    </div>
                </section>
            </div>
        </div>
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1'])>{{ trans('site.declarations_page.aside_title') }}</h2>
        <div @class([$__VIEW_ID__ . '-saside-2', 'directive-table'])>
            <div @class([$__VIEW_ID__ . '-saside-21'])><div @class([$__VIEW_ID__ . '-saside-211', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2111'])>{a = 1}: {a: number}</code></div><span @class([$__VIEW_ID__ . '-saside-212'])>@startMarker('output', 'saside-212o1'){!! trans('site.declarations_page.dt_standard') !!}@endMarker('output', 'saside-212o1')</span><b @class([$__VIEW_ID__ . '-saside-213'])>{{ trans('site.declarations_page.dt_standard_badge') }}</b></div>
            <div @class([$__VIEW_ID__ . '-saside-22'])><div @class([$__VIEW_ID__ . '-saside-221', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2211'])>a: number = 1</code></div><span @class([$__VIEW_ID__ . '-saside-222'])>@startMarker('output', 'saside-222o1'){!! trans('site.declarations_page.dt_flat') !!}@endMarker('output', 'saside-222o1')</span><b @class([$__VIEW_ID__ . '-saside-223'])>{{ trans('site.declarations_page.dt_flat_badge') }}</b></div>
            <div @class([$__VIEW_ID__ . '-saside-23'])><div @class([$__VIEW_ID__ . '-saside-231', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2311'])>{a: 1}</code></div><span @class([$__VIEW_ID__ . '-saside-232'])>@startMarker('output', 'saside-232o1'){!! trans('site.declarations_page.dt_quick') !!}@endMarker('output', 'saside-232o1')</span><b @class([$__VIEW_ID__ . '-saside-233'])>{{ trans('site.declarations_page.dt_quick_badge') }}</b></div>
        </div>
        <p @class([$__VIEW_ID__ . '-saside-3', 'lab-note'])>
            @startMarker('output', 'saside-3o1'){!! trans('site.declarations_page.aside_note') !!}@endMarker('output', 'saside-3o1')
        </p>
    @endblock
