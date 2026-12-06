# Kế hoạch hoàn thiện module User

- Ngày lập: 31/10/2026.
- Cập nhật 01/11/2026: bước nâng cấp tiếp theo đã thay standalone admin bằng registry menu/list/form của package. Các route/version mô tả dưới đây là kế hoạch lịch sử; dùng [UPGRADE_2026-11-01](UPGRADE_2026-11-01.md) và [USER_MODULE](USER_MODULE.md) cho contract hiện hành.
- Trạng thái: đã triển khai và kiểm chứng tại checkout local; cấu hình quyền/login và triển khai môi trường thật thuộc host. Checklist là danh sách nghiệm thu, không phải bằng chứng đã deploy.
- Phạm vi: ứng dụng starter `saola`, module User và các điểm tích hợp routing/auth/controller liên quan.
- Mục tiêu: hoàn thiện quản lý danh tính dùng chung cho web/admin/API; bảo vệ dữ liệu tài khoản và bảo đảm cả SSR lẫn phản hồi JSON hoạt động đúng.

## 1. Kết quả kiểm tra làm cơ sở

Đã đối chiếu working diff, chạy `php artisan route:list -vv --path=users`, kiểm tra class/middleware thực tế sau khi bootstrap ứng dụng và chạy `vendor/bin/phpunit tests/Feature/UserModuleTest.php` với cấu hình SQLite in-memory.

| Quan sát | Bằng chứng trong repo/runtime | Ý nghĩa |
|---|---|---|
| Thay đổi User mới chủ yếu nằm ở model, repository, service và các interface | Working diff của `app/Modules/User` | Các lỗi routes/controller bên dưới đã có từ trước; không quy toàn bộ cho thay đổi mới |
| Bộ kiểm tra User hiện đạt 7 test, 56 assertion | `tests/Feature/UserModuleTest.php` | Đã kiểm chứng một phần DI, CRUD, hashing, serialization, factory và auth provider |
| API tạo, đổi mật khẩu và xóa user chạy thành công khi test chưa đăng nhập | `test_api_creates_and_updates_users_through_the_module_service` | Test hiện đang chấp nhận hành vi thiếu bảo vệ, cần sửa kỳ vọng |
| Route API thực tế là `/api/api/users` | Route list | Prefix API bị áp dụng hai lần; named-route test đang che khuất vấn đề URL |
| API User chưa có middleware xác thực | Route list | Có thể thao tác tài khoản từ request không có danh tính |
| Web profile không có middleware `auth` | Route list | Luồng hồ sơ chưa có điều kiện xác thực ở biên HTTP |
| `permission:admin` nằm trong middleware route nhưng alias `permission` chưa được đăng ký | Router runtime | Chưa thể coi cấu hình này là một lớp phân quyền hoạt động |
| Các helper controller cũ không có trong chuỗi kế thừa đang cài | Kiểm tra `method_exists` trên User controller web/admin | `getCurrentUser`, `setPageTitle`, `setBreadcrumbs`, `renderView`, `renderAdminView`, các helper validate/redirect đang được gọi sai contract |
| `admin.users.index` tồn tại; `admin.user.index` và `admin.dashboard` không tồn tại | Router runtime | Breadcrumb và redirect hiện có tham chiếu không hợp lệ |
| Admin chưa có route đến `update` và `destroy` | Route list và User ModuleServiceProvider | Chưa có đầy đủ đường HTTP cho cập nhật/xóa |

Lưu ý: `App\Http\Middleware\ApiMiddleware` chỉ được đăng ký dưới alias `api.context`; alias này không xuất hiện trong middleware của các route User đã kiểm tra. Không dựa vào nội dung class đó để kết luận về pipeline đang chạy.

## 2. Nguyên tắc và phạm vi

### 2.1. Giữ kiến trúc dữ liệu hiện tại

- Dùng duy nhất `App\Modules\User\Models\User` cho authentication và các context.
- Chia sẻ `UserServiceInterface` và `UserRepositoryInterface`; giữ repository kế thừa contract core đang cài.
- Giữ password cast `hashed` và các trường credential bị ẩn khi serialize.
- Kiểm tra bằng package trong `vendor` và lockfile của starter. Source sibling `core`/`admin` có thể khác phiên bản đang cài.
- Không sửa vendor hoặc đổi dependency để né lỗi controller của starter.

### 2.2. Quyền truy cập phải được thực thi

- Xác thực actor và kiểm tra quyền tại biên HTTP bằng middleware/Policy/Gate.
- Metadata `Permission::ACCESS` không được coi là bằng chứng đã thực thi authorization.
- Quyền vào panel không đồng nghĩa với quyền quản lý user.
- Host cung cấp nguồn quyền; mặc định từ chối khi chưa có adapter/quy tắc cấp quyền.
- Không suy diễn quyền từ trường `is_admin`, role hoặc status khi schema chưa có các trường đó.

### 2.3. Giới hạn đợt sửa

Đợt này không tự xây hệ thống role/permission, đăng ký công khai, password reset, OAuth, phát hành token, soft delete hoặc tenant model mới. Không tự tạo admin/operator, cấp quyền, chạy migration trên DB thật hoặc thay `.env`.

Giao diện quản lý user của starter và user directory trong package `saola/admin` cần được phân biệt rõ. Không đưa source admin sibling vào starter hoặc tạo hai màn quản lý cùng chức năng trong đợt sửa này. Nếu host chọn package admin làm giao diện chính, phải chốt việc thay thế scaffold starter trước khi xây view.

## 3. Hợp đồng hành vi cần đạt

### 3.1. Xác thực

Phương án mặc định cho starter SPA cùng website là session của guard `web` và CSRF cho request thay đổi dữ liệu.

- Profile và admin HTML phải có session, xác thực và xử lý guest có chủ đích.
- API User phục vụ cùng SPA phải được gắn session/CSRF đúng phạm vi module trước khi dùng `auth:web`; chỉ thêm `auth:web` vào pipeline API hiện tại là chưa đủ.
- Không bật xác thực hoặc stateful middleware trên toàn bộ API demo chỉ để bảo vệ User.
- Nếu host cần bearer token cho client bên ngoài, thiết kế nhánh tích hợp riêng: Sanctum, model/token contract, ability, expiry và thu hồi token. Dependency Sanctum hiện có không có nghĩa luồng token đã cấu hình xong.
- JSON không có danh tính trả `401`; actor thiếu quyền trả `403`.
- HTML guest chuyển về named route đăng nhập đã tồn tại. Nếu host chưa có login flow, coi đây là điều kiện tích hợp chưa đạt và không công bố entry point phụ thuộc login.

### 3.2. Ma trận thao tác

| Thao tác | Danh tính/quyền yêu cầu | Dữ liệu đích |
|---|---|---|
| Xem hồ sơ cá nhân | Đăng nhập | Lấy từ `$request->user()` |
| Sửa hồ sơ cá nhân | Đăng nhập, chỉ sửa trường được cho phép | Không nhận ID user đích từ client |
| Đổi mật khẩu cá nhân | Đăng nhập, xác minh mật khẩu hiện tại, xác nhận mật khẩu mới | Chính actor |
| Liệt kê user | `UserPolicy::viewAny` | Danh sách trong phạm vi host cho phép |
| Xem user cụ thể | `UserPolicy::view` | Model được resolve theo route |
| Tạo user từ quản trị | `UserPolicy::create` | Payload whitelist |
| Sửa user từ quản trị | `UserPolicy::update` | Model đích và trường được phép |
| Xóa user từ quản trị | `UserPolicy::delete` | Model đích |

Self-service không được dùng quyền `update` quản trị để vượt sang sửa tài khoản khác. Các giới hạn như tenant, cấm tự xóa hoặc bảo vệ operator cuối cùng chỉ áp dụng khi host đã có mô hình/quy tắc tương ứng; không giả lập bằng trường chưa có.

### 3.3. Routes và phản hồi

- Giữ namespace tên route thống nhất: `web.users.*`, `admin.users.*`, `api.users.*`.
- Profile giữ `/users/profile`; đổi mật khẩu nên có endpoint riêng để validation và yêu cầu xác minh được rõ ràng.
- Admin giữ các URL đang có nếu không cần thay; bổ sung PUT/PATCH và DELETE cho user đích sau khi controller/policy sẵn sàng.
- API công khai đúng một prefix `/api/users`; không tự mở endpoint đăng ký.
- User không tồn tại trả `404`; dữ liệu không hợp lệ trả `422` ở JSON và trả lỗi form theo contract HTML.
- Màn hình có SSR và phản hồi JSON phải dùng cơ chế `response()`/view resolution hiện có của core.

## 4. Các giai đoạn thực hiện

### Giai đoạn 0 — Chốt baseline và điểm tích hợp

- [x] Ghi lại working diff trước khi sửa để giữ các thay đổi khác của người dùng.
- [x] Kiểm tra phiên bản core/compiler trong lockfile và class thực tế từ Composer autoload.
- [x] Xác nhận contract `response`, view aliases và khởi tạo controller/service trong package đang cài.
- [x] Kiểm kê view User web/admin thực sự có; không suy ra view tồn tại chỉ từ chuỗi truyền vào controller.
- [x] Xác nhận host dùng scaffold admin của starter hay package admin; ghi lựa chọn vào tài liệu tích hợp.
- [ ] Xác định login route, guard và nguồn quyền của host. Khi chưa có nguồn quyền, Policy phải từ chối mặc định.
- [x] Lưu danh sách route name, URI, method, middleware của User và các API module khác làm baseline.

**Đầu ra:** danh sách contract đang dùng, điều kiện tích hợp còn thiếu và route baseline; chưa mở thêm endpoint ghi dữ liệu.

### Giai đoạn 1 — Chặn truy cập User ngoài quyền

File dự kiến: User ModuleServiceProvider, Form Requests, `app/Modules/User/Policies/UserPolicy.php`, provider đăng ký policy và test tương ứng.

- [x] Bảo vệ ngay các route User quản trị/API; nếu chưa thể nối nguồn quyền thì từ chối mặc định hoặc tạm không đăng ký nhóm route đó.
- [x] Thêm xác thực cho profile; JSON và HTML có cách xử lý guest rõ ràng.
- [x] Đăng ký UserPolicy bằng cơ chế được phiên bản Laravel đang cài hỗ trợ.
- [x] Gọi authorization cho mọi hành động, bao gồm `index`, `show`, `destroy`; không chỉ kiểm tra trong hai Form Request.
- [x] Kiểm tra Policy theo model đích với thao tác xem/sửa/xóa; truy cập trực tiếp URL cũng phải bị kiểm soát.
- [x] Rà soát `permission:admin` ở cấp context. Thay bằng Gate/middleware hoạt động theo contract host hoặc đăng ký middleware thực sự nếu đó là lựa chọn của host.
- [x] Kiểm tra các module admin khác trước khi đổi middleware context vì thay đổi này ảnh hưởng ngoài User.
- [x] Không thay bằng middleware mẫu dựa trên `is_admin`; chưa có nguồn quyền thì tiếp tục từ chối.

**Tiêu chí nghiệm thu:** guest và actor thiếu quyền không đọc/ghi được tài khoản; cấu hình chưa hoàn chỉnh không vô tình cấp quyền.

### Giai đoạn 2 — Chuẩn hóa URL và route name

File dự kiến: `bootstrap/app.php`, `app/Providers/ModuleServiceProvider.php`, `routes/api.php`, User ModuleServiceProvider và controller.

- [x] Chọn một nơi sở hữu prefix API. Ưu tiên giữ `/api` trong System context để metadata của DSL nhất quán, tắt prefix bổ sung của Laravel bằng cấu hình routing phù hợp phiên bản đang cài.
- [x] Kiểm tra cả URI Laravel sinh ra và URL/metadata do System context sinh ra; không chỉ sửa chuỗi URL hiển thị.
- [x] Kiểm tra mọi module API chịu ảnh hưởng, không chỉ User.
- [x] Đổi tham chiếu `admin.user.*` sang `admin.users.*`.
- [x] Thay tham chiếu `admin.dashboard` bằng route thực sự có trong lựa chọn giao diện admin; không tạo route giả chỉ để tránh exception.
- [x] Bổ sung route cập nhật/xóa admin khi policy và handler đã hoàn chỉnh.
- [x] Dùng route model binding nếu tương thích DSL đang cài; nếu không, resolve model tường minh và trả `404` trước khi authorize/validate theo đối tượng.
- [x] Đánh giá client đang dùng `/api/api/*`. Nếu cần giai đoạn chuyển tiếp, alias cũ phải dùng cùng auth/policy và có thời hạn loại bỏ; không để đường cũ thành lối bỏ qua quyền.

**Tiêu chí nghiệm thu:** `/api/users` hoạt động theo contract, không còn prefix kép ngoài alias chuyển tiếp có chủ đích; tất cả breadcrumb/form/redirect trỏ đúng route.

### Giai đoạn 3 — Hoàn thiện controller và giao diện

File dự kiến: User controller web/admin/API, các view/source `.sao` của context đã chọn và Form Requests.

- [x] Thay các helper không tồn tại bằng API `response()`/view resolution, Laravel validation và redirect thực tế.
- [x] Rà soát constructor: bảo đảm cơ chế khởi tạo của lớp nền chạy theo contract đang cài, đồng thời giữ dependency injection của User service.
- [x] Đặt title/breadcrumb qua dữ liệu/contract layout hiện có, không thêm lại một bộ helper song song vào core.
- [x] Profile lấy actor từ request sau middleware xác thực.
- [x] Admin/API dùng cùng validation rules ở nơi phù hợp; khác nhau ở cách trình bày phản hồi HTML/JSON.
- [x] Dùng `Rule::unique(...)->ignore($resolvedUser)` hoặc cách tương đương với model đáng tin cậy; không ghép trực tiếp ID route vào rule chuỗi.
- [x] Xử lý trường password vắng mặt và password rỗng có chủ đích để form sửa hồ sơ không vô tình đổi mật khẩu.
- [x] Đổi mật khẩu cá nhân yêu cầu mật khẩu hiện tại và confirmation; cơ chế thu hồi phiên khác tuân theo auth stack host đã chọn.
- [x] Nếu host bật xác minh email, thay email phải cập nhật trạng thái xác minh và luồng xác minh tương ứng; không giữ xác minh của địa chỉ cũ.
- [x] Tạo/hoàn thiện view cần thiết tại đúng source root của context; cập nhật form action, HTTP method và CSRF.
- [x] Build view bằng đúng bộ compiler/client đã cài; không sửa riêng output generated để che lỗi source.
- [x] Kiểm tra điều hướng SSR/SPA, hiển thị lỗi validation, thành công sau lưu và trạng thái không tìm thấy.

**Tiêu chí nghiệm thu:** các trang User được chọn để phát hành render được và submit được; không còn lỗi helper, missing view hoặc missing route.

### Giai đoạn 4 — Kiểm soát dữ liệu trả về và truy vấn

File dự kiến: API response resource/transformer của User, service/repository và test.

- [x] Dùng resource/transformer whitelist cho API thay vì dựa hoàn toàn vào `$hidden` của model.
- [x] Chốt các trường trả về cho profile và quản trị; credential/token/internal metadata không xuất hiện.
- [x] Danh sách quản trị/API có phân trang, giới hạn page size và whitelist sort/filter.
- [x] Giữ `getAll()` cho các caller còn cần contract đó; bổ sung method phân trang và chuyển riêng các HTTP list handler sang method mới.
- [x] Không đưa dữ liệu request tùy ý vào mass assignment; giữ whitelist ở validation và model.
- [x] Giữ test hashing/không hash lại giá trị đã hash; không thêm hashing lần hai vào controller/service.
- [ ] Nếu có thao tác nhiều bước cần atomicity, xác định transaction boundary; không tự thêm event hay side effect mới vào CRUD đơn giản.

**Tiêu chí nghiệm thu:** danh sách có giới hạn, payload ổn định và không rò rỉ thông tin xác thực; service/repository cũ không bị phá contract ngoài dự kiến.

### Giai đoạn 5 — Kiểm chứng và cập nhật tài liệu

- [x] Giữ các test User hiện có về model/repository/auth/hash/serialization/factory.
- [x] Sửa test CRUD API hiện tại để actor có quyền thực hiện luồng thành công.
- [x] Bổ sung ma trận quyền và kiểm tra URL cố định như mục 5.
- [x] Chạy test User trước, sau đó test routing/API/admin liên quan khi thay prefix hoặc middleware context.
- [x] Kiểm tra giao diện thực tế các flow đã phát hành; theo dõi response và lỗi console khi điều hướng SPA.
- [x] Cập nhật `docs/USER_MODULE.md`: auth, policy contract, URI chuẩn, trường cho phép, pagination và điều kiện host cần cấu hình.
- [x] Cập nhật `docs/ADMIN.md` theo lựa chọn giao diện và quyền host; không mô tả tính năng source sibling như đã cài vào starter.
- [x] Ghi kết quả kiểm chứng, giới hạn còn lại và hướng dẫn chuyển URL cho client nếu có.

## 5. Ma trận kiểm tra bắt buộc

| Nhóm | Trường hợp | Kỳ vọng |
|---|---|---|
| Auth API | Guest đọc danh sách/chi tiết | `401`, không có dữ liệu User |
| Auth API | Guest ghi dữ liệu với request đáp ứng điều kiện CSRF của session stack | `401`, DB không đổi |
| CSRF | Session request ghi dữ liệu thiếu/sai CSRF | Bị từ chối theo Laravel; không ghi DB |
| Authorization | User đăng nhập nhưng không có quyền quản trị | `403` với list/create/update/delete và truy cập trực tiếp ID người khác |
| Authorization | Host chưa cấu hình quyền | Từ chối mặc định |
| CRUD | Actor được cấp đúng quyền tạo/sửa/xóa user | Thành công; dữ liệu và password hash đúng |
| Policy | Actor chỉ có quyền xem thử gọi sửa/xóa | `403`; quyền vào panel không nâng thành quyền CRUD |
| Profile | User sửa hồ sơ mình | Thành công; ID do server xác định |
| Profile | Payload có ID/quyền/trường ngoài whitelist | Không đổi user đích hoặc trường bị cấm |
| Password | Mật khẩu hiện tại sai hoặc confirmation sai | Validation thất bại; hash cũ giữ nguyên |
| Update | Không gửi password hoặc gửi rỗng theo contract form | Không vô tình thay mật khẩu |
| Validation | Email trùng user khác | `422`/lỗi form; không ghi DB |
| Validation | Giữ email hiện tại của user đang sửa | Hợp lệ |
| Not found | ID không tồn tại | `404`, không tạo user mới do update |
| Serialization | Mọi phản hồi list/detail/create/update | Không có password, remember token hoặc token nội bộ |
| Pagination | Page size quá lớn hoặc sort không hợp lệ | Bị giới hạn/từ chối theo contract, không truy vấn không giới hạn |
| Routing | Gọi literal `/api/users`, không dùng route helper | Đúng endpoint và middleware |
| Routing | Các API module khác sau sửa prefix | URI và tên route nhất quán; không còn prefix kép ngoài alias có chủ đích |
| Admin HTML | Index/create/show/edit và submit form | Render/redirect đúng, không missing helper/view/route |
| SSR/SPA | Mở URL trực tiếp và điều hướng từ SPA | Cùng quyền truy cập, cùng dữ liệu và xử lý lỗi |

CSRF thường bị tắt trong Laravel feature tests. Cần có kiểm tra riêng bật middleware thực sự hoặc kiểm tra tích hợp qua browser để chứng minh CSRF đang hoạt động. Không ép mọi request guest có lỗi CSRF phải trả `401`; pipeline có thể từ chối CSRF trước bằng `419`.

Mọi test ghi dữ liệu phải dùng SQLite in-memory hoặc DB test tách biệt đã xác nhận. Không chạy migration/seed/reset trên database ứng dụng đang dùng.

## 6. Chia thay đổi để review

1. **Bảo vệ truy cập:** Policy/Gate, auth/session/CSRF đúng phạm vi và test từ chối truy cập. Nhóm endpoint chưa có quyền phải đóng mặc định.
2. **Hoàn thiện HTTP và UI:** controller contract, view, route name, endpoint cập nhật/xóa và các flow profile/admin.
3. **Chuẩn hóa API:** prefix duy nhất, chuyển tiếp client nếu cần, resource và pagination. Nếu sửa prefix ở cấp bootstrap/context, kiểm chứng toàn bộ API liên quan trong cùng thay đổi.
4. **Tài liệu và nghiệm thu:** ghi lại cấu hình host, test/browser evidence và các chức năng chưa bật.

Mỗi phần phải giữ hệ thống ở trạng thái có kiểm soát quyền. Không phát hành giai đoạn “route đã mở, authorization sẽ bổ sung sau”.

## 7. Triển khai và khôi phục

### Trước khi triển khai

- [ ] Host có guard/login flow và nguồn quyền phù hợp cho tính năng sẽ bật.
- [ ] Không còn alias middleware hoặc named route không resolve được trong flow phát hành.
- [ ] Ghi nhận client nào cần chuyển từ URL cũ; chuẩn bị phiên bản client tương thích.
- [ ] Làm rõ `AUTH_MODEL` nếu môi trường còn trỏ về `App\Models\User` đã bị xóa; làm mới config cache theo quy trình deploy của host.
- [ ] Build asset/view và chạy các kiểm tra bắt buộc trên đúng dependency lockfile.

### Sau khi triển khai

- [ ] Kiểm tra guest, user thường và actor có quyền trên endpoint thật bằng tài khoản test phù hợp.
- [ ] Kiểm tra profile, admin form, URL API chuẩn và điều hướng SSR/SPA.
- [ ] Theo dõi `401`, `403`, `419`, `404`, lỗi route/helper và `5xx` để phân biệt lỗi quyền với lỗi tích hợp.

### Khi cần khôi phục

- Ưu tiên đóng riêng nhóm User đang lỗi hoặc khôi phục UI/client tương thích.
- Giữ các kiểm soát auth/policy; không khôi phục CRUD User công khai như biện pháp chữa lỗi giao diện.
- Nếu cần URL cũ, dùng alias có cùng pipeline quyền; không bypass middleware.
- Đợt sửa này không dự kiến migration hoặc chuyển dữ liệu nên không có thao tác rollback DB mặc định.

## 8. Điều kiện hoàn tất

- [ ] Một model User chung vẫn làm việc đúng với auth provider, service/repository và hashing.
- [ ] Tất cả thao tác HTTP User có xác thực/phân quyền phù hợp; mặc định từ chối khi thiếu cấu hình quyền.
- [ ] Profile và các màn admin được chọn phát hành hoạt động theo contract controller hiện có.
- [ ] URL, tên route, middleware và redirect đúng; API chỉ có một prefix chuẩn.
- [ ] API trả payload whitelist và danh sách có giới hạn.
- [ ] Ma trận kiểm tra đạt trên môi trường test; kết quả SSR/SPA và giới hạn triển khai được ghi lại.
- [ ] Tài liệu phản ánh đúng package đang cài và phần host phải tự cấu hình.

## 9. Tài liệu và file tham chiếu

- [User module hiện tại](USER_MODULE.md)
- [Tích hợp admin](ADMIN.md)
- [Kiến trúc](ARCHITECTURE.md)
- [Hướng dẫn test](TESTING.md)
- `app/Modules/User/ModuleServiceProvider.php`
- `app/Modules/User/Http/Controllers/{Web,Admin,Api}/UserController.php`
- `app/Modules/User/Http/Requests/{CreateUserRequest,UpdateUserRequest}.php`
- `app/Modules/User/{Models,Services,Repositories}`
- `app/Providers/ModuleServiceProvider.php`
- `bootstrap/app.php`, `routes/{web,api}.php`, `config/auth.php`
- `tests/Feature/UserModuleTest.php`


## 10. Kết quả triển khai local — 31/10/2026

- Giữ model chung và dependency/lockfile hiện có; không migration hoặc ghi dữ liệu lên DB ứng dụng.
- Dùng session guard `web` cho profile/API User, CSRF tại module User, Policy chuyển sang các Gate `users.*` do host định nghĩa; admin context dùng thêm `can:access-admin`.
- Gate chưa cấu hình thì từ chối. Starter chưa có login route nên HTML guest hiện trả `401`; khi host đăng ký named route `login`, middleware chuyển HTML guest về route đó.
- API chuẩn tại `/api/*`, không giữ alias `/api/api/*`. Đã cập nhật Roster source/client/test và nội dung trạng thái routing.
- Hoàn thiện profile, đổi mật khẩu riêng, CRUD admin, response resource/pagination và route model binding với tham số `user`.
- Đã sửa ánh xạ component DSL từ page sang module; đã kiểm tra bằng browser để tránh SSR đúng nhưng hydration trỏ sai view.
- PHP suite: 61 bài đạt, 348 assertion; frontend unit suite đạt 24 bài. Build web/admin và TypeScript đạt. CSRF được kiểm chứng với middleware thật, chỉ override test bypass.
- Browser fixture dùng SQLite/session/public root tạm; Chrome kiểm profile save, điều hướng admin SPA, lỗi confirmation, tạo/xem/sửa/xóa và redirect; form native khi tắt JavaScript vẫn giữ draft và hiển thị lỗi validation. Không dùng identity fixture làm auth production.
- Chưa deploy, tạo operator, cấu hình nguồn quyền/login của host hoặc kiểm tra trên DB thật. Không tuyên bố các mục “trước/sau triển khai” đã hoàn tất.
- Giới hạn còn lại: host quản lý nguồn quyền/tenant scope, login, email verification và chính sách thu hồi phiên khác; API token bên ngoài chưa được bật. Cảnh báo build có sẵn về kích thước web chunk và helper language-demo nằm ngoài phạm vi User.
