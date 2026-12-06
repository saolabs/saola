@addCssLink('/static/saola/demo-site.css')
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@extends($__layout__ . "base")
    @block('shell')
        <div @class([$__VIEW_ID__ . '-sshell-1', 'workspace-frame'])>
            <aside @class([$__VIEW_ID__ . '-sshell-11', 'workspace-sidebar'])>
                <a @class([$__VIEW_ID__ . '-sshell-111', 'brand', 'brand-inverse']) @attr(['href' => site_url('')])>
                    <span @class([$__VIEW_ID__ . '-sshell-1111', 'brand-mark'])>S</span>
                    <span @class([$__VIEW_ID__ . '-sshell-1112'])><strong @class([$__VIEW_ID__ . '-sshell-11121'])>SAOLA</strong><small @class([$__VIEW_ID__ . '-sshell-11122'])>WORKSPACE</small></span>
                </a>
                <div @class([$__VIEW_ID__ . '-sshell-112', 'workspace-date'])>
                    <span @class([$__VIEW_ID__ . '-sshell-1121'])>{{ trans('site.workspace.today') }}</span>
                    <strong @class([$__VIEW_ID__ . '-sshell-1122'])>@startMarker('output', 'sshell-1122o1'){!! trans('site.workspace.quote') !!}@endMarker('output', 'sshell-1122o1')</strong>
                </div>
                <nav @class([$__VIEW_ID__ . '-sshell-113', 'workspace-nav'])>
                    <a @class([$__VIEW_ID__ . '-sshell-1131']) @attr(['href' => site_url('todo-list')])><span @class([$__VIEW_ID__ . '-sshell-11311'])>01</span> {{ trans('site.workspace.tasks') }}</a>
                    <a @class([$__VIEW_ID__ . '-sshell-1132']) @attr(['href' => site_url('roster')])><span @class([$__VIEW_ID__ . '-sshell-11321'])>02</span> {{ trans('site.workspace.roster') }}</a>
                    <a @class([$__VIEW_ID__ . '-sshell-1133']) @attr(['href' => site_url('')])><span @class([$__VIEW_ID__ . '-sshell-11331'])>03</span> {{ trans('site.workspace.back_to_site') }}</a>
                    <a @class([$__VIEW_ID__ . '-sshell-1134']) @attr(['href' => site_url('about')])><span @class([$__VIEW_ID__ . '-sshell-11341'])>04</span> {{ trans('site.workspace.philosophy') }}</a>
                </nav>
                <p @class([$__VIEW_ID__ . '-sshell-114', 'workspace-note'])>{{ trans('site.workspace.note') }}</p>
            </aside>
            <main @class([$__VIEW_ID__ . '-sshell-12', 'workspace-main'])>
                @startMarker('blockoutlet', 'sshell-12b1')
                @useBlock('workspace')
                @endMarker('blockoutlet', 'sshell-12b1')
            </main>
        </div>
    @endblock
