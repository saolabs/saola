@addCssLink('/static/saola/stream.css')

@vars($backlog =  [], $perConnection = 30)
@useState($events, $backlog)
@useState($connection, 'not_connected')
@useState($live, true)
@useState($received, 0)
@useState($pending, 0)
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@await
@extends($__layout__ . 'lab')
    @section('meta:title', 'Feed Realtime qua Server-Sent Events (SSE) - Saola Lab')
    @section('meta:description', trans('site.stream_page.meta.description'))
    @section('meta:keywords', 'server-sent events saola, sse feed, realtime stream, event stream laravel, saola stream lab')

    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11'])>{{ trans('site.stream_page.hero.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2'])>{{ trans('site.stream_page.hero.title') }}</h1>
        <p @class([$__VIEW_ID__ . '-smain-3', 'sv-lead'])>
            @startMarker('output', 'smain-3o1'){!! trans('site.stream_page.lead') !!}@endMarker('output', 'smain-3o1')
        </p>

        <div @class([$__VIEW_ID__ . '-smain-4', 'sv-bar'])>
            <span @class([$__VIEW_ID__ . '-smain-41', 'sv-dot', 'is-live'=> $connection === 'receiving'])></span>
            <span @class([$__VIEW_ID__ . '-smain-42', 'sv-state'])>@startMarker('output', 'smain-42o1'){{ trans('site.stream_page.status.' + $connection) }}@endMarker('output', 'smain-42o1')</span>
            <span @class([$__VIEW_ID__ . '-smain-43', 'sv-count'])>@startMarker('output', 'smain-43o1'){{ $received }}@endMarker('output', 'smain-43o1') {{ trans('site.stream_page.events_received') }}</span>
            <button @class([$__VIEW_ID__ . '-smain-44', 'sv-btn']) @attr(['type' => 'button'])>
                @startMarker('output', 'smain-44o1'){{ $live ? trans('site.stream_page.pause') : trans('site.stream_page.resume') }}@endMarker('output', 'smain-44o1')
            </button>
        </div>

        @startMarker('reactive', 'smain-r1', ['stateKey' => ['pending'], 'type' => 'if'])
        @if($pending > 0)
<button @class([$__VIEW_ID__ . '-smain-r1k11', 'sv-new']) @attr(['type' => 'button'])>
            @startMarker('output', 'smain-r1k11o1'){{ $pending }}@endMarker('output', 'smain-r1k11o1') {{ trans('site.stream_page.new_events_up') }}
        </button>
@endif
@endMarker('reactive', 'smain-r1')

        <ul @class([$__VIEW_ID__ . '-smain-5', 'sv-feed']) @attr(['data-feed' => true])>
            @startMarker('reactive', 'smain-5l1', ['stateKey' => ['events'], 'type' => 'foreach'])
            @foreach($events as $row)
<li @class([$__VIEW_ID__ . "-smain-5l11-{$row['id']}", 'sv-item', 'k-deploy'=> $row['kind'] === 'deploy', 'k-commit'=> $row['kind'] === 'commit', 'k-test'=> $row['kind'] === 'test', 'k-alert'=> $row['kind'] === 'alert', 'k-build'=> $row['kind'] === 'build'])>
                <span @class([$__VIEW_ID__ . "-smain-5l111-{$row['id']}", 'sv-tag'])>@startMarker('output', "smain-5l111o1-{$row['id']}"){{ $row['label'] }}@endMarker('output', "smain-5l111o1-{$row['id']}")</span>
                <span @class([$__VIEW_ID__ . "-smain-5l112-{$row['id']}", 'sv-text'])><strong @class([$__VIEW_ID__ . "-smain-5l1121-{$row['id']}"])>@startMarker('output', "smain-5l1121o1-{$row['id']}"){{ $row['actor'] }}@endMarker('output', "smain-5l1121o1-{$row['id']}")</strong> @startMarker('output', "smain-5l112o1-{$row['id']}"){{ $row['text'] }}@endMarker('output', "smain-5l112o1-{$row['id']}")</span>
                <span @class([$__VIEW_ID__ . "-smain-5l113-{$row['id']}", 'sv-time'])>@startMarker('output', "smain-5l113o1-{$row['id']}"){{ $row['at'] }}@endMarker('output', "smain-5l113o1-{$row['id']}")</span>
            </li>
@endforeach
@endMarker('reactive', 'smain-5l1')
        </ul>
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1'])>{{ trans('site.stream_page.hero.aside_title') }}</h2>
        <ul @class([$__VIEW_ID__ . '-saside-2', 'check-list'])>
            <li @class([$__VIEW_ID__ . '-saside-21'])>@startMarker('output', 'saside-21o1'){!! trans('site.stream_page.aside_item1') !!}@endMarker('output', 'saside-21o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-22'])>@startMarker('output', 'saside-22o1'){!! trans('site.stream_page.aside_item2') !!}@endMarker('output', 'saside-22o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-23'])>@startMarker('output', 'saside-23o1'){!! trans('site.stream_page.aside_item3', ['count' => $perConnection]) !!}@endMarker('output', 'saside-23o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-24'])>@startMarker('output', 'saside-24o1'){!! trans('site.stream_page.aside_item4') !!}@endMarker('output', 'saside-24o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-25'])>@startMarker('output', 'saside-25o1'){!! trans('site.stream_page.aside_item5') !!}@endMarker('output', 'saside-25o1')</li>
        </ul>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 'lab-source-title'])>{{ trans('site.stream_page.hero.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 'lab-source-note'])>{{ trans('site.stream_page.hero.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&#64;vars(backlog: StreamEvent[] = [])
&#64;await

&#64;states({ events: backlog, connection: 'chưa nối', live: true })

&lt;script setup lang="ts"&gt;
    let source: EventSource | null = null;

    function started() {
        source = new EventSource('/examples/stream/events');
        source.onmessage = (e) =&gt; setEvents([JSON.parse(e.data), ...events]);
    }

    /** Không gỡ ở đây thì mỗi lượt vào lại chồng thêm một kết nối. */
    function destroyed() {
        source?.close();
        source = null;
    }
&lt;/script&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'ssource-c1')
    @endblock
