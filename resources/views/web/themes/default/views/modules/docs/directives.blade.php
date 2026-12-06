
@useState($activeTab, 'all')
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.directives.meta.title'))
    @section('meta:description', trans('docs.directives.meta.description'))
    @section('meta:keywords', trans('docs.directives.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>04</span> {{ trans('docs.directives.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.directives.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.directives.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <div @class([$__VIEW_ID__ . '-sdoc-21', 'ov-card']) @attr(['style' => 'margin-bottom: 2rem; border-color: var(--primary, #0284c7); padding: 1.5rem;'])>
                <span @class([$__VIEW_ID__ . '-sdoc-211']) @attr(['style' => 'display: block; font-size: 0.75rem; font-weight: 700; color: var(--primary, #0284c7); margin-bottom: 0.5rem; text-transform: uppercase;'])>{{ trans('docs.directives.demo.card_tag') }}</span>
                <h3 @class([$__VIEW_ID__ . '-sdoc-212']) @attr(['style' => 'margin: 0 0 0.5rem 0; font-size: 1.15rem;'])>{{ trans('docs.directives.demo.title') }}</h3>
                <p @class([$__VIEW_ID__ . '-sdoc-213']) @attr(['style' => 'font-size: 0.9rem; margin-bottom: 1rem; color: var(--text-secondary, #4b5563);'])>@startMarker('output', 'sdoc-213o1'){!! trans('docs.directives.demo.desc') !!}@endMarker('output', 'sdoc-213o1')</p>

                <div @class([$__VIEW_ID__ . '-sdoc-214']) @attr(['style' => 'display: flex; gap: 0.5rem; margin-bottom: 1rem;'])>
                    <button @class([$__VIEW_ID__ . '-sdoc-2141', 'button', 'button-sm', 'button-primary'=> $activeTab === 'all']) @attr(['type' => 'button'])>{{ trans('docs.directives.demo.btn_all') }}</button>
                    <button @class([$__VIEW_ID__ . '-sdoc-2142', 'button', 'button-sm', 'button-primary'=> $activeTab === 'ssr']) @attr(['type' => 'button'])>{{ trans('docs.directives.demo.btn_ssr') }}</button>
                    <button @class([$__VIEW_ID__ . '-sdoc-2143', 'button', 'button-sm', 'button-primary'=> $activeTab === 'csr']) @attr(['type' => 'button'])>{{ trans('docs.directives.demo.btn_csr') }}</button>
                </div>

                <div @class([$__VIEW_ID__ . '-sdoc-215']) @attr(['style' => 'background: rgba(0,0,0,0.03); border-radius: 8px; padding: 1rem; font-size: 0.9rem;'])>
                    @startMarker('reactive', 'sdoc-215r1', ['stateKey' => ['activeTab'], 'type' => 'if'])
                    @if($activeTab === 'all')
<p @class([$__VIEW_ID__ . '-sdoc-215r1k11']) @attr(['style' => 'margin: 0;'])>@startMarker('output', 'sdoc-215r1k11o1'){!! trans('docs.directives.demo.msg_all') !!}@endMarker('output', 'sdoc-215r1k11o1')</p>
                    @elseif($activeTab === 'ssr')
<p @class([$__VIEW_ID__ . '-sdoc-215r1k21']) @attr(['style' => 'margin: 0;'])>@startMarker('output', 'sdoc-215r1k21o1'){!! trans('docs.directives.demo.msg_ssr') !!}@endMarker('output', 'sdoc-215r1k21o1')</p>
                    @else
<p @class([$__VIEW_ID__ . '-sdoc-215r1k31']) @attr(['style' => 'margin: 0;'])>@startMarker('output', 'sdoc-215r1k31o1'){!! trans('docs.directives.demo.msg_csr') !!}@endMarker('output', 'sdoc-215r1k31o1')</p>
@endif
@endMarker('reactive', 'sdoc-215r1')
                </div>
            </div>

                        <nav @class([$__VIEW_ID__ . '-sdoc-22', 'dir-toc']) @attr(['aria-label' => trans('docs.directives.toc_aria')])>
                <a @class([$__VIEW_ID__ . '-sdoc-221']) @attr(['href' => '#khai-bao', 'data-nav' => 'disabled'])>{{ trans('docs.directives.toc.decl') }}</a>
                <a @class([$__VIEW_ID__ . '-sdoc-222']) @attr(['href' => '#xuat-gia-tri', 'data-nav' => 'disabled'])>{{ trans('docs.directives.toc.output') }}</a>
                <a @class([$__VIEW_ID__ . '-sdoc-223']) @attr(['href' => '#dieu-khien', 'data-nav' => 'disabled'])>{{ trans('docs.directives.toc.flow') }}</a>
                <a @class([$__VIEW_ID__ . '-sdoc-224']) @attr(['href' => '#thuoc-tinh', 'data-nav' => 'disabled'])>@startMarker('output', 'sdoc-224o1'){!! trans('docs.directives.toc.attrs') !!}@endMarker('output', 'sdoc-224o1')</a>
                <a @class([$__VIEW_ID__ . '-sdoc-225']) @attr(['href' => '#su-kien', 'data-nav' => 'disabled'])>{{ trans('docs.directives.toc.events') }}</a>
                <a @class([$__VIEW_ID__ . '-sdoc-226']) @attr(['href' => '#layout', 'data-nav' => 'disabled'])>@startMarker('output', 'sdoc-226o1'){!! trans('docs.directives.toc.layout') !!}@endMarker('output', 'sdoc-226o1')</a>
                <a @class([$__VIEW_ID__ . '-sdoc-227']) @attr(['href' => '#asset', 'data-nav' => 'disabled'])>{{ trans('docs.directives.toc.assets') }}</a>
                <a @class([$__VIEW_ID__ . '-sdoc-228']) @attr(['href' => '#tien-ich', 'data-nav' => 'disabled'])>@startMarker('output', 'sdoc-228o1'){!! trans('docs.directives.toc.utils') !!}@endMarker('output', 'sdoc-228o1')</a>
                <a @class([$__VIEW_ID__ . '-sdoc-229']) @attr(['href' => '#magic', 'data-nav' => 'disabled'])>{{ trans('docs.directives.toc.magic') }}</a>
            </nav>

            <section @class([$__VIEW_ID__ . '-sdoc-23', 'dir-group']) @attr(['id' => 'khai-bao'])>
                <h2 @class([$__VIEW_ID__ . '-sdoc-231'])>{{ trans('docs.directives.sections.khai_bao.title') }}</h2>
                <p @class([$__VIEW_ID__ . '-sdoc-232'])>{{ trans('docs.directives.sections.khai_bao.lead1') }}</p>
                <p @class([$__VIEW_ID__ . '-sdoc-233'])>@startMarker('output', 'sdoc-233o1'){!! trans('docs.directives.sections.khai_bao.lead2', ['setup_url' => site_url('examples/setup')]) !!}@endMarker('output', 'sdoc-233o1')</p>

                <div @class([$__VIEW_ID__ . '-sdoc-234', 'dir-list'])>

                    <article @class([$__VIEW_ID__ . '-sdoc-2341', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-23411', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-234111', 'dir-name'])>&#64;vars</span><span @class([$__VIEW_ID__ . '-sdoc-234112', 'dir-kind'])>{{ trans('docs.directives.sections.khai_bao.items.vars.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-23412', 'dir-sig'])>&#64;vars(name_1, name_2 = default, ...)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-23413'])>@startMarker('output', 'sdoc-23413o1'){!! trans('docs.directives.sections.khai_bao.items.vars.desc') !!}@endMarker('output', 'sdoc-23413o1')</p>
                        @startMarker('component', 'sdoc-2341c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
// controller: return $this-&gt;response(['results' =&gt; $rows, 'total' =&gt; 100]);
&#64;vars(results = [], total = 0, filter = 'all')

&lt;p&gt;Tổng số: {{ total }}&lt;/p&gt;
&#64;foreach(results as row)
    &lt;li&gt;{{ row.title }}&lt;/li&gt;
&#64;endforeach
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'sdoc-2341c1')
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2342', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-23421', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-234211', 'dir-name'])>&#64;props</span><span @class([$__VIEW_ID__ . '-sdoc-234212', 'dir-kind'])>{{ trans('docs.directives.sections.khai_bao.items.props.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-23422', 'dir-sig'])>&#64;props({ prop_1: default_1, prop_2: default_2, ... })</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-23423'])>@startMarker('output', 'sdoc-23423o1'){!! trans('docs.directives.sections.khai_bao.items.props.desc') !!}@endMarker('output', 'sdoc-23423o1')</p>
                        @startMarker('component', 'sdoc-2342c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@verbatim
&lt;!-- components/statcard.sao --&gt;
&#64;props({ label: 'Thống kê', value: 0, tone: 'sky' })

&lt;div class="card card--{{ tone }}"&gt;
    &lt;span&gt;{{ label }}&lt;/span&gt;
    &lt;strong&gt;{{ value }}&lt;/strong&gt;
&lt;/div&gt;

&lt;!-- Bên view cha gọi sang: --&gt;
&lt;statcard label="Lượt bấm" value="{{ count }}" tone="emerald" /&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__1_content])
@endMarker('component', 'sdoc-2342c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-23424', 'dir-note'])>@startMarker('output', 'sdoc-23424o1'){!! trans('docs.directives.sections.khai_bao.items.props.note') !!}@endMarker('output', 'sdoc-23424o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2343', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-23431', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-234311', 'dir-name'])>&#64;states</span><span @class([$__VIEW_ID__ . '-sdoc-234312', 'dir-kind'])>{{ trans('docs.directives.sections.khai_bao.items.states.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-23432', 'dir-sig'])>&#64;states({ key: initial_value, ... })</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-23433'])>@startMarker('output', 'sdoc-23433o1'){!! trans('docs.directives.sections.khai_bao.items.states.desc') !!}@endMarker('output', 'sdoc-23433o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-23434'])>@startMarker('output', 'sdoc-23434o1'){!! trans('docs.directives.items.states_init_p') !!}@endMarker('output', 'sdoc-23434o1')</p>
                        @startMarker('component', 'sdoc-2343c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_2'))
@verbatim
&#64;states({ count: 0, name: 'Saola', items: [] })

&lt;button &#64;click(setCount(count + 1))&gt;{{ count }}&lt;/button&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_2'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__2_content])
@endMarker('component', 'sdoc-2343c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-23435', 'dir-note'])>@startMarker('output', 'sdoc-23435o1'){!! trans('docs.directives.sections.khai_bao.items.states.note') !!}@endMarker('output', 'sdoc-23435o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2344', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-23441', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-234411', 'dir-name'])>&#64;state</span><span @class([$__VIEW_ID__ . '-sdoc-234412', 'dir-kind'])>{{ trans('docs.directives.sections.khai_bao.items.state.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-23442', 'dir-sig'])>&#64;state(name = initial_value, ...)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-23443'])>@startMarker('output', 'sdoc-23443o1'){!! trans('docs.directives.sections.khai_bao.items.state.desc') !!}@endMarker('output', 'sdoc-23443o1')</p>
                        @startMarker('component', 'sdoc-2344c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_3'))
@verbatim
&#64;state(editMode = false, page = 1, perPage = 20)
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__3_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_3'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__3_content])
@endMarker('component', 'sdoc-2344c1')
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2345', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-23451', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-234511', 'dir-name'])>&#64;const</span><span @class([$__VIEW_ID__ . '-sdoc-234512', 'dir-kind'])>{{ trans('docs.directives.sections.khai_bao.items.const.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-23452', 'dir-sig'])>&#64;const(NAME = value, ...)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-23453'])>@startMarker('output', 'sdoc-23453o1'){!! trans('docs.directives.sections.khai_bao.items.const.desc') !!}@endMarker('output', 'sdoc-23453o1')</p>
                        @startMarker('component', 'sdoc-2345c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_4'))
@verbatim
&#64;const(API = '/api/v1', LIMIT = 20, TITLE = 'Quản trị')
&#64;const([message, setMessage] = useState('Hello World'))
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__4_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_4'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__4_content])
@endMarker('component', 'sdoc-2345c1')
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2346', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-23461', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-234611', 'dir-name'])>&#64;let</span><span @class([$__VIEW_ID__ . '-sdoc-234612', 'dir-kind'])>{{ trans('docs.directives.sections.khai_bao.items.let.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-23462', 'dir-sig'])>&#64;let(name = expression, ...)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-23463'])>@startMarker('output', 'sdoc-23463o1'){!! trans('docs.directives.sections.khai_bao.items.let.desc') !!}@endMarker('output', 'sdoc-23463o1')</p>
                        @startMarker('component', 'sdoc-2346c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_5'))
@verbatim
&#64;let(total = price * qty, greeting = `Hello World ${name}`)
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__5_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_5'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__5_content])
@endMarker('component', 'sdoc-2346c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-23464', 'dir-note', 'dir-note--warn'])>@startMarker('output', 'sdoc-23464o1'){!! trans('docs.directives.items.let_warn_note') !!}@endMarker('output', 'sdoc-23464o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2347', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-23471', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-234711', 'dir-name'])>&#64;await</span><span @class([$__VIEW_ID__ . '-sdoc-234712', 'dir-kind'])>{{ trans('docs.directives.sections.khai_bao.items.await.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-23472', 'dir-sig'])>&#64;await</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-23473'])>@startMarker('output', 'sdoc-23473o1'){!! trans('docs.directives.sections.khai_bao.items.await.desc') !!}@endMarker('output', 'sdoc-23473o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2348', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-23481', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-234811', 'dir-name'])>&#64;fetch</span><span @class([$__VIEW_ID__ . '-sdoc-234812', 'dir-kind'])>{{ trans('docs.directives.sections.khai_bao.items.fetch.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-23482', 'dir-sig'])>&#64;fetch('/duong-dan', 'GET')</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-23483'])>@startMarker('output', 'sdoc-23483o1'){!! trans('docs.directives.sections.khai_bao.items.fetch.desc') !!}@endMarker('output', 'sdoc-23483o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-23484', 'dir-note'])>@startMarker('output', 'sdoc-23484o1'){!! trans('docs.directives.sections.khai_bao.items.fetch.note') !!}@endMarker('output', 'sdoc-23484o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2349', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-23491', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-234911', 'dir-name'])>&#64;computed</span><span @class([$__VIEW_ID__ . '-sdoc-234912', 'dir-kind'])>{{ trans('docs.directives.sections.khai_bao.items.computed.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-23492', 'dir-sig'])>&#64;computed(name = expression)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-23493'])>@startMarker('output', 'sdoc-23493o1'){!! trans('docs.directives.sections.khai_bao.items.computed.desc') !!}@endMarker('output', 'sdoc-23493o1')</p>
                        @startMarker('component', 'sdoc-2349c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_6'))
@verbatim
&#64;states({ users: [] })
&#64;computed(activeCount = users.filter(u =&gt; u.active).length)
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__6_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_6'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__6_content])
@endMarker('component', 'sdoc-2349c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-23494', 'dir-note', 'dir-note--warn'])>@startMarker('output', 'sdoc-23494o1'){!! trans('docs.directives.items.computed_warn_note') !!}@endMarker('output', 'sdoc-23494o1')</p>
                    </article>

                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-sdoc-24', 'dir-group']) @attr(['id' => 'xuat-gia-tri'])>
                <h2 @class([$__VIEW_ID__ . '-sdoc-241'])>{{ trans('docs.directives.sections.xuat_gia_tri.title') }}</h2>
                <p @class([$__VIEW_ID__ . '-sdoc-242'])>{{ trans('docs.directives.sections.xuat_gia_tri.lead') }}</p>
                <div @class([$__VIEW_ID__ . '-sdoc-243', 'dir-list'])>

                    <article @class([$__VIEW_ID__ . '-sdoc-2431', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-24311', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-243111', 'dir-name'])>&#123;&#123; … &#125;&#125;</span><span @class([$__VIEW_ID__ . '-sdoc-243112', 'dir-kind'])>{{ trans('docs.directives.sections.xuat_gia_tri.items.escaped.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-24312', 'dir-sig'])>&#123;&#123; expression &#125;&#125;</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-24313'])>@startMarker('output', 'sdoc-24313o1'){!! trans('docs.directives.sections.xuat_gia_tri.items.escaped.desc') !!}@endMarker('output', 'sdoc-24313o1')</p>
                        @startMarker('component', 'sdoc-2431c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_7'))
@verbatim
&lt;h1&gt;{{ user['name'] }}&lt;/h1&gt;
&lt;span&gt;{{ price * qty }}&lt;/span&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__7_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_7'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__7_content])
@endMarker('component', 'sdoc-2431c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-24314', 'dir-note'])>@startMarker('output', 'sdoc-24314o1'){!! trans('docs.directives.sections.xuat_gia_tri.items.escaped.note') !!}@endMarker('output', 'sdoc-24314o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2432', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-24321', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-243211', 'dir-name'])>&#123;!! … !!&#125;</span><span @class([$__VIEW_ID__ . '-sdoc-243212', 'dir-kind'])>{{ trans('docs.directives.sections.xuat_gia_tri.items.raw.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-24322', 'dir-sig'])>&#123;!! expression !!&#125;</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-24323'])>@startMarker('output', 'sdoc-24323o1'){!! trans('docs.directives.sections.xuat_gia_tri.items.raw.desc') !!}@endMarker('output', 'sdoc-24323o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2433', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-24331', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-243311', 'dir-name'])>&#123;&#123;-- … --&#125;&#125;</span><span @class([$__VIEW_ID__ . '-sdoc-243312', 'dir-kind'])>{{ trans('docs.directives.sections.xuat_gia_tri.items.comment.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-24332', 'dir-sig'])>&#123;&#123;-- comment --&#125;&#125;</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-24333'])>@startMarker('output', 'sdoc-24333o1'){!! trans('docs.directives.sections.xuat_gia_tri.items.comment.desc') !!}@endMarker('output', 'sdoc-24333o1')</p>
                    </article>

                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-sdoc-25', 'dir-group']) @attr(['id' => 'dieu-khien'])>
                <h2 @class([$__VIEW_ID__ . '-sdoc-251'])>{{ trans('docs.directives.sections.dieu_khien.title') }}</h2>
                <p @class([$__VIEW_ID__ . '-sdoc-252'])>{{ trans('docs.directives.sections.dieu_khien.lead') }}</p>
                <div @class([$__VIEW_ID__ . '-sdoc-253', 'dir-list'])>

                    <article @class([$__VIEW_ID__ . '-sdoc-2531', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-25311', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-253111', 'dir-name'])>@startMarker('output', 'sdoc-253111o1'){!! trans('docs.directives.items.tag_if_name') !!}@endMarker('output', 'sdoc-253111o1')</span><span @class([$__VIEW_ID__ . '-sdoc-253112', 'dir-kind'])>{{ trans('docs.directives.sections.dieu_khien.items.tag_if.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-25312', 'dir-sig'])>&lt;p #if="condition"&gt;…&lt;/p&gt;</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-25313'])>@startMarker('output', 'sdoc-25313o1'){!! trans('docs.directives.sections.dieu_khien.items.tag_if.desc') !!}@endMarker('output', 'sdoc-25313o1')</p>
                        @startMarker('component', 'sdoc-2531c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_8'))
@verbatim
&lt;!-- hai đoạn này biên dịch ra như nhau --&gt;

&#64;if(open)
    &lt;p class="msg"&gt;{{ label }}&lt;/p&gt;
&#64;endif

&lt;p class="msg" #if="open"&gt;{{ label }}&lt;/p&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__8_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_8'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__8_content])
@endMarker('component', 'sdoc-2531c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-25314'])>@startMarker('output', 'sdoc-25314o1'){!! trans('docs.directives.items.tag_if_sibling') !!}@endMarker('output', 'sdoc-25314o1')</p>
                        @startMarker('component', 'sdoc-2531c2')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_9'))
@verbatim
&lt;a href="#" #if="a"&gt;A&lt;/a&gt;
&lt;p #elseif="b"&gt;B&lt;/p&gt;
&lt;span #else&gt;C&lt;/span&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__9_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_9'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__9_content])
@endMarker('component', 'sdoc-2531c2')
                        <p @class([$__VIEW_ID__ . '-sdoc-25315'])>@startMarker('output', 'sdoc-25315o1'){!! trans('docs.directives.items.tag_if_switch') !!}@endMarker('output', 'sdoc-25315o1')</p>
                        @startMarker('component', 'sdoc-2531c3')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_10'))
@verbatim
&lt;div class="tabs" #switch="tab"&gt;
    &lt;p #case="'a'"&gt;Tab A&lt;/p&gt;
    &lt;p #case="'b'"&gt;Tab B&lt;/p&gt;
    &lt;span #default&gt;Chưa chọn&lt;/span&gt;
&lt;/div&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__10_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_10'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__10_content])
@endMarker('component', 'sdoc-2531c3')
                        <p @class([$__VIEW_ID__ . '-sdoc-25316'])>@startMarker('output', 'sdoc-25316o1'){!! trans('docs.directives.items.tag_if_loop') !!}@endMarker('output', 'sdoc-25316o1')</p>
                        @startMarker('component', 'sdoc-2531c4')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_11'))
@verbatim
&lt;li class="row" #foreach="items as item" #key="item['id']"&gt;
    {{ item['label'] }}
&lt;/li&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__11_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_11'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__11_content])
@endMarker('component', 'sdoc-2531c4')
                        <table @class([$__VIEW_ID__ . '-sdoc-25317', 'dir-table'])>
                            <thead @class([$__VIEW_ID__ . '-sdoc-253171'])><tr @class([$__VIEW_ID__ . '-sdoc-2531711'])><th @class([$__VIEW_ID__ . '-sdoc-25317111'])>{{ trans('docs.directives.items.tag_table.col_tag') }}</th><th @class([$__VIEW_ID__ . '-sdoc-25317112'])>{{ trans('docs.directives.items.tag_table.col_equiv') }}</th><th @class([$__VIEW_ID__ . '-sdoc-25317113'])>{{ trans('docs.directives.items.tag_table.col_wraps') }}</th></tr></thead>
                            <tbody @class([$__VIEW_ID__ . '-sdoc-253172'])>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2531721'])><td @class([$__VIEW_ID__ . '-sdoc-25317211'])><code @class([$__VIEW_ID__ . '-sdoc-253172111'])>#if</code> <code @class([$__VIEW_ID__ . '-sdoc-253172112'])>#elseif</code> <code @class([$__VIEW_ID__ . '-sdoc-253172113'])>#else</code></td><td @class([$__VIEW_ID__ . '-sdoc-25317212'])><code @class([$__VIEW_ID__ . '-sdoc-253172121'])>&#64;if</code> <code @class([$__VIEW_ID__ . '-sdoc-253172122'])>&#64;elseif</code> <code @class([$__VIEW_ID__ . '-sdoc-253172123'])>&#64;else</code></td><td @class([$__VIEW_ID__ . '-sdoc-25317213'])>{{ trans('docs.directives.items.tag_table.entire_tag') }}</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2531722'])><td @class([$__VIEW_ID__ . '-sdoc-25317221'])><code @class([$__VIEW_ID__ . '-sdoc-253172211'])>#switch</code></td><td @class([$__VIEW_ID__ . '-sdoc-25317222'])><code @class([$__VIEW_ID__ . '-sdoc-253172221'])>&#64;switch</code></td><td @class([$__VIEW_ID__ . '-sdoc-25317223'])>@startMarker('output', 'sdoc-25317223o1'){!! trans('docs.directives.items.tag_table.inner_tag') !!}@endMarker('output', 'sdoc-25317223o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2531723'])><td @class([$__VIEW_ID__ . '-sdoc-25317231'])><code @class([$__VIEW_ID__ . '-sdoc-253172311'])>#case</code> <code @class([$__VIEW_ID__ . '-sdoc-253172312'])>#default</code></td><td @class([$__VIEW_ID__ . '-sdoc-25317232'])><code @class([$__VIEW_ID__ . '-sdoc-253172321'])>&#64;case</code> <code @class([$__VIEW_ID__ . '-sdoc-253172322'])>&#64;default</code></td><td @class([$__VIEW_ID__ . '-sdoc-25317233'])>{{ trans('docs.directives.items.tag_table.child_tag') }}</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2531724'])><td @class([$__VIEW_ID__ . '-sdoc-25317241'])><code @class([$__VIEW_ID__ . '-sdoc-253172411'])>#foreach</code> <code @class([$__VIEW_ID__ . '-sdoc-253172412'])>#for</code> <code @class([$__VIEW_ID__ . '-sdoc-253172413'])>#while</code></td><td @class([$__VIEW_ID__ . '-sdoc-25317242'])><code @class([$__VIEW_ID__ . '-sdoc-253172421'])>&#64;foreach</code> <code @class([$__VIEW_ID__ . '-sdoc-253172422'])>&#64;for</code> <code @class([$__VIEW_ID__ . '-sdoc-253172423'])>&#64;while</code></td><td @class([$__VIEW_ID__ . '-sdoc-25317243'])>{{ trans('docs.directives.items.tag_table.entire_tag') }}</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2531725'])><td @class([$__VIEW_ID__ . '-sdoc-25317251'])><code @class([$__VIEW_ID__ . '-sdoc-253172511'])>#key</code></td><td @class([$__VIEW_ID__ . '-sdoc-25317252'])><code @class([$__VIEW_ID__ . '-sdoc-253172521'])>&#64;key</code></td><td @class([$__VIEW_ID__ . '-sdoc-25317253'])>{{ trans('docs.directives.items.tag_table.loop_companion') }}</td></tr>
                            </tbody>
                        </table>
                        <p @class([$__VIEW_ID__ . '-sdoc-25318', 'dir-note'])>@startMarker('output', 'sdoc-25318o1'){!! trans('docs.directives.sections.dieu_khien.items.tag_if.note') !!}@endMarker('output', 'sdoc-25318o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-25319', 'dir-note', 'dir-note--warn'])>@startMarker('output', 'sdoc-25319o1'){!! trans('docs.directives.items.tag_if_closed_set') !!}@endMarker('output', 'sdoc-25319o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-2531e10_', 'dir-note'])>@startMarker('output', 'sdoc-2531e10_o1'){!! trans('docs.directives.items.tag_if_single_rule') !!}@endMarker('output', 'sdoc-2531e10_o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-2531e11_', 'dir-note']) @attr(['style' => 'background: rgba(37, 99, 235, 0.08); border-left: 3px solid #2563eb; color: var(--ink);'])>
                            @startMarker('output', 'sdoc-2531e11_o1'){!! trans('docs.directives.items.tag_deep_link', ['url' => site_url('docs/tag-directives')]) !!}@endMarker('output', 'sdoc-2531e11_o1')
                        </p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2532', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-25321', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-253211', 'dir-name'])>&#64;if <em @class([$__VIEW_ID__ . '-sdoc-2532111'])>· &#64;elseif · &#64;else · &#64;endif</em></span><span @class([$__VIEW_ID__ . '-sdoc-253212', 'dir-kind'])>{{ trans('docs.directives.sections.dieu_khien.items.block_if.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-25322', 'dir-sig'])>&#64;if(condition)
    …
&#64;elseif(other_condition)
    …
&#64;else
    …
&#64;endif</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-25323'])>@startMarker('output', 'sdoc-25323o1'){!! trans('docs.directives.sections.dieu_khien.items.block_if.desc') !!}@endMarker('output', 'sdoc-25323o1')</p>
                        @startMarker('component', 'sdoc-2532c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_12'))
@verbatim
&#64;if(status === 'ready')
    &lt;p&gt;Sẵn sàng&lt;/p&gt;
&#64;elseif(status === 'building')
    &lt;p&gt;Đang biên dịch…&lt;/p&gt;
&#64;else
    &lt;p&gt;Có lỗi&lt;/p&gt;
&#64;endif
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__12_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_12'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__12_content])
@endMarker('component', 'sdoc-2532c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-25324', 'dir-note'])>@startMarker('output', 'sdoc-25324o1'){!! trans('docs.directives.sections.dieu_khien.items.block_if.note') !!}@endMarker('output', 'sdoc-25324o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2533', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-25331', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-253311', 'dir-name'])>&#64;foreach <em @class([$__VIEW_ID__ . '-sdoc-2533111'])>· &#64;endforeach</em></span><span @class([$__VIEW_ID__ . '-sdoc-253312', 'dir-kind'])>{{ trans('docs.directives.sections.dieu_khien.items.foreach.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-25332', 'dir-sig'])>&#64;foreach(items as item)
&#64;foreach(items as key =&gt; item)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-25333'])>@startMarker('output', 'sdoc-25333o1'){!! trans('docs.directives.sections.dieu_khien.items.foreach.desc') !!}@endMarker('output', 'sdoc-25333o1')</p>
                        @startMarker('component', 'sdoc-2533c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_13'))
@verbatim
&#64;foreach(items as item)
    &#64;key(item['id'])
    &lt;li&gt;{{ item['label'] }}&lt;/li&gt;
&#64;endforeach
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__13_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_13'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__13_content])
@endMarker('component', 'sdoc-2533c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-25334', 'dir-note', 'dir-note--warn'])>@startMarker('output', 'sdoc-25334o1'){!! trans('docs.directives.items.foreach_slot_warn') !!}@endMarker('output', 'sdoc-25334o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2534', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-25341', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-253411', 'dir-name'])>&#64;key</span><span @class([$__VIEW_ID__ . '-sdoc-253412', 'dir-kind'])>{{ trans('docs.directives.sections.dieu_khien.items.key.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-25342', 'dir-sig'])>&#64;key(expression)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-25343'])>@startMarker('output', 'sdoc-25343o1'){!! trans('docs.directives.sections.dieu_khien.items.key.desc') !!}@endMarker('output', 'sdoc-25343o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-25344'])>@startMarker('output', 'sdoc-25344o1'){!! trans('docs.directives.items.key_primitive_p') !!}@endMarker('output', 'sdoc-25344o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2535', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-25351', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-253511', 'dir-name'])>&#64;forelse <em @class([$__VIEW_ID__ . '-sdoc-2535111'])>· &#64;empty · &#64;endforelse</em></span><span @class([$__VIEW_ID__ . '-sdoc-253512', 'dir-kind'])>{{ trans('docs.directives.sections.dieu_khien.items.forelse.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-25352', 'dir-sig'])>&#64;forelse(items as item)
    …
&#64;empty
    …
&#64;endforelse</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-25353'])>@startMarker('output', 'sdoc-25353o1'){!! trans('docs.directives.sections.dieu_khien.items.forelse.desc') !!}@endMarker('output', 'sdoc-25353o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2536', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-25361', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-253611', 'dir-name'])>&#64;for <em @class([$__VIEW_ID__ . '-sdoc-2536111'])>· &#64;while</em></span><span @class([$__VIEW_ID__ . '-sdoc-253612', 'dir-kind'])>{{ trans('docs.directives.sections.dieu_khien.items.for_while.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-25362', 'dir-sig'])>&#64;for(i = 0; i &lt; n; i++) … &#64;endfor
&#64;while(condition) … &#64;endwhile</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-25363'])>@startMarker('output', 'sdoc-25363o1'){!! trans('docs.directives.sections.dieu_khien.items.for_while.desc') !!}@endMarker('output', 'sdoc-25363o1')</p>
                        @startMarker('component', 'sdoc-2536c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_14'))
@verbatim
&#64;for(i = 0; i &lt; count; i++)
    &lt;li&gt;Ping #{{ i + 1 }}&lt;/li&gt;
&#64;endfor
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__14_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_14'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__14_content])
@endMarker('component', 'sdoc-2536c1')
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2537', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-25371', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-253711', 'dir-name'])>&#64;switch <em @class([$__VIEW_ID__ . '-sdoc-2537111'])>· &#64;case · &#64;default · &#64;break</em></span><span @class([$__VIEW_ID__ . '-sdoc-253712', 'dir-kind'])>{{ trans('docs.directives.sections.dieu_khien.items.switch_case.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-25372', 'dir-sig'])>&#64;switch(expression)
    &#64;case('a')
        …
        &#64;break
    &#64;default
        …
&#64;endswitch</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-25373'])>@startMarker('output', 'sdoc-25373o1'){!! trans('docs.directives.sections.dieu_khien.items.switch_case.desc') !!}@endMarker('output', 'sdoc-25373o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2538', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-25381', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-253811', 'dir-name'])>&#64;continue <em @class([$__VIEW_ID__ . '-sdoc-2538111'])>· &#64;break</em></span><span @class([$__VIEW_ID__ . '-sdoc-253812', 'dir-kind'])>{{ trans('docs.directives.sections.dieu_khien.items.continue_break.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-25382', 'dir-sig'])>&#64;continue
&#64;break
&#64;continue(condition)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-25383'])>@startMarker('output', 'sdoc-25383o1'){!! trans('docs.directives.sections.dieu_khien.items.continue_break.desc') !!}@endMarker('output', 'sdoc-25383o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2539', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-25391', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-253911', 'dir-name'])>&#64;ssr <em @class([$__VIEW_ID__ . '-sdoc-2539111'])>· &#64;endssr</em></span><span @class([$__VIEW_ID__ . '-sdoc-253912', 'dir-kind'])>{{ trans('docs.directives.sections.dieu_khien.items.ssr_block.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-25392', 'dir-sig'])>&#64;ssr … &#64;endssr</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-25393'])>@startMarker('output', 'sdoc-25393o1'){!! trans('docs.directives.sections.dieu_khien.items.ssr_block.desc') !!}@endMarker('output', 'sdoc-25393o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-25394', 'dir-note'])>@startMarker('output', 'sdoc-25394o1'){!! trans('docs.directives.sections.dieu_khien.items.ssr_block.note') !!}@endMarker('output', 'sdoc-25394o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-253e10_', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-253e10_1', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-253e10_11', 'dir-name'])>&#64;csr <em @class([$__VIEW_ID__ . '-sdoc-253e10_111'])>· &#64;endcsr</em></span><span @class([$__VIEW_ID__ . '-sdoc-253e10_12', 'dir-kind'])>{{ trans('docs.directives.sections.dieu_khien.items.csr_block.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-253e10_2', 'dir-sig'])>&#64;csr … &#64;endcsr</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-253e10_3'])>@startMarker('output', 'sdoc-253e10_3o1'){!! trans('docs.directives.sections.dieu_khien.items.csr_block.desc') !!}@endMarker('output', 'sdoc-253e10_3o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-253e10_4', 'dir-note'])>@startMarker('output', 'sdoc-253e10_4o1'){!! trans('docs.directives.sections.dieu_khien.items.csr_block.note') !!}@endMarker('output', 'sdoc-253e10_4o1')</p>
                    </article>

                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-sdoc-26', 'dir-group']) @attr(['id' => 'thuoc-tinh'])>
                <h2 @class([$__VIEW_ID__ . '-sdoc-261'])>{{ trans('docs.directives.sections.thuoc_tinh.title') }}</h2>
                <p @class([$__VIEW_ID__ . '-sdoc-262'])>{{ trans('docs.directives.sections.thuoc_tinh.lead') }}</p>
                <div @class([$__VIEW_ID__ . '-sdoc-263', 'dir-list'])>

                    <article @class([$__VIEW_ID__ . '-sdoc-2631', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-26311', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-263111', 'dir-name'])>&#64;attr</span><span @class([$__VIEW_ID__ . '-sdoc-263112', 'dir-kind'])>{{ trans('docs.directives.sections.thuoc_tinh.items.attr.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-26312', 'dir-sig'])>&#64;attr({ name: value, ... })</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-26313'])>@startMarker('output', 'sdoc-26313o1'){!! trans('docs.directives.sections.thuoc_tinh.items.attr.desc') !!}@endMarker('output', 'sdoc-26313o1')</p>
                        @startMarker('component', 'sdoc-2631c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_15'))
@verbatim
&lt;a &#64;attr({ href: link, title: docTitle })&gt;…&lt;/a&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__15_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_15'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__15_content])
@endMarker('component', 'sdoc-2631c1')
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2632', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-26321', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-263211', 'dir-name'])>&#64;class</span><span @class([$__VIEW_ID__ . '-sdoc-263212', 'dir-kind'])>{{ trans('docs.directives.sections.thuoc_tinh.items.class_dir.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-26322', 'dir-sig'])>&#64;class({'static-class', 'conditional-class': expression})</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-26323'])>@startMarker('output', 'sdoc-26323o1'){!! trans('docs.directives.sections.thuoc_tinh.items.class_dir.desc') !!}@endMarker('output', 'sdoc-26323o1')</p>
                        @startMarker('component', 'sdoc-2632c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_16'))
@verbatim
&lt;div &#64;class({'card', 'card--active': isActive, 'card--gone': record === null})&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__16_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_16'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__16_content])
@endMarker('component', 'sdoc-2632c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-26324', 'dir-note', 'dir-note--warn'])>@startMarker('output', 'sdoc-26324o1'){!! trans('docs.directives.items.class_gt_lt_warn') !!}@endMarker('output', 'sdoc-26324o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2633', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-26331', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-263311', 'dir-name'])>&#64;style</span><span @class([$__VIEW_ID__ . '-sdoc-263312', 'dir-kind'])>{{ trans('docs.directives.sections.thuoc_tinh.items.style_dir.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-26332', 'dir-sig'])>&#64;style({ 'property': value })</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-26333'])>@startMarker('output', 'sdoc-26333o1'){!! trans('docs.directives.sections.thuoc_tinh.items.style_dir.desc') !!}@endMarker('output', 'sdoc-26333o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-26334', 'dir-note', 'dir-note--warn'])>@startMarker('output', 'sdoc-26334o1'){!! trans('docs.directives.items.style_obj_warn') !!}@endMarker('output', 'sdoc-26334o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2634', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-26341', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-263411', 'dir-name'])>&#64;bind <em @class([$__VIEW_ID__ . '-sdoc-2634111'])>· &#64;val</em></span><span @class([$__VIEW_ID__ . '-sdoc-263412', 'dir-kind'])>{{ trans('docs.directives.sections.thuoc_tinh.items.bind.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-26342', 'dir-sig'])>&#64;bind(name_state)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-26343'])>@startMarker('output', 'sdoc-26343o1'){!! trans('docs.directives.sections.thuoc_tinh.items.bind.desc') !!}@endMarker('output', 'sdoc-26343o1')</p>
                        @startMarker('component', 'sdoc-2634c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_17'))
@verbatim
&lt;input type="text" &#64;bind(name)&gt;
&lt;input type="checkbox" &#64;bind(agree)&gt;
&lt;select &#64;bind(tone)&gt;…&lt;/select&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__17_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_17'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__17_content])
@endMarker('component', 'sdoc-2634c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-26344', 'dir-note', 'dir-note--warn'])>@startMarker('output', 'sdoc-26344o1'){!! trans('docs.directives.items.bind_nested_warn') !!}@endMarker('output', 'sdoc-26344o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2635', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-26351', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-263511', 'dir-name'])>Boolean attribute</span><span @class([$__VIEW_ID__ . '-sdoc-263512', 'dir-kind'])>{{ trans('docs.directives.sections.thuoc_tinh.items.boolean_attr.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-26352', 'dir-sig'])>&#64;disabled(expression)  &#64;checked(…)  &#64;selected(…)
&#64;required(…)  &#64;readonly(…)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-26353'])>@startMarker('output', 'sdoc-26353o1'){!! trans('docs.directives.sections.thuoc_tinh.items.boolean_attr.desc') !!}@endMarker('output', 'sdoc-26353o1')</p>
                                                <table @class([$__VIEW_ID__ . '-sdoc-26354', 'dir-mini'])>
                            <tbody @class([$__VIEW_ID__ . '-sdoc-263541'])>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2635411'])><td @class([$__VIEW_ID__ . '-sdoc-26354111'])>__layout__</td><td @class([$__VIEW_ID__ . '-sdoc-26354112'])>@startMarker('output', 'sdoc-26354112o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.layout') !!}@endMarker('output', 'sdoc-26354112o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2635412'])><td @class([$__VIEW_ID__ . '-sdoc-26354121'])>__template__</td><td @class([$__VIEW_ID__ . '-sdoc-26354122'])>@startMarker('output', 'sdoc-26354122o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.template') !!}@endMarker('output', 'sdoc-26354122o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2635413'])><td @class([$__VIEW_ID__ . '-sdoc-26354131'])>__VIEW_PATH__</td><td @class([$__VIEW_ID__ . '-sdoc-26354132'])>@startMarker('output', 'sdoc-26354132o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.view_path') !!}@endMarker('output', 'sdoc-26354132o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2635414'])><td @class([$__VIEW_ID__ . '-sdoc-26354141'])>__VIEW_ID__</td><td @class([$__VIEW_ID__ . '-sdoc-26354142'])>@startMarker('output', 'sdoc-26354142o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.view_id') !!}@endMarker('output', 'sdoc-26354142o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2635415'])><td @class([$__VIEW_ID__ . '-sdoc-26354151'])>__context__</td><td @class([$__VIEW_ID__ . '-sdoc-26354152'])>@startMarker('output', 'sdoc-26354152o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.context') !!}@endMarker('output', 'sdoc-26354152o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2635416'])><td @class([$__VIEW_ID__ . '-sdoc-26354161'])>__base__ · __page__<br @class([$__VIEW_ID__ . '-sdoc-263541611'])>__component__ · __partial__</td><td @class([$__VIEW_ID__ . '-sdoc-26354162'])>@startMarker('output', 'sdoc-26354162o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.types') !!}@endMarker('output', 'sdoc-26354162o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2635417'])><td @class([$__VIEW_ID__ . '-sdoc-26354171'])>__system__</td><td @class([$__VIEW_ID__ . '-sdoc-26354172'])>@startMarker('output', 'sdoc-26354172o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.system') !!}@endMarker('output', 'sdoc-26354172o1')</td></tr>
                            </tbody>
                        </table>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2636', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-26361', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-263611', 'dir-name'])>&#64;show <em @class([$__VIEW_ID__ . '-sdoc-2636111'])>· &#64;hide</em></span><span @class([$__VIEW_ID__ . '-sdoc-263612', 'dir-kind'])>{{ trans('docs.directives.sections.thuoc_tinh.items.show_hide.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-26362', 'dir-sig'])>&#64;show(expression)
&#64;hide(expression)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-26363'])>@startMarker('output', 'sdoc-26363o1'){!! trans('docs.directives.sections.thuoc_tinh.items.show_hide.desc') !!}@endMarker('output', 'sdoc-26363o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-26364', 'dir-note', 'dir-note--warn'])>@startMarker('output', 'sdoc-26364o1'){!! trans('docs.directives.items.show_hide_warn') !!}@endMarker('output', 'sdoc-26364o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2637', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-26371', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-263711', 'dir-name'])>&#64;transition</span><span @class([$__VIEW_ID__ . '-sdoc-263712', 'dir-kind'])>{{ trans('docs.directives.sections.thuoc_tinh.items.transition.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-26372', 'dir-sig'])>&#64;transition('name')</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-26373'])>@startMarker('output', 'sdoc-26373o1'){!! trans('docs.directives.sections.thuoc_tinh.items.transition.desc') !!}@endMarker('output', 'sdoc-26373o1')</p>
                        @startMarker('component', 'sdoc-2637c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_18'))
@verbatim
&lt;article &#64;transition('row')&gt;…&lt;/article&gt;

.row-enter-active, .row-leave-active { transition: opacity .18s ease; }
.row-enter-from,   .row-leave-to     { opacity: 0; }
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__18_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_18'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__18_content])
@endMarker('component', 'sdoc-2637c1')
                    </article>

                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-sdoc-27', 'dir-group']) @attr(['id' => 'su-kien'])>
                <h2 @class([$__VIEW_ID__ . '-sdoc-271'])>{{ trans('docs.directives.sections.su_kien.title') }}</h2>
                <p @class([$__VIEW_ID__ . '-sdoc-272'])>{{ trans('docs.directives.sections.su_kien.lead') }}</p>
                <div @class([$__VIEW_ID__ . '-sdoc-273', 'dir-list'])>

                    <article @class([$__VIEW_ID__ . '-sdoc-2731', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-27311', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-273111', 'dir-name'])>@startMarker('output', 'sdoc-273111o1'){!! trans('docs.directives.items.click_name') !!}@endMarker('output', 'sdoc-273111o1')</span><span @class([$__VIEW_ID__ . '-sdoc-273112', 'dir-kind'])>{{ trans('docs.directives.sections.su_kien.items.click.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-27312', 'dir-sig'])>&#64;click(methodName())            <span @class([$__VIEW_ID__ . '-sdoc-273121', 'c'])>// invoke method in &lt;script setup&gt;</span>
&#64;click(setCount(count + 1))    <span @class([$__VIEW_ID__ . '-sdoc-273122', 'c'])>// inline expression</span>
&#64;change(update(event))         <span @class([$__VIEW_ID__ . '-sdoc-273123', 'c'])>// pass event object</span></code></div>
                        <p @class([$__VIEW_ID__ . '-sdoc-27313'])>@startMarker('output', 'sdoc-27313o1'){!! trans('docs.directives.sections.su_kien.items.click.desc') !!}@endMarker('output', 'sdoc-27313o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-27314'])>@startMarker('output', 'sdoc-27314o1'){!! trans('docs.directives.items.click_event_p') !!}@endMarker('output', 'sdoc-27314o1')</p>
                        @startMarker('component', 'sdoc-2731c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_19'))
@verbatim
&lt;form &#64;submit(save(event))&gt;
    &lt;input &#64;bind(name) &#64;keydown(onKey(event))&gt;
    &lt;button type="submit"&gt;Lưu&lt;/button&gt;
&lt;/form&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__19_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_19'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__19_content])
@endMarker('component', 'sdoc-2731c1')
                                                <table @class([$__VIEW_ID__ . '-sdoc-27315', 'dir-mini'])>
                            <tbody @class([$__VIEW_ID__ . '-sdoc-273151'])>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2731511'])><td @class([$__VIEW_ID__ . '-sdoc-27315111'])>__layout__</td><td @class([$__VIEW_ID__ . '-sdoc-27315112'])>@startMarker('output', 'sdoc-27315112o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.layout') !!}@endMarker('output', 'sdoc-27315112o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2731512'])><td @class([$__VIEW_ID__ . '-sdoc-27315121'])>__template__</td><td @class([$__VIEW_ID__ . '-sdoc-27315122'])>@startMarker('output', 'sdoc-27315122o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.template') !!}@endMarker('output', 'sdoc-27315122o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2731513'])><td @class([$__VIEW_ID__ . '-sdoc-27315131'])>__VIEW_PATH__</td><td @class([$__VIEW_ID__ . '-sdoc-27315132'])>@startMarker('output', 'sdoc-27315132o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.view_path') !!}@endMarker('output', 'sdoc-27315132o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2731514'])><td @class([$__VIEW_ID__ . '-sdoc-27315141'])>__VIEW_ID__</td><td @class([$__VIEW_ID__ . '-sdoc-27315142'])>@startMarker('output', 'sdoc-27315142o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.view_id') !!}@endMarker('output', 'sdoc-27315142o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2731515'])><td @class([$__VIEW_ID__ . '-sdoc-27315151'])>__context__</td><td @class([$__VIEW_ID__ . '-sdoc-27315152'])>@startMarker('output', 'sdoc-27315152o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.context') !!}@endMarker('output', 'sdoc-27315152o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2731516'])><td @class([$__VIEW_ID__ . '-sdoc-27315161'])>__base__ · __page__<br @class([$__VIEW_ID__ . '-sdoc-273151611'])>__component__ · __partial__</td><td @class([$__VIEW_ID__ . '-sdoc-27315162'])>@startMarker('output', 'sdoc-27315162o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.types') !!}@endMarker('output', 'sdoc-27315162o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2731517'])><td @class([$__VIEW_ID__ . '-sdoc-27315171'])>__system__</td><td @class([$__VIEW_ID__ . '-sdoc-27315172'])>@startMarker('output', 'sdoc-27315172o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.system') !!}@endMarker('output', 'sdoc-27315172o1')</td></tr>
                            </tbody>
                        </table>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2732', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-27321', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-273211', 'dir-name'])>Modifier</span><span @class([$__VIEW_ID__ . '-sdoc-273212', 'dir-kind'])>{{ trans('docs.directives.sections.su_kien.items.modifiers.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-27322', 'dir-sig'])>&#64;click.prevent(save())
&#64;click.stop.once(remove(id))</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-27323'])>@startMarker('output', 'sdoc-27323o1'){!! trans('docs.directives.sections.su_kien.items.modifiers.desc') !!}@endMarker('output', 'sdoc-27323o1')</p>
                                                <table @class([$__VIEW_ID__ . '-sdoc-27324', 'dir-mini'])>
                            <tbody @class([$__VIEW_ID__ . '-sdoc-273241'])>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2732411'])><td @class([$__VIEW_ID__ . '-sdoc-27324111'])>__layout__</td><td @class([$__VIEW_ID__ . '-sdoc-27324112'])>@startMarker('output', 'sdoc-27324112o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.layout') !!}@endMarker('output', 'sdoc-27324112o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2732412'])><td @class([$__VIEW_ID__ . '-sdoc-27324121'])>__template__</td><td @class([$__VIEW_ID__ . '-sdoc-27324122'])>@startMarker('output', 'sdoc-27324122o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.template') !!}@endMarker('output', 'sdoc-27324122o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2732413'])><td @class([$__VIEW_ID__ . '-sdoc-27324131'])>__VIEW_PATH__</td><td @class([$__VIEW_ID__ . '-sdoc-27324132'])>@startMarker('output', 'sdoc-27324132o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.view_path') !!}@endMarker('output', 'sdoc-27324132o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2732414'])><td @class([$__VIEW_ID__ . '-sdoc-27324141'])>__VIEW_ID__</td><td @class([$__VIEW_ID__ . '-sdoc-27324142'])>@startMarker('output', 'sdoc-27324142o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.view_id') !!}@endMarker('output', 'sdoc-27324142o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2732415'])><td @class([$__VIEW_ID__ . '-sdoc-27324151'])>__context__</td><td @class([$__VIEW_ID__ . '-sdoc-27324152'])>@startMarker('output', 'sdoc-27324152o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.context') !!}@endMarker('output', 'sdoc-27324152o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2732416'])><td @class([$__VIEW_ID__ . '-sdoc-27324161'])>__base__ · __page__<br @class([$__VIEW_ID__ . '-sdoc-273241611'])>__component__ · __partial__</td><td @class([$__VIEW_ID__ . '-sdoc-27324162'])>@startMarker('output', 'sdoc-27324162o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.types') !!}@endMarker('output', 'sdoc-27324162o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2732417'])><td @class([$__VIEW_ID__ . '-sdoc-27324171'])>__system__</td><td @class([$__VIEW_ID__ . '-sdoc-27324172'])>@startMarker('output', 'sdoc-27324172o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.system') !!}@endMarker('output', 'sdoc-27324172o1')</td></tr>
                            </tbody>
                        </table>
                        <p @class([$__VIEW_ID__ . '-sdoc-27325', 'dir-note', 'dir-note--warn'])>@startMarker('output', 'sdoc-27325o1'){!! trans('docs.directives.items.modifier_warn') !!}@endMarker('output', 'sdoc-27325o1')</p>
                    </article>

                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-sdoc-28', 'dir-group']) @attr(['id' => 'layout'])>
                <h2 @class([$__VIEW_ID__ . '-sdoc-281'])>{{ trans('docs.directives.sections.layout.title') }}</h2>
                <p @class([$__VIEW_ID__ . '-sdoc-282'])>{{ trans('docs.directives.sections.layout.lead') }}</p>
                <div @class([$__VIEW_ID__ . '-sdoc-283', 'dir-list'])>

                    <article @class([$__VIEW_ID__ . '-sdoc-2831', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28311', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-283111', 'dir-name'])>&#64;extends</span><span @class([$__VIEW_ID__ . '-sdoc-283112', 'dir-kind'])>{{ trans('docs.directives.sections.layout.items.extends.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-28312', 'dir-sig'])>&#64;extends(__layout__ + "public")</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-28313'])>@startMarker('output', 'sdoc-28313o1'){!! trans('docs.directives.sections.layout.items.extends.desc') !!}@endMarker('output', 'sdoc-28313o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2832', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28321', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-283211', 'dir-name'])>&#64;block <em @class([$__VIEW_ID__ . '-sdoc-2832111'])>· &#64;useBlock · &#64;endblock</em></span><span @class([$__VIEW_ID__ . '-sdoc-283212', 'dir-kind'])>{{ trans('docs.directives.sections.layout.items.block.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-28322', 'dir-sig'])><span @class([$__VIEW_ID__ . '-sdoc-283221', 'c'])>// trang:</span>
&#64;block('content') … &#64;endblock

<span @class([$__VIEW_ID__ . '-sdoc-283222', 'c'])>// layout:</span>
&#64;useBlock('content')</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-28323'])>@startMarker('output', 'sdoc-28323o1'){!! trans('docs.directives.sections.layout.items.block.desc') !!}@endMarker('output', 'sdoc-28323o1')</p>
                        @startMarker('component', 'sdoc-2832c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_20'))
@verbatim
&lt;!-- layouts/docs.sao --&gt;
&#64;extends(__layout__ + "public")
&#64;block('content')
    &lt;aside class="docs-nav"&gt;…&lt;/aside&gt;
    &lt;main&gt;&#64;useBlock('doc')&lt;/main&gt;
&#64;endblock
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__20_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_20'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__20_content])
@endMarker('component', 'sdoc-2832c1')
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2833', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28331', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-283311', 'dir-name'])>&#64;section <em @class([$__VIEW_ID__ . '-sdoc-2833111'])>· &#64;yield</em></span><span @class([$__VIEW_ID__ . '-sdoc-283312', 'dir-kind'])>{{ trans('docs.directives.sections.layout.items.section.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-28332', 'dir-sig'])>&#64;section('name') … &#64;endsection
&#64;yield('name', 'default')</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-28333'])>@startMarker('output', 'sdoc-28333o1'){!! trans('docs.directives.sections.layout.items.section.desc') !!}@endMarker('output', 'sdoc-28333o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2834', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28341', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-283411', 'dir-name'])>&#64;import</span><span @class([$__VIEW_ID__ . '-sdoc-283412', 'dir-kind'])>{{ trans('docs.directives.sections.layout.items.import_dir.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-28342', 'dir-sig'])>&#64;import(__template__ + 'counter')
&#64;import(__template__ + 'card' as card)
&#64;import({ a: 'path.a', b: __template__ + 'b' })</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-28343'])>@startMarker('output', 'sdoc-28343o1'){!! trans('docs.directives.sections.layout.items.import_dir.desc') !!}@endMarker('output', 'sdoc-28343o1')</p>
                        @startMarker('component', 'sdoc-2834c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_21'))
@verbatim
&#64;import(__template__ + 'demo.featurecard')

&lt;featurecard number="01" title="Reactive state"&gt;…&lt;/featurecard&gt;
                        @endverbatim
@exec($__env->stopSection())
@exec($__code_block__21_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_21'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__21_content])
@endMarker('component', 'sdoc-2834c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-28344', 'dir-note'])>@startMarker('output', 'sdoc-28344o1'){!! trans('docs.directives.sections.layout.items.import_dir.note') !!}@endMarker('output', 'sdoc-28344o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-28345'])>@startMarker('output', 'sdoc-28345o1'){!! trans('docs.directives.items.import_alias_p') !!}@endMarker('output', 'sdoc-28345o1')</p>
                        @startMarker('component', 'sdoc-2834c2')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_22'))
@verbatim
&#64;import(__layout__ + 'docs' as layout)

&#64;extends(layout)          {{-- y hệt &#64;extends(__layout__ + 'docs') --}}
                        @endverbatim
@exec($__env->stopSection())
@exec($__code_block__22_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_22'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__22_content])
@endMarker('component', 'sdoc-2834c2')
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2835', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28351', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-283511', 'dir-name'])>&#64;importView</span><span @class([$__VIEW_ID__ . '-sdoc-283512', 'dir-kind'])>{{ trans('docs.directives.sections.layout.items.import_view.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-28352', 'dir-sig'])>&#64;importView(__base__ + 'components.card' as Card)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-28353'])>@startMarker('output', 'sdoc-28353o1'){!! trans('docs.directives.sections.layout.items.import_view.desc') !!}@endMarker('output', 'sdoc-28353o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-28354', 'dir-note'])>@startMarker('output', 'sdoc-28354o1'){!! trans('docs.directives.sections.layout.items.import_view.note') !!}@endMarker('output', 'sdoc-28354o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2836', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28361', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-283611', 'dir-name'])>&#64;importInclude</span><span @class([$__VIEW_ID__ . '-sdoc-283612', 'dir-kind'])>{{ trans('docs.directives.sections.layout.items.import_include.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-28362', 'dir-sig'])>&#64;importInclude(Card, ['title' =&gt; 'Hello World'])</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-28363'])>@startMarker('output', 'sdoc-28363o1'){!! trans('docs.directives.sections.layout.items.import_include.desc') !!}@endMarker('output', 'sdoc-28363o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-28364', 'dir-note'])>@startMarker('output', 'sdoc-28364o1'){!! trans('docs.directives.sections.layout.items.import_include.note') !!}@endMarker('output', 'sdoc-28364o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2837', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28371', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-283711', 'dir-name'])>&#64;include</span><span @class([$__VIEW_ID__ . '-sdoc-283712', 'dir-kind'])>{{ trans('docs.directives.sections.layout.items.include.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-28372', 'dir-sig'])>&#64;include('view.path')
&#64;include('view.path', {prop: expression})</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-28373'])>@startMarker('output', 'sdoc-28373o1'){!! trans('docs.directives.sections.layout.items.include.desc') !!}@endMarker('output', 'sdoc-28373o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-28374'])>@startMarker('output', 'sdoc-28374o1'){!! trans('docs.directives.items.include_props_p') !!}@endMarker('output', 'sdoc-28374o1')</p>
                        @startMarker('component', 'sdoc-2837c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_23'))
@verbatim
&#64;foreach(ids as id)
    &#64;key(id)
    &#64;include('web.modules.roster.item', {uid: id, record: records[id] ?? null})
    {{-- hoặc, sau &#64;import(... as rosteritem): --}}
    &lt;rosteritem :uid="id" :record="records[id] ?? null" /&gt;
&#64;endforeach
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__23_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_23'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__23_content])
@endMarker('component', 'sdoc-2837c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-28375', 'dir-note'])>@startMarker('output', 'sdoc-28375o1'){!! trans('docs.directives.sections.layout.items.include.note') !!}@endMarker('output', 'sdoc-28375o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2838', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28381', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-283811', 'dir-name'])>&#64;children</span><span @class([$__VIEW_ID__ . '-sdoc-283812', 'dir-kind'])>{{ trans('docs.directives.sections.layout.items.children.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-28382', 'dir-sig'])>&#64;children</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-28383'])>@startMarker('output', 'sdoc-28383o1'){!! trans('docs.directives.sections.layout.items.children.desc') !!}@endMarker('output', 'sdoc-28383o1')</p>
                        @startMarker('component', 'sdoc-2838c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_24'))
@verbatim
&lt;!-- card.sao --&gt;
&lt;article class="card"&gt;&lt;h3&gt;{{ title }}&lt;/h3&gt;&#64;children&lt;/article&gt;

&lt;!-- bên gọi --&gt;
&lt;card title="Ví dụ"&gt;&lt;p&gt;Nội dung này đi qua slot&lt;/p&gt;&lt;/card&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__24_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_24'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__24_content])
@endMarker('component', 'sdoc-2838c1')
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2839', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28391', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-283911', 'dir-name'])>&#64;exec</span><span @class([$__VIEW_ID__ . '-sdoc-283912', 'dir-kind'])>{{ trans('docs.directives.sections.layout.items.exec.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-28392', 'dir-sig'])>&#64;exec(expression)</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-28393'])>@startMarker('output', 'sdoc-28393o1'){!! trans('docs.directives.sections.layout.items.exec.desc') !!}@endMarker('output', 'sdoc-28393o1')</p>
                    </article>

                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-sdoc-29', 'dir-group']) @attr(['id' => 'asset'])>
                <h2 @class([$__VIEW_ID__ . '-sdoc-291'])>{{ trans('docs.directives.sections.asset.title') }}</h2>
                <p @class([$__VIEW_ID__ . '-sdoc-292'])>@startMarker('output', 'sdoc-292o1'){!! trans('docs.directives.items.asset_head_p1') !!}@endMarker('output', 'sdoc-292o1')</p>
                <p @class([$__VIEW_ID__ . '-sdoc-293'])>@startMarker('output', 'sdoc-293o1'){!! trans('docs.directives.items.asset_head_p2') !!}@endMarker('output', 'sdoc-293o1')</p>
                <div @class([$__VIEW_ID__ . '-sdoc-294', 'dir-list'])>

                    <article @class([$__VIEW_ID__ . '-sdoc-2941', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-29411', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-294111', 'dir-name'])>&#64;asset <em @class([$__VIEW_ID__ . '-sdoc-2941111'])>· &#64;assets</em></span><span @class([$__VIEW_ID__ . '-sdoc-294112', 'dir-kind'])>{{ trans('docs.directives.sections.asset.items.asset.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-29412', 'dir-sig'])>&#64;asset(logo = 'images/logo.svg')<br @class([$__VIEW_ID__ . '-sdoc-294121'])>&#64;assets({icon: 'images/icon.svg', banner: 'images/b.png'})</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-29413'])>@startMarker('output', 'sdoc-29413o1'){!! trans('docs.directives.sections.asset.items.asset.desc') !!}@endMarker('output', 'sdoc-29413o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-29414'])>@startMarker('output', 'sdoc-29414o1'){!! trans('docs.directives.items.asset_prefix_p') !!}@endMarker('output', 'sdoc-29414o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-29415', 'dir-note'])>@startMarker('output', 'sdoc-29415o1'){!! trans('docs.directives.sections.asset.items.asset.note') !!}@endMarker('output', 'sdoc-29415o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2942', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-29421', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-294211', 'dir-name'])>&#64;addCssLink</span><span @class([$__VIEW_ID__ . '-sdoc-294212', 'dir-kind'])>{{ trans('docs.directives.sections.asset.items.add_css.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-29422', 'dir-sig'])>&#64;addCssLink($href, $attributes = [])</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-29423'])>@startMarker('output', 'sdoc-29423o1'){!! trans('docs.directives.sections.asset.items.add_css.desc') !!}@endMarker('output', 'sdoc-29423o1')</p>
                        @startMarker('component', 'sdoc-2942c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_25'))
@verbatim
&#64;addCssLink('/static/saola/roster.css')
&#64;addCssLink(asset('css/theme.css'), ['id' =&gt; 'theme', 'media' =&gt; 'print'])
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__25_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_25'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__25_content])
@endMarker('component', 'sdoc-2942c1')
                        <p @class([$__VIEW_ID__ . '-sdoc-29424', 'dir-note'])>@startMarker('output', 'sdoc-29424o1'){!! trans('docs.directives.sections.asset.items.add_css.note') !!}@endMarker('output', 'sdoc-29424o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2943', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-29431', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-294311', 'dir-name'])>&#64;addScriptSrc</span><span @class([$__VIEW_ID__ . '-sdoc-294312', 'dir-kind'])>{{ trans('docs.directives.sections.asset.items.add_script.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-29432', 'dir-sig'])>&#64;addScriptSrc($src, $attributes = [])</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-29433'])>@startMarker('output', 'sdoc-29433o1'){!! trans('docs.directives.sections.asset.items.add_script.desc') !!}@endMarker('output', 'sdoc-29433o1')</p>
                        @startMarker('component', 'sdoc-2943c1')
                        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_26'))
@verbatim
&#64;addScriptSrc('https://cdn.example.com/prism.min.js', ['data-manual' =&gt; true])
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__26_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_26'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__26_content])
@endMarker('component', 'sdoc-2943c1')
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2944', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-29441', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-294411', 'dir-name'])>{{ trans('docs.directives.items.lifecycle_name') }}</span><span @class([$__VIEW_ID__ . '-sdoc-294412', 'dir-kind'])>{{ trans('docs.directives.sections.asset.items.lifecycle.kind') }}</span></div>
                        <p @class([$__VIEW_ID__ . '-sdoc-29442'])>@startMarker('output', 'sdoc-29442o1'){!! trans('docs.directives.sections.asset.items.lifecycle.desc') !!}@endMarker('output', 'sdoc-29442o1')</p>
                                                <table @class([$__VIEW_ID__ . '-sdoc-29443', 'dir-mini'])>
                            <tbody @class([$__VIEW_ID__ . '-sdoc-294431'])>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2944311'])><td @class([$__VIEW_ID__ . '-sdoc-29443111'])>__layout__</td><td @class([$__VIEW_ID__ . '-sdoc-29443112'])>@startMarker('output', 'sdoc-29443112o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.layout') !!}@endMarker('output', 'sdoc-29443112o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2944312'])><td @class([$__VIEW_ID__ . '-sdoc-29443121'])>__template__</td><td @class([$__VIEW_ID__ . '-sdoc-29443122'])>@startMarker('output', 'sdoc-29443122o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.template') !!}@endMarker('output', 'sdoc-29443122o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2944313'])><td @class([$__VIEW_ID__ . '-sdoc-29443131'])>__VIEW_PATH__</td><td @class([$__VIEW_ID__ . '-sdoc-29443132'])>@startMarker('output', 'sdoc-29443132o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.view_path') !!}@endMarker('output', 'sdoc-29443132o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2944314'])><td @class([$__VIEW_ID__ . '-sdoc-29443141'])>__VIEW_ID__</td><td @class([$__VIEW_ID__ . '-sdoc-29443142'])>@startMarker('output', 'sdoc-29443142o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.view_id') !!}@endMarker('output', 'sdoc-29443142o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2944315'])><td @class([$__VIEW_ID__ . '-sdoc-29443151'])>__context__</td><td @class([$__VIEW_ID__ . '-sdoc-29443152'])>@startMarker('output', 'sdoc-29443152o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.context') !!}@endMarker('output', 'sdoc-29443152o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2944316'])><td @class([$__VIEW_ID__ . '-sdoc-29443161'])>__base__ · __page__<br @class([$__VIEW_ID__ . '-sdoc-294431611'])>__component__ · __partial__</td><td @class([$__VIEW_ID__ . '-sdoc-29443162'])>@startMarker('output', 'sdoc-29443162o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.types') !!}@endMarker('output', 'sdoc-29443162o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2944317'])><td @class([$__VIEW_ID__ . '-sdoc-29443171'])>__system__</td><td @class([$__VIEW_ID__ . '-sdoc-29443172'])>@startMarker('output', 'sdoc-29443172o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.system') !!}@endMarker('output', 'sdoc-29443172o1')</td></tr>
                            </tbody>
                        </table>
                        <p @class([$__VIEW_ID__ . '-sdoc-29444'])>@startMarker('output', 'sdoc-29444o1'){!! trans('docs.directives.items.asset_teardown_p') !!}@endMarker('output', 'sdoc-29444o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-29445', 'dir-note'])>@startMarker('output', 'sdoc-29445o1'){!! trans('docs.directives.sections.asset.items.lifecycle.note') !!}@endMarker('output', 'sdoc-29445o1')</p>
                    </article>

                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-sdoc-2e10_', 'dir-group']) @attr(['id' => 'tien-ich'])>
                <h2 @class([$__VIEW_ID__ . '-sdoc-2e10_1'])>{{ trans('docs.directives.sections.tien_ich.title') }}</h2>
                <p @class([$__VIEW_ID__ . '-sdoc-2e10_2'])>{{ trans('docs.directives.sections.tien_ich.lead') }}</p>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_3', 'dir-list'])>

                    <article @class([$__VIEW_ID__ . '-sdoc-2e10_31', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_311', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_3111', 'dir-name'])>&#64;csrf <em @class([$__VIEW_ID__ . '-sdoc-2e10_31111'])>· &#64;method</em></span><span @class([$__VIEW_ID__ . '-sdoc-2e10_3112', 'dir-kind'])>{{ trans('docs.directives.sections.tien_ich.items.csrf_method.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_312', 'dir-sig'])>&#64;csrf
&#64;method('PUT')</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e10_313'])>@startMarker('output', 'sdoc-2e10_313o1'){!! trans('docs.directives.sections.tien_ich.items.csrf_method.desc') !!}@endMarker('output', 'sdoc-2e10_313o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2e10_32', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_321', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_3211', 'dir-name'])>&#64;auth <em @class([$__VIEW_ID__ . '-sdoc-2e10_32111'])>· &#64;guest</em></span><span @class([$__VIEW_ID__ . '-sdoc-2e10_3212', 'dir-kind'])>{{ trans('docs.directives.sections.tien_ich.items.auth_guest.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_322', 'dir-sig'])>&#64;auth … &#64;endauth
&#64;guest … &#64;endguest</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e10_323'])>@startMarker('output', 'sdoc-2e10_323o1'){!! trans('docs.directives.sections.tien_ich.items.auth_guest.desc') !!}@endMarker('output', 'sdoc-2e10_323o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2e10_33', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_331', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_3311', 'dir-name'])>&#64;can <em @class([$__VIEW_ID__ . '-sdoc-2e10_33111'])>· &#64;cannot</em></span><span @class([$__VIEW_ID__ . '-sdoc-2e10_3312', 'dir-kind'])>{{ trans('docs.directives.sections.tien_ich.items.can_cannot.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_332', 'dir-sig'])>&#64;can('permission', $model) … &#64;endcan</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e10_333'])>@startMarker('output', 'sdoc-2e10_333o1'){!! trans('docs.directives.sections.tien_ich.items.can_cannot.desc') !!}@endMarker('output', 'sdoc-2e10_333o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2e10_34', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_341', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_3411', 'dir-name'])>&#64;error</span><span @class([$__VIEW_ID__ . '-sdoc-2e10_3412', 'dir-kind'])>{{ trans('docs.directives.sections.tien_ich.items.error.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_342', 'dir-sig'])>&#64;error('field') … &#64;enderror</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e10_343'])>@startMarker('output', 'sdoc-2e10_343o1'){!! trans('docs.directives.sections.tien_ich.items.error.desc') !!}@endMarker('output', 'sdoc-2e10_343o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2e10_35', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_351', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_3511', 'dir-name'])>&#64;hasSection</span><span @class([$__VIEW_ID__ . '-sdoc-2e10_3512', 'dir-kind'])>{{ trans('docs.directives.sections.tien_ich.items.has_section.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_352', 'dir-sig'])>&#64;hasSection('name') … &#64;endhassection</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e10_353'])>@startMarker('output', 'sdoc-2e10_353o1'){!! trans('docs.directives.sections.tien_ich.items.has_section.desc') !!}@endMarker('output', 'sdoc-2e10_353o1')</p>
                    </article>

                    <article @class([$__VIEW_ID__ . '-sdoc-2e10_36', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_361', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_3611', 'dir-name'])>&#64;verbatim</span><span @class([$__VIEW_ID__ . '-sdoc-2e10_3612', 'dir-kind'])>{{ trans('docs.directives.sections.tien_ich.items.verbatim.kind') }}</span></div>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e10_362', 'dir-sig'])>&#64;verbatim … &#64;endverbatim</div>
                        <p @class([$__VIEW_ID__ . '-sdoc-2e10_363'])>@startMarker('output', 'sdoc-2e10_363o1'){!! trans('docs.directives.sections.tien_ich.items.verbatim.desc') !!}@endMarker('output', 'sdoc-2e10_363o1')</p>
                    </article>

                </div>
            </section>

            <section @class([$__VIEW_ID__ . '-sdoc-2e11_', 'dir-group']) @attr(['id' => 'magic'])>
                <h2 @class([$__VIEW_ID__ . '-sdoc-2e11_1'])>{{ trans('docs.directives.sections.magic.title') }}</h2>
                <p @class([$__VIEW_ID__ . '-sdoc-2e11_2'])>{{ trans('docs.directives.sections.magic.lead') }}</p>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_3', 'dir-list'])>
                    <article @class([$__VIEW_ID__ . '-sdoc-2e11_31', 'dir'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-2e11_311', 'dir-head'])><span @class([$__VIEW_ID__ . '-sdoc-2e11_3111', 'dir-name'])>{{ trans('docs.directives.items.magic_list_name') }}</span><span @class([$__VIEW_ID__ . '-sdoc-2e11_3112', 'dir-kind'])>{{ trans('docs.directives.sections.magic.items.magic_list.kind') }}</span></div>
                                                <table @class([$__VIEW_ID__ . '-sdoc-2e11_312', 'dir-mini'])>
                            <tbody @class([$__VIEW_ID__ . '-sdoc-2e11_3121'])>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2e11_31211'])><td @class([$__VIEW_ID__ . '-sdoc-2e11_312111'])>__layout__</td><td @class([$__VIEW_ID__ . '-sdoc-2e11_312112'])>@startMarker('output', 'sdoc-2e11_312112o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.layout') !!}@endMarker('output', 'sdoc-2e11_312112o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2e11_31212'])><td @class([$__VIEW_ID__ . '-sdoc-2e11_312121'])>__template__</td><td @class([$__VIEW_ID__ . '-sdoc-2e11_312122'])>@startMarker('output', 'sdoc-2e11_312122o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.template') !!}@endMarker('output', 'sdoc-2e11_312122o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2e11_31213'])><td @class([$__VIEW_ID__ . '-sdoc-2e11_312131'])>__VIEW_PATH__</td><td @class([$__VIEW_ID__ . '-sdoc-2e11_312132'])>@startMarker('output', 'sdoc-2e11_312132o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.view_path') !!}@endMarker('output', 'sdoc-2e11_312132o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2e11_31214'])><td @class([$__VIEW_ID__ . '-sdoc-2e11_312141'])>__VIEW_ID__</td><td @class([$__VIEW_ID__ . '-sdoc-2e11_312142'])>@startMarker('output', 'sdoc-2e11_312142o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.view_id') !!}@endMarker('output', 'sdoc-2e11_312142o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2e11_31215'])><td @class([$__VIEW_ID__ . '-sdoc-2e11_312151'])>__context__</td><td @class([$__VIEW_ID__ . '-sdoc-2e11_312152'])>@startMarker('output', 'sdoc-2e11_312152o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.context') !!}@endMarker('output', 'sdoc-2e11_312152o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2e11_31216'])><td @class([$__VIEW_ID__ . '-sdoc-2e11_312161'])>__base__ · __page__<br @class([$__VIEW_ID__ . '-sdoc-2e11_3121611'])>__component__ · __partial__</td><td @class([$__VIEW_ID__ . '-sdoc-2e11_312162'])>@startMarker('output', 'sdoc-2e11_312162o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.types') !!}@endMarker('output', 'sdoc-2e11_312162o1')</td></tr>
                                <tr @class([$__VIEW_ID__ . '-sdoc-2e11_31217'])><td @class([$__VIEW_ID__ . '-sdoc-2e11_312171'])>__system__</td><td @class([$__VIEW_ID__ . '-sdoc-2e11_312172'])>@startMarker('output', 'sdoc-2e11_312172o1'){!! trans('docs.directives.sections.magic.items.magic_list.table.system') !!}@endMarker('output', 'sdoc-2e11_312172o1')</td></tr>
                            </tbody>
                        </table>
                    </article>
                </div>
            </section>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/tag-directives')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.directives.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.directives.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.directives.next.button') }}</span>
        </a>
    @endblock
