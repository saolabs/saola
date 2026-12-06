@addCssLink('/static/saola/emit.css')

@vars($rows =  [])
@useState($picked, 0)
@useState($note, trans('site.emit_page.empty_note'))
@useState($bumps, 0)
@useState($tags, '')
@useState($log, [])
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block', 'emitrow' => $__module__ . 'emit.row', 'emitgroup' => $__module__ . 'emit.group']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@await
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.emit_page.meta.title'))
    @section('meta:description', trans('site.emit_page.meta.description'))
    @section('meta:keywords', trans('site.emit_page.meta.keywords'))

    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11'])>{{ trans('site.emit_page.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2'])>{{ trans('site.emit_page.heading') }}</h1>
        <p @class([$__VIEW_ID__ . '-smain-3', 'kb-lead'])>
            @startMarker('output', 'smain-3o1'){!! trans('site.emit_page.lead') !!}@endMarker('output', 'smain-3o1')
        </p>

        <dl @class([$__VIEW_ID__ . '-smain-4', 'em-readout'])>
            <div @class([$__VIEW_ID__ . '-smain-41', 'em-readout-card'])>
                <dt @class([$__VIEW_ID__ . '-smain-411'])><span @class([$__VIEW_ID__ . '-smain-4111', 'em-icon'])>🎯</span> picked</dt>
                <dd @class([$__VIEW_ID__ . '-smain-412']) @attr(['id' => 'out-picked'])>@startMarker('output', 'smain-412o1'){{ $picked }}@endMarker('output', 'smain-412o1')</dd>
            </div>
            <div @class([$__VIEW_ID__ . '-smain-42', 'em-readout-card'])>
                <dt @class([$__VIEW_ID__ . '-smain-421'])><span @class([$__VIEW_ID__ . '-smain-4211', 'em-icon'])>📝</span> note</dt>
                <dd @class([$__VIEW_ID__ . '-smain-422']) @attr(['id' => 'out-note'])>@startMarker('output', 'smain-422o1'){{ $note }}@endMarker('output', 'smain-422o1')</dd>
            </div>
            <div @class([$__VIEW_ID__ . '-smain-43', 'em-readout-card'])>
                <dt @class([$__VIEW_ID__ . '-smain-431'])><span @class([$__VIEW_ID__ . '-smain-4311', 'em-icon'])>⚡</span> bumps</dt>
                <dd @class([$__VIEW_ID__ . '-smain-432']) @attr(['id' => 'out-bumps'])>@startMarker('output', 'smain-432o1'){{ $bumps }}@endMarker('output', 'smain-432o1')</dd>
            </div>
            <div @class([$__VIEW_ID__ . '-smain-44', 'em-readout-card'])>
                <dt @class([$__VIEW_ID__ . '-smain-441'])><span @class([$__VIEW_ID__ . '-smain-4411', 'em-icon'])>🏷️</span> tags</dt>
                <dd @class([$__VIEW_ID__ . '-smain-442']) @attr(['id' => 'out-tags'])>@startMarker('output', 'smain-442o1'){{ $tags }}@endMarker('output', 'smain-442o1')</dd>
            </div>
        </dl>

        <div @class([$__VIEW_ID__ . '-smain-5', 'em-cols'])>
            <section @class([$__VIEW_ID__ . '-smain-51', 'em-col']) @attr(['id' => 'viaTag'])>
                <header @class([$__VIEW_ID__ . '-smain-511', 'em-col-head'])>
                    <span @class([$__VIEW_ID__ . '-smain-5111', 'em-col-tag', 'tag-orange'])>{{ trans('site.emit_page.tag_comp') }}</span>
                    <h2 @class([$__VIEW_ID__ . '-smain-5112'])>{{ trans('site.emit_page.tag_comp') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-5113', 'em-col-sub'])>@startMarker('output', 'smain-5113o1'){!! trans('site.emit_page.tag_comp_sub') !!}@endMarker('output', 'smain-5113o1')</p>
                </header>
                <ul @class([$__VIEW_ID__ . '-smain-512', 'em-list'])>
                    @startMarker('reactive', 'smain-512l1', ['stateKey' => ['rows'], 'type' => 'foreach'])
                    @foreach($rows as $row)
@startMarker('component', "smain-512l1c1-{$row['id']}")
@include($__module__ . 'emit.row', ['row' => $row, 'origin' => "tag"])
@endMarker('component', "smain-512l1c1-{$row['id']}")
@endforeach
@endMarker('reactive', 'smain-512l1')
                </ul>
            </section>

            <section @class([$__VIEW_ID__ . '-smain-52', 'em-col']) @attr(['id' => 'viaGrandchild'])>
                <header @class([$__VIEW_ID__ . '-smain-521', 'em-col-head'])>
                    <span @class([$__VIEW_ID__ . '-smain-5211', 'em-col-tag', 'tag-green'])>{{ trans('site.emit_page.tag_middle') }}</span>
                    <h2 @class([$__VIEW_ID__ . '-smain-5212'])>{{ trans('site.emit_page.tag_middle_title') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-5213', 'em-col-sub'])>@startMarker('output', 'smain-5213o1'){!! trans('site.emit_page.tag_middle_sub') !!}@endMarker('output', 'smain-5213o1')</p>
                </header>
                @startMarker('component', 'smain-52c1')
                @include($__module__ . 'emit.group', ['rows' => $rows, 'origin' => "grandchild"])
                @endMarker('component', 'smain-52c1')
            </section>

            <section @class([$__VIEW_ID__ . '-smain-53', 'em-col']) @attr(['id' => 'viaInclude'])>
                <header @class([$__VIEW_ID__ . '-smain-531', 'em-col-head'])>
                    <span @class([$__VIEW_ID__ . '-smain-5311', 'em-col-tag', 'tag-blue'])>{{ trans('site.emit_page.tag_include') }}</span>
                    <h2 @class([$__VIEW_ID__ . '-smain-5312'])>{{ trans('site.emit_page.tag_include_title') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-5313', 'em-col-sub'])>{{ trans('site.emit_page.tag_include_sub') }}</p>
                </header>
                <ul @class([$__VIEW_ID__ . '-smain-532', 'em-list'])>
                    @startMarker('reactive', 'smain-532l1', ['stateKey' => ['rows'], 'type' => 'foreach'])
                    @foreach($rows as $row)
                        @startMarker('component', "smain-532l1c1-{$row['id']}")
                        @include($__module__ . 'emit.row', ['row'=> $row, 'origin'=> 'include'])
                        @endMarker('component', "smain-532l1c1-{$row['id']}")
                    @endforeach
                    @endMarker('reactive', 'smain-532l1')
                </ul>
            </section>
        </div>

        <div @class([$__VIEW_ID__ . '-smain-6', 'em-log-box'])>
            <header @class([$__VIEW_ID__ . '-smain-61', 'em-log-head'])>
                <div @class([$__VIEW_ID__ . '-smain-611', 'em-terminal-dots'])>
                    <span @class([$__VIEW_ID__ . '-smain-6111', 'dot', 'red'])></span>
                    <span @class([$__VIEW_ID__ . '-smain-6112', 'dot', 'yellow'])></span>
                    <span @class([$__VIEW_ID__ . '-smain-6113', 'dot', 'green'])></span>
                </div>
                <h2 @class([$__VIEW_ID__ . '-smain-612'])>{{ trans('site.emit_page.log_title') }}</h2>
                <span @class([$__VIEW_ID__ . '-smain-613', 'em-log-counter'])>@startMarker('output', 'smain-613o1'){{ count($log) }}@endMarker('output', 'smain-613o1') {{ trans('site.emit_page.records') }}</span>
            </header>
            <ol @class([$__VIEW_ID__ . '-smain-62', 'em-log']) @attr(['id' => 'out-log'])>
                @startMarker('reactive', 'smain-62l1', ['stateKey' => ['log'], 'type' => 'foreach'])
                @foreach($log as $line)
<li @class([$__VIEW_ID__ . "-smain-62l11-{$loop->index}"])>@startMarker('output', "smain-62l11o1-{$loop->index}"){{ $line }}@endMarker('output', "smain-62l11o1-{$loop->index}")</li>
@endforeach
@endMarker('reactive', 'smain-62l1')
            </ol>
        </div>
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1'])>{{ trans('site.emit_page.aside_title') }}</h2>
        <ul @class([$__VIEW_ID__ . '-saside-2', 'check-list'])>
            <li @class([$__VIEW_ID__ . '-saside-21'])>@startMarker('output', 'saside-21o1'){!! trans('site.emit_page.item1') !!}@endMarker('output', 'saside-21o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-22'])>@startMarker('output', 'saside-22o1'){!! trans('site.emit_page.item2') !!}@endMarker('output', 'saside-22o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-23'])>@startMarker('output', 'saside-23o1'){!! trans('site.emit_page.item3') !!}@endMarker('output', 'saside-23o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-24'])>@startMarker('output', 'saside-24o1'){!! trans('site.emit_page.item4') !!}@endMarker('output', 'saside-24o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-25'])>@startMarker('output', 'saside-25o1'){!! trans('site.emit_page.item5') !!}@endMarker('output', 'saside-25o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-26'])>@startMarker('output', 'saside-26o1'){!! trans('site.emit_page.item6') !!}@endMarker('output', 'saside-26o1')</li>
        </ul>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 'lab-source-title'])>{{ trans('site.emit_page.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 'lab-source-note'])>{{ trans('site.emit_page.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
{{-- Cách 1 — thẻ component --}}
&lt;emitrow :num="num"
         &#64;edit(setPicked(event))
         &#64;pair((a, b) =&gt; setPicked(a + b))
         &#64;on('row:tagged', ({id, tag}) =&gt; addTag(id, tag)) /&gt;

{{-- Cách 2 — &#64;include, listener nằm CÙNG object data --}}
&#64;include('web.modules.emit.row', {
    num: num,
    on$edit: takeOne,
    on$close: (v) =&gt; setPicked(v + 1),
    on$pair: (a, b) =&gt; { setPicked(a); setPicked(a + b) }
})

{{-- Con phát, và ĐỌC ĐƯỢC câu trả lời của cha --}}
&lt;button &#64;click($view.emit('pick', row['id']))&gt;chọn&lt;/button&gt;
&lt;script setup&gt;
    function ask() {
        if ($view.emit('confirm', row['id']) === false) return;
        $view.emit('close', row['id']);
    }
&lt;/script&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'ssource-c1')
    @endblock
