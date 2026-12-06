@addCssLink('/static/saola/tag-directives.css')

@useState($mode, 'a')
@useState($n, 0)
@useState($rows, [
            [ 'id'=> 'r1', 'name'=> 'Hàng một', 'on'=> true ],
            [ 'id'=> 'r2', 'name'=> 'Hàng hai', 'on'=> false ],
            [ 'id'=> 'r3', 'name'=> 'Hàng ba', 'on'=> true ]
        ])
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.tagdirectives_page.meta.title'))
    @section('meta:description', trans('site.tagdirectives_page.meta.description'))
    @section('meta:keywords', trans('site.tagdirectives_page.meta.keywords'))

    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11'])>{{ trans('site.tagdirectives_page.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2'])>{{ trans('site.tagdirectives_page.heading') }}</h1>
        <p @class([$__VIEW_ID__ . '-smain-3', 'kb-lead'])>
            @startMarker('output', 'smain-3o1'){!! trans('site.tagdirectives_page.lead') !!}@endMarker('output', 'smain-3o1')
        </p>

        <div @class([$__VIEW_ID__ . '-smain-4', 'td-toolbar'])>
            <div @class([$__VIEW_ID__ . '-smain-41', 'td-control-group'])>
                <span @class([$__VIEW_ID__ . '-smain-411', 'td-group-label'])>{{ trans('site.tagdirectives_page.select_mode') }}</span>
                <div @class([$__VIEW_ID__ . '-smain-412', 'td-segmented'])>
                    <button @class([$__VIEW_ID__ . '-smain-4121', 'td-seg-btn'=> true, 'is-active'=> $mode === 'a']) @attr(['id' => 'btn-a', 'type' => 'button'])>
                        <span @class([$__VIEW_ID__ . '-smain-41211'])>mode = a</span>
                    </button>
                    <button @class([$__VIEW_ID__ . '-smain-4122', 'td-seg-btn'=> true, 'is-active'=> $mode === 'b']) @attr(['id' => 'btn-b', 'type' => 'button'])>
                        <span @class([$__VIEW_ID__ . '-smain-41221'])>mode = b</span>
                    </button>
                    <button @class([$__VIEW_ID__ . '-smain-4123', 'td-seg-btn'=> true, 'is-active'=> $mode === 'x']) @attr(['id' => 'btn-x', 'type' => 'button'])>
                        <span @class([$__VIEW_ID__ . '-smain-41231'])>mode = x</span>
                    </button>
                </div>
            </div>

            <div @class([$__VIEW_ID__ . '-smain-42', 'td-control-group'])>
                <span @class([$__VIEW_ID__ . '-smain-421', 'td-group-label'])>{{ trans('site.tagdirectives_page.actions') }}</span>
                <div @class([$__VIEW_ID__ . '-smain-422', 'td-actions'])>
                    <button @class([$__VIEW_ID__ . '-smain-4221', 'td-btn']) @attr(['id' => 'btn-bump', 'type' => 'button'])>
                        <span @class([$__VIEW_ID__ . '-smain-42211'])>{{ trans('site.tagdirectives_page.btn_bump') }}</span>
                    </button>
                    <button @class([$__VIEW_ID__ . '-smain-4222', 'td-btn']) @attr(['id' => 'btn-toggle', 'type' => 'button'])>
                        <span @class([$__VIEW_ID__ . '-smain-42221'])>{{ trans('site.tagdirectives_page.btn_toggle') }}</span>
                    </button>
                </div>
            </div>

            <div @class([$__VIEW_ID__ . '-smain-43', 'td-status-pill'])>
                <span @class([$__VIEW_ID__ . '-smain-431'])>mode = <b @class([$__VIEW_ID__ . '-smain-4311']) @attr(['id' => 'out-mode'])>@startMarker('output', 'smain-4311o1'){{ $mode }}@endMarker('output', 'smain-4311o1')</b></span>
                <span @class([$__VIEW_ID__ . '-smain-432', 'td-status-sep'])>·</span>
                <span @class([$__VIEW_ID__ . '-smain-433'])>n = <b @class([$__VIEW_ID__ . '-smain-4331']) @attr(['id' => 'out-n'])>@startMarker('output', 'smain-4331o1'){{ $n }}@endMarker('output', 'smain-4331o1')</b></span>
            </div>
        </div>

        <div @class([$__VIEW_ID__ . '-smain-5', 'td-grid'])>
            <div @class([$__VIEW_ID__ . '-smain-51', 'td-col-wrap'])>
                <header @class([$__VIEW_ID__ . '-smain-511', 'td-col-header'])>
                    <span @class([$__VIEW_ID__ . '-smain-5111', 'badge-alt'])>{{ trans('site.tagdirectives_page.badge_block') }}</span>
                </header>

                <section @class([$__VIEW_ID__ . '-smain-512', 'td-col']) @attr(['id' => 'viaBlock'])>
                    <h2 @class([$__VIEW_ID__ . '-smain-5121'])>&#64;if / &#64;switch / &#64;foreach</h2>

                    @startMarker('reactive', 'smain-512r1', ['stateKey' => ['mode'], 'type' => 'if'])
                    @if($mode === 'a')
                    <p @class([$__VIEW_ID__ . '-smain-512r1k11', 'td-branch'])>{{ trans('site.tagdirectives_page.branch_a') }}</p>
                    @elseif($mode === 'b')
                    <p @class([$__VIEW_ID__ . '-smain-512r1k21', 'td-branch'])>{{ trans('site.tagdirectives_page.branch_b') }}</p>
                    @else
                    <p @class([$__VIEW_ID__ . '-smain-512r1k31', 'td-branch'])>{{ trans('site.tagdirectives_page.branch_other') }}</p>
                    @endif
                    @endMarker('reactive', 'smain-512r1')

                    <div @class([$__VIEW_ID__ . '-smain-5122', 'td-tabs'])>
                        @startMarker('reactive', 'smain-5122r1', ['stateKey' => ['mode'], 'type' => 'switch'])
                        @switch($mode)
                        @case('a')
                        <span @class([$__VIEW_ID__ . '-smain-5122r1k11', 'td-tab'])>{{ trans('site.tagdirectives_page.tab_a') }}</span>
                        @break
                        @case('b')
                        <span @class([$__VIEW_ID__ . '-smain-5122r1k21', 'td-tab'])>{{ trans('site.tagdirectives_page.tab_b') }}</span>
                        @break
                        @default
                        <span @class([$__VIEW_ID__ . '-smain-5122r1k31', 'td-tab'])>{{ trans('site.tagdirectives_page.tab_default') }}</span>
                        @endswitch
                        @endMarker('reactive', 'smain-5122r1')
                    </div>

                    <ul @class([$__VIEW_ID__ . '-smain-5123', 'td-list'])>
                        @startMarker('reactive', 'smain-5123l1', ['stateKey' => ['rows'], 'type' => 'foreach'])
                        @foreach($rows as $row)
                        <li @class([$__VIEW_ID__ . "-smain-5123l11-{$row['id']}", 'td-row'])>
                            <span @class([$__VIEW_ID__ . "-smain-5123l111-{$row['id']}"])>@startMarker('output', "smain-5123l111o1-{$row['id']}"){{ $row['name'] }}@endMarker('output', "smain-5123l111o1-{$row['id']}")</span>
                            @startMarker('reactive', "smain-5123l11r1-{$row['id']}", ['stateKey' => [], 'type' => 'if'])
                            @if($row['on'])
                            <b @class([$__VIEW_ID__ . "-smain-5123l11r1k11-{$row['id']}", 'td-flag'])>@startMarker('output', "smain-5123l11r1k11o1-{$row['id']}"){{ trans('site.tagdirectives_page.flag_on') }}@endMarker('output', "smain-5123l11r1k11o1-{$row['id']}")</b>
                            @endif
                            @endMarker('reactive', "smain-5123l11r1-{$row['id']}")
                        </li>
                        @endforeach
                        @endMarker('reactive', 'smain-5123l1')
                    </ul>

                    <p @class([$__VIEW_ID__ . '-smain-5124', 'td-count'])>
                        @startMarker('reactive', 'smain-5124l1', ['stateKey' => ['n'], 'type' => 'for'])
                        @for($i = 0; $i < $n; $i++)
                        <i @class([$__VIEW_ID__ . "-smain-5124l11-{$i}", 'td-dot'])>•</i>
                        @endfor
                        @endMarker('reactive', 'smain-5124l1')
                    </p>
                </section>

                <div @class([$__VIEW_ID__ . '-smain-513', 'td-demo-code'])>
                    <span @class([$__VIEW_ID__ . '-smain-5131', 'dc-code-label'])>{{ trans('site.tagdirectives_page.source_block_label') }}</span>
                    @startMarker('component', 'smain-513c1')
                    @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&lt;template&gt;
    {{-- 1. Rẽ nhánh @if --}}
    &#64;if(mode === 'a')
        &lt;p class="td-branch"&gt;nhánh A&lt;/p&gt;
    &#64;elseif(mode === 'b')
        &lt;p class="td-branch"&gt;nhánh B&lt;/p&gt;
    &#64;else
        &lt;p class="td-branch"&gt;nhánh khác&lt;/p&gt;
    &#64;endif

    {{-- 2. Chọn nhánh @switch --}}
    &lt;div class="td-tabs"&gt;
        &#64;switch(mode)
            &#64;case('a')
                &lt;span class="td-tab"&gt;tab A&lt;/span&gt;
                &#64;break
            &#64;case('b')
                &lt;span class="td-tab"&gt;tab B&lt;/span&gt;
                &#64;break
            &#64;default
                &lt;span class="td-tab"&gt;tab mặc định&lt;/span&gt;
        &#64;endswitch
    &lt;/div&gt;

    {{-- 3. Vòng lặp @foreach có @key --}}
    &lt;ul class="td-list"&gt;
        &#64;foreach(rows as row)
            &#64;key(row['id'])
            &lt;li class="td-row"&gt;
                &lt;span&gt;{{ row['name'] }}&lt;/span&gt;
                &#64;if(row['on'])
                    &lt;b class="td-flag"&gt;bật&lt;/b&gt;
                &#64;endif
            &lt;/li&gt;
        &#64;endforeach
    &lt;/ul&gt;

    {{-- 4. Vòng lặp @for --}}
    &lt;p class="td-count"&gt;
        &#64;for(i = 0; i &lt; n; i++)
            &lt;i class="td-dot"&gt;•&lt;/i&gt;
        &#64;endfor
    &lt;/p&gt;
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'smain-513c1')
                </div>
            </div>

            <div @class([$__VIEW_ID__ . '-smain-52', 'td-col-wrap'])>
                <header @class([$__VIEW_ID__ . '-smain-521', 'td-col-header'])>
                    <span @class([$__VIEW_ID__ . '-smain-5211', 'badge-recommended'])>{{ trans('site.tagdirectives_page.badge_tag') }}</span>
                </header>

                <section @class([$__VIEW_ID__ . '-smain-522', 'td-col', 'td-col--highlight']) @attr(['id' => 'viaTag'])>
                    <h2 @class([$__VIEW_ID__ . '-smain-5221'])>#if / #switch / #foreach</h2>

                    @startMarker('reactive', 'smain-522r1', ['stateKey' => ['mode'], 'type' => 'if'])
                    @if($mode === 'a')
<p @class([$__VIEW_ID__ . '-smain-522r1k11', 'td-branch'])>{{ trans('site.tagdirectives_page.branch_a') }}</p>
                    @elseif($mode === 'b')
<p @class([$__VIEW_ID__ . '-smain-522r1k21', 'td-branch'])>{{ trans('site.tagdirectives_page.branch_b') }}</p>
                    @else
<p @class([$__VIEW_ID__ . '-smain-522r1k31', 'td-branch'])>{{ trans('site.tagdirectives_page.branch_other') }}</p>
@endif
@endMarker('reactive', 'smain-522r1')

                    <div @class([$__VIEW_ID__ . '-smain-5222', 'td-tabs'])>
@startMarker('reactive', 'smain-5222r1', ['stateKey' => ['mode'], 'type' => 'switch'])
@switch($mode)
@case('a')
<span @class([$__VIEW_ID__ . '-smain-5222r1k11', 'td-tab'])>{{ trans('site.tagdirectives_page.tab_a') }}</span>
@break
@case('b')
<span @class([$__VIEW_ID__ . '-smain-5222r1k21', 'td-tab'])>{{ trans('site.tagdirectives_page.tab_b') }}</span>
@break
@default
<span @class([$__VIEW_ID__ . '-smain-5222r1k31', 'td-tab'])>{{ trans('site.tagdirectives_page.tab_default') }}</span>
@endswitch
@endMarker('reactive', 'smain-5222r1')
</div>

                    <ul @class([$__VIEW_ID__ . '-smain-5223', 'td-list'])>
                        @startMarker('reactive', 'smain-5223l1', ['stateKey' => ['rows'], 'type' => 'foreach'])
                        @foreach($rows as $row)
<li @class([$__VIEW_ID__ . "-smain-5223l11-{$row['id']}", 'td-row'])>
                            <span @class([$__VIEW_ID__ . "-smain-5223l111-{$row['id']}"])>@startMarker('output', "smain-5223l111o1-{$row['id']}"){{ $row['name'] }}@endMarker('output', "smain-5223l111o1-{$row['id']}")</span>
                            @startMarker('reactive', "smain-5223l11r1-{$row['id']}", ['stateKey' => [], 'type' => 'if'])
                            @if($row['on'])
<b @class([$__VIEW_ID__ . "-smain-5223l11r1k11-{$row['id']}", 'td-flag'])>@startMarker('output', "smain-5223l11r1k11o1-{$row['id']}"){{ trans('site.tagdirectives_page.flag_on') }}@endMarker('output', "smain-5223l11r1k11o1-{$row['id']}")</b>
@endif
@endMarker('reactive', "smain-5223l11r1-{$row['id']}")
                        </li>
@endforeach
@endMarker('reactive', 'smain-5223l1')
                    </ul>

                    <p @class([$__VIEW_ID__ . '-smain-5224', 'td-count'])>
                        @startMarker('reactive', 'smain-5224l1', ['stateKey' => ['n'], 'type' => 'for'])
                        @for($i = 0; $i < $n; $i++)
<i @class([$__VIEW_ID__ . "-smain-5224l11-{$i}", 'td-dot'])>•</i>
@endfor
@endMarker('reactive', 'smain-5224l1')
                    </p>
                </section>

                <div @class([$__VIEW_ID__ . '-smain-523', 'td-demo-code'])>
                    <span @class([$__VIEW_ID__ . '-smain-5231', 'dc-code-label'])>{{ trans('site.tagdirectives_page.source_tag_label') }}</span>
                    @startMarker('component', 'smain-523c1')
                    @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@verbatim
&lt;template&gt;
    {{-- 1. Rẽ nhánh #if trên thẻ --}}
    &lt;p class="td-branch" #if="mode === 'a'"&gt;nhánh A&lt;/p&gt;
    &lt;p class="td-branch" #elseif="mode === 'b'"&gt;nhánh B&lt;/p&gt;
    &lt;p class="td-branch" #else&gt;nhánh khác&lt;/p&gt;

    {{-- 2. Chọn nhánh #switch trên thẻ cha --}}
    &lt;div class="td-tabs" #switch="mode"&gt;
        &lt;span class="td-tab" #case="'a'"&gt;tab A&lt;/span&gt;
        &lt;span class="td-tab" #case="'b'"&gt;tab B&lt;/span&gt;
        &lt;span class="td-tab" #default&gt;tab mặc định&lt;/span&gt;
    &lt;/div&gt;

    {{-- 3. Vòng lặp #foreach và #key trên thẻ con --}}
    &lt;ul class="td-list"&gt;
        &lt;li class="td-row" #foreach="rows as row" #key="row['id']"&gt;
            &lt;span&gt;{{ row['name'] }}&lt;/span&gt;
            &lt;b class="td-flag" #if="row['on']"&gt;bật&lt;/b&gt;
        &lt;/li&gt;
    &lt;/ul&gt;

    {{-- 4. Vòng lặp #for trên thẻ --}}
    &lt;p class="td-count"&gt;
        &lt;i class="td-dot" #for="i = 0; i &lt; n; i++"&gt;•&lt;/i&gt;
    &lt;/p&gt;
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__1_content])
@endMarker('component', 'smain-523c1')
                </div>
            </div>
        </div>

        <div @class([$__VIEW_ID__ . '-smain-6', 'td-shared-script'])>
            <span @class([$__VIEW_ID__ . '-smain-61', 'dc-code-label'])>@startMarker('output', 'smain-61o1'){!! trans('site.tagdirectives_page.source_shared_label') !!}@endMarker('output', 'smain-61o1')</span>
            @startMarker('component', 'smain-6c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_2'))
@verbatim
&lt;script setup lang="ts"&gt;
    interface Row {
        id: string;
        name: string;
        on: boolean;
    }

    &#64;states({
        mode = 'a',
        n = 0,
        rows = [
            { id: 'r1', name: 'Hàng một', on: true },
            { id: 'r2', name: 'Hàng hai', on: false },
            { id: 'r3', name: 'Hàng ba', on: true }
        ]
    }: {
        mode: string;
        n: number;
        rows: Row[];
    })

    function pickA() { setMode('a'); }
    function pickB() { setMode('b'); }
    function pickX() { setMode('x'); }
    function bump()  { setN(n + 1); }
    function toggleFirst() {
        setRows(rows.map((r, i) => i === 0 ? { ...r, on: !r['on'] } : r));
    }
&lt;/script&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_2'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__2_content])
@endMarker('component', 'smain-6c1')
        </div>
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1'])>{{ trans('site.tagdirectives_page.aside_title') }}</h2>
        <div @class([$__VIEW_ID__ . '-saside-2', 'directive-table'])>
            <div @class([$__VIEW_ID__ . '-saside-21'])><div @class([$__VIEW_ID__ . '-saside-211', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2111'])>#if #elseif #else</code></div><span @class([$__VIEW_ID__ . '-saside-212'])>@startMarker('output', 'saside-212o1'){!! trans('site.tagdirectives_page.dt_if') !!}@endMarker('output', 'saside-212o1')</span><b @class([$__VIEW_ID__ . '-saside-213'])>{{ trans('site.tagdirectives_page.dt_if_badge') }}</b></div>
            <div @class([$__VIEW_ID__ . '-saside-22'])><div @class([$__VIEW_ID__ . '-saside-221', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2211'])>#switch #case #default</code></div><span @class([$__VIEW_ID__ . '-saside-222'])>@startMarker('output', 'saside-222o1'){!! trans('site.tagdirectives_page.dt_switch') !!}@endMarker('output', 'saside-222o1')</span><b @class([$__VIEW_ID__ . '-saside-223'])>{{ trans('site.tagdirectives_page.dt_switch_badge') }}</b></div>
            <div @class([$__VIEW_ID__ . '-saside-23'])><div @class([$__VIEW_ID__ . '-saside-231', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2311'])>#foreach #for #while</code></div><span @class([$__VIEW_ID__ . '-saside-232'])>@startMarker('output', 'saside-232o1'){!! trans('site.tagdirectives_page.dt_loop') !!}@endMarker('output', 'saside-232o1')</span><b @class([$__VIEW_ID__ . '-saside-233'])>{{ trans('site.tagdirectives_page.dt_loop_badge') }}</b></div>
            <div @class([$__VIEW_ID__ . '-saside-24'])><div @class([$__VIEW_ID__ . '-saside-241', 'dt-key'])><code @class([$__VIEW_ID__ . '-saside-2411'])>#key</code></div><span @class([$__VIEW_ID__ . '-saside-242'])>@startMarker('output', 'saside-242o1'){!! trans('site.tagdirectives_page.dt_key') !!}@endMarker('output', 'saside-242o1')</span><b @class([$__VIEW_ID__ . '-saside-243'])>{{ trans('site.tagdirectives_page.dt_key_badge') }}</b></div>
        </div>
        <p @class([$__VIEW_ID__ . '-saside-3', 'lab-note'])>
            @startMarker('output', 'saside-3o1'){!! trans('site.tagdirectives_page.aside_note') !!}@endMarker('output', 'saside-3o1')
        </p>
    @endblock
