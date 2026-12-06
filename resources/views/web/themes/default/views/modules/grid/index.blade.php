@addCssLink('/static/saola/grid.css')

@vars($rows =  [], $total =  0, $totalText =  '0', $page =  1, $pages =  1, $from =  0, $to =  0, $search =  '', $status =  '', $sort =  'downloads', $dir =  'desc', $statuses =  [])
@useState($items, $rows)
@useState($query, $search)
@useState($activeStatus, $status)
@useState($sortKey, $sort)
@useState($sortDir, $dir)
@useState($pageNo, $page)
@useState($pageCount, $pages)
@useState($rangeFrom, $from)
@useState($rangeTo, $to)
@useState($countText, $totalText)
@useState($busy, false)
@useState($failed, '')
@php($canPrevious = !$busy && $pageNo > 1)
@php($canNext = !$busy && $pageNo < $pageCount)
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@await
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.grid_page.meta.title'))
    @section('meta:description', trans('site.grid_page.meta.description'))
    @section('meta:keywords', trans('site.grid_page.meta.keywords'))

    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11'])>{{ trans('site.grid_page.hero.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2'])>{{ trans('site.grid_page.hero.title') }}</h1>
        <p @class([$__VIEW_ID__ . '-smain-3', 'gr-lead'])>
            @startMarker('output', 'smain-3o1'){!! trans('site.grid_page.hero.lead') !!}@endMarker('output', 'smain-3o1')
        </p>

        <div @class([$__VIEW_ID__ . '-smain-4', 'gr-controls'])>
            <input @class([$__VIEW_ID__ . '-smain-41', 'gr-search']) @attr(['type' => 'search', 'placeholder' => trans('site.grid_page.search_ph'), 'aria-label' => trans('site.grid_page.search_aria')]) @bind($query)>

            <div @class([$__VIEW_ID__ . '-smain-42', 'gr-filters']) @attr(['role' => 'group', 'aria-label' => trans('site.grid_page.filter_status_aria')])>
                <button @class([$__VIEW_ID__ . '-smain-421', 'gr-chip', 'is-on'=> $activeStatus === '']) @attr(['type' => 'button'])>{{ trans('site.grid_page.filter_all') }}</button>
                @startMarker('reactive', 'smain-42l1', ['stateKey' => ['statuses'], 'type' => 'foreach'])
                @foreach($statuses as $item)
<button @class([$__VIEW_ID__ . "-smain-42l11-{$item['key']}", 'gr-chip', 'is-on'=> $activeStatus === $item['key']]) @attr(['type' => 'button'])>@startMarker('output', "smain-42l11o1-{$item['key']}"){{ $item['label'] }}@endMarker('output', "smain-42l11o1-{$item['key']}")</button>
@endforeach
@endMarker('reactive', 'smain-42l1')
            </div>
        </div>

        @startMarker('reactive', 'smain-r1', ['stateKey' => ['failed'], 'type' => 'if'])
        @if($failed !== '')
<p @class([$__VIEW_ID__ . '-smain-r1k11', 'gr-error']) @attr(['role' => 'alert'])>@startMarker('output', 'smain-r1k11o1'){{ $failed }}@endMarker('output', 'smain-r1k11o1')</p>
@endif
@endMarker('reactive', 'smain-r1')

        <div @class([$__VIEW_ID__ . '-smain-5', 'gr-wrap', 'is-busy'=> $busy])>
            <table @class([$__VIEW_ID__ . '-smain-51', 'gr-table'])>
                <thead @class([$__VIEW_ID__ . '-smain-511'])>
                    <tr @class([$__VIEW_ID__ . '-smain-5111'])>
                        <th @class([$__VIEW_ID__ . '-smain-51111'])><button @class([$__VIEW_ID__ . '-smain-511111', 'gr-sort']) @attr(['type' => 'button'])>{{ trans('site.grid_page.col_name') }} @startMarker('output', 'smain-511111o1'){{ $sortKey === 'name' ? ($sortDir === 'asc' ? '▲' : '▼') : '' }}@endMarker('output', 'smain-511111o1')</button></th>
                        <th @class([$__VIEW_ID__ . '-smain-51112'])><button @class([$__VIEW_ID__ . '-smain-511121', 'gr-sort']) @attr(['type' => 'button'])>{{ trans('site.grid_page.col_downloads') }} @startMarker('output', 'smain-511121o1'){{ $sortKey === 'downloads' ? ($sortDir === 'asc' ? '▲' : '▼') : '' }}@endMarker('output', 'smain-511121o1')</button></th>
                        <th @class([$__VIEW_ID__ . '-smain-51113'])><button @class([$__VIEW_ID__ . '-smain-511131', 'gr-sort']) @attr(['type' => 'button'])>{{ trans('site.grid_page.col_updated') }} @startMarker('output', 'smain-511131o1'){{ $sortKey === 'updated' ? ($sortDir === 'asc' ? '▲' : '▼') : '' }}@endMarker('output', 'smain-511131o1')</button></th>
                        <th @class([$__VIEW_ID__ . '-smain-51114'])><button @class([$__VIEW_ID__ . '-smain-511141', 'gr-sort']) @attr(['type' => 'button'])>{{ trans('site.grid_page.col_status') }} @startMarker('output', 'smain-511141o1'){{ $sortKey === 'status' ? ($sortDir === 'asc' ? '▲' : '▼') : '' }}@endMarker('output', 'smain-511141o1')</button></th>
                    </tr>
                </thead>
                <tbody @class([$__VIEW_ID__ . '-smain-512'])>
                    @startMarker('reactive', 'smain-512l1', ['stateKey' => ['items'], 'type' => 'foreach'])
                    @foreach($items as $row)
<tr @class([$__VIEW_ID__ . "-smain-512l11-{$row['id']}"])>
                        <td @class([$__VIEW_ID__ . "-smain-512l111-{$row['id']}", 'gr-name'])>@startMarker('output', "smain-512l111o1-{$row['id']}"){{ $row['name'] }}@endMarker('output', "smain-512l111o1-{$row['id']}")</td>
                        <td @class([$__VIEW_ID__ . "-smain-512l112-{$row['id']}", 'gr-num'])>@startMarker('output', "smain-512l112o1-{$row['id']}"){{ $row['downloadsText'] }}@endMarker('output', "smain-512l112o1-{$row['id']}")</td>
                        <td @class([$__VIEW_ID__ . "-smain-512l113-{$row['id']}", 'gr-num'])>@startMarker('output', "smain-512l113o1-{$row['id']}"){{ $row['updated'] }}@endMarker('output', "smain-512l113o1-{$row['id']}")</td>
                        <td @class([$__VIEW_ID__ . "-smain-512l114-{$row['id']}"])><span @class([$__VIEW_ID__ . "-smain-512l1141-{$row['id']}", 'gr-tag', 'is-stable'=> $row['status'] === 'stable', 'is-beta'=> $row['status'] === 'beta', 'is-old'=> $row['status'] === 'deprecated'])>@startMarker('output', "smain-512l1141o1-{$row['id']}"){{ $row['statusText'] }}@endMarker('output', "smain-512l1141o1-{$row['id']}")</span></td>
                    </tr>
@endforeach
@endMarker('reactive', 'smain-512l1')
                </tbody>
            </table>

            @startMarker('reactive', 'smain-5r1', ['stateKey' => ['items'], 'type' => 'if'])
            @if(count($items) === 0)
<p @class([$__VIEW_ID__ . '-smain-5r1k11', 'gr-empty'])>{{ trans('site.grid_page.empty') }}</p>
@endif
@endMarker('reactive', 'smain-5r1')
        </div>

        <div @class([$__VIEW_ID__ . '-smain-6', 'gr-foot'])>
            <p @class([$__VIEW_ID__ . '-smain-61', 'gr-range'])>@startMarker('output', 'smain-61o1'){{ $rangeFrom }}@endMarker('output', 'smain-61o1')–@startMarker('output', 'smain-61o2'){{ $rangeTo }}@endMarker('output', 'smain-61o2') {{ trans('site.common.of') }} @startMarker('output', 'smain-61o3'){{ $countText }}@endMarker('output', 'smain-61o3') {{ trans('site.grid_page.col_name') }}</p>
            <div @class([$__VIEW_ID__ . '-smain-62', 'gr-pager'])>
                <button @class([$__VIEW_ID__ . '-smain-621', 'gr-chip']) @attr(['type' => 'button']) @disabled(!$canPrevious)>{{ trans('site.grid_page.prev') }}</button>
                <span @class([$__VIEW_ID__ . '-smain-622', 'gr-page'])>{{ trans('site.grid_page.page_label') }} @startMarker('output', 'smain-622o1'){{ $pageNo }}@endMarker('output', 'smain-622o1') / @startMarker('output', 'smain-622o2'){{ $pageCount }}@endMarker('output', 'smain-622o2')</span>
                <button @class([$__VIEW_ID__ . '-smain-623', 'gr-chip']) @attr(['type' => 'button']) @disabled(!$canNext)>{{ trans('site.grid_page.next') }}</button>
            </div>
        </div>
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1'])>{{ trans('site.grid_page.aside_title') }}</h2>
        <ul @class([$__VIEW_ID__ . '-saside-2', 'check-list'])>
            <li @class([$__VIEW_ID__ . '-saside-21'])>@startMarker('output', 'saside-21o1'){!! trans('site.grid_page.aside_item1') !!}@endMarker('output', 'saside-21o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-22'])>@startMarker('output', 'saside-22o1'){!! trans('site.grid_page.aside_item2') !!}@endMarker('output', 'saside-22o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-23'])>@startMarker('output', 'saside-23o1'){!! trans('site.grid_page.aside_item3') !!}@endMarker('output', 'saside-23o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-24'])>@startMarker('output', 'saside-24o1'){!! trans('site.grid_page.aside_item4') !!}@endMarker('output', 'saside-24o1')</li>
        </ul>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 'lab-source-title'])>{{ trans('site.grid_page.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 'lab-source-note'])>{{ trans('site.grid_page.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&#64;vars(rows: GridRow[] = [], total: number = 0, page: number = 1)
&#64;await

&#64;states({ items: rows, query: search, activeStatus: status })

&lt;template&gt;
    &lt;input type="search" &#64;bind(query) &#64;input(reload())&gt;

    &#64;foreach(items as row)
        &#64;key(row['id'])
        &lt;tr&gt;&lt;td&gt;{{ row['name'] }}&lt;/td&gt;&lt;td&gt;{{ row['downloads'] }}&lt;/td&gt;&lt;/tr&gt;
    &#64;endforeach
&lt;/template&gt;
            @endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'ssource-c1')
    @endblock
