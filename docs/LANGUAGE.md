# Ngôn ngữ của project Saola

Nguồn project/package là mảng PHP tại `lang/{locale}/*.php`; runtime Saola dùng DB/cache qua `text()`, không đổi Laravel `__()`. Xem [hợp đồng hệ sinh thái](../../docs/LANGUAGE_SYSTEM.md).

Starter có `lang/en/saola.php`, `lang/vi/saola.php`; `config/sao.php` chọn `i18n.source_files = ['saola']`. Tên file không thành prefix:

```php
// lang/vi/saola.php
return [
    'save' => 'Lưu',
    'auth' => ['keep_login' => 'Duy trì đăng nhập'],
];
```

Trong biểu thức `.sao` dùng `__('save')`, `__('auth.keep_login')`. Compiler mới chuyển thành PHP `text(...)` và client `App.Helper.text(...)`. Key có thể ở root/lồng tùy ý, không bắt buộc context/module/group. PHP viết tay dùng `text($key, $replace = [], $default = null, $locale = null)`. Cú pháp `__()` trong `.sao` dùng cùng thứ tự tham số Saola; đối số thứ ba là default, locale ở thứ tư.

`auth.php`, `validation.php` và bản dịch Laravel vẫn theo translator Laravel. Chỉ file đăng ký source_files được sync Saola đọc; không thêm `saola.`, `vendor.` hoặc tên package vào key của ví dụ.

## Trạng thái tích hợp

Đã có source/config, snapshot SSR/page-data và trang mẫu `/language-demo` trong starter. Core/admin/client có registry/resolver, DB store, dictionary API và JSON preview/draft/publish. Starter đang giữ các dependency/lockfile đã cài; không tự thêm admin chưa phát hành hoặc chạy migration/sync vào DB hiện hành. Chưa có DB adapter thì core `text()` trả default/key; file PHP không tự là runtime fallback.

Sau khi cài bộ version tương ứng trong môi trường dev/release và admin provider được discover:

```bash
php artisan migrate
php artisan admin:lang:sync --dry-run
php artisan admin:lang:sync
php artisan admin:lang:export ja --ticket > ja.json
php artisan admin:lang:import ja ja.json --export=EXPORT_UUID
php artisan admin:lang:apply IMPORT_UUID
php artisan admin:lang:apply IMPORT_UUID --publish
```

Admin tự đăng ký `lang/{locale}/{admin,common}.php`; không cần copy để sync. Publish override tùy chọn bằng `php artisan vendor:publish --tag=saola-admin-lang`, đích `lang/vendor/admin/{locale}/*.php`, vẫn không đổi key. Bản dịch vận hành sửa ở DB; seed nâng cấp giữ bản đã tùy chỉnh.

`--ticket` in export UUID ra stderr, file JSON vẫn chỉ chứa cây key → text. Người dịch sửa leaf rồi nhập với baseline đó; `admin:lang:import` chỉ preview, apply mặc định lưu draft, `--publish` mới phục vụ runtime. Key chưa dịch còn nguyên source bị giữ ở trạng thái thiếu; `--confirm-source=save` xác nhận trường hợp cố ý giống source. File thiếu key không xóa bản dịch. JSON trùng key/placeholder sai/key lạ hoặc revision đã đổi bị chặn. Xem giới hạn payload/thời hạn batch tại tài liệu chung.

## Bật demo trong môi trường tích hợp

1. Cài bộ **core/compiler/client/admin cùng đợt thay đổi này** qua registry đã phát hành hoặc cấu hình workbench cục bộ. Không dùng compiler cũ đang cài để build demo mới.
2. Migrate và sync như trên, cấu hình `SAOLA_LANGUAGE_DEMO=true`, clear config/route cache nếu đang dùng.
3. Build frontend bằng toolchain mới của host. Mở `/language-demo?locale=vi` để SSR tiếng Việt hoặc `/language-demo?locale=en` để SSR tiếng Anh.
4. Đổi locale trên trang; gõ vào ô ghi chú để kiểm guard. Nút bỏ ghi chú cho phép đổi tiếp. Trang mẫu không lưu ghi chú vào DB.

Source tại `resources/saola/web/themes/default/views/modules/home/language-demo.sao`; root key `save`, nhánh `auth.keep_login`, `language_demo.*`. Allowlist `sao.i18n.client_scopes.language-demo` chọn đúng các key đó, không công khai nhãn admin. Controller dùng `ClientCatalogs::clientConfig('language-demo', locale)` rồi đặt request attribute `saola.i18n`; page end xuất snapshot vào `APP_CONFIGS.i18n`. Core response xuất metadata tương tự cho SPA, client nạp trước render. Không dùng `TextResolver::clientConfig()` đầy đủ để share thẳng ra web.

API `GET /system/languages/language-demo/{locale}` do admin cung cấp, hỗ trợ ETag. Scope private phải có Gate ability và user; scope public phải khai báo rõ. Client `Helper.changeLanguage(locale, loader, guard)` chặn form dirty cả trước/sau fetch và bỏ yêu cầu cũ. Cùng scope, page-data cập nhật snapshot mà không reset locale đang chọn. Source admin mới có lựa chọn UI theo web session/default DB; preference theo tài khoản, auth reset và tự làm mới màn đang mở cần tích hợp ở shell.

Workbench đã kiểm controller/lang starter thật bằng SQLite trong admin, compile source demo thật bằng compiler hiện tại rồi chạy CSR/guard/chuyển locale và strict TypeScript trong client. Chưa coi dependency cũ của starter đã được nâng cấp, chưa chạy DB thật hoặc full-browser hydration của demo mới.

Admin shell dùng cùng snapshot/Gate; publisher giữ frontend trong root admin, lang vẫn ở ngoài assets. Settings content locale tách UI locale; xem [Admin](ADMIN.md) và [Settings contract](../../admin/docs/SETTINGS.md).

## Nội dung phát triển tiếp

Alpha.1 đã có trên Packagist. Source tiếp theo đã có [UI thêm locale/default trong DB và export/upload JSON](../../admin/docs/LANGUAGE_MANAGEMENT.md), chưa nằm trong alpha.1. Nâng cấp cần migration/publish/build/sync nhãn; sau đó thêm/sửa bản dịch không build lại. Website có thể chọn dùng middleware web + saola.locale; content locale vẫn truyền riêng. Tiếp tục phát hành bản mới, editor từng key, audit/AI adapter/job, account preference/cache refresh và lifecycle theme catalog. Theme management vẫn là package riêng.
