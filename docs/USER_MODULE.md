# User module

## Một model cho một danh tính

Model chính duy nhất là `App\Modules\User\Models\User`, nằm ở `app/Modules/User/Models/User.php`. Không tạo thêm `App\Models\User`, alias hoặc model User riêng cho web/admin/api. Các context chia sẻ cùng model, service và repository qua binding trong User ModuleServiceProvider.

User kế thừa `Saola\Core\Models\Authenticatable`. Lớp core này kế thừa Laravel Authenticatable và dùng cùng concern `HasSystemModel` với `Saola\Core\Models\Model`: metadata hệ thống, UUID tùy chọn, hooks/can-methods và file helpers. User vẫn có hợp đồng authentication, authorization, password reset của Laravel và không mất năng lực model hệ thống.

Soft delete chỉ bật bằng cấu hình `$deleteMode = 'soft'` trên model có cột `deleted_at`. User hiện giữ chế độ mặc định, không yêu cầu thêm cột đó. Không đăng ký boot trait thủ công; Eloquent boot mỗi trait đúng một lần.

`config/auth.php` mặc định trỏ đến model của module. Nếu môi trường đặt `AUTH_MODEL`, giá trị phải trỏ đến model tương ứng; cấu hình cũ `App\Models\User` phải được cập nhật. Sau khi triển khai thay đổi cấu hình, làm mới config cache theo quy trình deploy.

## Luồng tạo và cập nhật

```text
Controller → FormRequest/validation → UserServiceInterface
           → UserRepositoryInterface → User (Eloquent) → users
```

- Service được bind bằng `bind`, không giữ singleton chứa trạng thái request.
- UserRepository kế thừa `Saola\Core\Database\Repositories\BaseRepository` và implement interface module; dùng CRUD/query/filter/event/cache của core. Module bổ sung `all()`, `findByEmail()` và `paginateUsers()` cho danh sách HTTP có giới hạn.
- Các method như `__getModelType__()`, `__get_fields()`, `getDefaultValues()`, `getIgnoreParse()` đến từ concern chung trong core, không viết riêng hoặc giả lập trong User. Return types ở interface repository phải tương thích các method kế thừa; service chuẩn hóa trường hợp update không tồn tại thành null.
- Model cho phép mass assignment `name`, `email`, `password`; hash password bằng cast `hashed`, kể cả khi tạo qua factory hoặc cập nhật ngoài HTTP.
- `password` và `remember_token` bị ẩn khi serialize; `email_verified_at` cast datetime.
- Core 2.7.1 nhận cả ID và loaded model cho update. Profile truyền model đã xác thực qua `updateAccount()` để giữ subtype, connection và hooks; delete API truyền ID. Metadata xác minh được cập nhật trong transaction của model connection.
- Chưa thêm role/status hoặc soft delete. Quyền HTTP đi qua UserPolicy và các Gate do host cung cấp. Các interface không khai báo truy vấn role/status khi schema chưa có dữ liệu đó. Thao tác delete hiện giữ hành vi xóa bản ghi của model hiện tại.

## Factory và seeder

Theo layout Laravel hiện có, factory và seeder nằm trong `database/factories` và `database/seeders`, được Composer autoload trong môi trường dev. Factory gắn model tường minh; User dùng `UseFactory` để không phụ thuộc quy ước đoán namespace `App\Models`.

```php
use App\Modules\User\Models\User;
use App\Modules\User\Services\UserServiceInterface;

$user = app(UserServiceInterface::class)->create([
    'name' => 'Example',
    'email' => 'example@example.com',
    'password' => 'example-password',
]);

// Fixture khi test:
$user = User::factory()->create();
```

Factory/seeder hỗ trợ fixture và dữ liệu khởi tạo; controller không gọi factory để tạo tài khoản thật. Không đổi schema hoặc chạy migration lên database đang dùng trong đợt hợp nhất model.

## Kiểm chứng

`tests/Feature/UserModuleTest.php` kiểm tra DI, system methods/properties, core repository/query, tạo/cập nhật/xóa qua service, auth provider, hash và serialization, factory/seeder, cùng API tạo user và lỗi validation. Các bài kiểm tra database chạy SQLite in-memory. Phần core có `SystemModelTest` kiểm tra cả model thường và model auth, hooks chạy một lần, UUID, array cast, guard và soft delete khi bật.

## Dependency khi phát hành

Các class/concern này có từ `saola/core` **1.0.3**. Ứng dụng hiện yêu cầu `^2.7.1` và khóa ở **2.7.1**; service User kế thừa `ModuleService` để dùng admin registry hiện hành. Package được cài qua Composer/lockfile; không sửa vendor hoặc thêm sibling path repository. Các test User module chạy trực tiếp với package đã cài, không cần bootstrap ưu tiên source core.


## Truy cập HTTP và quyền của host

Starter dùng session guard `web`. Profile tại `/users/profile`; đổi mật khẩu tại `PUT /users/password`. API quản lý user tại `/api/users`, dùng session + middleware `web` để có CSRF, sau đó `session.auth` và UserPolicy. Không có endpoint đăng ký công khai hoặc phát hành token. Các API demo khác vẫn dùng pipeline hiện có.

`session.auth` trả `401` cho JSON/SPA và guest khi host chưa có login route. Nếu host đã khai báo route tên `login`, request HTML được chuyển tới đó. Starter không tạo login giả hoặc operator. Response thành công của nhóm được bảo vệ mang `Cache-Control: private, no-store`.

Host định nghĩa các Gate sau trong provider của ứng dụng từ nguồn quyền thực tế:

| Gate | Arguments | Phạm vi |
|---|---|---|
| `access-admin` | actor | Vào context admin; không tự cấp quyền CRUD |
| `users.viewAny` | actor | Danh sách user |
| `users.view` | actor, User đích | Xem chi tiết |
| `users.create` | actor | Tạo user |
| `users.update` | actor, User đích | Cập nhật user |
| `users.delete` | actor, User đích | Xóa user |

UserPolicy đã được đăng ký và chuyển từng thao tác sang Gate tương ứng. Gate chưa định nghĩa mặc định từ chối. Không sử dụng cột `is_admin` hoặc metadata permission làm cơ chế cấp quyền. Không dùng `Gate::before` cho toàn bộ tài khoản đã đăng nhập vì cách đó bỏ qua phân quyền theo hành động/model đích.

Host nhiều tenant cần ràng buộc cả query danh sách (bind repository phù hợp) và Policy/Gate theo model đích. Starter hiện chưa có tenant schema nên không đoán tenant hoặc scope từ request.

## Contract dữ liệu và giao diện

- Resource HTTP whitelist chỉ gồm `id`, `name`, `email`. Không trả trực tiếp model và metadata nội bộ.
- `GET /api/users` trả envelope core với `data.users` và `data.pagination` (`current_page`, `last_page`, `per_page`, `total`).
- Query cho phép `page >= 1`, `per_page` từ 1 đến 100 (mặc định 20), `search` tối đa 100 ký tự, `sort` thuộc `id/name/email`, `direction` thuộc `asc/desc`. Query không hợp lệ trả `422`; sort có khóa phụ `id` để phân trang ổn định.
- Tạo/sửa/xóa API giữ tên `api.users.*`; route target dùng tham số `user`, không còn `id`. Named-route caller phải truyền `['user' => $id]`.
- Sửa profile chỉ nhận `name/email`; user đích lấy từ session. Password được xử lý riêng, yêu cầu mật khẩu hiện tại và xác nhận mật khẩu mới tối thiểu 12 ký tự. Sau đổi mật khẩu, session ID và CSRF token được làm mới. Chưa có contract thu hồi mọi phiên/token khác của host.
- Form quản trị cho phép giữ password bằng cách bỏ trường hoặc để trống. Tạo user bắt buộc password và confirmation; giá trị tối thiểu 12 ký tự.
- Khi model của host triển khai `MustVerifyEmail`, đổi email qua self-service xóa trạng thái xác minh trong cùng lần lưu và gửi thông báo xác minh. Model mặc định chưa bật luồng này; host phải có route/mail tương ứng trước khi bật.
- Profile dùng source web của starter. Admin dùng registry `menu/list/form` trong provider User và renderer của `saola/admin` alpha.11; standalone scaffold cũ đã được thay thế. Các theme/source admin do `admin:publish` quản lý, host bootstrap export bundle chung.
- Biên dịch từ source, không sửa riêng generated Blade/JS. `@useBlock` cần ở dòng riêng với compiler đang cài; kiểm tra lại ngày 31/10 xác nhận `@if` inline đã được hỗ trợ. Không suy rộng giới hạn của `@useBlock` cho mọi directive.

## Chuyển URL và xác minh

System context sở hữu prefix `/api`; `bootstrap/app.php` dùng `apiPrefix: ''` để Laravel không thêm lần hai. Các module API được chuẩn hóa từ `/api/api/*` sang `/api/*`; Roster client và test đã được cập nhật. Không đăng ký alias URL cũ. Client bên ngoài đang dùng URL cũ phải được cập nhật cùng lúc triển khai.

Các page quản trị: `GET /admin/users`, `GET /admin/users/create`, `GET /admin/users/{record}/edit`. Editor tự chuyển read-only theo Policy. Tạo qua `POST /admin/users/_api` (`requestId`, `values`); sửa qua `PUT /admin/users/_api/{record}` (`revision`, `values`). Các write endpoint trả JSON của shared manager, không redirect native form. Revision cũ trả `409`, create retry cùng request ID không tạo trùng, audit lưu changed keys và receipt. Không có admin show/store/destroy route cũ.

Admin cần cả `access-admin`, `users.viewAny` và Policy theo hành động/record. Form bỏ trống password khi sửa sẽ giữ hash; password/confirmation không được trả lại editor. User chưa có soft delete nên shared UI không cung cấp trash/restore/purge; xóa qua API hiện có vẫn yêu cầu `users.delete`. Không bật soft delete chỉ để tạo nút xóa.

Panel mặc định tắt qua `SAOLA_ADMIN_ENABLED`; xem [Admin](ADMIN.md) để chuẩn bị DB và host login/Gates trước khi bật. API `/api/users` và profile web giữ contract đã mô tả bên trên.

`tests/Feature/UserAccessTest.php` kiểm tra guest/forbidden, target-aware authorization, whitelist profile/resource, đổi mật khẩu, CSRF thật (tắt riêng automatic test bypass), phân trang, URL literal, route component SPA, SSR/JSON, admin registry, validation, create replay, revision conflict, audit và panel disabled. `UserModuleTest` tiếp tục kiểm contract model/repository/service; luồng API thành công dùng actor được cấp quyền rõ ràng trong test.

Lệnh kiểm chứng: `vendor/bin/pest`, `npm run build:web`, `npm run build:admin`. Database test dùng SQLite in-memory. Kiểm tra trình duyệt dùng fixture/SQLite tạm, không tạo account hoặc cấp quyền trên DB ứng dụng.

Các regression repository bổ sung kiểm beforeupdate/updated trên đúng loaded model, rollback khi hook lỗi, không gửi email khi lưu lỗi và không cập nhật nhầm DB khi model dùng connection khác. Shared ResourceStore mặc định yêu cầu model/audit cùng default connection; host nhiều connection cần store riêng theo package contract.
