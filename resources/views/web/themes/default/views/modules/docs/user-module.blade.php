
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.user_module.meta.title'))
    @section('meta:description', trans('docs.user_module.meta.description'))
    @section('meta:keywords', trans('docs.user_module.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>06</span> {{ trans('docs.user_module.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.user_module.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.user_module.hero.desc') }}</p>
                <dl @class([$__VIEW_ID__ . '-sdoc-122'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-1221'])><dt @class([$__VIEW_ID__ . '-sdoc-12211'])>Model</dt><dd @class([$__VIEW_ID__ . '-sdoc-12212'])>{{ trans('docs.user_module.hero.model_val') }}</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1222'])><dt @class([$__VIEW_ID__ . '-sdoc-12221'])>Data Layer</dt><dd @class([$__VIEW_ID__ . '-sdoc-12222'])>{{ trans('docs.user_module.hero.data_val') }}</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1223'])><dt @class([$__VIEW_ID__ . '-sdoc-12231'])>Gatekeeper</dt><dd @class([$__VIEW_ID__ . '-sdoc-12232'])>{{ trans('docs.user_module.hero.ctrl_val') }}</dd></div>
                </dl>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <div @class([$__VIEW_ID__ . '-sdoc-21', 'ov-note'])>
                @startMarker('output', 'sdoc-21o1'){!! trans('docs.user_module.demo_note') !!}@endMarker('output', 'sdoc-21o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-22', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-221'])>{{ trans('docs.user_module.s1_kicker') }}</span> {{ trans('docs.user_module.s1_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-23'])>{{ trans('docs.user_module.s1_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-24'])>@startMarker('output', 'sdoc-24o1'){!! trans('docs.user_module.s1_desc') !!}@endMarker('output', 'sdoc-24o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-25', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-251', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2511'])>PHP</span><b @class([$__VIEW_ID__ . '-sdoc-2512'])>app/Modules/User/Models/User.php</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-252'])><code @class([$__VIEW_ID__ . '-sdoc-2521', 'language-php'])>namespace App\Modules\User\Models;

use Saola\Core\Models\Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}</code></pre>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-26', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-261'])>{{ trans('docs.user_module.s2_kicker') }}</span> {{ trans('docs.user_module.s2_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-27'])>{{ trans('docs.user_module.s2_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-28'])>{{ trans('docs.user_module.s2_desc') }}</p>

            <div @class([$__VIEW_ID__ . '-sdoc-29', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-291', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2911'])>FLOW</span><b @class([$__VIEW_ID__ . '-sdoc-2912'])>Data Pipeline</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-292'])><code @class([$__VIEW_ID__ . '-sdoc-2921'])>HTTP Request → FormRequest (Validate) → Controller
             → UserServiceInterface (Business)
             → UserRepositoryInterface (Database)
             → User Model (Eloquent) → users table</code></pre>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e10_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_111'])>UserRepository</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_12'])>@startMarker('output', 'sdoc-2e10_12o1'){!! trans('docs.user_module.repo_desc') !!}@endMarker('output', 'sdoc-2e10_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_13'])>persistence</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_211'])>UserService</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_22'])>@startMarker('output', 'sdoc-2e10_22o1'){!! trans('docs.user_module.service_desc') !!}@endMarker('output', 'sdoc-2e10_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_23'])>business logic</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_311'])>FormRequests</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_32'])>@startMarker('output', 'sdoc-2e10_32o1'){!! trans('docs.user_module.formreq_desc') !!}@endMarker('output', 'sdoc-2e10_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_33'])>validation</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e11_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e11_1'])>{{ trans('docs.user_module.s3_kicker') }}</span> {{ trans('docs.user_module.s3_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e12_'])>{{ trans('docs.user_module.s3_title') }}</h2>

            <div @class([$__VIEW_ID__ . '-sdoc-2e13_', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_1', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e13_11'])>Web Context</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e13_12'])>{{ trans('docs.user_module.web_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e13_13'])>@startMarker('output', 'sdoc-2e13_13o1'){!! trans('docs.user_module.web_desc') !!}@endMarker('output', 'sdoc-2e13_13o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e13_2', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e13_21'])>Admin Context</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e13_22'])>{{ trans('docs.user_module.admin_title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e13_23'])>@startMarker('output', 'sdoc-2e13_23o1'){!! trans('docs.user_module.admin_desc') !!}@endMarker('output', 'sdoc-2e13_23o1')</p>
                </div>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e14_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e14_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e14_11'])>PHP</span><b @class([$__VIEW_ID__ . '-sdoc-2e14_12'])>API Response Contract (/api/users)</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e14_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e14_21', 'language-json'])>{
    "success": true,
    "code": 200,
    "message": "User list retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "Admin Example",
            "email": "admin@example.com",
            "created_at": "2026-11-01T00:00:00.000000Z"
        }
    ],
    "meta": {
        "page": 1,
        "per_page": 15,
        "total": 1
    }
}</code></pre>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e15_', 'doc-next-steps'])>
                <h3 @class([$__VIEW_ID__ . '-sdoc-2e15_1'])>{{ trans('docs.user_module.next_title') }}</h3>
                <div @class([$__VIEW_ID__ . '-sdoc-2e15_2', 'next-links'])>
                    <a @class([$__VIEW_ID__ . '-sdoc-2e15_21', 'button', 'button-primary']) @attr(['href' => site_url('users/profile')])>{{ trans('docs.user_module.btn_profile') }}</a>
                    <a @class([$__VIEW_ID__ . '-sdoc-2e15_22', 'button', 'button-outline']) @attr(['href' => site_url('docs/admin')])>{{ trans('docs.user_module.btn_admin') }}</a>
                </div>
            </div>
        </div>
    @endblock
