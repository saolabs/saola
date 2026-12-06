@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@vars($dictionaryBase =  '')
@useState($draft, '')
@useState($notice, '')
@await
@extends($__layout__ . 'lab')
    @block('main')
        <h1 @class([$__VIEW_ID__ . '-smain-1']) @attr(['id' => 'language-title'])>{{ text('language_demo.title') }}</h1>
        <p @class([$__VIEW_ID__ . '-smain-2'])>{{ text('language_demo.description') }}</p>
        <div @class([$__VIEW_ID__ . '-smain-3'])>
            <button @class([$__VIEW_ID__ . '-smain-31']) @attr(['id' => 'language-en', 'type' => 'button'])>{{ trans('site.languages.en') }}</button>
            <button @class([$__VIEW_ID__ . '-smain-32']) @attr(['id' => 'language-vi', 'type' => 'button'])>{{ trans('site.languages.vi') }}</button>
        </div>
        <p @class([$__VIEW_ID__ . '-smain-4']) @attr(['id' => 'language-save'])>{{ text('save') }}</p>
        <p @class([$__VIEW_ID__ . '-smain-5'])>{{ text('auth.keep_login') }}</p>
        <label @class([$__VIEW_ID__ . '-smain-6']) @attr(['for' => 'language-draft'])>@startMarker('output', 'smain-6o1'){{ text('language_demo.draft') }}@endMarker('output', 'smain-6o1')</label>
        <input @class([$__VIEW_ID__ . '-smain-7']) @attr(['id' => 'language-draft', 'type' => 'text']) @bind($draft)>
        <button @class([$__VIEW_ID__ . '-smain-8']) @attr(['id' => 'language-clear', 'type' => 'button'])>{{ text('language_demo.clear') }}</button>
        @startMarker('reactive', 'smain-r1', ['stateKey' => ['notice'], 'type' => 'if'])
        @if($notice !== '')
<p @class([$__VIEW_ID__ . '-smain-r1k11']) @attr(['role' => 'alert'])>@startMarker('output', 'smain-r1k11o1'){{ text($notice) }}@endMarker('output', 'smain-r1k11o1')</p>
@endif
@endMarker('reactive', 'smain-r1')
    @endblock
