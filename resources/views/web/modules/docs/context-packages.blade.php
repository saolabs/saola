@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@extends($__layout__ . "docs")
    @section('meta:title', 'Nguồn context, App và theme - Saola Docs')
    @section('meta:description', 'Tự viết context hoặc dùng gói có sẵn; tổ chức logic qua App, tách theme và kiểm tra SSR/hydration.')
    @block('doc')
        <header @class([$__VIEW_ID__ . '-Bdoc1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-Bdoc11'])>
                <p @class([$__VIEW_ID__ . '-Bdoc111', 'kicker'])><span @class([$__VIEW_ID__ . '-Bdoc1111'])>CONTEXT</span> NGUỒN &amp; GÓI</p>
                <h1 @class([$__VIEW_ID__ . '-Bdoc112'])>Nguồn context, App và theme.</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-Bdoc12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-Bdoc121'])>Tự viết web/admin hoặc cài gói cung cấp sẵn. Logic nằm trong app, giao diện nằm trong views hoặc themes.</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-Bdoc2', 'doc-body'])>
            <div @class([$__VIEW_ID__ . '-Bdoc21', 'ov-note'])>
                Hướng dẫn source mode dưới đây thuộc bộ core/client/builder/admin đang phát triển local, chưa phát hành đồng bộ lên registry. Starter đã chuyển view vào web/themes/default/views, giữ mapping tường minh, mode published và dependency đã ghim. Chỉ bật mode mới khi đã cài bộ phiên bản tương thích.
            </div>

            <h2 @class([$__VIEW_ID__ . '-Bdoc22'])>Tự viết context với cấu trúc tối thiểu.</h2>
            <p @class([$__VIEW_ID__ . '-Bdoc23'])>Chỉ cần compiler, client và builder; Laravel SSR dùng thêm core. Gói web/admin và context manifest là tùy chọn. Backend vẫn khai báo route, view context, dữ liệu và quyền của ứng dụng.</p>
            <div @class([$__VIEW_ID__ . '-Bdoc24', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-Bdoc241', 'window-bar'])><span @class([$__VIEW_ID__ . '-Bdoc2411'])>SOURCE</span><b @class([$__VIEW_ID__ . '-Bdoc2412'])>resources/saola/studio/</b></div>
                <pre @class([$__VIEW_ID__ . '-Bdoc242'])><code @class([$__VIEW_ID__ . '-Bdoc2421'])>app/                     # bootstrap, service, controller, types
assets/                  # tài nguyên chung
views/pages/home.sao     # giao diện tự viết</code></pre>
            </div>
            <p @class([$__VIEW_ID__ . '-Bdoc25'])>Chọn nguồn trong <code @class([$__VIEW_ID__ . '-Bdoc251'])>.env</code>. Tên context tùy ý; ví dụ dưới dùng <code @class([$__VIEW_ID__ . '-Bdoc252'])>studio</code>.</p>
            <div @class([$__VIEW_ID__ . '-Bdoc26', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-Bdoc261', 'window-bar'])><span @class([$__VIEW_ID__ . '-Bdoc2611'])>ENV</span><b @class([$__VIEW_ID__ . '-Bdoc2612'])>.env</b></div>
                <pre @class([$__VIEW_ID__ . '-Bdoc262'])><code @class([$__VIEW_ID__ . '-Bdoc2621'])>SAOLA_CONTEXT_MODE=auto
SAOLA_STUDIO_MODE=standalone</code></pre>
            </div>
            <div @class([$__VIEW_ID__ . '-Bdoc27', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-Bdoc271'])><div @class([$__VIEW_ID__ . '-Bdoc2711', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc27111'])>standalone</code></div><span @class([$__VIEW_ID__ . '-Bdoc2712'])>Nguồn tự viết tại app/assets/views, không cần gói context.</span><b @class([$__VIEW_ID__ . '-Bdoc2713'])>local</b></div>
                <div @class([$__VIEW_ID__ . '-Bdoc272'])><div @class([$__VIEW_ID__ . '-Bdoc2721', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc27211'])>theme</code></div><span @class([$__VIEW_ID__ . '-Bdoc2722'])>App dùng chung, chọn views/assets từ themes/{name} lúc build.</span><b @class([$__VIEW_ID__ . '-Bdoc2723'])>local</b></div>
                <div @class([$__VIEW_ID__ . '-Bdoc273'])><div @class([$__VIEW_ID__ . '-Bdoc2731', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc27311'])>package</code></div><span @class([$__VIEW_ID__ . '-Bdoc2732'])>Nguồn từ gói Composer đã cài, kết hợp override của project.</span><b @class([$__VIEW_ID__ . '-Bdoc2733'])>gói</b></div>
                <div @class([$__VIEW_ID__ . '-Bdoc274'])><div @class([$__VIEW_ID__ . '-Bdoc2741', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc27411'])>published</code></div><span @class([$__VIEW_ID__ . '-Bdoc2742'])>Giữ pipeline nguồn đã publish và mapping hiện có.</span><b @class([$__VIEW_ID__ . '-Bdoc2743'])>tương thích</b></div>
                <div @class([$__VIEW_ID__ . '-Bdoc275'])><div @class([$__VIEW_ID__ . '-Bdoc2751', 'dt-key'])><code @class([$__VIEW_ID__ . '-Bdoc27511'])>auto</code></div><span @class([$__VIEW_ID__ . '-Bdoc2752'])>Giữ cấu hình/publication cũ; nếu chưa có thì khám phá gói hoặc cây nguồn local.</span><b @class([$__VIEW_ID__ . '-Bdoc2753'])>mặc định</b></div>
            </div>
            <p @class([$__VIEW_ID__ . '-Bdoc28'])>Biến theo context thắng biến toàn cục. Biến môi trường của tiến trình thắng file .env. <code @class([$__VIEW_ID__ . '-Bdoc281'])>standalone</code> là cách chọn nguồn context; xuất website tĩnh dùng lệnh <code @class([$__VIEW_ID__ . '-Bdoc282'])>sao-dist</code> riêng.</p>

            <h2 @class([$__VIEW_ID__ . '-Bdoc29'])>Đăng ký chức năng qua App.</h2>
            <p @class([$__VIEW_ID__ . '-Bdoc2e10_'])>Bootstrap đăng ký bundle một lần. Service dùng chung cung cấp API; factory tạo form/controller mới cho mỗi view cần trạng thái riêng.</p>
            <div @class([$__VIEW_ID__ . '-Bdoc2e11_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-Bdoc2e11_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-Bdoc2e11_11'])>TS</span><b @class([$__VIEW_ID__ . '-Bdoc2e11_12'])>studio/app/bootstrap.ts</b></div>
                <pre @class([$__VIEW_ID__ . '-Bdoc2e11_2'])><code @class([$__VIEW_ID__ . '-Bdoc2e11_21'])>import {defineBundle} from '&#64;saolabs/client';

class Demo {
    next(value: number): number { return value + 1; }
}

export default defineBundle({
    name: 'project/studio',
    services: {Demo},
});</code></pre>
            </div>
            <p @class([$__VIEW_ID__ . '-Bdoc2e12_'])>View gọi <code @class([$__VIEW_ID__ . '-Bdoc2e12_1'])>App.Demo.next(count)</code>. Gói admin cung cấp <code @class([$__VIEW_ID__ . '-Bdoc2e12_2'])>App.Admin</code>; API của project tự đăng ký, chẳng hạn <code @class([$__VIEW_ID__ . '-Bdoc2e12_3'])>App.Web</code>. Khai báo thêm interface <code @class([$__VIEW_ID__ . '-Bdoc2e12_4'])>Application</code> và <code @class([$__VIEW_ID__ . '-Bdoc2e12_5'])>ApplicationInterface</code> của client để TypeScript kiểm tra phương thức. Không import file triển khai của gói từ từng theme.</p>
            <p @class([$__VIEW_ID__ . '-Bdoc2e13_'])>Mỗi view hủy listener, request và controller do nó sở hữu trong lifecycle cleanup; khi pause cần ngừng tác vụ không nên tiếp tục trong cache. Hai form đang mở phải có draft và lỗi validation riêng.</p>

            <h2 @class([$__VIEW_ID__ . '-Bdoc2e14_'])>Đổi theme, giữ nguyên logic.</h2>
            <div @class([$__VIEW_ID__ . '-Bdoc2e15_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-Bdoc2e15_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-Bdoc2e15_11'])>SOURCE</span><b @class([$__VIEW_ID__ . '-Bdoc2e15_12'])>resources/saola/studio/</b></div>
                <pre @class([$__VIEW_ID__ . '-Bdoc2e15_2'])><code @class([$__VIEW_ID__ . '-Bdoc2e15_21'])>app/
assets/
themes/paper/views/pages/home.sao
themes/paper/assets/css/app.css
themes/night/views/pages/home.sao
themes/night/assets/css/app.css</code></pre>
            </div>
            <div @class([$__VIEW_ID__ . '-Bdoc2e16_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-Bdoc2e16_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-Bdoc2e16_11'])>ENV</span><b @class([$__VIEW_ID__ . '-Bdoc2e16_12'])>Chọn local theme</b></div>
                <pre @class([$__VIEW_ID__ . '-Bdoc2e16_2'])><code @class([$__VIEW_ID__ . '-Bdoc2e16_21'])>SAOLA_STUDIO_MODE=theme
SAOLA_STUDIO_THEME=paper</code></pre>
            </div>
            <p @class([$__VIEW_ID__ . '-Bdoc2e17_'])>Tên view logic vẫn là <code @class([$__VIEW_ID__ . '-Bdoc2e17_1'])>studio.pages.home</code>. Đổi mode hoặc local theme cần compile, build lại Vite, cập nhật config cache và restart worker. Theme từ gói có registry chunk riêng và lựa chọn từ server theo request; đây là cơ chế khác với local theme chọn lúc build.</p>

            <h2 @class([$__VIEW_ID__ . '-Bdoc2e18_'])>Build và kiểm tra từ đầu đến cuối.</h2>
            <div @class([$__VIEW_ID__ . '-Bdoc2e19_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-Bdoc2e19_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-Bdoc2e19_11'])>JS</span><b @class([$__VIEW_ID__ . '-Bdoc2e19_12'])>vite.config.mjs</b></div>
                <pre @class([$__VIEW_ID__ . '-Bdoc2e19_2'])><code @class([$__VIEW_ID__ . '-Bdoc2e19_21'])>import {defineConfig} from 'vite';
import saola from '&#64;saolabs/builder/vite';
export default defineConfig({plugins: [saola({context: 'studio'})]});</code></pre>
            </div>
            <div @class([$__VIEW_ID__ . '-Bdoc2e20_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-Bdoc2e20_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-Bdoc2e20_11'])>CLI</span><b @class([$__VIEW_ID__ . '-Bdoc2e20_12'])>Compile rồi bundle</b></div>
                <pre @class([$__VIEW_ID__ . '-Bdoc2e20_2'])><code @class([$__VIEW_ID__ . '-Bdoc2e20_21'])>npx sao-compile studio
npx vite build</code></pre>
            </div>
            <p @class([$__VIEW_ID__ . '-Bdoc2e21_'])>Pipeline source mode hiện được kiểm với Vite. Context theo quy ước không bắt buộc sao.config.json. TypeScript có thể extends <code @class([$__VIEW_ID__ . '-Bdoc2e21_1'])>resources/js/saola/tsconfig.contexts.json</code> được sinh sau lần compile đầu.</p>
            <p @class([$__VIEW_ID__ . '-Bdoc2e22_'])>Kiểm tra HTML server và client cùng theme, SSR node được claim, sự kiện hoạt động, form giữ draft khi lỗi và cleanup khi đổi trang. Builder chỉ dọn output do nó sở hữu; giữ nguyên nguồn tự viết khi chuyển mode. Project đã publish cần giữ các override có chủ đích trước khi chọn package mode để tránh che thay đổi từ gói.</p>
            <div @class([$__VIEW_ID__ . '-Bdoc2e23_', 'ov-note'])>
                Gate phát triển <code @class([$__VIEW_ID__ . '-Bdoc2e23_1'])>npm run test:context-sources</code> trong repository builder kiểm archive npm → compile → typecheck → Vite → SSR Laravel → hydrate → CSR trên jsdom. Cài sạch từ registry và kiểm trình duyệt thật vẫn là cổng nghiệm thu phát hành riêng.
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-Bdoc3', 'doc-next']) @attr(['href' => '/docs/compiler'])>
            <div @class([$__VIEW_ID__ . '-Bdoc31'])><span @class([$__VIEW_ID__ . '-Bdoc311'])>Tiếp theo</span><strong @class([$__VIEW_ID__ . '-Bdoc312'])>Compiler &amp; AST</strong></div>
            <span @class([$__VIEW_ID__ . '-Bdoc32', 'button', 'button-primary'])>Đọc tiếp →</span>
        </a>
    @endblock
