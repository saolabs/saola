# Admin của starter

Cập nhật 01/11/2026. Starter cài **saola/admin 0.1.0-alpha.11** từ Composer và dùng renderer chung cho User. Đây là cấu hình hiện hành; lịch sử standalone scaffold nằm trong [audit 31/10](ARCHITECTURE_REVIEW_2026-10-31.md). Xem [nghiệm thu nâng cấp](UPGRADE_2026-11-01.md).

## Cấu trúc tích hợp

Provider User đăng ký `menu/list/form` trên `System::context('admin')->module('users')`. Query và save callable nằm ở `UserService`, persistence qua `UserRepository`. Controller User chỉ khai báo module và kế thừa project AdminController → package AdminController. Không tạo thêm User model hoặc Resource subclass trong app.

Frontend dùng mode `published`: `resources/saola/admin/app` và `themes/{classic,material}` do publisher quản lý. `.publish-state.json` ghi hash; bootstrap host export `./bundle`. Các source User standalone cũ đã bỏ. Namespace theme là `admin.themes.{theme}`; generated Blade ở `resources/views/admin/themes/{theme}`. CSS từng theme là Vite entry riêng, manifest do core resolve. `_system` document partials vẫn do host quản lý.

## Nâng source và build

```sh
php artisan admin:publish --dry-run
php artisan admin:publish
npm run check
npm run build:admin
php artisan admin:doctor
```

Dry-run phải được đọc trước khi publish; file host sửa được báo conflict để merge. Không ghi đè source bằng copy toàn bộ từ sibling hoặc sửa vendor. Builder 1.3.3 package mode chưa nhận namespace `admin.themes.*` của alpha.11; starter dùng published mode đã được kiểm thử. Bản sửa tương thích package mode hiện ở source builder, chờ phát hành.

## Chuẩn bị môi trường triển khai

`config/saola-admin.php` pin guard web, prefix admin, home users, theme classic và profile route `web.users.profile`. `SAOLA_ADMIN_ENABLED` mặc định false. Context host còn `EnsureAdminEnabled` để đóng cả các route User/PWA khi panel tắt. PWA admin chuyển tới `/admin/pwa`; package sở hữu home `/admin`.

Host cung cấp login/session và các Gate `access-admin`, `users.viewAny/view/create/update/delete`. Settings/language/media dùng các Gate riêng của package; cấp quyền Users không tự mở các màn đó. Package không tạo tài khoản/quyền. Chưa có login thì guest HTML trả 401; profile có thể redirect named route login do host cung cấp.

Trước khi bật panel trên môi trường thật, host cần backup, kiểm tra migration của package, chạy migration và sync dictionary có chủ đích, cấu hình login/Gates rồi chạy doctor. `admin:lang:sync --dry-run` kiểm dữ liệu seed trước khi sync thật. Deploy source/lockfile và build trước; bật panel sau cùng. Việc nâng cấp local này không chạy migration/sync hoặc cấp quyền trên DB ứng dụng, không sửa `.env`.

## Contract User

Shared manager có list/create/editor; read-only theo Policy. Mutation `_api` dùng request ID/revision, validation và audit. Password write-only; confirmation không persist. User hiện không soft delete nên UI không có trash/purge. API delete hiện hữu vẫn giữ contract và Policy. Xem [User module](USER_MODULE.md) cho URL, payload và authorization.

Classic đã được kiểm SSR/hydration và SPA create/edit bằng Chromium với SQLite tạm, có kiểm assets và viewport mobile. Cả classic/material đều compile/build được. Kết quả này không thay thế nghiệm thu DB, login hoặc tenant riêng của môi trường triển khai.
