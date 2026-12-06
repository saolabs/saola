
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.system_vars.meta.title'))
    @section('meta:description', trans('docs.system_vars.meta.description'))
    @section('meta:keywords', trans('docs.system_vars.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>10</span> {{ trans('docs.system_vars.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.system_vars.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.system_vars.hero.desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>{{ trans('docs.system_vars.s1_kicker') }}</span> {{ trans('docs.system_vars.s1_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.system_vars.hero_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.system_vars.hero_desc') !!}@endMarker('output', 'sdoc-23o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241'])><div @class([$__VIEW_ID__ . '-sdoc-2411', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24111'])>__base__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('docs.system_vars.vars.base') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2413'])>web.</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-242'])><div @class([$__VIEW_ID__ . '-sdoc-2421', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24211'])>__layout__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2422'])>@startMarker('output', 'sdoc-2422o1'){!! trans('docs.system_vars.vars.layout') !!}@endMarker('output', 'sdoc-2422o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2423'])>web.layouts.</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-243'])><div @class([$__VIEW_ID__ . '-sdoc-2431', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24311'])>__module__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('docs.system_vars.vars.module') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2433'])>web.modules.</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-244'])><div @class([$__VIEW_ID__ . '-sdoc-2441', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24411'])>__component__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2442'])>@startMarker('output', 'sdoc-2442o1'){!! trans('docs.system_vars.vars.component') !!}@endMarker('output', 'sdoc-2442o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2443'])>web.components.</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-245'])><div @class([$__VIEW_ID__ . '-sdoc-2451', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24511'])>__partial__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2452'])>{{ trans('docs.system_vars.vars.partial') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2453'])>web.partials.</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-246'])><div @class([$__VIEW_ID__ . '-sdoc-2461', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24611'])>__template__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2462'])>{{ trans('docs.system_vars.vars.template') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2463'])>web.templates.</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-247'])><div @class([$__VIEW_ID__ . '-sdoc-2471', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24711'])>__page__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2472'])>{{ trans('docs.system_vars.vars.page') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2473'])>web.pages.</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-248'])><div @class([$__VIEW_ID__ . '-sdoc-2481', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24811'])>__system__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2482'])>{{ trans('docs.system_vars.vars.system') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2483'])>_system.</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-249'])><div @class([$__VIEW_ID__ . '-sdoc-2491', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24911'])>__context__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2492'])>@startMarker('output', 'sdoc-2492o1'){!! trans('docs.system_vars.vars.context') !!}@endMarker('output', 'sdoc-2492o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2493'])>web</b></div>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-25', 'ov-sub'])>{{ trans('docs.system_vars.objects_title') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-26', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-261'])><div @class([$__VIEW_ID__ . '-sdoc-2611', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-26111'])>__site</code></div><span @class([$__VIEW_ID__ . '-sdoc-2612'])>@startMarker('output', 'sdoc-2612o1'){!! trans('docs.system_vars.vars.site') !!}@endMarker('output', 'sdoc-2612o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2613'])>object</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-262'])><div @class([$__VIEW_ID__ . '-sdoc-2621', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-26211'])>__env</code></div><span @class([$__VIEW_ID__ . '-sdoc-2622'])>@startMarker('output', 'sdoc-2622o1'){!! trans('docs.system_vars.vars.env') !!}@endMarker('output', 'sdoc-2622o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2623'])>object</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-263'])><div @class([$__VIEW_ID__ . '-sdoc-2631', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-26311'])>__helper</code></div><span @class([$__VIEW_ID__ . '-sdoc-2632'])>@startMarker('output', 'sdoc-2632o1'){!! trans('docs.system_vars.vars.helper') !!}@endMarker('output', 'sdoc-2632o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2633'])>object</b></div>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-27', 'ov-note', 'ov-note--warn'])>
                @startMarker('output', 'sdoc-27o1'){!! trans('docs.system_vars.note_readonly') !!}@endMarker('output', 'sdoc-27o1')
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-28', 'ov-sub'])>{{ trans('docs.system_vars.usage_title') }}</p>
            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
&#64;import(__component__ + 'code-window')
&#64;extends(__layout__ + 'docs')
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "SAO", 'title' => "modules/docs/mask.sao", 'lang' => "html", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')
            <div @class([$__VIEW_ID__ . '-sdoc-29', 'ov-note'])>
                @startMarker('output', 'sdoc-29o1'){!! trans('docs.system_vars.note') !!}@endMarker('output', 'sdoc-29o1')
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-2e10_'])>@startMarker('output', 'sdoc-2e10_o1'){!! trans('docs.system_vars.change_dir') !!}@endMarker('output', 'sdoc-2e10_o1')</p>
            @startMarker('component', 'sdoc-2c2')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@verbatim
System::context('admin', [
    'prefix' => 'admin',
    'directories' => ['layouts' => 'admin.shells'],
]);
// từ đây __layout__ của context admin là 'admin.shells.'
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "ModuleServiceProvider.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__1_content])
@endMarker('component', 'sdoc-2c2')

            <p @class([$__VIEW_ID__ . '-sdoc-2e11_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e11_1'])>{{ trans('docs.system_vars.s2_kicker') }}</span> {{ trans('docs.system_vars.s2_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e12_'])>@startMarker('output', 'sdoc-2e12_o1'){!! trans('docs.system_vars.s2_title') !!}@endMarker('output', 'sdoc-2e12_o1')</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e13_'])>@startMarker('output', 'sdoc-2e13_o1'){!! trans('docs.system_vars.s2_desc') !!}@endMarker('output', 'sdoc-2e13_o1')</p>
            @startMarker('component', 'sdoc-2c3')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@verbatim
&#64;foreach(items as item)
    &lt;li&gt;{{ __loop.iteration }}. {{ item['name'] }}&lt;/li&gt;
&#64;endforeach
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@include($__component__ . 'code-window', ['label' => "SAO", 'title' => "Trong template", 'lang' => "html", '__ONE_CHILDREN_CONTENT__' => $__code_window__2_content])
@endMarker('component', 'sdoc-2c3')

            <p @class([$__VIEW_ID__ . '-sdoc-2e14_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e14_1'])>{{ trans('docs.system_vars.s3_kicker') }}</span> {{ trans('docs.system_vars.s3_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e15_'])>{{ trans('docs.system_vars.s3_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e16_'])>@startMarker('output', 'sdoc-2e16_o1'){!! trans('docs.system_vars.s3_desc') !!}@endMarker('output', 'sdoc-2e16_o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e17_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e17_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e17_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e17_111'])>$__VIEW_ID__</code> · <code @class([$__VIEW_ID__ . '-sdoc-2e17_112'])>__VIEW_ID__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e17_12'])>@startMarker('output', 'sdoc-2e17_12o1'){!! trans('docs.system_vars.s3_vars.view_id') !!}@endMarker('output', 'sdoc-2e17_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e17_13'])>blade · js</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e17_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e17_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e17_211'])>__VIEW_PATH__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e17_22'])>@startMarker('output', 'sdoc-2e17_22o1'){!! trans('docs.system_vars.s3_vars.view_path') !!}@endMarker('output', 'sdoc-2e17_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e17_23'])>js</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e17_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e17_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e17_311'])>__VIEW_TYPE__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e17_32'])>{{ trans('docs.system_vars.s3_vars.view_type') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e17_33'])>js</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e17_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e17_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e17_411'])>$__ONE_COMPONENT_REGISTRY__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e17_42'])>@startMarker('output', 'sdoc-2e17_42o1'){!! trans('docs.system_vars.s3_vars.component_registry') !!}@endMarker('output', 'sdoc-2e17_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e17_43'])>blade</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e17_5'])><div @class([$__VIEW_ID__ . '-sdoc-2e17_51', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e17_511'])>$__ONE_CHILDREN_CONTENT__</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e17_52'])>@startMarker('output', 'sdoc-2e17_52o1'){!! trans('docs.system_vars.s3_vars.children_content') !!}@endMarker('output', 'sdoc-2e17_52o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e17_53'])>blade · js</b></div>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-2e18_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e18_o1'){!! trans('docs.system_vars.note_dollar') !!}@endMarker('output', 'sdoc-2e18_o1')
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-2e19_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e19_o1'){!! trans('docs.system_vars.note_instance', [ 'url'=> site_url('docs/directives'), 'link'=> trans('docs.system_vars.link_directives') ]) !!}@endMarker('output', 'sdoc-2e19_o1')
            </div>
        </div>
    @endblock
