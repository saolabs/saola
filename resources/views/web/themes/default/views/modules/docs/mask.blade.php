
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.mask.meta.title'))
    @section('meta:description', trans('docs.mask.meta.description'))
    @section('meta:keywords', trans('docs.mask.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>08</span> {{ trans('docs.mask.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.mask.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.mask.hero.desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>01. ARCHITECTURE</span> {{ trans('docs.mask.s1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.mask.s1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.mask.s1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-24', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241'])><div @class([$__VIEW_ID__ . '-sdoc-2411', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24111'])>Model (Eloquent)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('docs.mask.table.model') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2413'])>Internal Data</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-242'])><div @class([$__VIEW_ID__ . '-sdoc-2421', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24211'])>Mask (Proxy/Decorator)</code></div><span @class([$__VIEW_ID__ . '-sdoc-2422'])>@startMarker('output', 'sdoc-2422o1'){!! trans('docs.mask.table.mask') !!}@endMarker('output', 'sdoc-2422o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2423'])>Safe View Model</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-243'])><div @class([$__VIEW_ID__ . '-sdoc-2431', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-24311'])>MaskCollection</code></div><span @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('docs.mask.table.collection') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2433'])>List Wrapper</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-25', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-251'])>02. LIFECYCLE</span> {{ trans('docs.mask.s2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-26'])>{{ trans('docs.mask.s2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-27'])>{{ trans('docs.mask.s2.desc') }}</p>

            <div @class([$__VIEW_ID__ . '-sdoc-28', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-281'])><div @class([$__VIEW_ID__ . '-sdoc-2811', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28111'])>init()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2812'])>@startMarker('output', 'sdoc-2812o1'){!! trans('docs.mask.steps.init') !!}@endMarker('output', 'sdoc-2812o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2813'])>{{ trans('docs.mask.steps.step1') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-282'])><div @class([$__VIEW_ID__ . '-sdoc-2821', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28211'])>onBeforeLoadRelations()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2822'])>{{ trans('docs.mask.steps.before_load') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2823'])>{{ trans('docs.mask.steps.step2') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-283'])><div @class([$__VIEW_ID__ . '-sdoc-2831', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28311'])>onLoaded()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2832'])>{{ trans('docs.mask.steps.on_loaded') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2833'])>{{ trans('docs.mask.steps.step3') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-284'])><div @class([$__VIEW_ID__ . '-sdoc-2841', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-28411'])>onCompleted() / __lock()</code></div><span @class([$__VIEW_ID__ . '-sdoc-2842'])>{{ trans('docs.mask.steps.on_completed') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2843'])>{{ trans('docs.mask.steps.step4') }}</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-29', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-291'])>{{ trans('docs.mask.s3.kicker') }}</span> {{ trans('docs.mask.s3.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e10_'])>{{ trans('docs.mask.s3.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e11_'])>@startMarker('output', 'sdoc-2e11_o1'){!! trans('docs.mask.s3.desc') !!}@endMarker('output', 'sdoc-2e11_o1')</p>

            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
namespace App\Modules\Posts\Masks;

use Saola\Core\Masks\Mask;
use App\Modules\Categories\Masks\CategoryMask;
use App\Modules\Users\Masks\AuthorMask;
use App\Modules\Tags\Masks\TagCollection;
use App\Modules\Comments\Masks\CommentCollection;
use App\Modules\Posts\Repositories\PostRepository;

class PostMask extends Mask
{
    public $meta = [];

    /**
     * 1. init(): Khai báo quyền truy cập và map quan hệ
     */
    protected function init()
    {
        // Cho phép View gọi trực tiếp các method an toàn từ Model
        $this->allow([
            'getViewUrl', 'getFullTitle', 'getSeoKeywords', 
            'getFeaturedImage', 'getThumbnail', 'timeAgo', 'dateFormat'
        ]);

        // Map các quan hệ (Eloquent Relations) sang Mask / Collection tương ứng
        $this->map([
            'category'        => CategoryMask::class,
            'author'          => AuthorMask::class,
            'tags'            => TagCollection::class,
            'comments'        => CommentCollection::class,
            'publishComments' => CommentCollection::class,
        ]);
    }

    /**
     * 2. onLoaded(): Xử lý sau khi dữ liệu & quan hệ đã nạp
     */
    protected function onLoaded()
    {
        $this->name = $this->title;

        // Xử lý metadata JSON nếu có
        if ($metadatas = $this->relation('metadatas')) {
            $jsf = $this->model->getJsonFields();
            foreach ($metadatas as $m) {
                $value = in_array($m->name, $jsf) ? json_decode($m->value, true) : $m->value;
                $this->meta[$m->name] = $value;
            }
        }

        // Tính toán các trường dẫn xuất
        $this->image_url = $this->getFeaturedImage();
        $this->reading_time = max(1, ceil(str_word_count(strip_tags($this->content ?? '')) / 200)) . ' phút đọc';
    }

    /**
     * 3. Các method nghiệp vụ tiện ích trực tiếp trên Mask
     */
    public function getRelated(int $limit = 6)
    {
        return app(PostRepository::class)
            ->mode('mask')
            ->where('id', '!=', $this->id)
            ->where('category_id', $this->category_id)
            ->limit($limit)
            ->get();
    }

    public function next()
    {
        return app(PostRepository::class)
            ->mode('mask')
            ->where('id', '>', $this->id)
            ->where('category_id', $this->category_id)
            ->orderBy('id', 'ASC')
            ->first();
    }
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/Posts/Masks/PostMask.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')

            <p @class([$__VIEW_ID__ . '-sdoc-2e12_', 'ov-sub'])>{{ trans('docs.mask.s3.collection_title') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e13_'])>@startMarker('output', 'sdoc-2e13_o1'){!! trans('docs.mask.s3.collection_desc') !!}@endMarker('output', 'sdoc-2e13_o1')</p>

            @startMarker('component', 'sdoc-2c2')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@verbatim
namespace App\Modules\Posts\Masks;

use Saola\Core\Masks\MaskCollection;

class PostCollection extends MaskCollection
{
    // Chỉ định Mask đại diện cho mỗi phần tử
    protected $mask = PostMask::class;
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/Posts/Masks/PostCollection.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__1_content])
@endMarker('component', 'sdoc-2c2')

            <p @class([$__VIEW_ID__ . '-sdoc-2e14_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e14_1'])>{{ trans('docs.mask.s4.kicker') }}</span> {{ trans('docs.mask.s4.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e15_'])>{{ trans('docs.mask.s4.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e16_'])>@startMarker('output', 'sdoc-2e16_o1'){!! trans('docs.mask.s4.desc') !!}@endMarker('output', 'sdoc-2e16_o1')</p>

            @startMarker('component', 'sdoc-2c3')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@verbatim
namespace App\Modules\Posts\Repositories;

use Saola\Core\Repositories\BaseRepository;
use App\Modules\Posts\Models\Post;
use App\Modules\Posts\Masks\PostMask;
use App\Modules\Posts\Masks\PostCollection;

class PostRepository extends BaseRepository
{
    /**
     * Khai báo Mask và Collection tương ứng cho Repository
     */
    protected $maskClass = PostMask::class;
    protected $maskCollectionClass = PostCollection::class;

    public function getModel(): string
    {
        return Post::class;
    }
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/Posts/Repositories/PostRepository.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__2_content])
@endMarker('component', 'sdoc-2c3')

            <p @class([$__VIEW_ID__ . '-sdoc-2e17_', 'ov-sub'])>{{ trans('docs.mask.s4.controller_title') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e18_'])>@startMarker('output', 'sdoc-2e18_o1'){!! trans('docs.mask.s4.controller_desc') !!}@endMarker('output', 'sdoc-2e18_o1')</p>

            @startMarker('component', 'sdoc-2c4')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_3'))
@verbatim
namespace App\Modules\Posts\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Posts\Repositories\PostRepository;
use Illuminate\Http\Request;

class PostController extends WebController
{
    public function __construct(
        protected PostRepository $postRepository
    ) {
        // Kích hoạt mode mask cho toàn bộ repository trong controller
        $this->postRepository->mode('mask');
    }

    public function index()
    {
        // Trả về PostCollection chứa danh sách các PostMask
        $posts = $this->postRepository->paginate(12);

        return $this->response([
            'title' => 'Tin tức mới nhất',
            'posts' => $posts,
        ]);
    }

    public function detail(string $slug)
    {
        // Trả về một instance PostMask
        $post = $this->postRepository->detail(['slug' => $slug]);

        if (!$post) {
            return $this->view('errors.404');
        }

        return $this->response([
            'title' => $post->title,
            'post'  => $post,
        ]);
    }
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__3_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_3'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/Posts/Http/Controllers/Web/PostController.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__3_content])
@endMarker('component', 'sdoc-2c4')

            <p @class([$__VIEW_ID__ . '-sdoc-2e19_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e19_1'])>{{ trans('docs.mask.s5.kicker') }}</span> {{ trans('docs.mask.s5.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e20_'])>{{ trans('docs.mask.s5.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e21_'])>@startMarker('output', 'sdoc-2e21_o1'){!! trans('docs.mask.s5.desc') !!}@endMarker('output', 'sdoc-2e21_o1')</p>

            @startMarker('component', 'sdoc-2c5')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_4'))
@verbatim
&#64;props({
    title: '',
    post: {}
})

&lt;template&gt;
    &#64;extends(__layout__ + "public")

    &#64;block('content')
        &lt;article class="post-detail"&gt;
            &lt;header&gt;
                &lt;h1&gt;&#123;&#123; post.title &#125;&#125;&lt;/h1&gt;
                
                &lt;div class="meta"&gt;
                    &lt;span&gt;Tác giả: &#123;&#123; post.author.name &#125;&#125;&lt;/span&gt;
                    &lt;span&gt;Chuyên mục: &#123;&#123; post.category.name &#125;&#125;&lt;/span&gt;
                    &lt;span&gt;&#123;&#123; post.reading_time &#125;&#125;&lt;/span&gt;
                    &lt;span&gt;Đăng &#123;&#123; post.timeAgo() &#125;&#125;&lt;/span&gt;
                &lt;/div&gt;
            &lt;/header&gt;

            &lt;div class="content"&gt;
                &#123;!! post.content !!&#125;
            &lt;/div&gt;

            &lt;!-- Lấy danh sách bài viết liên quan trực tiếp từ helper của Mask --&gt;
            &lt;section class="related"&gt;
                &lt;h3&gt;Bài viết cùng chuyên mục&lt;/h3&gt;
                &lt;div class="grid"&gt;
                    &#64;foreach(post.getRelated(4) as item)
                        &#64;key(item.id)
                        &lt;a href="&#123;&#123; item.getViewUrl() &#125;&#125;" class="card"&gt;
                            &lt;img src="&#123;&#123; item.image_url &#125;&#125;" alt="&#123;&#123; item.title &#125;&#125;" /&gt;
                            &lt;h4&gt;&#123;&#123; item.title &#125;&#125;&lt;/h4&gt;
                        &lt;/a&gt;
                    &#64;endforeach
                &lt;/div&gt;
            &lt;/section&gt;
        &lt;/article&gt;
    &#64;endblock
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__4_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_4'))
@include($__component__ . 'code-window', ['label' => "SAOLA", 'title' => "resources/saola/web/themes/default/views/modules/posts/detail.sao", 'lang' => "html", '__ONE_CHILDREN_CONTENT__' => $__code_window__4_content])
@endMarker('component', 'sdoc-2c5')

            <div @class([$__VIEW_ID__ . '-sdoc-2e22_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e22_o1'){!! trans('docs.mask.s5.null_safety') !!}@endMarker('output', 'sdoc-2e22_o1')
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/validator')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.mask.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.mask.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.mask.next.button') }}</span>
        </a>
    @endblock
