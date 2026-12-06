# Kiến trúc starter Saola

Cập nhật 01/11/2026. Tài liệu này mô tả ứng dụng `saola` với dependency trong lockfile; source sibling của từng package có thể chứa bản sửa chưa phát hành. Xem [bản nâng cấp và nghiệm thu](UPGRADE_2026-11-01.md).

## Ranh giới package

| Package | Phiên bản khóa | Trách nhiệm |
|---|---|---|
| `saola/core` | 2.7.1 | Module/context routing, response, service/repository, model và SSR |
| `saola/compiler` | 3.1.0 | Biên dịch `.sao` thành Blade và JS/TS qua parser/emitter chung |
| `@saolabs/builder` | 1.3.3 | Điều phối compiler, registry, entry, types và Vite |
| `@saolabs/client` | 1.5.2 | Hydration, view lifecycle, reactivity và SPA router |
| `saola/admin` | 0.1.0-alpha.11 | Shell/theme, registry menu/list/form, renderer và giao thức mutation |

Các package được cài từ registry bằng `composer install`/`npm ci`; app không có path repository hay symlink sang sibling. Không sửa `vendor` để xử lý lỗi ứng dụng.

## Dòng dữ liệu

```mermaid
flowchart LR
    Request --> Middleware --> Controller --> Service --> Repository --> User
    Provider[ModuleServiceProvider] --> Registry[Admin menu/list/form registry]
    Registry --> Renderer[Shared admin renderer]
    Controller --> Response[SSR hoặc JSON view]
    Response --> Runtime[Client hydration và SPA]
```

Model danh tính duy nhất là `App\Modules\User\Models\User`, kế thừa `Saola\Core\Models\Authenticatable`. Web/admin/API dùng chung service/repository. Profile lấy actor từ session; mutation quản trị kiểm Policy trên model đích. Service profile gọi repository `updateAccount()` để giữ hooks, subtype, connection và transaction; thông báo xác minh được gửi sau khi repository thành công.

## Context và quyền

| Context | Prefix | Middleware/chính sách |
|---|---|---|
| web | `/` | `web`; profile thêm `session.auth` |
| admin | `/admin` | `web`, `session.auth`, `can:access-admin`, `EnsureAdminEnabled` |
| api | `/api` | `api`; riêng User thêm `web`, `session.auth`, UserPolicy |

`bootstrap/app.php` để `apiPrefix: ''` vì System sở hữu prefix API. Không có `/api/api/*`. Metadata `Permission::ACCESS` mô tả capability; Gate/Policy mới thực thi quyền. Không có middleware `permission:admin` giả định.

Host định nghĩa `access-admin` và các Gate `users.viewAny/view/create/update/delete` từ nguồn quyền thật. Chưa có Gate thì từ chối. Không tự tạo operator/role/is_admin. Panel tắt mặc định qua `SAOLA_ADMIN_ENABLED=false`; triển khai chỉ bật sau khi chuẩn bị schema, login và quyền. Profile web/API vẫn có contract riêng.

## Module và admin registry

Provider ứng dụng khai báo context rồi auto-discover `app/Modules/**/ModuleServiceProvider.php`, bỏ qua các thư mục nội bộ như Models/Services/Repositories. Provider module bind interface và khai báo route/metadata.

User admin đăng ký trực tiếp `menu()`, `list()` và `form()` trên module `users`. `UserService` kế thừa `ModuleService`, cung cấp repository model, query và callable `saveFromAdmin`. App không cần tạo Resource subclass cho registry này.

`App\Http\Controllers\AdminController` kế thừa `Saola\Admin\Http\AdminController`; controller User chỉ khai báo `$module = 'users'`. `UserController::routes()` đăng ký list/create/editor và `_api`. Package dựng `management` payload, revision, audit và form dùng chung. Editor cho phép xem read-only khi có `users.view` nhưng không có `users.update`. Password là write-only, confirmation không persist. Model hiện không soft delete nên manager không hiện trash/purge; API delete vẫn theo Policy hiện hữu. PWA admin ở `/admin/pwa`, nhường `/admin` cho home của package.

## Source và output

```text
app/Modules/User/
  Models/ Repositories/ Services/ Policies/ Http/
resources/saola/
  _app/                       helper dùng chung
  web/themes/default/views/   source web, gồm profile
  admin/app/                  bootstrap host + bundle được publish
  admin/themes/classic/       source theme được publish
  admin/themes/material/      source theme được publish
resources/js/saola/            generated entries, views, registry, types
resources/views/_system/       document partials của host
resources/views/web/themes/default/views/  generated web Blade
resources/views/admin/themes/{theme}/     generated admin Blade
public/static/saola/{web,admin}/           production assets + .vite/manifest.json
```

Admin dùng mode `published` với `.publish-state.json`; package publisher kiểm hash trước khi thay source. Host bootstrap export bundle được publish. Namespace web là `web.themes.default.views`; admin là `admin.themes.classic` hoặc `admin.themes.material`. Package chọn base view/CSS theo theme. Bootstrap web/admin tách riêng.

Mobile mới là cấu hình dự phòng, chưa có source/entry; không nằm trong `build:all`. Không tạo combined `default` bundle trùng toàn bộ context.

## Build và runtime

1. Builder gọi compiler trên source `.sao`, tạo Blade + JS/TS cùng metadata marker.
2. Builder sinh registry theo context, entry `app.web.js`/`app.admin.js`, bootstrap và type declarations.
3. Vite bundle entry và CSS. Manifest ánh xạ đường source CSS của theme tới artifact đã build.
4. Controller trả SSR khi tải trang đầy đủ; request JSON/SPA nhận cùng view identifier và data. Runtime đăng ký bundle/registry rồi hydrate hoặc chuyển trang.

```sh
npm run check        # compile views + TypeScript
npm run build:all    # web và admin
npm run test:unit
vendor/bin/pest
```

Chỉ sửa authored source, không sửa riêng Blade/JS generated. Compiler 3 dùng bare `__()`/`@lang` cho text dictionary; Laravel file translator phải dùng `trans()`/`choice()`. Compiler 3.1.0 đã phát hành vẫn yêu cầu `@useBlock` trên dòng riêng; bản sửa inline hiện nằm ở source compiler và chờ phát hành.

Xem [Controllers](CONTROLLERS.md), [User](USER_MODULE.md), [Admin](ADMIN.md), [Dependencies](DEPENDENCIES.md) và [Testing](TESTING.md) để triển khai theo từng contract.
