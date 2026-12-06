# Hệ sinh thái Saola Đa Runtime (Laravel PHP · Laravel Rust · Go / Node.js)

Saola không chỉ là một bộ thư viện dành riêng cho PHP. Toàn bộ hệ sinh thái được thiết kế theo mô hình **Contract-First (Hợp đồng làm trung tâm)**: giữ cố định ngôn ngữ giao diện `.sao`, trình biên dịch AST/IR và runtime trình duyệt `@saolabs/client`, trong khi tầng máy chủ (backend host) có thể triển khai trên nhiều ngôn ngữ lập trình khác nhau.

Hiện tại, Saola có **hai bản backend chính thức**:
1. **Bản PHP** trên **Laravel 13** (phân phối qua Composer / Packagist).
2. **Bản Rust** trên **Laravel for Rust (`laravel-rust`)** — nền Axum + Tokio (phân phối qua Cargo).

Kiến trúc này đồng thời mở sẵn đường tích hợp chuẩn mực cho **Go**, **Node.js / TypeScript** và các runtime máy chủ khác trong tương lai.

---

## 1. Bốn Hợp đồng Bất biến Giữa Mọi Backend

Dù máy chủ viết bằng PHP, Rust, Go hay Node.js, phía trình duyệt (`@saolabs/client`) và nguồn giao diện (`resources/saola/**`) giữ nguyên 100% nhờ bốn hợp đồng cố định:

1. **Hydration Marker & View AST Contract (`RUNTIME_CONTRACT`)**:
   - Mỗi file `.sao` được phân tích thành một cây AST/IR duy nhất và sinh ra hai nhánh khớp nhau từng ID: class view TypeScript cho client và template SSR cho server (Blade trên PHP, MiniJinja trên Rust).
   - Lần tải đầu tiên trả HTML hoàn chỉnh kèm comment marker ổn định (`<!--s:v:...-->`, `<!--s:r:...-->`) và `window.APP_CONFIGS`; `@saolabs/client` nhận (claim) DOM tại chỗ mà không dựng lại giao diện.
2. **Saola JSON Envelope (`{ data, view?, auth? }`)**:
   - Các thao tác chuyển trang SPA (`X-Saola-Client: 2`) nhận phong bì JSON đồng nhất chứa dữ liệu trang, khóa view, trạng thái xác thực và phiên bản view (`revision`).
3. **Multi-Context & Cross-Host Routing**:
   - Ứng dụng chia thành các context độc lập (`web`, `admin`, `api`, `mobile`, `app`...), mỗi context có tiền tố URL/host, middleware và bảng route riêng; hàm `href()` / `route()` phân giải liên kết xuyên context đồng nhất ở cả SSR lẫn CSR.
4. **Hợp đồng Đa ngôn ngữ (`X-Saola-Language`), `__site` & Phân quyền (`scope_key`)**:
   - Từ điển phân vùng theo context, biến hệ thống toàn cục `__site` và mã băm quyền `SHA-256({"context":...,"module_path":[...],"operation":...})` tương thích tuyệt đối giữa các ngôn ngữ máy chủ.

---

## 2. Đối chiếu Hệ Gói: Laravel PHP vs Laravel for Rust

| Mảnh ghép | Bản PHP (**Laravel 13** / Composer) | Bản Rust (**Laravel for Rust** / Cargo) | Vai trò chung |
|---|---|---|---|
| **Hạt nhân & Context** | `saola/core` | `saola-kit` | Đa context (`web`/`admin`/`api`), `RouteIndex`/`href()`, JSON `Envelope`, SSR view helpers, `Mask`, `Repository`, `i18n`, Sanctum Bearer token & runtime SMTP. |
| **Trình biên dịch `.sao`** | `saola/compiler` (`saoc`) | `saola-compiler` (`rust-saoc`) | Parse `.sao` một lần, xuất mã client TS/JS và template SSR (Blade hoặc MiniJinja). |
| **Phân quyền RBAC** | `saola/permission` | `saola-permission` | Ma trận quyền theo `context + module_path + operation`, 4 bảng CSDL dùng chung, băm `scope_key` SHA-256 và cache 2 tầng. |
| **Quản trị & Cài đặt** | `saola/admin` | `saola-admin` | `SettingsRegistry` / `SettingsStore` đa ngôn ngữ, quản trị tài nguyên, kho media và từ điển ngôn ngữ. |
| **Client SPA Runtime** | `@saolabs/client` (npm) | `@saolabs/client` (npm) | **Dùng chung 100%**: Hydration, reactivity, Router, PageCache LRU, dịch vụ `App.*`. |
| **Điều phối Build** | `@saolabs/builder` + Vite | `rust-saoc` (`build:sao`) + Vite / Vite Plus (`vp`) | Biên dịch cây `resources/saola/<ctx>/themes/<theme>/views/**/*.sao` và đóng gói bundle. |

### Chi tiết các Cargo Feature của `saola-kit` (Rust)

Trên `laravel-rust`, `saola-kit` tách gọn từng khả năng qua Cargo feature để binary chỉ biên dịch đúng những gì dự án cần:
- `context`: chuẩn hóa host đa context (`ContextSpec`, `ContextHosts`), định tuyến `ContextRoutes` và `SharedRouteIndex::client_links()`.
- `envelope`: phong bì JSON `{ data, view, auth }`, `PageResponse`, `AppBootConfig`, `ClientAuthProjection`, `ClientShare`.
- `view`: tích hợp SSR MiniJinja theo đúng hợp đồng hàm chuẩn `saola_compiler::view::SSR_HELPERS` (`text`, `trans`, `__`, `route`, `href`, `truthy`, `empty`, `index_of`, `count`, `sprintf`, `json_encode`, `auth_user`, `site_*`).
- `i18n`: cây ngôn ngữ `LanguageTree`, `TextResolver` và phân vùng catalog cho client (`ScopeDefinition`).
- `module`: trait `SaolaModule` và `ModuleRegistry`.
- `tokens`: xác thực Bearer tương thích bảng `personal_access_tokens` của Laravel Sanctum (`SanctumGuard<U>`).
- `permission`: khai báo quyền trực tiếp trên định tuyến (`ctx.module_with`, `route.permission(...)`) kết hợp `saola-permission`.
- `repository`, `masks`, `smtp`: phân trang chuẩn, mặt nạ dữ liệu `Mask<T>` / `PiiMask`, và gửi thư SMTP runtime (STARTTLS / implicit TLS).

---

## 3. Cấu trúc Ứng dụng Saola trên Laravel for Rust

```toml
# Cargo.toml
[dependencies]
laravel-rust = { version = "=0.2.0", default-features = false, features = ["minijinja", "database-postgres", "redis", "reverb"] }
saola-kit = { version = "0.2.0", default-features = false, features = ["context", "envelope", "i18n", "masks", "module", "repository", "smtp", "tokens", "view", "database-postgres"] }
saola-permission = { version = "0.2.0", features = ["database-postgres"] }
saola-admin = { version = "0.1.3", features = ["database-postgres"] }
```

```rust
// src/app.rs
use laravel::Application;
use saola_kit::SaolaServiceProvider;
use saola_kit::context::{ContextSpec, ContextTarget};
use saola_permission::{PermissionServiceProvider, SubjectKeyType};

pub fn configure() -> laravel::foundation::ApplicationBuilder {
    let provider = modules::register(
        SaolaServiceProvider::new()
            .with_context(ContextSpec::new("web").with_prefix("/").with_target(ContextTarget::WebHydrate))
            .with_context(ContextSpec::new("admin").with_prefix("/admin").with_target(ContextTarget::WebHydrate))
            .with_context(ContextSpec::new("api").with_prefix("/api").with_target(ContextTarget::Api))
            .with_minijinja_helpers(),
    );

    Application::configure()
        .with_providers(move |providers| {
            providers.add(provider);
            providers.add(
                PermissionServiceProvider::new()
                    .with_subject_key_type(SubjectKeyType::Uuid),
            );
        })
}
```

Biên dịch một nguồn `.sao` sang cả hai đích bằng `rust-saoc` (`saola-compiler`):

```bash
rust-saoc view-file resources/saola/web/themes/default/views/modules/home/index.sao \
  --view-path=web.modules.home.index > resources/js/saola/web/views/modules/home/index.ts

rust-saoc view-ssr resources/saola/web/themes/default/views/modules/home/index.sao \
  > resources/views/web/modules/home/index.html
```

Cây thư mục nguồn giao diện `resources/saola/` và quy ước alias (`@` / `@sao/_app` cho lớp hệ thống dùng chung `_app`, `@<context>` như `@web`, `@admin`, `@app` cho từng context) giữ nguyên hoàn toàn như trên bản PHP.

---

## 4. Chạy Song song & Di trú Liền mạch PHP ↔ Rust

Nhờ tuân thủ chung hợp đồng dữ liệu ngay từ thiết kế:
- **Xác thực không gián đoạn**: Bản Rust xác minh trực tiếp mật khẩu bcrypt `$2y$` do PHP tạo và đọc chung bảng `personal_access_tokens` của Laravel Sanctum.
- **Phân quyền đồng nhất**: `saola-permission` trên Rust sinh chính xác cùng mã băm `scope_key` SHA-256 trên 4 bảng `roles`, `permissions`, `permission_role`, `role_assignments`.
- **Chuyển đổi thực tế**: Đã kiểm chứng toàn diện khi chuyển đổi ứng dụng mạng xã hội blog cá nhân `vn360plus` (Laravel 13 PHP) sang `vn360plus-rust` (`laravel-rust`) giữ nguyên bộ giao diện `.sao`, bảo toàn dữ liệu và chạy một binary duy nhất.

---

## 5. Mở rộng sang Go, Node.js và các Runtime Tương lai

Vì `saola-compiler` đã tách phần phân tích cú pháp `.sao` thành tầng trung gian **Saola IR** độc lập ngôn ngữ đích và `@saolabs/client` chỉ giao tiếp qua HTTP/JSON + HTML markers, việc bổ sung một nền tảng backend mới (chẳng hạn **Go** hoặc **Node.js / TypeScript**) chỉ cần xây dựng một gói **Host Kit** gọn nhẹ gồm 4 phần:

1. **SSR Emitter / Helper Binding**: Dùng đích Jinja/HTML sẵn có của `rust-saoc` (ví dụ `gonja` trên Go, `nunjucks`/`minijinja-js` trên Node.js) hoặc thêm một emitter mỏng từ Saola IR, đăng ký đủ danh sách hàm `SSR_HELPERS`.
2. **Context Router & Route Index**: Nhóm route theo `context` + `module`, sinh bảng định tuyến SPA và bộ phân giải `href()` liên context.
3. **Envelope Responder**: Trả tài liệu HTML kèm `APP_CONFIGS` khi trình duyệt tải trang đầu (`Accept: text/html`), và trả phong bì JSON `{ data, view, auth }` khi nhận header `X-Saola-Client: 2`.
4. **Optional Middleware & Stores**: Nối đọc từ điển `lang/<locale>.json`, cài đặt `__site` và kiểm tra quyền `scope_key` SHA-256.

Toàn bộ phần khó nhất — trình biên dịch `.sao`, hệ thống directive, hydration markers, layout diffing, PageCache, Admin UI và VS Code extension (`saola-language-support`) — được tái sử dụng nguyên vẹn trên mọi ngôn ngữ backend.
