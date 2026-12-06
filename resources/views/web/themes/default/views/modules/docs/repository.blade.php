
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.repository.meta.title'))
    @section('meta:description', trans('docs.repository.meta.description'))
    @section('meta:keywords', trans('docs.repository.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>07</span> {{ trans('docs.repository.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.repository.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.repository.hero_desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>INIT</span> {{ trans('docs.repository.s1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>@startMarker('output', 'sdoc-22o1'){!! trans('docs.repository.s1.title') !!}@endMarker('output', 'sdoc-22o1')</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.repository.p1_desc') !!}@endMarker('output', 'sdoc-23o1')</p>
            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
namespace App\Modules\Post\Repositories;

use Saola\Core\Repositories\BaseRepository;
use App\Modules\Post\Models\Post;

class PostRepository extends BaseRepository
{
    /**
     * Khai báo Model liên kết
     * &#64;var string
     */
    protected $model = Post::class;
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/Post/Repositories/PostRepository.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')

            <p @class([$__VIEW_ID__ . '-sdoc-24', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-241'])>ARCHITECTURE</span> {{ trans('docs.repository.s2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-25'])>{{ trans('docs.repository.s2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-26'])>@startMarker('output', 'sdoc-26o1'){!! trans('docs.repository.traits_desc') !!}@endMarker('output', 'sdoc-26o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-27', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-271'])><div @class([$__VIEW_ID__ . '-sdoc-2711', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27111'])>GettingAction</code></div><span @class([$__VIEW_ID__ . '-sdoc-2712'])>@startMarker('output', 'sdoc-2712o1'){!! trans('docs.repository.traits.getting') !!}@endMarker('output', 'sdoc-2712o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2713'])>read</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-272'])><div @class([$__VIEW_ID__ . '-sdoc-2721', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27211'])>CRUDAction</code></div><span @class([$__VIEW_ID__ . '-sdoc-2722'])>@startMarker('output', 'sdoc-2722o1'){!! trans('docs.repository.traits.crud') !!}@endMarker('output', 'sdoc-2722o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2723'])>write</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-273'])><div @class([$__VIEW_ID__ . '-sdoc-2731', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27311'])>FilterAction</code></div><span @class([$__VIEW_ID__ . '-sdoc-2732'])>@startMarker('output', 'sdoc-2732o1'){!! trans('docs.repository.traits.filter') !!}@endMarker('output', 'sdoc-2732o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2733'])>filter</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-274'])><div @class([$__VIEW_ID__ . '-sdoc-2741', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27411'])>BaseQuery</code></div><span @class([$__VIEW_ID__ . '-sdoc-2742'])>@startMarker('output', 'sdoc-2742o1'){!! trans('docs.repository.traits.query') !!}@endMarker('output', 'sdoc-2742o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2743'])>query</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-275'])><div @class([$__VIEW_ID__ . '-sdoc-2751', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27511'])>BaseSearchQuery</code></div><span @class([$__VIEW_ID__ . '-sdoc-2752'])>@startMarker('output', 'sdoc-2752o1'){!! trans('docs.repository.traits.search') !!}@endMarker('output', 'sdoc-2752o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2753'])>search</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-276'])><div @class([$__VIEW_ID__ . '-sdoc-2761', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27611'])>OwnerAction</code></div><span @class([$__VIEW_ID__ . '-sdoc-2762'])>@startMarker('output', 'sdoc-2762o1'){!! trans('docs.repository.traits.owner') !!}@endMarker('output', 'sdoc-2762o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2763'])>owner</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-277'])><div @class([$__VIEW_ID__ . '-sdoc-2771', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27711'])>CacheAction</code></div><span @class([$__VIEW_ID__ . '-sdoc-2772'])>@startMarker('output', 'sdoc-2772o1'){!! trans('docs.repository.traits.cache') !!}@endMarker('output', 'sdoc-2772o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2773'])>cache</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-278'])><div @class([$__VIEW_ID__ . '-sdoc-2781', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27811'])>DataAction</code> · <code @class([$__VIEW_ID__ . '-sdoc-27812'])>FileAction</code></div><span @class([$__VIEW_ID__ . '-sdoc-2782'])>@startMarker('output', 'sdoc-2782o1'){!! trans('docs.repository.traits.data') !!}@endMarker('output', 'sdoc-2782o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2783'])>data</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-28', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-281'])>{{ trans('docs.repository.s1_kicker') }}</span> {{ trans('docs.repository.s1_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-29'])>{{ trans('docs.repository.s1_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e10_'])>{{ trans('docs.repository.s1_desc') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e11_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_111'])>find($id)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_12'])>@startMarker('output', 'sdoc-2e11_12o1'){!! trans('docs.repository.getting_methods.find') !!}@endMarker('output', 'sdoc-2e11_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_13'])>ID</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_211'])>findBy($prop, $val)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_22'])>@startMarker('output', 'sdoc-2e11_22o1'){!! trans('docs.repository.getting_methods.find_by') !!}@endMarker('output', 'sdoc-2e11_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_23'])>Single</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_311'])>getBy($prop, $val)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_32'])>@startMarker('output', 'sdoc-2e11_32o1'){!! trans('docs.repository.getting_methods.get_by') !!}@endMarker('output', 'sdoc-2e11_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_33'])>List</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_411'])>getAll()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_42'])>@startMarker('output', 'sdoc-2e11_42o1'){!! trans('docs.repository.getting_methods.get_all') !!}@endMarker('output', 'sdoc-2e11_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_43'])>All</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_5'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_51', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_511'])>first($conditions)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_52'])>@startMarker('output', 'sdoc-2e11_52o1'){!! trans('docs.repository.getting_methods.first') !!}@endMarker('output', 'sdoc-2e11_52o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_53'])>First</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_6'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_61', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_611'])>count($conditions)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_62'])>@startMarker('output', 'sdoc-2e11_62o1'){!! trans('docs.repository.getting_methods.count') !!}@endMarker('output', 'sdoc-2e11_62o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_63'])>Count</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e12_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e12_1'])>{{ trans('docs.repository.s2_kicker') }}</span> {{ trans('docs.repository.s2_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e13_'])>{{ trans('docs.repository.s2_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e14_'])>@startMarker('output', 'sdoc-2e14_o1'){!! trans('docs.repository.s2_desc') !!}@endMarker('output', 'sdoc-2e14_o1')</p>
            @startMarker('component', 'sdoc-2c2')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@verbatim
// Truy vấn danh sách bài viết với bộ tham số thông minh
$posts = $postRepo->get([
    // 1. Toán tử trực tiếp trong key: >, >=, <, <=, !=, <>, like, startwith, endwith
    'status'         => 'published',           // tương đương where('status', '=', 'published')
    'views >='       => 100,                   // tương đương where('views', '>=', 100)
    'category_id'    => [1, 2, 5],             // mảng tự động chuyển thành whereIn('category_id', [1, 2, 5])
    'title like'     => '%laravel%',           // tương đương where('title', 'like', '%laravel%')
    
    // 2. Các chỉ thị đặc biệt bắt đầu bằng dấu '&#64;'
    '&#64;search'        => 'hệ sinh thái Saola',   // Tự động tìm kiếm full-text hoặc like đa cột
    '&#64;select'        => ['id', 'title', 'slug', 'category_id', 'views', 'created_at'],
    '&#64;with'          => ['category', 'author'],// Eager load quan hệ Eloquent
    '&#64;withCount'     => ['comments', 'likes'], // Đếm số quan hệ kèm theo
    '&#64;sortby'        => ['created_at' => 'desc', 'views' => 'desc'], // Sắp xếp nhiều cột
    '&#64;paginate'      => 10                     // Tự động phân trang 10 bài/trang (hoặc dùng '&#64;limit' => [0, 10])
]);
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => trans('docs.repository.cw.smart_get'), 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__1_content])
@endMarker('component', 'sdoc-2c2')

            <h3 @class([$__VIEW_ID__ . '-sdoc-2e15_'])>@startMarker('output', 'sdoc-2e15_o1'){!! trans('docs.repository.directives_title') !!}@endMarker('output', 'sdoc-2e15_o1')</h3>
            <div @class([$__VIEW_ID__ . '-sdoc-2e16_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e16_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e16_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e16_111'])>&#64;search</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e16_12'])>{{ trans('docs.repository.directives.search') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e16_13'])>search</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e16_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e16_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e16_211'])>&#64;with</code> / <code @class([$__VIEW_ID__ . '-sdoc-2e16_212'])>&#64;load</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e16_22'])>@startMarker('output', 'sdoc-2e16_22o1'){!! trans('docs.repository.directives.with') !!}@endMarker('output', 'sdoc-2e16_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e16_23'])>relations</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e16_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e16_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e16_311'])>&#64;withCount</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e16_32'])>@startMarker('output', 'sdoc-2e16_32o1'){!! trans('docs.repository.directives.with_count') !!}@endMarker('output', 'sdoc-2e16_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e16_33'])>count</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e16_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e16_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e16_411'])>&#64;sortby</code> / <code @class([$__VIEW_ID__ . '-sdoc-2e16_412'])>&#64;order_by</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e16_42'])>@startMarker('output', 'sdoc-2e16_42o1'){!! trans('docs.repository.directives.sort') !!}@endMarker('output', 'sdoc-2e16_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e16_43'])>order</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e16_5'])><div @class([$__VIEW_ID__ . '-sdoc-2e16_51', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e16_511'])>&#64;paginate</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e16_52'])>@startMarker('output', 'sdoc-2e16_52o1'){!! trans('docs.repository.directives.paginate') !!}@endMarker('output', 'sdoc-2e16_52o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e16_53'])>pagination</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e16_6'])><div @class([$__VIEW_ID__ . '-sdoc-2e16_61', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e16_611'])>&#64;limit</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e16_62'])>@startMarker('output', 'sdoc-2e16_62o1'){!! trans('docs.repository.directives.limit') !!}@endMarker('output', 'sdoc-2e16_62o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e16_63'])>limit</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e16_7'])><div @class([$__VIEW_ID__ . '-sdoc-2e16_71', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e16_711'])>&#64;select</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e16_72'])>@startMarker('output', 'sdoc-2e16_72o1'){!! trans('docs.repository.directives.select') !!}@endMarker('output', 'sdoc-2e16_72o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e16_73'])>select</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e16_8'])><div @class([$__VIEW_ID__ . '-sdoc-2e16_81', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e16_811'])>&#64;softdelete</code> / <code @class([$__VIEW_ID__ . '-sdoc-2e16_812'])>&#64;trashed</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e16_82'])>@startMarker('output', 'sdoc-2e16_82o1'){!! trans('docs.repository.directives.trashed') !!}@endMarker('output', 'sdoc-2e16_82o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e16_83'])>softdelete</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e17_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e17_1'])>{{ trans('docs.repository.s3_kicker') }}</span> {{ trans('docs.repository.s3_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e18_'])>{{ trans('docs.repository.s3_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e19_'])>{{ trans('docs.repository.s3_desc') }}</p>
            @startMarker('component', 'sdoc-2c3')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@verbatim
// Tìm 1 bản ghi đầu tiên khớp thuộc tính
$post = $postRepo->findBySlug('gioi-thieu-saola');
$user = $userRepo->findByEmail('admin&#64;saola.dev');

// Lấy danh sách bản ghi theo thuộc tính
$activePosts = $postRepo->getByStatus('active');
$categoryPosts = $postRepo->getByCategoryId(5);

// Đếm số lượng bản ghi theo thuộc tính
$totalActive = $postRepo->countByStatus('active');
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => trans('docs.repository.cw.magic_methods'), 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__2_content])
@endMarker('component', 'sdoc-2c3')

            <p @class([$__VIEW_ID__ . '-sdoc-2e20_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e20_1'])>{{ trans('docs.repository.s4_kicker') }}</span> {{ trans('docs.repository.s4_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e21_'])>{{ trans('docs.repository.s4_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e22_'])>{{ trans('docs.repository.s4_desc') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e23_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e23_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e23_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e23_111'])>create($data)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e23_12'])>@startMarker('output', 'sdoc-2e23_12o1'){!! trans('docs.repository.crud_methods.create') !!}@endMarker('output', 'sdoc-2e23_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e23_13'])>{{ trans('docs.repository.crud_labels.create') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e23_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e23_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e23_211'])>update($id, $data)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e23_22'])>@startMarker('output', 'sdoc-2e23_22o1'){!! trans('docs.repository.crud_methods.update') !!}@endMarker('output', 'sdoc-2e23_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e23_23'])>{{ trans('docs.repository.crud_labels.update') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e23_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e23_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e23_311'])>save($data, $id = null)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e23_32'])>@startMarker('output', 'sdoc-2e23_32o1'){!! trans('docs.repository.crud_methods.save') !!}@endMarker('output', 'sdoc-2e23_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e23_33'])>{{ trans('docs.repository.crud_labels.save') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e23_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e23_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e23_411'])>createMany($list)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e23_42'])>@startMarker('output', 'sdoc-2e23_42o1'){!! trans('docs.repository.crud_methods.create_many') !!}@endMarker('output', 'sdoc-2e23_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e23_43'])>{{ trans('docs.repository.crud_labels.create_many') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e23_5'])><div @class([$__VIEW_ID__ . '-sdoc-2e23_51', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e23_511'])>delete($id)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e23_52'])>@startMarker('output', 'sdoc-2e23_52o1'){!! trans('docs.repository.crud_methods.delete') !!}@endMarker('output', 'sdoc-2e23_52o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e23_53'])>{{ trans('docs.repository.crud_labels.delete') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e23_6'])><div @class([$__VIEW_ID__ . '-sdoc-2e23_61', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e23_611'])>restore($id)</code> · <code @class([$__VIEW_ID__ . '-sdoc-2e23_612'])>forceDelete($id)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e23_62'])>@startMarker('output', 'sdoc-2e23_62o1'){!! trans('docs.repository.crud_methods.restore') !!}@endMarker('output', 'sdoc-2e23_62o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e23_63'])>{{ trans('docs.repository.crud_labels.restore') }}</b></div>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e24_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e24_o1'){!! trans('docs.repository.error_handling_note') !!}@endMarker('output', 'sdoc-2e24_o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e25_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e25_1'])>{{ trans('docs.repository.s5_kicker') }}</span> {{ trans('docs.repository.s5_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e26_'])>{{ trans('docs.repository.s5_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e27_'])>@startMarker('output', 'sdoc-2e27_o1'){!! trans('docs.repository.s5_desc') !!}@endMarker('output', 'sdoc-2e27_o1')</p>
            @startMarker('component', 'sdoc-2c4')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_3'))
@verbatim
class PostRepository extends BaseRepository
{
    protected $model = Post::class;

    // Các cột cho phép tìm kiếm qua ?search= hoặc ?keyword=
    protected $searchable = ['title', 'slug', 'description'];

    // Các cột tự động lọc chính xác qua ?status=active&category_id=5
    protected $whereable = ['status', 'category_id', 'author_id'];

    // Các cột cho phép sắp xếp qua ?sort=created_at&sort_type=desc
    protected $sortable = ['id', 'title', 'view_count', 'created_at'];

    // Các quan hệ Eloquent cho phép client eager load qua ?with=category,tags
    protected $withable = ['category', 'tags', 'author'];
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__3_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_3'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "Repositories/PostRepository.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__3_content])
@endMarker('component', 'sdoc-2c4')
            <p @class([$__VIEW_ID__ . '-sdoc-2e28_'])>@startMarker('output', 'sdoc-2e28_o1'){!! trans('docs.repository.controller_response_desc') !!}@endMarker('output', 'sdoc-2e28_o1')</p>
            @startMarker('component', 'sdoc-2c5')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_4'))
@verbatim
class PostController extends WebController
{
    protected $module = 'posts';

    public function index(Request $request, PostRepository $postRepo)
    {
        // Tự động tìm kiếm, lọc theo whereable, sắp xếp và phân trang ?paginate=15
        $posts = $postRepo->getResults($request);

        // Trả dữ liệu qua $this->response (tự động thương lượng HTML cho SSR và JSON cho SPA)
        return $this->response(['posts' => $posts]);
    }
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__4_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_4'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "Controllers/PostController.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__4_content])
@endMarker('component', 'sdoc-2c5')

            <p @class([$__VIEW_ID__ . '-sdoc-2e29_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e29_1'])>{{ trans('docs.repository.s6_kicker') }}</span> {{ trans('docs.repository.s6_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e30_'])>{{ trans('docs.repository.s6_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e31_'])>{{ trans('docs.repository.s6_desc') }}</p>
            @startMarker('component', 'sdoc-2c6')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_5'))
@verbatim
class PostRepository extends BaseRepository
{
    protected $model = Post::class;

    /**
     * Hook chạy trước khi tạo mới bản ghi
     */
    public function beforeCreate(array $data)
    {
        if (empty($data['slug'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['title']);
        }
        $data['author_id'] = auth()->id();
        return $data;
    }

    /**
     * Hook chạy sau khi tạo mới thành công
     */
    public function afterCreate($post)
    {
        // Gửi thông báo, xóa cache danh mục hoặc ghi log hoạt động
        event(new PostCreatedEvent($post));
    }

    /**
     * Hook chạy trước khi cập nhật bản ghi
     */
    public function beforeUpdate(array $data, $id)
    {
        if (isset($data['title']) && empty($data['slug'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['title']);
        }
        return $data;
    }
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__5_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_5'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "Repositories/PostRepository.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__5_content])
@endMarker('component', 'sdoc-2c6')

            <p @class([$__VIEW_ID__ . '-sdoc-2e32_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e32_1'])>{{ trans('docs.repository.s7_kicker') }}</span> {{ trans('docs.repository.s7_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e33_'])>{{ trans('docs.repository.s7_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e34_'])>@startMarker('output', 'sdoc-2e34_o1'){!! trans('docs.repository.s7_desc') !!}@endMarker('output', 'sdoc-2e34_o1')</p>
            @startMarker('component', 'sdoc-2c7')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_6'))
@verbatim
// Chỉ xem hoặc chỉnh sửa bài viết của chính người dùng hiện tại
$userPosts = $postRepo->setActor('client')
                      ->setOwnerID(auth()->id())
                      ->getResults($request);

// Bỏ qua lọc owner khi chạy tác vụ của quản trị viên (Admin)
$allPosts = $postRepo->unOwnerQuery()->getResults($request);
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__6_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_6'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => trans('docs.repository.cw.owner_action'), 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__6_content])
@endMarker('component', 'sdoc-2c7')

            <p @class([$__VIEW_ID__ . '-sdoc-2e35_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e35_1'])>{{ trans('docs.repository.s8_kicker') }}</span> {{ trans('docs.repository.s8_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e36_'])>{{ trans('docs.repository.s8_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e37_'])>@startMarker('output', 'sdoc-2e37_o1'){!! trans('docs.repository.s8_desc') !!}@endMarker('output', 'sdoc-2e37_o1')</p>
            @startMarker('component', 'sdoc-2c8')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_7'))
@verbatim
// Cache kết quả truy vấn trong 3600 giây (1 giờ)
$featuredPosts = $postRepo->cache(3600)->getBy('is_featured', true);
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__7_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_7'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => trans('docs.repository.cw.cache_action'), 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__7_content])
@endMarker('component', 'sdoc-2c8')

            <div @class([$__VIEW_ID__ . '-sdoc-2e38_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e38_o1'){!! trans('docs.repository.security_note', ['url' => site_url('docs/mask')]) !!}@endMarker('output', 'sdoc-2e38_o1')
            </div>
        </div>
    @endblock
