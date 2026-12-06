<?php $__helper->addStyle('.setup-grid.sfea88e94 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin: 20px 0 28px;
    }

    .setup-card.sfea88e94 {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 18px 20px;
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: var(--r-card);
        box-shadow: var(--shadow-card);
        transition: border-color .2s ease, transform .2s ease;
    }

    .setup-card.sfea88e94:hover {
        border-color: var(--river);
        transform: translateY(-1px);
    }

    .setup-card__label.sfea88e94 {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 8px;
    }

    .setup-card__value.sfea88e94 {
        min-height: 42px;
        display: flex;
        align-items: center;
    }

    .setup-num.sfea88e94 {
        font-size: 32px;
        font-weight: 800;
        letter-spacing: -.03em;
        color: var(--ink);
        font-variant-numeric: tabular-nums;
        line-height: 1;
    }

    .setup-num--accent.sfea88e94 {
        color: var(--river);
    }

    .setup-chip.sfea88e94 {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 999px;
        background: var(--mist);
        color: var(--muted);
        font-size: 13px;
        font-weight: 600;
        transition: all .2s ease;
    }

    .setup-chip--active.sfea88e94 {
        background: rgba(14, 124, 134, .12);
        color: #0e7c86;
        border: 1px solid rgba(14, 124, 134, .3);
    }

    .setup-asset-code.sfea88e94 {
        font-size: 12.5px;
        padding: 4px 8px;
        background: var(--mist);
        border-radius: 6px;
        color: var(--river);
        word-break: break-all;
    }

    .setup-card__hint.sfea88e94 {
        margin-top: 10px;
        font-size: 12px;
        color: var(--muted);
        line-height: 1.4;
    }

    .setup-card__hint code.sfea88e94 {
        font-size: 11px;
    }

    .setup-import-preview.sfea88e94 {
        margin: 24px 0 36px;
    }

    .setup-code-section.sfea88e94 {
        margin-top: 36px;
    }

    .setup-code-section h2.sfea88e94 {
        margin-bottom: 6px;
    }'); ?>

<?php if(!array_key_exists('initial', get_defined_vars())) $initial = 0; if(!array_key_exists('title', get_defined_vars())) $title = ''; ?>
@let($cardPath = $__base__ . 'modules.components.statcard')
@useState($count, $initial)
@useState($status, '')
@const($step = 1)
@php($doubled = $count * 2)
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block', 'StatCard' => $cardPath, 'CodeBlock' => $__base__ . 'components.code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.setup_page.meta.title'))
    @section('meta:description', trans('site.setup_page.meta.description'))
    @section('meta:keywords', trans('site.setup_page.meta.keywords'))

    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'sfea88e94', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11', 'sfea88e94'])>{{ trans('site.setup_page.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2', 'sfea88e94'])>@startMarker('output', 'smain-2o1'){{ $title ? $title : trans('site.setup_page.title') }}@endMarker('output', 'smain-2o1')</h1>
        <p @class([$__VIEW_ID__ . '-smain-3', 'sfea88e94', 'lab-lead'])>{{ trans('site.setup_page.lead') }}</p>

        <div @class([$__VIEW_ID__ . '-smain-4', 'sfea88e94', 'lab-toolbar'])>
            <button @class([$__VIEW_ID__ . '-smain-41', 'sfea88e94', 'button', 'button-sm', 'button-primary']) @attr(['id' => 'setup-increment'])>
                <span @class([$__VIEW_ID__ . '-smain-411', 'sfea88e94'])>{{ trans('site.setup_page.btn_increment') }}</span>
            </button>
            <button @class([$__VIEW_ID__ . '-smain-42', 'sfea88e94', 'button', 'button-sm']) @attr(['id' => 'setup-reset'])>
                <span @class([$__VIEW_ID__ . '-smain-421', 'sfea88e94'])>{{ trans('site.setup_page.btn_reset') }}</span>
            </button>
            <button @class([$__VIEW_ID__ . '-smain-43', 'sfea88e94', 'button', 'button-sm']) @attr(['id' => 'setup-stable'])>
                <span @class([$__VIEW_ID__ . '-smain-431', 'sfea88e94'])>{{ trans('site.setup_page.btn_stable') }}</span>
            </button>
        </div>

        <div @class([$__VIEW_ID__ . '-smain-5', 'sfea88e94', 'setup-grid'])>
            <div @class([$__VIEW_ID__ . '-smain-51', 'sfea88e94', 'setup-card'])>
                <span @class([$__VIEW_ID__ . '-smain-511', 'sfea88e94', 'setup-card__label'])>{{ trans('site.setup_page.card_counter_label') }}</span>
                <div @class([$__VIEW_ID__ . '-smain-512', 'sfea88e94', 'setup-card__value'])>
                    <strong @class([$__VIEW_ID__ . '-smain-5121', 'sfea88e94', 'setup-num']) @attr(['id' => 'setup-count'])>@startMarker('output', 'smain-5121o1'){{ $count }}@endMarker('output', 'smain-5121o1')</strong>
                </div>
                <span @class([$__VIEW_ID__ . '-smain-513', 'sfea88e94', 'setup-card__hint'])>@startMarker('output', 'smain-513o1'){!! trans('site.setup_page.card_counter_hint') !!}@endMarker('output', 'smain-513o1')</span>
            </div>

            <div @class([$__VIEW_ID__ . '-smain-52', 'sfea88e94', 'setup-card'])>
                <span @class([$__VIEW_ID__ . '-smain-521', 'sfea88e94', 'setup-card__label'])>{{ trans('site.setup_page.card_computed_label') }}</span>
                <div @class([$__VIEW_ID__ . '-smain-522', 'sfea88e94', 'setup-card__value'])>
                    <strong @class([$__VIEW_ID__ . '-smain-5221', 'sfea88e94', 'setup-num', 'setup-num--accent']) @attr(['id' => 'setup-doubled'])>@startMarker('output', 'smain-5221o1'){{ $doubled }}@endMarker('output', 'smain-5221o1')</strong>
                </div>
                <span @class([$__VIEW_ID__ . '-smain-523', 'sfea88e94', 'setup-card__hint'])>@startMarker('output', 'smain-523o1'){!! trans('site.setup_page.card_computed_hint') !!}@endMarker('output', 'smain-523o1')</span>
            </div>

            <div @class([$__VIEW_ID__ . '-smain-53', 'sfea88e94', 'setup-card'])>
                <span @class([$__VIEW_ID__ . '-smain-531', 'sfea88e94', 'setup-card__label'])>{{ trans('site.setup_page.card_filter_label') }}</span>
                <div @class([$__VIEW_ID__ . '-smain-532', 'sfea88e94', 'setup-card__value'])>
                    <span @class([$__VIEW_ID__ . '-smain-5321', 'sfea88e94', 'setup-chip'=> true, 'setup-chip--active'=> $status === 'stable']) @attr(['id' => 'setup-status'])>@startMarker('output', 'smain-5321o1'){{ $status === '' ? trans('site.setup_page.card_filter_all') : $status }}@endMarker('output', 'smain-5321o1')</span>
                </div>
                <span @class([$__VIEW_ID__ . '-smain-533', 'sfea88e94', 'setup-card__hint'])>@startMarker('output', 'smain-533o1'){!! trans('site.setup_page.card_filter_hint') !!}@endMarker('output', 'smain-533o1')</span>
            </div>

            <div @class([$__VIEW_ID__ . '-smain-54', 'sfea88e94', 'setup-card'])>
                <span @class([$__VIEW_ID__ . '-smain-541', 'sfea88e94', 'setup-card__label'])>{{ trans('site.setup_page.card_asset_label') }}</span>
                <div @class([$__VIEW_ID__ . '-smain-542', 'sfea88e94', 'setup-card__value'])>
                    <code @class([$__VIEW_ID__ . '-smain-5421', 'sfea88e94', 'setup-asset-code']) @attr(['id' => 'setup-asset'])>{{ asset('static/saola/web/themes/default/assets/images/logo.svg') }}</code>
                </div>
                <span @class([$__VIEW_ID__ . '-smain-543', 'sfea88e94', 'setup-card__hint'])>@startMarker('output', 'smain-543o1'){!! trans('site.setup_page.card_asset_hint') !!}@endMarker('output', 'smain-543o1')</span>
            </div>
        </div>

        <div @class([$__VIEW_ID__ . '-smain-6', 'sfea88e94', 'setup-import-preview'])>
            @startMarker('component', 'smain-6c1')
            @include($cardPath, ['label' => trans('site.setup_page.preview_label'), 'value' => trans('site.setup_page.preview_value')])
            @endMarker('component', 'smain-6c1')
        </div>

        <div @class([$__VIEW_ID__ . '-smain-7', 'sfea88e94', 'setup-code-section'])>
            <h2 @class([$__VIEW_ID__ . '-smain-71', 'sfea88e94'])>{{ trans('site.setup_page.source_section_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-smain-72', 'sfea88e94', 'lab-lead'])>{{ trans('site.setup_page.source_section_lead') }}</p>
            @startMarker('component', 'smain-7c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['CodeBlock'].'_0'))
@verbatim
&lt;script setup lang="ts"&gt;
    import type { GridStatusFilter } from '@web/app/services/GridData';

    &#64;props({initial = 0, title = 'Khai báo trong setup'}: {
        initial: number;
        title: string;
    })
    &#64;let(cardPath: string = __base__ + 'modules.components.statcard')
    &#64;importView(cardPath as StatCard)
    &#64;asset(logo = 'images/logo.svg')
    &#64;state(count: number = initial, status: GridStatusFilter = '')
    &#64;computed(doubled: number = count * 2)

    function increment() { setCount(count + step); }
    function reset() { setCount(initial); setStatus(''); }
    function showStable() { setStatus('stable'); }
&lt;/script&gt;

{{-- Khai báo bên ngoài vẫn dùng chung phạm vi với setup. --}}
&#64;const(step: number = 1)

&lt;template&gt;
    &#64;extends(__layout__ + 'lab')
    &#64;block('main')
        &lt;h1&gt;{{ title }}&lt;/h1&gt;
        &lt;button &#64;click(increment())&gt;Tăng&lt;/button&gt;
        &lt;button &#64;click(reset())&gt;Đặt lại&lt;/button&gt;
        &lt;button &#64;click(showStable())&gt;Chọn stable&lt;/button&gt;

        &lt;p&gt;Số lần bấm: {{ count }}&lt;/p&gt;
        &lt;p&gt;Nhân đôi: {{ doubled }}&lt;/p&gt;
        &lt;p&gt;Trạng thái: {{ status === '' ? 'Tất cả' : status }}&lt;/p&gt;
        &lt;p&gt;Asset: {{ logo }}&lt;/p&gt;
        &lt;StatCard label="View import qua biến" value="SSR + client" /&gt;
    &#64;endblock
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__CodeBlock__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['CodeBlock'].'_0'))
@include($__base__ . 'components.code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__CodeBlock__0_content])
@endMarker('component', 'smain-7c1')
        </div>
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1', 'sfea88e94'])>{{ trans('site.setup_page.aside_title') }}</h2>
        <div @class([$__VIEW_ID__ . '-saside-2', 'sfea88e94', 'directive-table'])>
            <div @class([$__VIEW_ID__ . '-saside-21', 'sfea88e94'])><div @class([$__VIEW_ID__ . '-saside-211', 'sfea88e94', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2111', 'sfea88e94'])>&#64;props</code></div><span @class([$__VIEW_ID__ . '-saside-212', 'sfea88e94'])>@startMarker('output', 'saside-212o1'){!! trans('site.setup_page.dt_props') !!}@endMarker('output', 'saside-212o1')</span><b @class([$__VIEW_ID__ . '-saside-213', 'sfea88e94'])>props</b></div>
            <div @class([$__VIEW_ID__ . '-saside-22', 'sfea88e94'])><div @class([$__VIEW_ID__ . '-saside-221', 'sfea88e94', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2211', 'sfea88e94'])>&#64;state</code></div><span @class([$__VIEW_ID__ . '-saside-222', 'sfea88e94'])>@startMarker('output', 'saside-222o1'){!! trans('site.setup_page.dt_state') !!}@endMarker('output', 'saside-222o1')</span><b @class([$__VIEW_ID__ . '-saside-223', 'sfea88e94'])>reactivity</b></div>
            <div @class([$__VIEW_ID__ . '-saside-23', 'sfea88e94'])><div @class([$__VIEW_ID__ . '-saside-231', 'sfea88e94', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2311', 'sfea88e94'])>&#64;computed</code></div><span @class([$__VIEW_ID__ . '-saside-232', 'sfea88e94'])>@startMarker('output', 'saside-232o1'){!! trans('site.setup_page.dt_computed') !!}@endMarker('output', 'saside-232o1')</span><b @class([$__VIEW_ID__ . '-saside-233', 'sfea88e94'])>computed</b></div>
            <div @class([$__VIEW_ID__ . '-saside-24', 'sfea88e94'])><div @class([$__VIEW_ID__ . '-saside-241', 'sfea88e94', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2411', 'sfea88e94'])>&#64;let · &#64;const</code></div><span @class([$__VIEW_ID__ . '-saside-242', 'sfea88e94'])>@startMarker('output', 'saside-242o1'){!! trans('site.setup_page.dt_scope') !!}@endMarker('output', 'saside-242o1')</span><b @class([$__VIEW_ID__ . '-saside-243', 'sfea88e94'])>scope</b></div>
            <div @class([$__VIEW_ID__ . '-saside-25', 'sfea88e94'])><div @class([$__VIEW_ID__ . '-saside-251', 'sfea88e94', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2511', 'sfea88e94'])>&#64;importView</code></div><span @class([$__VIEW_ID__ . '-saside-252', 'sfea88e94'])>@startMarker('output', 'saside-252o1'){!! trans('site.setup_page.dt_components') !!}@endMarker('output', 'saside-252o1')</span><b @class([$__VIEW_ID__ . '-saside-253', 'sfea88e94'])>components</b></div>
            <div @class([$__VIEW_ID__ . '-saside-26', 'sfea88e94'])><div @class([$__VIEW_ID__ . '-saside-261', 'sfea88e94', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2611', 'sfea88e94'])>&#64;asset</code></div><span @class([$__VIEW_ID__ . '-saside-262', 'sfea88e94'])>@startMarker('output', 'saside-262o1'){!! trans('site.setup_page.dt_assets') !!}@endMarker('output', 'saside-262o1')</span><b @class([$__VIEW_ID__ . '-saside-263', 'sfea88e94'])>assets</b></div>
        </div>

        <p @class([$__VIEW_ID__ . '-saside-3', 'sfea88e94', 'lab-note'])>
            @startMarker('output', 'saside-3o1'){!! trans('site.setup_page.aside_note') !!}@endMarker('output', 'saside-3o1')
        </p>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 'sfea88e94', 'lab-source-title'])>{{ trans('site.setup_page.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 'sfea88e94', 'lab-source-note'])>{{ trans('site.setup_page.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@verbatim
&lt;script setup lang="ts"&gt;
    &#64;props({initial = 0}: {initial: number})
    &#64;state(count: number = initial)
    &#64;computed(doubled: number = count * 2)
    &#64;const(step: number = 1)

    function increment() { setCount(count + step); }
&lt;/script&gt;

&lt;template&gt;
    &lt;button &#64;click(increment())&gt;+{{ step }}&lt;/button&gt;
    &lt;p&gt;{{ count }} × 2 = {{ doubled }}&lt;/p&gt;
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__1_content])
@endMarker('component', 'ssource-c1')
    @endblock
