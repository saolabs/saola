
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.getting_started.meta.title'))
    @section('meta:description', trans('docs.getting_started.meta.description'))
    @section('meta:keywords', trans('docs.getting_started.meta.keywords'))
    @block('doc')
        <section @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero', 'page-hero-start'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])><p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>04 / GETTING STARTED</span> {{ trans('docs.getting_started.hero.kicker') }}</p><h1 @class([$__VIEW_ID__ . '-sdoc-112'])>@startMarker('output', 'sdoc-112o1'){!! trans('docs.getting_started.hero.title') !!}@endMarker('output', 'sdoc-112o1')</h1></div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])><p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.getting_started.hero.desc') }}</p><dl @class([$__VIEW_ID__ . '-sdoc-122'])><div @class([$__VIEW_ID__ . '-sdoc-1221'])><dt @class([$__VIEW_ID__ . '-sdoc-12211'])>TIME TO MODEL</dt><dd @class([$__VIEW_ID__ . '-sdoc-12212'])>{{ trans('docs.getting_started.hero.time') }}</dd></div><div @class([$__VIEW_ID__ . '-sdoc-1222'])><dt @class([$__VIEW_ID__ . '-sdoc-12221'])>REQUIRES</dt><dd @class([$__VIEW_ID__ . '-sdoc-12222'])>{{ trans('docs.getting_started.hero.requires') }}</dd></div></dl></div>
        </section>

        <section @class([$__VIEW_ID__ . '-sdoc-2', 'start-layout'])>
            <aside @class([$__VIEW_ID__ . '-sdoc-21'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>{{ trans('docs.getting_started.aside_title') }}</span><a @class([$__VIEW_ID__ . '-sdoc-212']) @attr(['href' => '#install'])>{{ trans('docs.getting_started.nav.install') }}</a><a @class([$__VIEW_ID__ . '-sdoc-213']) @attr(['href' => '#editor'])>{{ trans('docs.getting_started.nav.editor') }}</a><a @class([$__VIEW_ID__ . '-sdoc-214']) @attr(['href' => '#module'])>{{ trans('docs.getting_started.nav.module') }}</a><a @class([$__VIEW_ID__ . '-sdoc-215']) @attr(['href' => '#view'])>{{ trans('docs.getting_started.nav.view') }}</a><a @class([$__VIEW_ID__ . '-sdoc-216']) @attr(['href' => '#compile'])>{{ trans('docs.getting_started.nav.compile') }}</a><a @class([$__VIEW_ID__ . '-sdoc-217']) @attr(['href' => '#verify'])>{{ trans('docs.getting_started.nav.verify') }}</a></aside>
            <div @class([$__VIEW_ID__ . '-sdoc-22', 'start-steps'])>
                <article @class([$__VIEW_ID__ . '-sdoc-221']) @attr(['id' => 'install'])><span @class([$__VIEW_ID__ . '-sdoc-2211'])>00</span><div @class([$__VIEW_ID__ . '-sdoc-2212'])><p @class([$__VIEW_ID__ . '-sdoc-22121', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-221211'])>INSTALL</span> {{ trans('docs.getting_started.steps.s0_kicker') }}</p><h2 @class([$__VIEW_ID__ . '-sdoc-22122'])>{{ trans('docs.getting_started.steps.s0_title') }}</h2><p @class([$__VIEW_ID__ . '-sdoc-22123'])>@startMarker('output', 'sdoc-22123o1'){!! trans('docs.getting_started.steps.s0_desc') !!}@endMarker('output', 'sdoc-22123o1')</p>
                    @startMarker('component', 'sdoc-2212c1')
                    @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
composer require saola/core saola/compiler
npm install --save-dev @saolabs/builder
npm install @saolabs/client
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "bash", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'sdoc-2212c1')
                    <p @class([$__VIEW_ID__ . '-sdoc-22124'])>@startMarker('output', 'sdoc-22124o1'){!! trans('docs.getting_started.steps.s0_tip') !!}@endMarker('output', 'sdoc-22124o1')</p>
                </div></article>
                <article @class([$__VIEW_ID__ . '-sdoc-222']) @attr(['id' => 'editor'])><span @class([$__VIEW_ID__ . '-sdoc-2221'])>IDE</span><div @class([$__VIEW_ID__ . '-sdoc-2222'])><p @class([$__VIEW_ID__ . '-sdoc-22221', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-222211'])>EXTENSION</span> {{ trans('docs.getting_started.steps.editor_kicker') }}</p><h2 @class([$__VIEW_ID__ . '-sdoc-22222'])>{{ trans('docs.getting_started.steps.editor_title') }}</h2><p @class([$__VIEW_ID__ . '-sdoc-22223'])>@startMarker('output', 'sdoc-22223o1'){!! trans('docs.getting_started.steps.editor_desc') !!}@endMarker('output', 'sdoc-22223o1')</p>
                    <p @class([$__VIEW_ID__ . '-sdoc-22224']) @attr(['style' => 'margin: 12px 0 16px; display: flex; flex-wrap: wrap; gap: 10px;'])>
                        <a @class([$__VIEW_ID__ . '-sdoc-222241', 'button', 'button-primary']) @attr(['href' => 'https://marketplace.visualstudio.com/items?itemName=saolabs.saola-language-support', 'target' => '_blank', 'rel' => 'noopener noreferrer'])>{{ trans('docs.getting_started.steps.editor_marketplace_btn') }}</a>
                        <a @class([$__VIEW_ID__ . '-sdoc-222242', 'button', 'button-light']) @attr(['href' => '/downloads/saola-language-support-1.2.2.vsix', 'download' => 'saola-language-support-1.2.2.vsix'])>{{ trans('docs.getting_started.steps.editor_download_btn') }}</a>
                    </p>
                    @startMarker('component', 'sdoc-2222c1')
                    @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@verbatim
# VS Code Marketplace (ID: saolabs.saola-language-support)
code --install-extension saolabs.saola-language-support

# Or install from downloaded .vsix
code --install-extension saola-language-support-1.2.2.vsix
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@include($__component__ . 'code-block', ['lang' => "bash", '__ONE_CHILDREN_CONTENT__' => $__code_block__1_content])
@endMarker('component', 'sdoc-2222c1')
                    @startMarker('component', 'sdoc-2222c2')
                    @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_2'))
@verbatim
"[saola]": {
    "editor.defaultFormatter": "saolabs.saola-language-support",
    "editor.formatOnSave": true
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_2'))
@include($__component__ . 'code-block', ['lang' => "json", '__ONE_CHILDREN_CONTENT__' => $__code_block__2_content])
@endMarker('component', 'sdoc-2222c2')
                    <p @class([$__VIEW_ID__ . '-sdoc-22225'])>@startMarker('output', 'sdoc-22225o1'){!! trans('docs.getting_started.steps.editor_tip') !!}@endMarker('output', 'sdoc-22225o1')</p>
                </div></article>
                <article @class([$__VIEW_ID__ . '-sdoc-223']) @attr(['id' => 'module'])><span @class([$__VIEW_ID__ . '-sdoc-2231'])>01</span><div @class([$__VIEW_ID__ . '-sdoc-2232'])><p @class([$__VIEW_ID__ . '-sdoc-22321', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-223211'])>ROUTE</span> {{ trans('docs.getting_started.steps.s1_kicker') }}</p><h2 @class([$__VIEW_ID__ . '-sdoc-22322'])>{{ trans('docs.getting_started.steps.s1_title') }}</h2><p @class([$__VIEW_ID__ . '-sdoc-22323'])>{{ trans('docs.getting_started.steps.s1_desc') }}</p>
                    @startMarker('component', 'sdoc-2232c1')
                    @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_3'))
@verbatim
System::context('web')
    -&gt;module('home', ['prefix' =&gt; '/'])
    -&gt;controller(HomeController::class)
    -&gt;group(function ($module) {
        $module-&gt;get('/', 'index')-&gt;name('index');
    });
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__3_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_3'))
@include($__component__ . 'code-block', ['lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_block__3_content])
@endMarker('component', 'sdoc-2232c1')
                </div></article>
                <article @class([$__VIEW_ID__ . '-sdoc-224']) @attr(['id' => 'view'])><span @class([$__VIEW_ID__ . '-sdoc-2241'])>02</span><div @class([$__VIEW_ID__ . '-sdoc-2242'])><p @class([$__VIEW_ID__ . '-sdoc-22421', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-224211'])>VIEW</span> {{ trans('docs.getting_started.steps.s2_kicker') }}</p><h2 @class([$__VIEW_ID__ . '-sdoc-22422'])>@startMarker('output', 'sdoc-22422o1'){!! trans('docs.getting_started.steps.s2_title') !!}@endMarker('output', 'sdoc-22422o1')</h2><p @class([$__VIEW_ID__ . '-sdoc-22423'])>{{ trans('docs.getting_started.steps.s2_desc') }}</p>
                    @startMarker('component', 'sdoc-2242c1')
                    @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_4'))
@verbatim
&#64;states({ count: 0 })

&lt;template&gt;
    &#64;extends(__layout__ + "public")
    &#64;block('content')
        &lt;button &#64;click(setCount(count + 1))&gt;
            Count: {{ count }}
        &lt;/button&gt;
    &#64;endblock
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__4_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_4'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__4_content])
@endMarker('component', 'sdoc-2242c1')
                </div></article>
                <article @class([$__VIEW_ID__ . '-sdoc-225']) @attr(['id' => 'compile'])><span @class([$__VIEW_ID__ . '-sdoc-2251'])>03</span><div @class([$__VIEW_ID__ . '-sdoc-2252'])><p @class([$__VIEW_ID__ . '-sdoc-22521', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-225211'])>BUILD</span> {{ trans('docs.getting_started.steps.s3_kicker') }}</p><h2 @class([$__VIEW_ID__ . '-sdoc-22522'])>{{ trans('docs.getting_started.steps.s3_title') }}</h2><p @class([$__VIEW_ID__ . '-sdoc-22523'])>{{ trans('docs.getting_started.steps.s3_desc') }}</p>
                    @startMarker('component', 'sdoc-2252c1')
                    @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_5'))
@verbatim
npm run build:views:web
npm run build:web

# development
npm run dev:web
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__5_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_5'))
@include($__component__ . 'code-block', ['lang' => "bash", '__ONE_CHILDREN_CONTENT__' => $__code_block__5_content])
@endMarker('component', 'sdoc-2252c1')
                </div></article>
                <article @class([$__VIEW_ID__ . '-sdoc-226']) @attr(['id' => 'verify'])><span @class([$__VIEW_ID__ . '-sdoc-2261'])>04</span><div @class([$__VIEW_ID__ . '-sdoc-2262'])><p @class([$__VIEW_ID__ . '-sdoc-22621', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-226211'])>VERIFY</span> {{ trans('docs.getting_started.steps.s4_kicker') }}</p><h2 @class([$__VIEW_ID__ . '-sdoc-22622'])>{{ trans('docs.getting_started.steps.s4_title') }}</h2><p @class([$__VIEW_ID__ . '-sdoc-22623'])>{{ trans('docs.getting_started.steps.s4_desc') }}</p><ul @class([$__VIEW_ID__ . '-sdoc-22624', 'check-list'])><li @class([$__VIEW_ID__ . '-sdoc-226241'])>{{ trans('docs.getting_started.steps.check1') }}</li><li @class([$__VIEW_ID__ . '-sdoc-226242'])>{{ trans('docs.getting_started.steps.check2') }}</li><li @class([$__VIEW_ID__ . '-sdoc-226243'])>{{ trans('docs.getting_started.steps.check3') }}</li><li @class([$__VIEW_ID__ . '-sdoc-226244'])>{{ trans('docs.getting_started.steps.check4') }}</li></ul></div></article>
            </div>
        </section>

        <section @class([$__VIEW_ID__ . '-sdoc-3', 'start-cta'])><div @class([$__VIEW_ID__ . '-sdoc-31'])><p @class([$__VIEW_ID__ . '-sdoc-311', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-3111'])>WORKING FIXTURE</span> {{ trans('docs.getting_started.cta.kicker') }}</p><h2 @class([$__VIEW_ID__ . '-sdoc-312'])>@startMarker('output', 'sdoc-312o1'){!! trans('docs.getting_started.cta.title') !!}@endMarker('output', 'sdoc-312o1')</h2></div><a @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-light']) @attr(['href' => site_url('todo-list')])>{{ trans('docs.getting_started.cta.button') }}</a></section>
        <a @class([$__VIEW_ID__ . '-sdoc-4', 'doc-next']) @attr(['href' => site_url('docs/architecture')])>
            <div @class([$__VIEW_ID__ . '-sdoc-41'])><span @class([$__VIEW_ID__ . '-sdoc-411'])>{{ trans('docs.getting_started.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-412'])>{{ trans('docs.getting_started.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-42', 'button', 'button-primary'])>{{ trans('docs.getting_started.next.button') }}</span>
        </a>
    @endblock
