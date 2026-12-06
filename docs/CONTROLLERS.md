# Controllers và response

Cập nhật theo bộ package khóa ngày 01/11/2026; xem [kiến trúc](ARCHITECTURE.md).

## Các lớp cơ sở

| Lớp ứng dụng | Kế thừa | Vai trò |
|---|---|---|
| `WebController` | `Saola\Core\Http\Controllers\BaseWebController` | SSR/JSON view của context web |
| `AdminController` | `Saola\Admin\Http\AdminController` | Panel data, registry và shared list/form |
| `ApiController` | `Saola\Core\Http\Controllers\BaseApiController` | JSON API |

Web controller khai báo view rõ ràng hoặc dùng convention của route/module. Ví dụ trong controller User:

```php
return $this->response(['user' => $publicUser], '@module:profile');
```

`response()` chọn HTML/JSON theo request và giữ view identifier cho SPA. View route phải khớp namespace compiler; không suy đường Blade bằng cách nối chuỗi route name tùy ý. Không trả nguyên model credential vào payload.

## User admin

```php
class UserController extends \App\Http\Controllers\AdminController
{
    protected $module = 'users';
}
```

Module provider đăng ký `menu/list/form`, service/query/save callable và gọi `UserController::routes($module)`. Các action kế thừa gồm `listPage`, `createPage`, `editPage`, `apiRecords`, `apiRecord`, `apiTransition`, `apiBulk`. Module có thể thêm action nghiệp vụ riêng. Registry này không yêu cầu một Resource subclass ở app.

GET page trả `view: admin.themes.classic.pages.resource` (hoặc theme được chọn) và `data.management`; HTML dùng cùng renderer. Editor có thể read-only. Mutation `_api` dùng JSON chuyên biệt của package, không bọc envelope API của core:

```json
{"requestId":"UUID","values":{"name":"Example","email":"example@example.com","password":"example-password","password_confirmation":"example-password"}}
```

Tạo thành công trả `201` với `schema/id/redirect/replayed`. PUT gửi `revision` và `values`; revision lấy từ editor, cũ trả `409`. Không thêm `schema` vào request body. Request ID hỗ trợ retry tạo mới. Chi tiết URL và quyền trong [User](USER_MODULE.md).

## User API

User API gọi service sau authorization và FormRequest, rồi dùng `jsonSuccess($data, $message, $status)` hoặc `jsonError(...)` của core; không dùng helper `success()`/`error()` cũ. Response thành công có dạng:

```json
{"success":true,"statusCode":200,"statusText":"ok","message":"Success","errors":[],"data":{}}
```

`GET /api/users` whitelist `id/name/email` và trả thêm pagination. Các request lỗi validation/authorization dùng HTTP status thực tế. Session auth/CSRF chỉ gắn vào module User; không suy rằng mọi API demo đều dùng session. Xem `bootstrap/app.php`, provider context và provider module để xác định middleware thực tế.
