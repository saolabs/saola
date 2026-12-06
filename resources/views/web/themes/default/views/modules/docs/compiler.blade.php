
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.compiler.meta.title'))
    @section('meta:description', trans('docs.compiler.meta.description'))
    @section('meta:keywords', trans('docs.compiler.meta.keywords'))
    @block('doc')
        <section @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero', 'page-hero-compiler'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])><p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>02 / COMPILER</span> {{ trans('docs.compiler.hero.kicker') }}</p><h1 @class([$__VIEW_ID__ . '-sdoc-112'])>@startMarker('output', 'sdoc-112o1'){!! trans('docs.compiler.hero.title') !!}@endMarker('output', 'sdoc-112o1')</h1></div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])><p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.compiler.hero.desc') }}</p><dl @class([$__VIEW_ID__ . '-sdoc-122'])><div @class([$__VIEW_ID__ . '-sdoc-1221'])><dt @class([$__VIEW_ID__ . '-sdoc-12211'])>SOURCE</dt><dd @class([$__VIEW_ID__ . '-sdoc-12212'])>component.sao</dd></div><div @class([$__VIEW_ID__ . '-sdoc-1222'])><dt @class([$__VIEW_ID__ . '-sdoc-12221'])>TARGETS</dt><dd @class([$__VIEW_ID__ . '-sdoc-12222'])>.blade.php + .js</dd></div></dl></div>
        </section>

        <section @class([$__VIEW_ID__ . '-sdoc-2', 'compiler-board'])>
            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim<article class="card">
  <h2>{{ title }}</h2>
  @children
</article>@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "SOURCE", 'title' => "card.sao", 'lang' => "html", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')

            <div @class([$__VIEW_ID__ . '-sdoc-21', 'compile-spine']) @attr(['style' => 'flex-direction: column; min-height: 180px;'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>PARSE</span><i @class([$__VIEW_ID__ . '-sdoc-212'])>↓</i><strong @class([$__VIEW_ID__ . '-sdoc-213'])>AST</strong><i @class([$__VIEW_ID__ . '-sdoc-214']) @attr(['style' => 'letter-spacing: 40px; font-size: 24px; margin-top: 10px;'])>↙ ↘</i><span @class([$__VIEW_ID__ . '-sdoc-215'])>GENERATE</span></div>
            <div @class([$__VIEW_ID__ . '-sdoc-22', 'target-stack']) @attr(['style' => 'grid-template-columns: 1fr 1fr; align-items: stretch;'])>
                @startMarker('component', 'sdoc-22c1')
                @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@verbatim<article class="card">
  <h2>{{ $title }}</h2>
  {!! $__ONE_CHILDREN_CONTENT__ !!}
</article>@endverbatim
@exec($__env->stopSection())
@exec($__code_window__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@include($__component__ . 'code-window', ['label' => "SERVER", 'title' => "card.blade.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__1_content])
@endMarker('component', 'sdoc-22c1')

                @startMarker('component', 'sdoc-22c2')
                @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@verbatimreturn this.wrapper([
  this.html('article', [
    this.output(title),
    this.children()
  ])
]);@endverbatim
@exec($__env->stopSection())
@exec($__code_window__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@include($__component__ . 'code-window', ['label' => "CLIENT", 'title' => "Card.js", 'lang' => "js", 'dark' => true, '__ONE_CHILDREN_CONTENT__' => $__code_window__2_content])
@endMarker('component', 'sdoc-22c2')
            </div>
        </section>

        <section @class([$__VIEW_ID__ . '-sdoc-3', 'content-grid-section'])>
            <div @class([$__VIEW_ID__ . '-sdoc-31', 'section-head', 'compact'])><p @class([$__VIEW_ID__ . '-sdoc-311', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-3111'])>SEMANTICS</span> {{ trans('docs.compiler.semantics.kicker') }}</p><h2 @class([$__VIEW_ID__ . '-sdoc-312'])>@startMarker('output', 'sdoc-312o1'){!! trans('docs.compiler.semantics.title') !!}@endMarker('output', 'sdoc-312o1')</h2></div>
            <div @class([$__VIEW_ID__ . '-sdoc-32', 'compare-grid'])>
                <article @class([$__VIEW_ID__ . '-sdoc-321'])><span @class([$__VIEW_ID__ . '-sdoc-3211'])>INCLUDE</span><h3 @class([$__VIEW_ID__ . '-sdoc-3212'])>{{ trans('docs.compiler.semantics.include_title') }}</h3><p @class([$__VIEW_ID__ . '-sdoc-3213'])>@startMarker('output', 'sdoc-3213o1'){!! trans('docs.compiler.semantics.include_desc') !!}@endMarker('output', 'sdoc-3213o1')</p><ul @class([$__VIEW_ID__ . '-sdoc-3214'])><li @class([$__VIEW_ID__ . '-sdoc-32141'])>{{ trans('docs.compiler.semantics.include_li1') }}</li><li @class([$__VIEW_ID__ . '-sdoc-32142'])>{{ trans('docs.compiler.semantics.include_li2') }}</li><li @class([$__VIEW_ID__ . '-sdoc-32143'])>{{ trans('docs.compiler.semantics.include_li3') }}</li></ul></article>
                <article @class([$__VIEW_ID__ . '-sdoc-322'])><span @class([$__VIEW_ID__ . '-sdoc-3221'])>CHILDREN</span><h3 @class([$__VIEW_ID__ . '-sdoc-3222'])>{{ trans('docs.compiler.semantics.children_title') }}</h3><p @class([$__VIEW_ID__ . '-sdoc-3223'])>@startMarker('output', 'sdoc-3223o1'){!! trans('docs.compiler.semantics.children_desc') !!}@endMarker('output', 'sdoc-3223o1')</p><ul @class([$__VIEW_ID__ . '-sdoc-3224'])><li @class([$__VIEW_ID__ . '-sdoc-32241'])>{{ trans('docs.compiler.semantics.children_li1') }}</li><li @class([$__VIEW_ID__ . '-sdoc-32242'])>{{ trans('docs.compiler.semantics.children_li2') }}</li><li @class([$__VIEW_ID__ . '-sdoc-32243'])>{{ trans('docs.compiler.semantics.children_li3') }}</li></ul></article>
                <article @class([$__VIEW_ID__ . '-sdoc-323'])><span @class([$__VIEW_ID__ . '-sdoc-3231'])>ROOT AST</span><h3 @class([$__VIEW_ID__ . '-sdoc-3232'])>{{ trans('docs.compiler.semantics.root_title') }}</h3><p @class([$__VIEW_ID__ . '-sdoc-3233'])>{{ trans('docs.compiler.semantics.root_desc') }}</p><ul @class([$__VIEW_ID__ . '-sdoc-3234'])><li @class([$__VIEW_ID__ . '-sdoc-32341'])>{{ trans('docs.compiler.semantics.root_li1') }}</li><li @class([$__VIEW_ID__ . '-sdoc-32342'])>{{ trans('docs.compiler.semantics.root_li2') }}</li><li @class([$__VIEW_ID__ . '-sdoc-32343'])>{{ trans('docs.compiler.semantics.root_li3') }}</li></ul></article>
            </div>
        </section>

        <section @class([$__VIEW_ID__ . '-sdoc-4', 'directive-section'])>
            <div @class([$__VIEW_ID__ . '-sdoc-41'])><p @class([$__VIEW_ID__ . '-sdoc-411', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-4111'])>DIRECTIVE MAP</span> {{ trans('docs.compiler.directives.kicker') }}</p><h2 @class([$__VIEW_ID__ . '-sdoc-412'])>@startMarker('output', 'sdoc-412o1'){!! trans('docs.compiler.directives.title') !!}@endMarker('output', 'sdoc-412o1')</h2></div>
            <div @class([$__VIEW_ID__ . '-sdoc-42', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-421'])><code @class([$__VIEW_ID__ . '-sdoc-4211'])><span @class([$__VIEW_ID__ . '-sdoc-42111', 'directive-token'])>extends</span></code><span @class([$__VIEW_ID__ . '-sdoc-4212'])>{{ trans('docs.compiler.directives.extends') }}</span><b @class([$__VIEW_ID__ . '-sdoc-4213'])>STRUCTURE</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-422'])><code @class([$__VIEW_ID__ . '-sdoc-4221'])><span @class([$__VIEW_ID__ . '-sdoc-42211', 'directive-token'])>block</span> / <span @class([$__VIEW_ID__ . '-sdoc-42212', 'directive-token'])>useBlock</span></code><span @class([$__VIEW_ID__ . '-sdoc-4222'])>{{ trans('docs.compiler.directives.block') }}</span><b @class([$__VIEW_ID__ . '-sdoc-4223'])>COMPOSITION</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-423'])><code @class([$__VIEW_ID__ . '-sdoc-4231'])><span @class([$__VIEW_ID__ . '-sdoc-42311', 'directive-token'])>include</span></code><span @class([$__VIEW_ID__ . '-sdoc-4232'])>{{ trans('docs.compiler.directives.include') }}</span><b @class([$__VIEW_ID__ . '-sdoc-4233'])>VIEW</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-424'])><code @class([$__VIEW_ID__ . '-sdoc-4241'])><span @class([$__VIEW_ID__ . '-sdoc-42411', 'directive-token'])>children</span></code><span @class([$__VIEW_ID__ . '-sdoc-4242'])>{{ trans('docs.compiler.directives.children') }}</span><b @class([$__VIEW_ID__ . '-sdoc-4243'])>CONTENT</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-425'])><code @class([$__VIEW_ID__ . '-sdoc-4251'])><span @class([$__VIEW_ID__ . '-sdoc-42511', 'directive-token'])>if</span> / <span @class([$__VIEW_ID__ . '-sdoc-42512', 'directive-token'])>foreach</span></code><span @class([$__VIEW_ID__ . '-sdoc-4252'])>{{ trans('docs.compiler.directives.if_for') }}</span><b @class([$__VIEW_ID__ . '-sdoc-4253'])>CONTROL</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-426'])><code @class([$__VIEW_ID__ . '-sdoc-4261'])><span @class([$__VIEW_ID__ . '-sdoc-42611', 'directive-token'])>click</span> / <span @class([$__VIEW_ID__ . '-sdoc-42612', 'directive-token'])>bind</span></code><span @class([$__VIEW_ID__ . '-sdoc-4262'])>{{ trans('docs.compiler.directives.click_bind') }}</span><b @class([$__VIEW_ID__ . '-sdoc-4263'])>BEHAVIOR</b></div>
            </div>
        </section>
        <a @class([$__VIEW_ID__ . '-sdoc-5', 'doc-next']) @attr(['href' => site_url('docs/sao-file')])>
            <div @class([$__VIEW_ID__ . '-sdoc-51'])><span @class([$__VIEW_ID__ . '-sdoc-511'])>{{ trans('docs.compiler.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-512'])>{{ trans('docs.compiler.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-52', 'button', 'button-primary'])>{{ trans('docs.compiler.next.button') }}</span>
        </a>
    @endblock
