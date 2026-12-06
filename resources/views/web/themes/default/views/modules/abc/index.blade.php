@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@useState($n, 0)
@extends($__layout__ . "public")
    @section('meta:title', trans('site.abc_page.meta_title'))
    @section('meta:description', trans('site.abc_page.meta_description'))
    @section('meta:keywords', trans('site.abc_page.meta_keywords'))
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'ping'])>
            <h1 @class([$__VIEW_ID__ . '-scontent-11'])>@startMarker('output', 'scontent-11o1'){!! trans('site.abc_page.heading') !!}@endMarker('output', 'scontent-11o1')</h1>
            <p @class([$__VIEW_ID__ . '-scontent-12'])>@startMarker('output', 'scontent-12o1'){!! trans('site.abc_page.desc') !!}@endMarker('output', 'scontent-12o1')</p>
            <button @class([$__VIEW_ID__ . '-scontent-13'])>n = @startMarker('output', 'scontent-13o1'){{ $n }}@endMarker('output', 'scontent-13o1')</button>
        </section>
    @endblock
