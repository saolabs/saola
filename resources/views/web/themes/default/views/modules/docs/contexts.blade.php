
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.contexts.meta.title'))
    @section('meta:description', trans('docs.contexts.meta.description'))
    @section('meta:keywords', trans('docs.contexts.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>02</span> {{ trans('docs.contexts.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.contexts.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.contexts.hero.desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>CONTEXT</span> {{ trans('docs.contexts.section1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.contexts.section1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>{{ trans('docs.contexts.section1.desc') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241'])><div @class([$__VIEW_ID__ . '-sdoc-2411', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24111'])>web</code></div><span @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('docs.contexts.section1.web_desc') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2413'])>prefix /</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-242'])><div @class([$__VIEW_ID__ . '-sdoc-2421', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24211'])>admin</code></div><span @class([$__VIEW_ID__ . '-sdoc-2422'])>@startMarker('output', 'sdoc-2422o1'){!! trans('docs.contexts.section1.admin_desc') !!}@endMarker('output', 'sdoc-2422o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2423'])>prefix /admin</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-243'])><div @class([$__VIEW_ID__ . '-sdoc-2431', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24311'])>api</code></div><span @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('docs.contexts.section1.api_desc') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2433'])>prefix /api</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-244'])><div @class([$__VIEW_ID__ . '-sdoc-2441', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24411'])>mobile</code></div><span @class([$__VIEW_ID__ . '-sdoc-2442'])>{{ trans('docs.contexts.section1.mobile_desc') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2443'])>configurable</b></div>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-25', 'ov-sub'])>{{ trans('docs.contexts.section1.reg_title') }}</p>
            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
System::context('admin', [
    'prefix' => 'admin',
    'middleware' => ['web', 'auth', 'permission:admin'],
    'permission' => ['admin'],
]);
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Providers/ModuleServiceProvider.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')
            <div @class([$__VIEW_ID__ . '-sdoc-26', 'ov-note'])>
                @startMarker('output', 'sdoc-26o1'){!! trans('docs.contexts.section1.note') !!}@endMarker('output', 'sdoc-26o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-27', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-271'])>MODULES</span> {{ trans('docs.contexts.section2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-28'])>{{ trans('docs.contexts.section2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-29'])>@startMarker('output', 'sdoc-29o1'){!! trans('docs.contexts.section2.desc') !!}@endMarker('output', 'sdoc-29o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e10_', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_1', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e10_11'])>{{ trans('docs.contexts.section2.card1_tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e10_12'])>{{ trans('docs.contexts.section2.card1_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e10_13'])>@startMarker('output', 'sdoc-2e10_13o1'){!! trans('docs.contexts.section2.card1_desc1') !!}@endMarker('output', 'sdoc-2e10_13o1')</p>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e10_14'])>@startMarker('output', 'sdoc-2e10_14o1'){!! trans('docs.contexts.section2.card1_desc2') !!}@endMarker('output', 'sdoc-2e10_14o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_2', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e10_21'])>{{ trans('docs.contexts.section2.card2_tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e10_22'])>{{ trans('docs.contexts.section2.card2_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e10_23'])>@startMarker('output', 'sdoc-2e10_23o1'){!! trans('docs.contexts.section2.card2_desc1') !!}@endMarker('output', 'sdoc-2e10_23o1')</p>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e10_24'])>@startMarker('output', 'sdoc-2e10_24o1'){!! trans('docs.contexts.section2.card2_desc2') !!}@endMarker('output', 'sdoc-2e10_24o1')</p>
                </div>
            </div>
            @startMarker('component', 'sdoc-2c2')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@verbatim
System::context('api')->module('roster', ['prefix' => '/roster', 'priority' => 5])
    ->controller(RosterController::class)
    ->group(function ($module) {
        $module->get('/', 'index')->name('index');
        $module->post('/', 'store')->name('store');
        $module->put('/{uuid}', 'update')->name('update');
        $module->delete('/{uuid}', 'destroy')->name('destroy');
    });
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/Roster/ModuleServiceProvider.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__1_content])
@endMarker('component', 'sdoc-2c2')

            <p @class([$__VIEW_ID__ . '-sdoc-2e11_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e11_1'])>CONTROLLER</span> {{ trans('docs.contexts.section3.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e12_'])>{{ trans('docs.contexts.section3.title') }}</h2>
            <div @class([$__VIEW_ID__ . '-sdoc-2e13_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_111'])>WebController</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_12'])>@startMarker('output', 'sdoc-2e13_12o1'){!! trans('docs.contexts.section3.web_desc') !!}@endMarker('output', 'sdoc-2e13_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_13'])>web</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_211'])>AdminController</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_22'])>{{ trans('docs.contexts.section3.admin_desc') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_23'])>admin</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_311'])>ApiController</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_32'])>@startMarker('output', 'sdoc-2e13_32o1'){!! trans('docs.contexts.section3.api_desc') !!}@endMarker('output', 'sdoc-2e13_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_33'])>api</b></div>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-2e14_', 'ov-sub'])>{{ trans('docs.contexts.section3.shape_title') }}</p>
            @startMarker('component', 'sdoc-2c3')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@verbatim
{
    "success": true,
    "statusCode": 200,
    "statusText": "ok",
    "message": "Success",
    "errors": [],
    "data": {}
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@include($__component__ . 'code-window', ['label' => "JSON", 'title' => "ApiResponse", 'lang' => "json", '__ONE_CHILDREN_CONTENT__' => $__code_window__2_content])
@endMarker('component', 'sdoc-2c3')
            <div @class([$__VIEW_ID__ . '-sdoc-2e15_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e15_o1'){!! trans('docs.contexts.section3.note') !!}@endMarker('output', 'sdoc-2e15_o1')
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/context-packages')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.contexts.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.contexts.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.contexts.next.button') }}</span>
        </a>
    @endblock
