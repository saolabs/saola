@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@useState($count, 0)
@useState($name, 'Saola')
@useState($pings, [])
@extends($__layout__ . "public")
    @section('meta:title', trans('site.ping_page.meta_title'))
    @section('meta:description', trans('site.ping_page.meta_description'))
    @section('meta:keywords', trans('site.ping_page.meta_keywords'))
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'ping', 'active'=> $count !== 0])>
            <h1 @class([$__VIEW_ID__ . '-scontent-11'])>{{ trans('site.ping_page.heading') }}</h1>
            <p @class([$__VIEW_ID__ . '-scontent-12'])>@startMarker('output', 'scontent-12o1'){{ trans('site.ping_page.hello', ['name' => $name]) }}@endMarker('output', 'scontent-12o1')</p>

            <div @class([$__VIEW_ID__ . '-scontent-13'])>
                <button @class([$__VIEW_ID__ . '-scontent-131'])>{{ trans('site.ping_page.btn_ping') }}</button>
                <button @class([$__VIEW_ID__ . '-scontent-132'])>{{ trans('site.ping_page.btn_reset') }}</button>
                <span @class([$__VIEW_ID__ . '-scontent-133'])>@startMarker('output', 'scontent-133o1'){{ trans('site.ping_page.count', ['count' => $count]) }}@endMarker('output', 'scontent-133o1')</span>
            </div>

            <div @class([$__VIEW_ID__ . '-scontent-14'])>
                <label @class([$__VIEW_ID__ . '-scontent-141'])>{{ trans('site.ping_page.name_label') }}</label>
                <input @class([$__VIEW_ID__ . '-scontent-142']) @attr(['type' => 'text', 'name' => 'name', 'placeholder' => trans('site.ping_page.name_placeholder')]) @bind($name) />
            </div>

            <button @class([$__VIEW_ID__ . '-scontent-15'])>{{ trans('site.ping_page.btn_add') }}</button>
            <ul @class([$__VIEW_ID__ . '-scontent-16'])>
                @startMarker('reactive', 'scontent-16l1', ['stateKey' => ['count'], 'type' => 'for'])
                @for($i = 0; $i < $count; $i++)
<li @class([$__VIEW_ID__ . "-scontent-16l11-{$i}"])>@startMarker('output', "scontent-16l11o1-{$i}"){{ trans('site.ping_page.item', ['num' => $i + 1]) }}@endMarker('output', "scontent-16l11o1-{$i}")</li>
@endfor
@endMarker('reactive', 'scontent-16l1')
            </ul>
        </section>
    @endblock
