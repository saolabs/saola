@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@extends($__layout__ . "docs")
    @section('meta:title', 'Build, CLI và Cấu hình - Saola Docs')
    @section('meta:description', 'Hướng dẫn công cụ build và CLI của Saola: Lệnh sao-compile, chế độ watch, bundle context, tối ưu hóa CSS/JS và cấu hình saola.config.json.')
    @section('meta:keywords', 'saola build, saola cli, sao-compile, build pipeline, bundler, saola config')
    @block('doc')
        <header @class([$__VIEW_ID__ . '-Bdoc1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-Bdoc11'])>
                <p @class([$__VIEW_ID__ . '-Bdoc111', 'kicker'])><span @class([$__VIEW_ID__ . '-Bdoc1111'])>08</span> VẬN HÀNH</p>
                <h1 @class([$__VIEW_ID__ . '-Bdoc112'])>Build, CLI và cấu hình.</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-Bdoc12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-Bdoc121'])>Hai chặng tách rời: compile view rồi bundle. Cộng thêm bốn file cấu hình, bộ kiểm thử ba tầng và hạ tầng phát triển dựng bằng một lệnh.</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-Bdoc2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-Bdoc21', 'kicker'])><span @class([$__VIEW_ID__ . '-Bdoc211'])>BUILD</span> Hai chặng, một lệnh</p>
            <h2 @class([$__VIEW_ID__ . '-Bdoc22'])>Compile view, rồi bundle.</h2>
            <p @class([$__VIEW_ID__ . '-Bdoc23'])>Chặng một biến <code @class([$__VIEW_ID__ . '-Bdoc231'])>.sao</code> thành Blade và TypeScript. Chặng hai để Vite gói TypeScript đó thành bundle của từng context. Hai chặng tách rời nên sửa template không phải build lại toàn bộ.</p>
            <div @class([$__VIEW_ID__ . '-Bdoc24', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-Bdoc241'])><div @class([$__VIEW_ID__ . '-Bdoc2411', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc24111'])>sao-compile web</code></div><span @class([$__VIEW_ID__ . '-Bdoc2412'])>Compile view của một context; <code @class([$__VIEW_ID__ . '-Bdoc24121'])>all</code> cho mọi context</span><b @class([$__VIEW_ID__ . '-Bdoc2413'])>stage 1</b></div>
                <div @class([$__VIEW_ID__ . '-Bdoc242'])><div @class([$__VIEW_ID__ . '-Bdoc2421', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc24211'])>sao-compile all --watch</code></div><span @class([$__VIEW_ID__ . '-Bdoc2422'])>Watch mode lúc phát triển</span><b @class([$__VIEW_ID__ . '-Bdoc2423'])>stage 1</b></div>
                <div @class([$__VIEW_ID__ . '-Bdoc243'])><div @class([$__VIEW_ID__ . '-Bdoc2431', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc24311'])>npm run build:web</code></div><span @class([$__VIEW_ID__ . '-Bdoc2432'])>Compile view rồi vite build ra <code @class([$__VIEW_ID__ . '-Bdoc24321'])>public/static/saola/web/js</code></span><b @class([$__VIEW_ID__ . '-Bdoc2433'])>stage 2</b></div>
                <div @class([$__VIEW_ID__ . '-Bdoc244'])><div @class([$__VIEW_ID__ . '-Bdoc2441', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc24411'])>npm run dev:web</code></div><span @class([$__VIEW_ID__ . '-Bdoc2442'])>Chạy song song artisan serve, vite và watcher của client</span><b @class([$__VIEW_ID__ . '-Bdoc2443'])>dev</b></div>
            </div>
            <p @class([$__VIEW_ID__ . '-Bdoc25', 'ov-sub'])>Đường đi của một file</p>
            <p @class([$__VIEW_ID__ . '-Bdoc26'])>Starter dùng theme mặc định tại <code @class([$__VIEW_ID__ . '-Bdoc261'])>web/themes/default/views</code>, logic giữ ở <code @class([$__VIEW_ID__ . '-Bdoc262'])>web/app</code>. Mapping tường minh trong sao.config.json giữ tên view <code @class([$__VIEW_ID__ . '-Bdoc263'])>web.*</code> và output hiện có. Mode <code @class([$__VIEW_ID__ . '-Bdoc264'])>published</code> ở đây giữ pipeline tương thích với dependency đang ghim; không bắt cài gói web hay publish nguồn.</p>
            <div @class([$__VIEW_ID__ . '-Bdoc27', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-Bdoc271', 'window-bar'])><span @class([$__VIEW_ID__ . '-Bdoc2711'])>PIPELINE</span><b @class([$__VIEW_ID__ . '-Bdoc2712'])>một view, hai đầu ra</b></div>
                <pre @class([$__VIEW_ID__ . '-Bdoc272'])><code @class([$__VIEW_ID__ . '-Bdoc2721'])><span @class([$__VIEW_ID__ . '-Bdoc27211', 'code-line'])>resources/saola/web/themes/default/views/modules/home/index.sao</span><span @class([$__VIEW_ID__ . '-Bdoc27212', 'code-line', 'code-indent-1'])>├─ resources/views/web/modules/home/index.blade.php      (SSR)</span><span @class([$__VIEW_ID__ . '-Bdoc27213', 'code-line', 'code-indent-1'])>└─ resources/js/saola/web/views/modules/home/index.ts    (runtime)</span><span @class([$__VIEW_ID__ . '-Bdoc27214', 'code-line', 'code-gap'])></span><span @class([$__VIEW_ID__ . '-Bdoc27215', 'code-line'])>resources/js/saola/web/registry.ts   ← bản đồ view path → factory</span><span @class([$__VIEW_ID__ . '-Bdoc27216', 'code-line'])>public/static/saola/web/js/app.js    ← bundle của context web</span></code></pre>
            </div>
            <p @class([$__VIEW_ID__ . '-Bdoc28', 'ov-sub'])>File cấu hình</p>
            <div @class([$__VIEW_ID__ . '-Bdoc29', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-Bdoc291'])><div @class([$__VIEW_ID__ . '-Bdoc2911', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc29111'])>sao.config.json</code></div><span @class([$__VIEW_ID__ . '-Bdoc2912'])>Đường dẫn và khai báo context cho CLI compiler</span><b @class([$__VIEW_ID__ . '-Bdoc2913'])>compiler</b></div>
                <div @class([$__VIEW_ID__ . '-Bdoc292'])><div @class([$__VIEW_ID__ . '-Bdoc2921', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc29211'])>config/sao.php</code></div><span @class([$__VIEW_ID__ . '-Bdoc2922'])>Cấu hình phía PHP: context, option, feature flag</span><b @class([$__VIEW_ID__ . '-Bdoc2923'])>php</b></div>
                <div @class([$__VIEW_ID__ . '-Bdoc293'])><div @class([$__VIEW_ID__ . '-Bdoc2931', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc29311'])>config/spa.php</code></div><span @class([$__VIEW_ID__ . '-Bdoc2932'])>Cấu hình runtime SPA: mode, debug, router</span><b @class([$__VIEW_ID__ . '-Bdoc2933'])>runtime</b></div>
                <div @class([$__VIEW_ID__ . '-Bdoc294'])><div @class([$__VIEW_ID__ . '-Bdoc2941', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc29411'])>vite.config.js</code></div><span @class([$__VIEW_ID__ . '-Bdoc2942'])>Entry, alias <code @class([$__VIEW_ID__ . '-Bdoc29421'])>@saola</code> <code @class([$__VIEW_ID__ . '-Bdoc29422'])>@compiled</code> <code @class([$__VIEW_ID__ . '-Bdoc29423'])>@views</code>, thư mục output</span><b @class([$__VIEW_ID__ . '-Bdoc2943'])>bundler</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-Bdoc2e10_', 'kicker'])><span @class([$__VIEW_ID__ . '-Bdoc2e10_1'])>QUALITY</span> Kiểm thử và hạ tầng</p>
            <h2 @class([$__VIEW_ID__ . '-Bdoc2e11_'])>Contract được kiểm bằng chính contract.</h2>
            <div @class([$__VIEW_ID__ . '-Bdoc2e12_', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-Bdoc2e12_1', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-Bdoc2e12_11'])>Client</span>
                    <h3 @class([$__VIEW_ID__ . '-Bdoc2e12_12'])>Vitest trên jsdom</h3>
                    <p @class([$__VIEW_ID__ . '-Bdoc2e12_13'])>Test của runtime chạy trên DOM giả lập: reconciliation của foreach, claim marker khi hydrate, dọn tài nguyên khi destroy.</p>
                </div>
                <div @class([$__VIEW_ID__ . '-Bdoc2e12_2', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-Bdoc2e12_21'])>Contract</span>
                    <h3 @class([$__VIEW_ID__ . '-Bdoc2e12_22'])>Compile thật rồi assert DOM</h3>
                    <p @class([$__VIEW_ID__ . '-Bdoc2e12_23'])>Fixture <code @class([$__VIEW_ID__ . '-Bdoc2e12_231'])>.sao</code> được compile bằng compiler thật, chạy trong jsdom rồi kiểm DOM đầu ra. Đây mới là nguồn chân lý thi hành của spec, không phải tài liệu.</p>
                </div>
                <div @class([$__VIEW_ID__ . '-Bdoc2e12_3', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-Bdoc2e12_31'])>Server</span>
                    <h3 @class([$__VIEW_ID__ . '-Bdoc2e12_32'])>PHPUnit theo tầng</h3>
                    <p @class([$__VIEW_ID__ . '-Bdoc2e12_33'])>Bộ Unit và Feature tách riêng. Feature test gọi thẳng endpoint để kiểm hình dạng response và mã trạng thái.</p>
                </div>
                <div @class([$__VIEW_ID__ . '-Bdoc2e12_4', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-Bdoc2e12_41'])>Hạ tầng</span>
                    <h3 @class([$__VIEW_ID__ . '-Bdoc2e12_42'])>Docker Compose</h3>
                    <p @class([$__VIEW_ID__ . '-Bdoc2e12_43'])>PostgreSQL 15 và Redis 7 kèm hai giao diện quản trị, dựng bằng một lệnh cho môi trường phát triển.</p>
                </div>
            </div>
            <div @class([$__VIEW_ID__ . '-Bdoc2e13_', 'ov-note'])>
                Fixture của test giữ nguyên <em @class([$__VIEW_ID__ . '-Bdoc2e13_1'])>output thật của compiler</em>. Viết tay kỳ vọng sẽ làm test mù với chính khâu sinh code mà nó phải bảo vệ.
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-Bdoc3', 'doc-next']) @attr(['href' => '/docs/status'])>
            <div @class([$__VIEW_ID__ . '-Bdoc31'])><span @class([$__VIEW_ID__ . '-Bdoc311'])>Tiếp theo</span><strong @class([$__VIEW_ID__ . '-Bdoc312'])>Giới hạn đã biết</strong></div>
            <span @class([$__VIEW_ID__ . '-Bdoc32', 'button', 'button-primary'])>Đọc tiếp →</span>
        </a>
    @endblock
