
@useState($counter, 0)
@useState($note, '')
@useState($events, [])
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.lifecycle_page.meta.title'))
    @section('meta:description', trans('site.lifecycle_page.meta.description'))
    @section('meta:keywords', trans('site.lifecycle_page.meta.keywords'))

    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11'])>{{ trans('site.lifecycle_page.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2'])>{{ trans('site.lifecycle_page.heading') }}</h1>
        <p @class([$__VIEW_ID__ . '-smain-3', 'lab-lead'])>
            @startMarker('output', 'smain-3o1'){!! trans('site.lifecycle_page.lead') !!}@endMarker('output', 'smain-3o1')
        </p>

        <div @class([$__VIEW_ID__ . '-smain-4', 'lab-counter'])>
            <div @class([$__VIEW_ID__ . '-smain-41', 'sao-stepper']) @attr(['style' => 'padding: 4px;'])>
                <button @class([$__VIEW_ID__ . '-smain-411', 'sao-stepper-btn']) @attr(['type' => 'button', 'aria-label' => trans('site.lifecycle_page.aria_dec')])>−</button>
                <span @class([$__VIEW_ID__ . '-smain-412', 'sao-stepper-val']) @attr(['style' => 'min-width: 60px; font-size: 24px;'])>@startMarker('output', 'smain-412o1'){{ $counter }}@endMarker('output', 'smain-412o1')</span>
                <button @class([$__VIEW_ID__ . '-smain-413', 'sao-stepper-btn']) @attr(['type' => 'button', 'aria-label' => trans('site.lifecycle_page.aria_inc')])>+</button>
            </div>
        </div>

        <label @class([$__VIEW_ID__ . '-smain-5', 'lab-field'])>
            <span @class([$__VIEW_ID__ . '-smain-51'])>{{ trans('site.lifecycle_page.note_label') }}</span>
            <input @class([$__VIEW_ID__ . '-smain-52']) @attr(['type' => 'text', 'placeholder' => trans('site.lifecycle_page.note_placeholder')]) @bind($note)>
        </label>

        <div @class([$__VIEW_ID__ . '-smain-6', 'lab-toolbar'])>
            <a @class([$__VIEW_ID__ . '-smain-61', 'button', 'button-sm', 'button-primary']) @attr(['href' => site_url('examples/foreach')])>{{ trans('site.lifecycle_page.btn_leave') }}</a>
            <button @class([$__VIEW_ID__ . '-smain-62', 'button', 'button-sm'])>{{ trans('site.lifecycle_page.btn_back') }}</button>
        </div>

        <p @class([$__VIEW_ID__ . '-smain-7', 'lab-note'])>
            @startMarker('output', 'smain-7o1'){!! trans('site.lifecycle_page.page_note') !!}@endMarker('output', 'smain-7o1')
        </p>

        <h2 @class([$__VIEW_ID__ . '-smain-8'])>{{ trans('site.lifecycle_page.hooks_title') }}</h2>
        <ol @class([$__VIEW_ID__ . '-smain-9', 'lab-log'])>
            @startMarker('reactive', 'smain-9l1', ['stateKey' => ['events'], 'type' => 'foreach'])
            @foreach($events as $entry)
<li @class([$__VIEW_ID__ . "-smain-9l11-{$loop->index}"])>@startMarker('output', "smain-9l11o1-{$loop->index}"){{ $entry }}@endMarker('output', "smain-9l11o1-{$loop->index}")</li>
@endforeach
@endMarker('reactive', 'smain-9l1')
            <li @class([$__VIEW_ID__ . '-smain-91', 'is-muted', 'is-hidden'=> count($events) !== 0])>{{ trans('site.lifecycle_page.hooks_empty') }}</li>
        </ol>
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1'])>{{ trans('site.lifecycle_page.aside_title') }}</h2>
        <div @class([$__VIEW_ID__ . '-saside-2', 'directive-table'])>
            <div @class([$__VIEW_ID__ . '-saside-21'])><div @class([$__VIEW_ID__ . '-saside-211', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2111'])>mounting · mounted</code></div><span @class([$__VIEW_ID__ . '-saside-212'])>{{ trans('site.lifecycle_page.st_mount') }}</span><b @class([$__VIEW_ID__ . '-saside-213'])>mount</b></div>
            <div @class([$__VIEW_ID__ . '-saside-22'])><div @class([$__VIEW_ID__ . '-saside-221', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2211'])>starting · started</code></div><span @class([$__VIEW_ID__ . '-saside-222'])>{{ trans('site.lifecycle_page.st_start') }}</span><b @class([$__VIEW_ID__ . '-saside-223'])>start</b></div>
            <div @class([$__VIEW_ID__ . '-saside-23'])><div @class([$__VIEW_ID__ . '-saside-231', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2311'])>pausing · paused</code></div><span @class([$__VIEW_ID__ . '-saside-232'])>{{ trans('site.lifecycle_page.st_pause') }}</span><b @class([$__VIEW_ID__ . '-saside-233'])>pause</b></div>
            <div @class([$__VIEW_ID__ . '-saside-24'])><div @class([$__VIEW_ID__ . '-saside-241', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2411'])>resuming · resumed</code></div><span @class([$__VIEW_ID__ . '-saside-242'])>{{ trans('site.lifecycle_page.st_resume') }}</span><b @class([$__VIEW_ID__ . '-saside-243'])>resume</b></div>
            <div @class([$__VIEW_ID__ . '-saside-25'])><div @class([$__VIEW_ID__ . '-saside-251', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2511'])>stopping · stopped</code></div><span @class([$__VIEW_ID__ . '-saside-252'])>{{ trans('site.lifecycle_page.st_stop') }}</span><b @class([$__VIEW_ID__ . '-saside-253'])>stop</b></div>
            <div @class([$__VIEW_ID__ . '-saside-26'])><div @class([$__VIEW_ID__ . '-saside-261', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2611'])>unmounting · unmounted</code></div><span @class([$__VIEW_ID__ . '-saside-262'])>{{ trans('site.lifecycle_page.st_unmount') }}</span><b @class([$__VIEW_ID__ . '-saside-263'])>unmount</b></div>
            <div @class([$__VIEW_ID__ . '-saside-27'])><div @class([$__VIEW_ID__ . '-saside-271', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2711'])>destroying · destroyed</code></div><span @class([$__VIEW_ID__ . '-saside-272'])>{{ trans('site.lifecycle_page.st_destroy') }}</span><b @class([$__VIEW_ID__ . '-saside-273'])>destroy</b></div>
        </div>
        <p @class([$__VIEW_ID__ . '-saside-3', 'lab-note'])>
            @startMarker('output', 'saside-3o1'){!! trans('site.lifecycle_page.aside_note') !!}@endMarker('output', 'saside-3o1')
        </p>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 'lab-source-title'])>{{ trans('site.lifecycle_page.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 'lab-source-note'])>{{ trans('site.lifecycle_page.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&lt;script setup lang="ts"&gt;
    function mounted()   { log('mounted'); }
    function started()   { log('started'); }
    function paused()    { log('paused — vào PageCache'); }
    function resumed()   { log('resumed — quay lại từ PageCache'); }
    function destroyed() { log('destroyed'); }

    function log(name: string) { setEvents([...events, name]); }
&lt;/script&gt;
            @endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'ssource-c1')
    @endblock
