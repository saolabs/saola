@addCssLink('/static/saola/roster.css')

@useState($ids, [])
@useState($records, [])
@useState($editing, [])
@useState($lastSync, '')
@useState($syncError, '')
@useState($creating, false)
@useState($fName, '')
@useState($fEmail, '')
@useState($fGender, 'other')
@useState($fBirthdate, '')
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block', 'rosteritem' => $__module__ . 'roster.item']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . 'lab')
    @section('meta:title', 'Roster CRUD & Concurrent Sync Demo - Saola Lab')
    @section('meta:description', trans('site.roster_page.meta.description'))
    @section('meta:keywords', 'roster demo, concurrent editing, saola crud, api sync, component state isolation')

    @block('main')
        <div @class([$__VIEW_ID__ . '-smain-1', 'rs-page'])>
            <p @class([$__VIEW_ID__ . '-smain-11', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-111'])>{{ trans('site.roster_page.hero.kicker') }}</span></p>
            <div @class([$__VIEW_ID__ . '-smain-12', 'workspace-topbar'])>
                <div @class([$__VIEW_ID__ . '-smain-121'])>
                    <h1 @class([$__VIEW_ID__ . '-smain-1211'])>{{ trans('site.roster_page.hero.title') }}</h1>
                    <p @class([$__VIEW_ID__ . '-smain-1212', 'lab-lead'])>{{ trans('site.roster_page.hero.lead') }}</p>
                </div>
                <div @class([$__VIEW_ID__ . '-smain-122', 'completion-ring'])>
                    <strong @class([$__VIEW_ID__ . '-smain-1221'])>@startMarker('output', 'smain-1221o1'){{ count($ids) }}@endMarker('output', 'smain-1221o1')</strong><span @class([$__VIEW_ID__ . '-smain-1222'])>users</span>
                </div>
            </div>

            <p @class([$__VIEW_ID__ . '-smain-13', 'rs-lead'])>{{ trans('site.roster_page.lead') }}</p>

            <dl @class([$__VIEW_ID__ . '-smain-14', 'rs-stats'])>
                <div @class([$__VIEW_ID__ . '-smain-141', 'rs-stat'])>
                    <dt @class([$__VIEW_ID__ . '-smain-1411'])>{{ trans('site.roster_page.stats.users') }}</dt>
                    <dd @class([$__VIEW_ID__ . '-smain-1412'])>@startMarker('output', 'smain-1412o1'){{ count($ids) }}@endMarker('output', 'smain-1412o1')</dd>
                </div>
                <div @class([$__VIEW_ID__ . '-smain-142', 'rs-stat'])>
                    <dt @class([$__VIEW_ID__ . '-smain-1421'])>{{ trans('site.roster_page.stats.sync_interval') }}</dt>
                    <dd @class([$__VIEW_ID__ . '-smain-1422'])>30 <small @class([$__VIEW_ID__ . '-smain-14221'])>{{ trans('site.roster_page.stats.seconds') }}</small></dd>
                </div>
                <div @class([$__VIEW_ID__ . '-smain-143', 'rs-stat'])>
                    <dt @class([$__VIEW_ID__ . '-smain-1431'])>{{ trans('site.roster_page.stats.last_sync') }}</dt>
                    @startMarker('reactive', 'smain-143r1', ['stateKey' => ['lastSync'], 'type' => 'if'])
                    @if($lastSync === '')
<dd @class([$__VIEW_ID__ . '-smain-143r1k11'])><small @class([$__VIEW_ID__ . '-smain-143r1k111'])>{{ trans('site.roster_page.stats.not_run') }}</small></dd>
                    @else
<dd @class([$__VIEW_ID__ . '-smain-143r1k21'])>@startMarker('output', 'smain-143r1k21o1'){{ $lastSync }}@endMarker('output', 'smain-143r1k21o1')</dd>
@endif
@endMarker('reactive', 'smain-143r1')
                </div>
            </dl>

            @startMarker('reactive', 'smain-1r1', ['stateKey' => ['syncError'], 'type' => 'if'])
            @if($syncError !== '')
<p @class([$__VIEW_ID__ . '-smain-1r1k11', 'rs-alert', 'rs-alert--danger', 'rs-alert--error'])>@startMarker('output', 'smain-1r1k11o1'){{ $syncError }}@endMarker('output', 'smain-1r1k11o1')</p>
@endif
@endMarker('reactive', 'smain-1r1')

            <section @class([$__VIEW_ID__ . '-smain-15', 'rs-card'])>
                <div @class([$__VIEW_ID__ . '-smain-151', 'rs-card-head'])>
                    <h2 @class([$__VIEW_ID__ . '-smain-1511'])>{{ trans('site.roster_page.hero.add_user') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-1512'])>{{ trans('site.roster_page.create_form.desc') }}</p>
                </div>
                <form @class([$__VIEW_ID__ . '-smain-152', 'rs-form-grid'])>
                    <label @class([$__VIEW_ID__ . '-smain-1521', 'rs-field'])>
                        <span @class([$__VIEW_ID__ . '-smain-15211'])>{{ trans('site.roster_page.create_form.name_label') }}</span>
                        <input @class([$__VIEW_ID__ . '-smain-15212']) @attr(['type' => 'text', 'placeholder' => trans('site.roster_page.create_form.name_placeholder')]) @bind($fName)>
                    </label>
                    <label @class([$__VIEW_ID__ . '-smain-1522', 'rs-field'])>
                        <span @class([$__VIEW_ID__ . '-smain-15221'])>Email</span>
                        <input @class([$__VIEW_ID__ . '-smain-15222']) @attr(['type' => 'email', 'placeholder' => 'a@saola.dev']) @bind($fEmail)>
                    </label>
                    <label @class([$__VIEW_ID__ . '-smain-1523', 'rs-field'])>
                        <span @class([$__VIEW_ID__ . '-smain-15231'])>{{ trans('site.roster_page.create_form.gender_label') }}</span>
                        <select @class([$__VIEW_ID__ . '-smain-15232']) @bind($fGender)>
                            <option @class([$__VIEW_ID__ . '-smain-152321']) @attr(['value' => 'male'])>male</option>
                            <option @class([$__VIEW_ID__ . '-smain-152322']) @attr(['value' => 'female'])>female</option>
                            <option @class([$__VIEW_ID__ . '-smain-152323']) @attr(['value' => 'other'])>other</option>
                        </select>
                    </label>
                    <label @class([$__VIEW_ID__ . '-smain-1524', 'rs-field'])>
                        <span @class([$__VIEW_ID__ . '-smain-15241'])>{{ trans('site.roster_page.create_form.birth_label') }}</span>
                        <input @class([$__VIEW_ID__ . '-smain-15242']) @attr(['type' => 'date']) @bind($fBirthdate)>
                    </label>
                    <div @class([$__VIEW_ID__ . '-smain-1525', 'rs-form-actions'])>
                        <button @class([$__VIEW_ID__ . '-smain-15251', 'rs-btn', 'rs-btn-primary']) @attr(['type' => 'submit']) @disabled($creating)>{{ trans('site.roster_page.hero.btn_add') }}</button>
                    </div>
                </form>
            </section>

            <div @class([$__VIEW_ID__ . '-smain-16', 'rs-list-head'])>
                <h2 @class([$__VIEW_ID__ . '-smain-161'])>@startMarker('output', 'smain-161o1'){{ trans('site.roster_page.hero.records') }}@endMarker('output', 'smain-161o1')</h2>
                <div @class([$__VIEW_ID__ . '-smain-162', 'rs-list-tools'])>
                    <span @class([$__VIEW_ID__ . '-smain-1621', 'rs-pulse'])><span @class([$__VIEW_ID__ . '-smain-16211', 'rs-pulse-dot'])></span> {{ trans('site.roster_page.auto_sync_30s') }}</span>
                    <button @class([$__VIEW_ID__ . '-smain-1622', 'rs-btn', 'rs-btn-sm', 'rs-btn-ghost']) @attr(['type' => 'button'])>{{ trans('site.roster_page.hero.btn_sync') }}</button>
                </div>
            </div>

            <div @class([$__VIEW_ID__ . '-smain-17', 'rs-list'])>
                @startMarker('reactive', 'smain-17l1', ['stateKey' => ['ids'], 'type' => 'foreach'])
                @foreach($ids as $id)
<div @class([$__VIEW_ID__ . "-smain-17l11-{$id}", 'rs-slot'])>
                    {{-- record đổi ref ⇒ Component đẩy prop mới vào ĐÚNG instance con
                         đang sống, nên state form của nó không bị thổi bay. --}}
                    @startMarker('component', "smain-17l11c1-{$id}")
                    @include($__module__ . 'roster.item', ['uid' => $id, 'record' => $records[$id] ?? null])
                    @endMarker('component', "smain-17l11c1-{$id}")
                </div>
@endforeach
@endMarker('reactive', 'smain-17l1')
            </div>

            @startMarker('reactive', 'smain-1r2', ['stateKey' => ['ids'], 'type' => 'if'])
            @if(count($ids) === 0)
<p @class([$__VIEW_ID__ . '-smain-1r2k11', 'rs-empty'])>{{ trans('site.roster_page.hero.empty') }}</p>
@endif
@endMarker('reactive', 'smain-1r2')
        </div>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 'lab-source-title'])>{{ trans('site.roster_page.hero.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 'lab-source-note'])>{{ trans('site.roster_page.hero.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
@import(__module__ + 'roster.item' as rosteritem)
@states({ ids: [], records: {} })

<template>
    <div class="rs-list">
        @foreach(ids as id)
            @key(id)
            <div class="rs-slot">
                {{-- Prop mới truyền vào đúng instance con đang sống --}}
                @include($__module__ . 'roster.item', ['uid' => id, 'record' => records[id] ?? null])
            </div>
        @endforeach
    </div>
</template>
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'ssource-c1')
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1'])>{{ trans('site.roster_page.hero.aside_title') }}</h2>
        <ul @class([$__VIEW_ID__ . '-saside-2', 'check-list'])>
            <li @class([$__VIEW_ID__ . '-saside-21'])>@startMarker('output', 'saside-21o1'){!! trans('site.roster_page.aside_item1') !!}@endMarker('output', 'saside-21o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-22'])>@startMarker('output', 'saside-22o1'){!! trans('site.roster_page.aside_item2') !!}@endMarker('output', 'saside-22o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-23'])>@startMarker('output', 'saside-23o1'){!! trans('site.roster_page.aside_item3') !!}@endMarker('output', 'saside-23o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-24'])>@startMarker('output', 'saside-24o1'){!! trans('site.roster_page.aside_item4') !!}@endMarker('output', 'saside-24o1')</li>
        </ul>
    @endblock
