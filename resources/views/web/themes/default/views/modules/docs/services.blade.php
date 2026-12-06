
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.services.meta.title'))
    @section('meta:description', trans('docs.services.meta.description'))
    @section('meta:keywords', trans('docs.services.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>06</span> {{ trans('docs.services.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.services.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.services.hero.desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>LAYERS</span> {{ trans('docs.services.section1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.services.section1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>{{ trans('docs.services.section1.desc') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241'])><div @class([$__VIEW_ID__ . '-sdoc-2411', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24111'])>Controller</code></div><span @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('docs.services.section1.controller') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2413'])>HTTP</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-242'])><div @class([$__VIEW_ID__ . '-sdoc-2421', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24211'])>Service</code></div><span @class([$__VIEW_ID__ . '-sdoc-2422'])>{{ trans('docs.services.section1.service') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2423'])>service</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-243'])><div @class([$__VIEW_ID__ . '-sdoc-2431', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24311'])>Repository</code></div><span @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('docs.services.section1.repository') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2433'])>data</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-244'])><div @class([$__VIEW_ID__ . '-sdoc-2441', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24411'])>Model</code></div><span @class([$__VIEW_ID__ . '-sdoc-2442'])>{{ trans('docs.services.section1.model') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2443'])>ORM</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-25', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-251'])>BINDING</span> {{ trans('docs.services.section2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-26'])>{{ trans('docs.services.section2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-27'])>@startMarker('output', 'sdoc-27o1'){!! trans('docs.services.section2.desc') !!}@endMarker('output', 'sdoc-27o1')</p>
            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
public function register(): void
{
    $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    $this->app->bind(UserServiceInterface::class, UserService::class);
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/User/ModuleServiceProvider.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')

            <p @class([$__VIEW_ID__ . '-sdoc-28', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-281'])>SERVICE</span> {{ trans('docs.services.section3.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-29'])>{{ trans('docs.services.section3.title') }}</h2>
            @startMarker('component', 'sdoc-2c2')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@verbatim
class UserService extends Service implements UserServiceInterface
{
    public function __construct(private UserRepositoryInterface $repo) {}

    public function create(array $data)
    {
        static::on('user.creating', function ($data) { return $data; });
        $user = $this->repo->create($data);
        static::trigger('user.created', $user);
        return $user;
    }
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/User/Services/UserService.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__1_content])
@endMarker('component', 'sdoc-2c2')
            <p @class([$__VIEW_ID__ . '-sdoc-2e10_'])>@startMarker('output', 'sdoc-2e10_o1'){!! trans('docs.services.section3.desc') !!}@endMarker('output', 'sdoc-2e10_o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e11_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e11_o1'){!! trans('docs.services.section3.note') !!}@endMarker('output', 'sdoc-2e11_o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e12_', 'ov-sub'])>{{ trans('docs.services.section3.built_in_title') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e13_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_111'])>BaseService</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_12'])>@startMarker('output', 'sdoc-2e13_12o1'){!! trans('docs.services.section3.base_service') !!}@endMarker('output', 'sdoc-2e13_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_13'])>core</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_211'])>ModuleService</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_22'])>{{ trans('docs.services.section3.module_service') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_23'])>core</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_311'])>ViewService</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_32'])>{{ trans('docs.services.section3.view_service') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_33'])>core</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e13_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e13_411'])>ThemeService</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e13_42'])>{{ trans('docs.services.section3.theme_service') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e13_43'])>core</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e14_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e14_o1'){!! trans('docs.services.section3.note_return') !!}@endMarker('output', 'sdoc-2e14_o1')
            </p>
        </div>
    @endblock
