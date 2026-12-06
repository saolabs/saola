@addScriptSrc('https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js', ['data-manual' => true])
@addScriptSrc('https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-typescript.min.js')
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@extends($__layout__ . "public")
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'lab-shell'])>
            <aside @class([$__VIEW_ID__ . '-scontent-11', 'docs-nav']) @attr(['aria-label' => trans('site.lab.aria.navigation')])>
                <div @class([$__VIEW_ID__ . '-scontent-111', 'docs-nav-inner'])>
                    <p @class([$__VIEW_ID__ . '-scontent-1111', 'docs-nav-group'])>{{ trans('site.lab.groups.real_apps') }}</p>
                    <a @class([$__VIEW_ID__ . '-scontent-1112']) @attr(['href' => site_url('examples')])>{{ trans('site.lab.links.all') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1113']) @attr(['href' => site_url('examples/board')])>{{ trans('site.lab.links.board') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1114']) @attr(['href' => site_url('examples/grid')])>{{ trans('site.lab.links.grid') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1115']) @attr(['href' => site_url('examples/item-editor')])>{{ trans('site.lab.links.item_editor') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1116']) @attr(['href' => site_url('examples/market')])>{{ trans('site.lab.links.market') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1117']) @attr(['href' => site_url('examples/stream')])>{{ trans('site.lab.links.stream') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1118']) @attr(['href' => site_url('roster')])>{{ trans('site.lab.links.roster') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-1119']) @attr(['href' => site_url('todo-list')])>{{ trans('site.lab.links.todo') }}</a>

                    <p @class([$__VIEW_ID__ . '-scontent-111e10_', 'docs-nav-group'])>{{ trans('site.lab.groups.syntax_runtime') }}</p>
                    <a @class([$__VIEW_ID__ . '-scontent-111e11_']) @attr(['href' => site_url('examples/setup')])>{{ trans('site.lab.links.setup') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-111e12_']) @attr(['href' => site_url('examples/declarations')])>{{ trans('site.lab.links.declarations') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-111e13_']) @attr(['href' => site_url('examples/tag-directives')])>{{ trans('site.lab.links.tag_directives') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-111e14_']) @attr(['href' => site_url('examples/foreach')])>{{ trans('site.lab.links.foreach') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-111e15_']) @attr(['href' => site_url('examples/lifecycle')])>{{ trans('site.lab.links.lifecycle') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-111e16_']) @attr(['href' => site_url('examples/await')])>{{ trans('site.lab.links.await') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-111e17_']) @attr(['href' => site_url('examples/emit')])>{{ trans('site.lab.links.emit') }}</a>

                    <p @class([$__VIEW_ID__ . '-scontent-111e18_', 'docs-nav-group'])>{{ trans('site.lab.groups.related_docs') }}</p>
                    <a @class([$__VIEW_ID__ . '-scontent-111e19_']) @attr(['href' => site_url('docs')])>{{ trans('site.lab.links.docs') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-111e20_']) @attr(['href' => site_url('docs/directives')])>{{ trans('site.lab.links.directives') }}</a>
                    <a @class([$__VIEW_ID__ . '-scontent-111e21_']) @attr(['href' => site_url('docs/status')])>{{ trans('site.lab.links.status') }}</a>
                </div>
            </aside>

            <main @class([$__VIEW_ID__ . '-scontent-12', 'docs-main', 'lab-main'])>
                {{-- Tên block KHÔNG được chứa dấu gạch ngang: nhánh Blade nhận
                     đúng còn nhánh JS bỏ qua, biến @useBlock thành text thô —
                     outlet biến mất khi CSR.

                     Ở đây KHÔNG dùng @yield: khi layout được tái dùng qua điều
                     hướng SPA, Yield bị dựng lại thành một cặp marker THỨ HAI
                     cùng id thay vì claim cặp có sẵn, nên nội dung section của
                     trang cũ nằm lại bên cạnh trang mới. Xem /docs/status. --}}
                @startMarker('blockoutlet', 'scontent-12b1')
                @useBlock('main')
                @endMarker('blockoutlet', 'scontent-12b1')
                {{-- Code ví dụ của chính trang demo, nằm ngay dưới phần chạy
                     thật: xem được thứ vừa bấm là do đoạn nào sinh ra. --}}
                @startMarker('blockoutlet', 'scontent-12b2')
                @useBlock('source')
                @endMarker('blockoutlet', 'scontent-12b2')
                <hr @class([$__VIEW_ID__ . '-scontent-121', 'lab-rule'])>
                @startMarker('blockoutlet', 'scontent-12b3')
                @useBlock('aside')
                @endMarker('blockoutlet', 'scontent-12b3')
            </main>
        </div>
    @endblock
