@addCssLink('/static/saola/market.css')

@vars($symbol = '', $label = '', $base = '', $source = '', $generatedAt = '', $candles = [], $ticker = [], $book = [], $symbols = [], $sparkline = '', $lastText = '', $changeText = '', $highText = '', $lowText = '', $volumeText = '', $risingSeed = true)
@useState($activeSymbol, $symbol)
@useState($activeLabel, $label)
@useState($priceText, $lastText)
@useState($deltaText, $changeText)
@useState($rising, $risingSeed)
@useState($deltaUp, $risingSeed)
@useState($feedSource, $source)
@useState($chartReady, false)
@useState($busy, false)
@useState($trades, [])
@useState($bids, $book['bids'])
@useState($asks, $book['asks'])
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@await
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.market_page.meta.title'))
    @section('meta:description', trans('site.market_page.meta.description'))
    @section('meta:keywords', 'market realtime demo, bieu do gia, order book, crypto stock ticker, saola realtime lab')

    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11'])>{{ trans('site.market_page.hero.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2'])>@startMarker('output', 'smain-2o1'){{ trans('site.market_page.hero.title', ['base' => $base]) }}@endMarker('output', 'smain-2o1')</h1>

        <div @class([$__VIEW_ID__ . '-smain-3', 'mk-head'])>
            <div @class([$__VIEW_ID__ . '-smain-31', 'mk-switch']) @attr(['role' => 'group', 'aria-label' => trans('site.market_page.pair_select_aria')])>
                @startMarker('reactive', 'smain-31l1', ['stateKey' => ['symbols'], 'type' => 'foreach'])
                @foreach($symbols as $item)
<button @class([$__VIEW_ID__ . "-smain-31l11-{$item['code']}", 'mk-chip', 'is-on'=> $activeSymbol === $item['code']]) @attr(['type' => 'button']) @disabled($busy)>@startMarker('output', "smain-31l11o1-{$item['code']}"){{ $item['label'] }}@endMarker('output', "smain-31l11o1-{$item['code']}")</button>
@endforeach
@endMarker('reactive', 'smain-31l1')
            </div>

            <div @class([$__VIEW_ID__ . '-smain-32', 'mk-price'])>
                <strong @class([$__VIEW_ID__ . '-smain-321', 'mk-last', 'up'=> $rising, 'down'=> !$rising])>@startMarker('output', 'smain-321o1'){{ $priceText }}@endMarker('output', 'smain-321o1')</strong>
                <span @class([$__VIEW_ID__ . '-smain-322', 'mk-delta', 'up'=> $deltaUp, 'down'=> !$deltaUp])>@startMarker('output', 'smain-322o1'){{ $deltaText }}@endMarker('output', 'smain-322o1')%</span>
            </div>
        </div>

        <p @class([$__VIEW_ID__ . '-smain-4', 'mk-source'])>
            {{ trans('site.market_page.source_label') }}: <strong @class([$__VIEW_ID__ . '-smain-41'])>@startMarker('output', 'smain-41o1'){{ $feedSource }}@endMarker('output', 'smain-41o1')</strong> · {{ trans('site.market_page.snapshot_at') }} @startMarker('output', 'smain-4o1'){{ $generatedAt }}@endMarker('output', 'smain-4o1')
            @startMarker('reactive', 'smain-4r1', ['stateKey' => ['chartReady'], 'type' => 'if'])
            @if(!$chartReady)
<em @class([$__VIEW_ID__ . '-smain-4r1k11'])> · {{ trans('site.market_page.loading_chart_lib') }}</em>
@endif
@endMarker('reactive', 'smain-4r1')
        </p>

        <div @class([$__VIEW_ID__ . '-smain-5', 'mk-chart-wrap'])>
            {{-- Node của THƯ VIỆN: template để rỗng và không bao giờ đặt vùng
                 reactive vào trong. Framework tạo nó rồi thôi, nên hydrate và CSR
                 cùng một điểm bắt đầu; lightweight-charts tiếp quản sau mount. --}}
            <div @class([$__VIEW_ID__ . '-smain-51', 'mk-chart']) @attr(['data-chart-host' => true])></div>

            {{-- Dự phòng SSR nằm ở node ANH EM chứ không nằm trong node trên —
                 hai bên cùng một parent là giành nhau. Xem được cả khi tắt JS. --}}
            @startMarker('reactive', 'smain-5r1', ['stateKey' => ['chartReady'], 'type' => 'if'])
            @if(!$chartReady)
<figure @class([$__VIEW_ID__ . '-smain-5r1k11', 'mk-spark']) @attr(['aria-label' => trans('site.market_page.sparkline_aria')])>
                <svg @class([$__VIEW_ID__ . '-smain-5r1k111']) @attr(['viewBox' => '0 0 640 120', 'preserveAspectRatio' => 'none', 'role' => 'img'])>
                    <polyline @class([$__VIEW_ID__ . '-smain-5r1k1111']) @attr(['points' => $sparkline, 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.5']) />
                </svg>
                <figcaption @class([$__VIEW_ID__ . '-smain-5r1k112'])>{{ trans('site.market_page.sparkline_caption') }}</figcaption>
            </figure>
@endif
@endMarker('reactive', 'smain-5r1')
        </div>

        <div @class([$__VIEW_ID__ . '-smain-6', 'mk-grid'])>
            <section @class([$__VIEW_ID__ . '-smain-61', 'mk-panel'])>
                <h2 @class([$__VIEW_ID__ . '-smain-611'])>{{ trans('site.market_page.hero.order_book') }}</h2>
                <table @class([$__VIEW_ID__ . '-smain-612', 'mk-table'])>
                    <tbody @class([$__VIEW_ID__ . '-smain-6121'])>
                        @startMarker('reactive', 'smain-6121l1', ['stateKey' => ['asks'], 'type' => 'foreach'])
                        @foreach($asks as $row)
<tr @class([$__VIEW_ID__ . "-smain-6121l11-{$row['priceText']}", 'ask'])><td @class([$__VIEW_ID__ . "-smain-6121l111-{$row['priceText']}"])>@startMarker('output', "smain-6121l111o1-{$row['priceText']}"){{ $row['priceText'] }}@endMarker('output', "smain-6121l111o1-{$row['priceText']}")</td><td @class([$__VIEW_ID__ . "-smain-6121l112-{$row['priceText']}"])>@startMarker('output', "smain-6121l112o1-{$row['priceText']}"){{ $row['amountText'] }}@endMarker('output', "smain-6121l112o1-{$row['priceText']}")</td></tr>
@endforeach
@endMarker('reactive', 'smain-6121l1')
                        <tr @class([$__VIEW_ID__ . '-smain-61211', 'mk-spread'])><td @class([$__VIEW_ID__ . '-smain-612111']) @attr(['colspan' => '2'])>@startMarker('output', 'smain-612111o1'){{ $priceText }}@endMarker('output', 'smain-612111o1')</td></tr>
                        @startMarker('reactive', 'smain-6121l2', ['stateKey' => ['bids'], 'type' => 'foreach'])
                        @foreach($bids as $row)
<tr @class([$__VIEW_ID__ . "-smain-6121l21-{$row['priceText']}", 'bid'])><td @class([$__VIEW_ID__ . "-smain-6121l211-{$row['priceText']}"])>@startMarker('output', "smain-6121l211o1-{$row['priceText']}"){{ $row['priceText'] }}@endMarker('output', "smain-6121l211o1-{$row['priceText']}")</td><td @class([$__VIEW_ID__ . "-smain-6121l212-{$row['priceText']}"])>@startMarker('output', "smain-6121l212o1-{$row['priceText']}"){{ $row['amountText'] }}@endMarker('output', "smain-6121l212o1-{$row['priceText']}")</td></tr>
@endforeach
@endMarker('reactive', 'smain-6121l2')
                    </tbody>
                </table>
            </section>

            <section @class([$__VIEW_ID__ . '-smain-62', 'mk-panel'])>
                <h2 @class([$__VIEW_ID__ . '-smain-621'])>{{ trans('site.market_page.hero.recent_trades') }}</h2>
                @startMarker('reactive', 'smain-62r1', ['stateKey' => ['trades'], 'type' => 'if'])
                @if(count($trades) === 0)
<p @class([$__VIEW_ID__ . '-smain-62r1k11', 'mk-empty'])>{{ trans('site.market_page.hero.waiting_ticks') }}</p>
                @else
<table @class([$__VIEW_ID__ . '-smain-62r1k21', 'mk-table'])>
                    <tbody @class([$__VIEW_ID__ . '-smain-62r1k211'])>
                        @startMarker('reactive', 'smain-62r1k211l1', ['stateKey' => ['trades'], 'type' => 'foreach'])
                        @foreach($trades as $row)
<tr @class([$__VIEW_ID__ . "-smain-62r1k211l11-{$row['id']}", 'buy'=> $row['buy'], 'sell'=> !$row['buy']])>
                            <td @class([$__VIEW_ID__ . "-smain-62r1k211l111-{$row['id']}"])>@startMarker('output', "smain-62r1k211l111o1-{$row['id']}"){{ $row['at'] }}@endMarker('output', "smain-62r1k211l111o1-{$row['id']}")</td>
                            <td @class([$__VIEW_ID__ . "-smain-62r1k211l112-{$row['id']}"])>@startMarker('output', "smain-62r1k211l112o1-{$row['id']}"){{ $row['priceText'] }}@endMarker('output', "smain-62r1k211l112o1-{$row['id']}")</td>
                            <td @class([$__VIEW_ID__ . "-smain-62r1k211l113-{$row['id']}"])>@startMarker('output', "smain-62r1k211l113o1-{$row['id']}"){{ $row['amountText'] }}@endMarker('output', "smain-62r1k211l113o1-{$row['id']}")</td>
                        </tr>
@endforeach
@endMarker('reactive', 'smain-62r1k211l1')
                    </tbody>
                </table>
@endif
@endMarker('reactive', 'smain-62r1')
            </section>

            <section @class([$__VIEW_ID__ . '-smain-63', 'mk-panel'])>
                <h2 @class([$__VIEW_ID__ . '-smain-631'])>{{ trans('site.market_page.hero.stats_24h') }}</h2>
                <dl @class([$__VIEW_ID__ . '-smain-632', 'mk-stats'])>
                    <div @class([$__VIEW_ID__ . '-smain-6321'])><dt @class([$__VIEW_ID__ . '-smain-63211'])>{{ trans('site.market_page.hero.high') }}</dt><dd @class([$__VIEW_ID__ . '-smain-63212'])>@startMarker('output', 'smain-63212o1'){{ $highText }}@endMarker('output', 'smain-63212o1')</dd></div>
                    <div @class([$__VIEW_ID__ . '-smain-6322'])><dt @class([$__VIEW_ID__ . '-smain-63221'])>{{ trans('site.market_page.hero.low') }}</dt><dd @class([$__VIEW_ID__ . '-smain-63222'])>@startMarker('output', 'smain-63222o1'){{ $lowText }}@endMarker('output', 'smain-63222o1')</dd></div>
                    <div @class([$__VIEW_ID__ . '-smain-6323'])><dt @class([$__VIEW_ID__ . '-smain-63231'])>{{ trans('site.market_page.hero.volume') }}</dt><dd @class([$__VIEW_ID__ . '-smain-63232'])>@startMarker('output', 'smain-63232o1'){{ $volumeText }}@endMarker('output', 'smain-63232o1')</dd></div>
                    <div @class([$__VIEW_ID__ . '-smain-6324'])><dt @class([$__VIEW_ID__ . '-smain-63241'])>{{ trans('site.market_page.preloaded_candles') }}</dt><dd @class([$__VIEW_ID__ . '-smain-63242'])>@startMarker('output', 'smain-63242o1'){{ count($candles) }}@endMarker('output', 'smain-63242o1')</dd></div>
                </dl>
            </section>
        </div>
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1'])>{{ trans('site.market_page.hero.aside_title') }}</h2>
        <ul @class([$__VIEW_ID__ . '-saside-2', 'check-list'])>
            <li @class([$__VIEW_ID__ . '-saside-21'])>@startMarker('output', 'saside-21o1'){!! trans('site.market_page.aside_item1') !!}@endMarker('output', 'saside-21o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-22'])>@startMarker('output', 'saside-22o1'){!! trans('site.market_page.aside_item2') !!}@endMarker('output', 'saside-22o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-23'])>@startMarker('output', 'saside-23o1'){!! trans('site.market_page.aside_item3') !!}@endMarker('output', 'saside-23o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-24'])>@startMarker('output', 'saside-24o1'){!! trans('site.market_page.aside_item4') !!}@endMarker('output', 'saside-24o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-25'])>@startMarker('output', 'saside-25o1'){!! trans('site.market_page.aside_item5') !!}@endMarker('output', 'saside-25o1')</li>
        </ul>
        <p @class([$__VIEW_ID__ . '-saside-3', 'await-demo-note'])>
            {{ trans('site.market_page.aside_footer_note') }}
        </p>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 'lab-source-title'])>{{ trans('site.market_page.hero.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 'lab-source-note'])>{{ trans('site.market_page.hero.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&#64;vars(symbol = '', candles = [], ticker = [])
&#64;await

&#64;states({ activeSymbol: symbol, priceText: lastText })

&lt;template&gt;
    &#64;foreach(symbols as item)
        &lt;button &#64;class({'is-active': activeSymbol === item['code']})
                &#64;click(select(item['code']))&gt;{{ item['label'] }}&lt;/button&gt;
    &#64;endforeach

    &lt;strong&gt;{{ priceText }}&lt;/strong&gt;
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'ssource-c1')
    @endblock
