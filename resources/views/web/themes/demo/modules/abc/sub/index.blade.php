@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@extends($__layout__ . "public")
    @block('content')
        <section @class([$__VIEW_ID__ . '-scontent-1', 'ping'])>
            <h1 @class([$__VIEW_ID__ . '-scontent-11'])>abc/sub/index — module lồng</h1>
            <p @class([$__VIEW_ID__ . '-scontent-12'])>Route <code @class([$__VIEW_ID__ . '-scontent-121'])>web.abc.sub.index</code> → <code @class([$__VIEW_ID__ . '-scontent-122'])>web.demo.modules.abc.sub.index</code></p>
        </section>
    @endblock
