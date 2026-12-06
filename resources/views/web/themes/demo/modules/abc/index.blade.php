@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@useState($n, 0)
@extends($__layout__ . "public")
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'ping'])>
            <h1 @class([$__VIEW_ID__ . '-scontent-11'])>abc/index — theme <code @class([$__VIEW_ID__ . '-scontent-111'])>demo</code></h1>
            <p @class([$__VIEW_ID__ . '-scontent-12'])>Route <code @class([$__VIEW_ID__ . '-scontent-121'])>web.abc.index</code> → <code @class([$__VIEW_ID__ . '-scontent-122'])>web.demo.modules.abc.index</code></p>
            <button @class([$__VIEW_ID__ . '-scontent-13'])>n = @startMarker('output', 'scontent-13o1'){{ $n }}@endMarker('output', 'scontent-13o1')</button>
        </section>
    @endblock
