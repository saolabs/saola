
@useState($rows, [
        [ 'id'=> 1, 'name'=> 'Blade output', 'hits'=> 0 ],
        [ 'id'=> 2, 'name'=> 'JavaScript view', 'hits'=> 0 ],
        [ 'id'=> 3, 'name'=> 'Scoped CSS', 'hits'=> 0 ]
    ])
@useState($nextId, 4)
@useState($log, [])
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.foreach_page.meta.title'))
    @section('meta:description', trans('site.foreach_page.meta.description'))
    @section('meta:keywords', trans('site.foreach_page.meta.keywords'))

    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11'])>{{ trans('site.foreach_page.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2'])>{{ trans('site.foreach_page.heading') }}</h1>
        <p @class([$__VIEW_ID__ . '-smain-3', 'lab-lead'])>
            @startMarker('output', 'smain-3o1'){!! trans('site.foreach_page.lead') !!}@endMarker('output', 'smain-3o1')
        </p>

        <div @class([$__VIEW_ID__ . '-smain-4', 'lab-toolbar'])>
            <button @class([$__VIEW_ID__ . '-smain-41', 'button', 'button-sm', 'button-primary'])>{{ trans('site.foreach_page.btn_add') }}</button>
            <button @class([$__VIEW_ID__ . '-smain-42', 'button', 'button-sm'])>{{ trans('site.foreach_page.btn_shuffle') }}</button>
            <button @class([$__VIEW_ID__ . '-smain-43', 'button', 'button-sm'])>{{ trans('site.foreach_page.btn_rename') }}</button>
            <button @class([$__VIEW_ID__ . '-smain-44', 'button', 'button-sm'])>{{ trans('site.foreach_page.btn_refetch') }}</button>
            <button @class([$__VIEW_ID__ . '-smain-45', 'button', 'button-sm'])>{{ trans('site.foreach_page.btn_clear_log') }}</button>
        </div>

        {{-- Đọc bằng NGOẶC VUÔNG, không phải dấu chấm: `row.id` biên dịch thành
             `$row->id` phía Blade, mà state khai báo trong @states là MẢNG PHP
             nên SSR nổ trong khi CSR vẫn chạy. `row['id']` ra `$row['id']` /
             `row['id']` — đúng ở cả hai phía. --}}
        <ul @class([$__VIEW_ID__ . '-smain-5', 'lab-rows'])>
            @startMarker('reactive', 'smain-5l1', ['stateKey' => ['rows'], 'type' => 'foreach'])
            @foreach($rows as $row)
<li @class([$__VIEW_ID__ . "-smain-5l11-{$row['id']}"])>
                <span @class([$__VIEW_ID__ . "-smain-5l111-{$row['id']}", 'lab-row-id'])>#@startMarker('output', "smain-5l111o1-{$row['id']}"){{ $row['id'] }}@endMarker('output', "smain-5l111o1-{$row['id']}")</span>
                <span @class([$__VIEW_ID__ . "-smain-5l112-{$row['id']}", 'lab-row-name'])>@startMarker('output', "smain-5l112o1-{$row['id']}"){{ $row['name'] }}@endMarker('output', "smain-5l112o1-{$row['id']}")</span>
                <span @class([$__VIEW_ID__ . "-smain-5l113-{$row['id']}", 'lab-row-hits'])>@startMarker('output', "smain-5l113o1-{$row['id']}"){{ $row['hits'] }}@endMarker('output', "smain-5l113o1-{$row['id']}") @startMarker('output', "smain-5l113o2-{$row['id']}"){{ trans('site.foreach_page.hits') }}@endMarker('output', "smain-5l113o2-{$row['id']}")</span>
                <button @class([$__VIEW_ID__ . "-smain-5l114-{$row['id']}", 'button', 'button-xs'])>+1</button>
                <button @class([$__VIEW_ID__ . "-smain-5l115-{$row['id']}", 'button', 'button-xs'])>@startMarker('output', "smain-5l115o1-{$row['id']}"){{ trans('site.foreach_page.btn_delete') }}@endMarker('output', "smain-5l115o1-{$row['id']}")</button>
            </li>
@endforeach
@endMarker('reactive', 'smain-5l1')
        </ul>

        {{-- KHÔNG dùng @show: Laravel đã có directive cùng tên (kết thúc section
             rồi yield ngay) và nó nuốt mất bản của Saola. Xem /docs/status. --}}
        <p @class([$__VIEW_ID__ . '-smain-6', 'lab-empty', 'is-hidden'=> count($rows) !== 0])>{{ trans('site.foreach_page.empty') }}</p>

        <h2 @class([$__VIEW_ID__ . '-smain-7'])>{{ trans('site.foreach_page.log_title') }}</h2>
        {{-- @forelse có trong tài liệu nhưng compiler CHƯA cài: nó bị để nguyên
             thành text, và nhánh Blade sinh ra PHP không hợp lệ → 500.
             Dùng @foreach + một dòng rỗng có điều kiện. Xem /docs/status. --}}
        <ol @class([$__VIEW_ID__ . '-smain-8', 'lab-log'])>
            @startMarker('reactive', 'smain-8l1', ['stateKey' => ['log'], 'type' => 'foreach'])
            @foreach($log as $entry)
<li @class([$__VIEW_ID__ . "-smain-8l11-{$loop->index}"])>@startMarker('output', "smain-8l11o1-{$loop->index}"){{ $entry }}@endMarker('output', "smain-8l11o1-{$loop->index}")</li>
@endforeach
@endMarker('reactive', 'smain-8l1')
            <li @class([$__VIEW_ID__ . '-smain-81', 'is-muted', 'is-hidden'=> count($log) !== 0])>{{ trans('site.foreach_page.log_empty') }}</li>
        </ol>
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1'])>{{ trans('site.foreach_page.aside_title') }}</h2>
        <ul @class([$__VIEW_ID__ . '-saside-2', 'check-list'])>
            <li @class([$__VIEW_ID__ . '-saside-21'])>@startMarker('output', 'saside-21o1'){!! trans('site.foreach_page.item1') !!}@endMarker('output', 'saside-21o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-22'])>@startMarker('output', 'saside-22o1'){!! trans('site.foreach_page.item2') !!}@endMarker('output', 'saside-22o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-23'])>@startMarker('output', 'saside-23o1'){!! trans('site.foreach_page.item3') !!}@endMarker('output', 'saside-23o1')</li>
        </ul>
        <p @class([$__VIEW_ID__ . '-saside-3', 'lab-note'])>
            @startMarker('output', 'saside-3o1'){!! trans('site.foreach_page.aside_note') !!}@endMarker('output', 'saside-3o1')
        </p>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 'lab-source-title'])>{{ trans('site.foreach_page.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 'lab-source-note'])>{{ trans('site.foreach_page.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&#64;states({ rows: [], nextId: 4 })

&lt;template&gt;
    &#64;foreach(rows as row)
        &#64;key(row['id'])
        &lt;li&gt;
            &lt;span&gt;{{ row['name'] }}&lt;/span&gt;
            &lt;button &#64;click(hit(row['id']))&gt;{{ row['hits'] }}&lt;/button&gt;
        &lt;/li&gt;
    &#64;endforeach
&lt;/template&gt;

&lt;script setup lang="ts"&gt;
    /** Giữ ref cũ cho hàng không đổi → chỉ hàng thật sự đổi mới render lại. */
    function hit(id: number) {
        setRows(rows.map((r) =&gt; r['id'] === id ? { ...r, hits: r['hits'] + 1 } : r));
    }
&lt;/script&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'ssource-c1')
    @endblock
