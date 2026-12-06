
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.validator.meta.title'))
    @section('meta:description', trans('docs.validator.meta.description'))
    @section('meta:keywords', trans('docs.validator.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>09</span> {{ trans('docs.validator.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.validator.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.validator.hero.desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>RULES</span> {{ trans('docs.validator.s1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.validator.s1.title') }}</h2>
            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
class UserValidator extends Validator
{
    public function rules()
    {
        return [
            'name'  => 'required|max:255',
            'email' => 'required|email',
        ];
    }
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/User/Validators/UserValidator.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.validator.s1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>

            <p @class([$__VIEW_ID__ . '-sdoc-24', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-241'])>LIFECYCLE</span> {{ trans('docs.validator.s2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-25'])>{{ trans('docs.validator.s2.title') }}</h2>
            <div @class([$__VIEW_ID__ . '-sdoc-26', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-261'])><div @class([$__VIEW_ID__ . '-sdoc-2611', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-26111'])>init()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2612'])>{{ trans('docs.validator.s2.init') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2613'])>1</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-262'])><div @class([$__VIEW_ID__ . '-sdoc-2621', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-26211'])>addDefaultRules()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2622'])>{{ trans('docs.validator.s2.default_rules') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2623'])>2</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-263'])><div @class([$__VIEW_ID__ . '-sdoc-2631', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-26311'])>extends()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2632'])>{{ trans('docs.validator.s2.extends') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2633'])>3</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-27', 'ov-sub'])>{{ trans('docs.validator.s2.methods_title') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-28', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-281'])><div @class([$__VIEW_ID__ . '-sdoc-2811', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28111'])>addRule()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2812'])>{{ trans('docs.validator.s2.add_rule') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2813'])>rule</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-282'])><div @class([$__VIEW_ID__ . '-sdoc-2821', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28211'])>checkUniqueProp()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2822'])>{{ trans('docs.validator.s2.check_unique') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2823'])>db</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-283'])><div @class([$__VIEW_ID__ . '-sdoc-2831', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28311'])>checkRef()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2832'])>{{ trans('docs.validator.s2.check_ref') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2833'])>db</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-284'])><div @class([$__VIEW_ID__ . '-sdoc-2841', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28411'])>checkArrDate()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2842'])>{{ trans('docs.validator.s2.check_date') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2843'])>format</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-285'])><div @class([$__VIEW_ID__ . '-sdoc-2851', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28511'])>parseInputs()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2852'])>{{ trans('docs.validator.s2.parse_inputs') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2853'])>sanitize</b></div>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-29', 'ov-note'])>
                @startMarker('output', 'sdoc-29o1'){!! trans('docs.validator.s2.note') !!}@endMarker('output', 'sdoc-29o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e10_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_1'])>PLACEMENT</span> {{ trans('docs.validator.s3.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e11_'])>{{ trans('docs.validator.s3.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e12_'])>@startMarker('output', 'sdoc-2e12_o1'){!! trans('docs.validator.s3.desc') !!}@endMarker('output', 'sdoc-2e12_o1')</p>

            <p @class([$__VIEW_ID__ . '-sdoc-2e13_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e13_o1'){!! trans('docs.validator.s3.note') !!}@endMarker('output', 'sdoc-2e13_o1')
            </p>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/response')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.validator.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.validator.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.validator.next.button') }}</span>
        </a>
    @endblock
