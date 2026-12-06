
@vars($generatedAt = '', $renderedBy = '', $stats = [])
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@await
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.await_page.meta.title'))
    @section('meta:description', trans('site.await_page.meta.description'))
    @section('meta:keywords', trans('site.await_page.meta.keywords'))

    {{-- PHỤ THUỘC dữ liệu await → nằm trong render().
         SSR: Blade điền sẵn. CSR: chờ App.Http.get() xong mới có. --}}
    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11'])>{{ trans('site.await_page.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2'])>@startMarker('output', 'smain-2o1'){!! trans('site.await_page.heading') !!}@endMarker('output', 'smain-2o1')</h1>
        <p @class([$__VIEW_ID__ . '-smain-3', 'await-demo-meta'])>
            {{ trans('site.await_page.data_generated') }} <strong @class([$__VIEW_ID__ . '-smain-31'])>@startMarker('output', 'smain-31o1'){{ $generatedAt }}@endMarker('output', 'smain-31o1')</strong> · {{ trans('site.await_page.pipeline') }}
            <strong @class([$__VIEW_ID__ . '-smain-32'])>@startMarker('output', 'smain-32o1'){{ $renderedBy }}@endMarker('output', 'smain-32o1')</strong>
        </p>
        <ul @class([$__VIEW_ID__ . '-smain-4', 'await-demo-stats'])>
            @startMarker('reactive', 'smain-4l1', ['stateKey' => ['stats'], 'type' => 'foreach'])
            @foreach($stats as $row)
<li @class([$__VIEW_ID__ . "-smain-4l11-{$loop->index}"])><span @class([$__VIEW_ID__ . "-smain-4l111-{$loop->index}"])>@startMarker('output', "smain-4l111o1-{$loop->index}"){{ $row->label }}@endMarker('output', "smain-4l111o1-{$loop->index}")</span><b @class([$__VIEW_ID__ . "-smain-4l112-{$loop->index}"])>@startMarker('output', "smain-4l112o1-{$loop->index}"){{ $row->value }}@endMarker('output', "smain-4l112o1-{$loop->index}")</b></li>
@endforeach
@endMarker('reactive', 'smain-4l1')
        </ul>
    @endblock

    {{-- TĨNH, không đụng biến await → compiler dồn cả hai vào prerender():
         một @block (outlet thứ hai của layout) và một @section ngắn.
         Chính chỗ này từng bị đánh rơi khỏi đầu ra JS: SSR hiện, CSR mất. --}}
    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1'])>{{ trans('site.await_page.aside_title') }}</h2>
        <ul @class([$__VIEW_ID__ . '-saside-2', 'check-list'])>
            <li @class([$__VIEW_ID__ . '-saside-21'])>@startMarker('output', 'saside-21o1'){!! trans('site.await_page.check_url') !!}@endMarker('output', 'saside-21o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-22'])>@startMarker('output', 'saside-22o1'){!! trans('site.await_page.check_spa') !!}@endMarker('output', 'saside-22o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-23'])>@startMarker('output', 'saside-23o1'){!! trans('site.await_page.check_outlet') !!}@endMarker('output', 'saside-23o1')</li>
        </ul>
        <p @class([$__VIEW_ID__ . '-saside-3', 'await-demo-note'])>
            @startMarker('output', 'saside-3o1'){!! trans('site.await_page.aside_note') !!}@endMarker('output', 'saside-3o1')
        </p>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 'lab-source-title'])>{{ trans('site.await_page.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 'lab-source-note'])>{{ trans('site.await_page.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&#64;vars(generatedAt = '', renderedBy = '', stats = [])

{{-- Thiếu &#64;await thì điều hướng SPA dựng view KHI CHƯA có dữ liệu:
     mọi &#64;foreach ra rỗng, chỉ tải thẳng URL mới đúng. --}}
&#64;await

&lt;template&gt;
    &lt;p&gt;Dữ liệu sinh lúc &lt;strong&gt;{{ generatedAt }}&lt;/strong&gt;&lt;/p&gt;
    &lt;ul&gt;
        &#64;foreach(stats as row)
            &lt;li&gt;&lt;span&gt;{{ row.label }}&lt;/span&gt;&lt;b&gt;{{ row.value }}&lt;/b&gt;&lt;/li&gt;
        &#64;endforeach
    &lt;/ul&gt;
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'ssource-c1')
    @endblock
