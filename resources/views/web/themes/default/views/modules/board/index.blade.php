@addCssLink('/static/saola/board.css')

@vars($columns =  [])
@useState($board, $columns)
@useState($dragId, 0)
@useState($overColumn, '')
@useState($busy, false)
@useState($note, '')
@useState($error, '')
@useState($editingId, 0)
@useState($draftText, '')
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block', 'boardcard' => $__module__ . 'board.card']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@await
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.board_page.meta.title'))
    @section('meta:description', trans('site.board_page.meta.description'))
    @section('meta:keywords', trans('site.board_page.meta.keywords'))

    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11'])>{{ trans('site.board_page.hero.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2'])>{{ trans('site.board_page.hero.title') }}</h1>
        <p @class([$__VIEW_ID__ . '-smain-3', 'kb-lead'])>
            @startMarker('output', 'smain-3o1'){!! trans('site.board_page.hero.lead') !!}@endMarker('output', 'smain-3o1')
        </p>

        <form @class([$__VIEW_ID__ . '-smain-4', 'kb-new'])>
            <input @class([$__VIEW_ID__ . '-smain-41']) @attr(['type' => 'text', 'maxlength' => '120', 'placeholder' => trans('site.board_page.add_placeholder'), 'aria-label' => trans('site.board_page.add_aria')]) @bind($note)>
            <button @class([$__VIEW_ID__ . '-smain-42', 'kb-mini']) @attr(['type' => 'submit']) @disabled($busy || trim($note) === '')>{{ trans('site.board_page.add_button') }}</button>
        </form>

        @startMarker('reactive', 'smain-r1', ['stateKey' => ['error'], 'type' => 'if'])
        @if($error !== '')
<p @class([$__VIEW_ID__ . '-smain-r1k11', 'kb-error']) @attr(['role' => 'alert'])>@startMarker('output', 'smain-r1k11o1'){{ $error }}@endMarker('output', 'smain-r1k11o1')</p>
@endif
@endMarker('reactive', 'smain-r1')

        <div @class([$__VIEW_ID__ . '-smain-5', 'kb-board'])>
            @startMarker('reactive', 'smain-5l1', ['stateKey' => ['board'], 'type' => 'foreach'])
            @foreach($board as $col)
<section @class([$__VIEW_ID__ . "-smain-5l11-{$col['key']}", 'kb-col', 'is-over'=> $overColumn === $col['key']]) @attr(['data-col' => $col['key']])>
                <header @class([$__VIEW_ID__ . "-smain-5l111-{$col['key']}", 'kb-col-head'])>
                    <h2 @class([$__VIEW_ID__ . "-smain-5l1111-{$col['key']}"])>@startMarker('output', "smain-5l1111o1-{$col['key']}"){{ $col['label'] }}@endMarker('output', "smain-5l1111o1-{$col['key']}")</h2>
                    <span @class([$__VIEW_ID__ . "-smain-5l1112-{$col['key']}", 'kb-count'])>@startMarker('output', "smain-5l1112o1-{$col['key']}"){{ count($col['cards']) }}@endMarker('output', "smain-5l1112o1-{$col['key']}")</span>
                </header>

                <div @class([$__VIEW_ID__ . "-smain-5l112-{$col['key']}", 'kb-col-body'])>
                    @foreach($col['cards'] as $card)
@startMarker('component', "smain-5l112l1c1-{$col['key']}-{$card['id']}")
@include($__module__ . 'board.card', ['card' => $card, 'column' => $col['key'], 'busy' => $busy, 'editing' => $editingId === $card['id'], 'draftSeed' => $draftText])
@endMarker('component', "smain-5l112l1c1-{$col['key']}-{$card['id']}")
@endforeach

                    @startMarker('reactive', "smain-5l112r2-{$col['key']}", ['stateKey' => [], 'type' => 'if'])
                    @if(count($col['cards']) === 0)
<p @class([$__VIEW_ID__ . "-smain-5l112r2k11-{$col['key']}", 'kb-empty'])>@startMarker('output', "smain-5l112r2k11o1-{$col['key']}"){{ trans('site.board_page.empty_drop') }}@endMarker('output', "smain-5l112r2k11o1-{$col['key']}")</p>
@endif
@endMarker('reactive', "smain-5l112r2-{$col['key']}")
                </div>
            </section>
@endforeach
@endMarker('reactive', 'smain-5l1')
        </div>
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1'])>{{ trans('site.board_page.aside_title') }}</h2>
        <ul @class([$__VIEW_ID__ . '-saside-2', 'check-list'])>
            <li @class([$__VIEW_ID__ . '-saside-21'])>@startMarker('output', 'saside-21o1'){!! trans('site.board_page.aside_item1') !!}@endMarker('output', 'saside-21o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-22'])>@startMarker('output', 'saside-22o1'){!! trans('site.board_page.aside_item2') !!}@endMarker('output', 'saside-22o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-23'])>@startMarker('output', 'saside-23o1'){!! trans('site.board_page.aside_item3') !!}@endMarker('output', 'saside-23o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-24'])>@startMarker('output', 'saside-24o1'){!! trans('site.board_page.aside_item4') !!}@endMarker('output', 'saside-24o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-25'])>@startMarker('output', 'saside-25o1'){!! trans('site.board_page.aside_item5') !!}@endMarker('output', 'saside-25o1')</li>
        </ul>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 'lab-source-title'])>{{ trans('site.board_page.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 'lab-source-note'])>{{ trans('site.board_page.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&#64;import('web.modules.board.card' as boardcard)

&lt;template&gt;
    &#64;foreach(col['cards'] as card)
        &#64;key(card['id'])
        &lt;boardcard :card="card" :busy="busy" :editing="editingId === card['id']"
                   &#64;drag(setDragId) &#64;edit(openEditor) &#64;draft(setDraftText)
                   &#64;cancel(closeEditor) &#64;rename(rename) &#64;delete(remove) /&gt;
    &#64;endforeach
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'ssource-c1')
    @endblock
