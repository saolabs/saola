# Rà soát compiler và kiến trúc project — 31/10/2026

## Kết luận

Pipeline hiện tại của starter hoạt động với bộ dependency đang khóa: `.sao` là nguồn authored, builder gọi compiler PHP để sinh Blade/JS, Vite đóng bundle riêng theo context, core phân giải view theo request. Không thấy namespace web lọt vào registry admin hoặc ngược lại.

Chưa đủ cơ sở xác nhận toàn bộ source ecosystem và starter đã đồng bộ với thiết kế mới nhất. Còn một lỗi compiler có thể tái hiện, một chỗ lệch tầng persistence trong User service, 11 test tích hợp client/admin thất bại và tài liệu còn ví dụ cũ. Phần User admin vừa triển khai là scaffold standalone, chưa phải tích hợp Resource/renderer của package admin.

Đợt này kiểm tra source, package cài thực tế, compile corpus, build và test. Không nâng dependency, sửa vendor, migrate DB thật, tạo operator hoặc triển khai production. Thay đổi authored trong đợt rà soát này chỉ là báo cáo và đính chính giới hạn directive trong `USER_MODULE.md`.

## 1. Phân biệt hai bộ đang được kiểm tra

| Thành phần | Starter thực sự sử dụng | Source sibling được rà soát |
|---|---|---|
| Core | Composer `v2.1.0`, ref `bf153dfb81beb0f63f5d6d207c77e739552588e3` | HEAD `2537035` |
| Compiler | Composer `v1.0.2`, ref `6f240453db5f329af8a3a05164c9e44f56011c77` | HEAD `1bee1e3` |
| Builder | npm `1.0.2` | `1.3.3`, HEAD `a870640` |
| Client | npm `1.0.2` | `1.5.2`, HEAD `407665e` |
| Admin package | Chưa được khai báo trong Composer của starter | Có source Resource/renderer/themes mới |

`vendor/saola/{core,compiler}` và `node_modules/@saolabs/{builder,client}` đều là directory thực, không phải symlink sang sibling. Gọi `resolvePhpCompilerPath()` trên builder đang cài trả đúng `saola/vendor/bin/saoc`.

Do đó:

- Sửa source sibling không tự sửa runtime/build của starter.
- Test source xanh không thay thế kiểm tra package đang cài.
- Không thể đưa frontend admin source mới vào bộ starter cũ rồi mặc định coi là tương thích. `admin/composer.json` hiện yêu cầu core `^2.5`, compiler build/test `^3.0`; tài liệu alpha có matrix riêng.
- Các context mode/theme/package mới của builder chưa tự có trong builder `1.0.2`. Starter đang dùng mapping view/Blade tường minh; web giữ namespace `web.themes.default.views`.

## 2. Kết quả kiểm chứng

| Kiểm tra | Kết quả | Phạm vi chứng minh |
|---|---|---|
| Compiler source PHPUnit | 299 test, 660 assertion đạt | Suite compiler hiện tại |
| Core source: `vendor/bin/phpunit tests` | 194 test, 619 assertion đạt | Suite core hiện tại |
| Builder source | 49 test Node đạt trong lượt chính; 3 watcher ban đầu lỗi EMFILE trong sandbox, chạy lại ngoài sandbox đạt 3/3; các bước test sơ bộ của npm script cũng đạt | Các phần của suite đã chạy; không gọi lượt npm đầu tiên là thành công |
| Client source Vitest | 612 đạt, 11 thất bại; tổng 623 test / 90 file | Chưa đạt gate tích hợp client/admin |
| Starter PHP | 61 test, 348 assertion đạt | Bao gồm User auth/Policy/CSRF/SSR/JSON/CRUD |
| Starter frontend unit | 24 test / 6 file đạt | Suite frontend starter |
| Starter build web/admin | Đạt, gồm TypeScript | Bộ package đang cài và các source app hiện tại |
| Registry web | 83 view, không có namespace ngoài web | Tách registry theo context |
| Registry admin | 5 view, không có namespace ngoài admin | Tách registry theo context |
| Compile corpus với compiler đang cài | 88/88 view compile được, không lệch marker tĩnh; 1 view có warning | Corpus hiện tại, không đại diện mọi cú pháp |
| Compile cùng corpus với compiler source | 88/88 view compile được, không lệch marker tĩnh, không warning | Corpus hiện tại với compiler mới |

Warning của compiler đang cài nằm ở `modules/home/language-demo.sao`: helper `text(...)` không được nhận diện. Compiler source nhận diện được. Demo này có điều kiện bật riêng; warning chưa chứng minh User bị lỗi, nhưng là dấu hiệu phiên bản ngôn ngữ chưa đồng bộ.

Checker marker dùng cùng implementation `MarkerParity` từ compiler source cho cả hai lượt. Compiler `1.0.2` chưa có class checker đó; đây là công cụ audit bên ngoài package cũ, không phải sửa vendor. Checker chỉ so ID tĩnh element/output/reactive; bỏ ID động trong loop và không kiểm block outlet. Vì vậy “không lệch marker” không thay thế kiểm tra DOM/lifecycle trong browser.

Lượt triển khai trước đã kiểm Chrome với SQLite/session/public root tạm: profile save, admin SPA create/show/edit/delete, validation, redirect, số panel sau DOM ổn định và form khi tắt JavaScript. Lượt audit này chạy lại compile/build/test; không gọi các kiểm tra browser trước đó là một lượt E2E mới đầy đủ.

## 3. Các điểm cần xử lý

### A. P2 — Compiler phát nguyên văn `@useBlock` inline sang JS

**Vị trí:** `compiler/src/Support/Html.php:237` và bản compiler đang cài tương ứng; parser dùng `splitInlineDirectives()` trước khi xử lý từng dòng.

Reproducer tối thiểu:

```sao
<template><main>@useBlock('content')</main></template>
```

Cả compiler `1.0.2` và source HEAD hiện tạo JS có `this.text('@useBlock(...)')`, không tạo `this.blockOutlet(...)`. Dạng nhiều dòng tạo block outlet đúng:

```sao
<template>
    <main>
        @useBlock('content')
    </main>
</template>
```

Trường hợp đối chứng `@if(ok)<b>YES</b>@endif` inline đã sinh `this.reactive(...)` đúng ở cả hai bản. Nhận định trước rằng mọi `@if` inline đều không được compiler xử lý là quá rộng; đã đính chính tài liệu User.

**Tác động:** SSR có thể render block bằng Blade nhưng CSR/hydration nhận cây khác. Marker checker tĩnh không bắt được lỗi outlet này.

**Khắc phục đề xuất:** bổ sung chuẩn hóa inline outlet ở helper chung của hai emitter hoặc chẩn đoán lỗi compile rõ ràng nếu cú pháp đó không được hỗ trợ; thêm regression test so cả Blade và JS, rồi kiểm layout reuse/đổi page trong runtime. Không vá riêng generated output hoặc vendor. Starter hiện đã dùng dạng nhiều dòng nên không còn kích hoạt reproducer này.

### B. P2 — Self-service profile đi vòng qua repository

**Vị trí:** `app/Modules/User/Services/UserService.php:49`, cụ thể `$user->fill()` và `$user->save()`.

Luồng đã công bố trong `USER_MODULE.md` là controller → service → repository → model. Các thao tác CRUD dùng repository, nhưng `updateProfile()` hiện lưu trực tiếp model. Eloquent hooks vẫn chạy; các hook, cache và transaction ở tầng repository không tự chạy trên nhánh này. Test dữ liệu đúng hiện tại chưa chứng minh contract extension của repository được giữ.

**Khắc phục đề xuất:** thêm operation persistence cụ thể cho profile vào repository hoặc một persistence adapter được khai báo rõ. Service giữ việc whitelist, quyết định reset email verification và gửi notification sau lưu thành công. Dữ liệu profile và trạng thái xác minh phải được ghi cùng một lần/transaction, không mở mass assignment cho `email_verified_at` từ client. Kiểm tra operation đó dùng model/connection của host, không hardcode model mặc định khi host đã cung cấp subtype.

Đây là phần cần chỉnh tiếp trong implementation vừa làm; báo cáo không coi chức năng hiện tại đã đáp ứng hoàn toàn ranh giới repository.

### C. P1 đối với phát hành source mới — 11 test tích hợp client/admin chưa đạt

Các test thất bại thuộc:

- `tests/compiled/admin-manager.test.ts`: 2 ca, không tìm được `#resource-notice`.
- `tests/compiled/admin-settings.test.ts`: 4 ca, khác số tab và không tìm được `#settings-notice`.
- `tests/compiled/admin-shell.test.ts`: 2 ca, thiếu alert mà test kỳ vọng.
- `tests/compiled/admin-languages.test.ts`: 1 ca, thiếu language notice.
- `tests/compiled/admin-media.test.ts`: 1 ca, thiếu settings notice.
- `tests/compiled/admin-ui.test.ts`: 1 ca, status vẫn `Loading`, kỳ vọng `submit`.

Source template admin hiện không còn các ID notice cũ ở một số điểm test đang truy vấn. Điều này xác nhận có khác biệt contract source/test, nhưng chưa đủ để kết luận mọi lỗi là test cũ: ca `Loading → submit` cần truy vết event/state và vòng đời thực tế.

Fixture setup compile lại trước suite; đây không phải chỉ là output generated cũ chưa dọn. Nó cũng dùng hai đường: fixture phổ thông đi qua builder với compiler resolve từ starter; nhóm admin mới gọi trực tiếp compiler sibling. Cần phân biệt rõ test source integration với test artifact/registry; không lấy kết quả một đường để chứng minh đường kia.

**Khắc phục đề xuất:** xác định UX hiện hành cho notice/tab/status, sửa test theo hành vi đó và bổ sung selector ổn định; nếu UI không thể hiện hành vi yêu cầu thì sửa implementation. Kiểm lại cả Classic và Material. Không xóa test thất bại để làm gate xanh.

Lỗi watcher EMFILE được phân loại riêng là giới hạn sandbox vì cùng 3 test đạt khi chạy ngoài sandbox; không gộp nó với 11 lỗi DOM/assertion này.

### D. Khoảng cách tới kiến trúc admin dùng chung

Theo `docs/ADMIN_PROJECT_BOUNDARY.md`, giao diện quản trị chung thuộc package admin; project khai Resource/fields/rules/query/Policy và giữ nghiệp vụ Identity. Starter hiện vẫn có `resources/saola/admin/views/modules/users/{index,form,show}.sao`, layout riêng và controller CRUD riêng.

Điều này **chưa phải tích hợp Resource/renderer theo target mới**. Tuy nhiên `builder/docs/CONTEXT_PACKAGES.md` cho phép context standalone không phụ thuộc package admin, và starter chưa cài package đó. Vì vậy đây là scaffold standalone có chủ đích, không nên gọi là vi phạm mọi chế độ được framework hỗ trợ.

Nếu đích của project là admin package dùng chung, bước tiếp theo phải chọn bộ package tương thích, khai Resource/List/Form của host theo contract admin hiện hành và chuyển entry point. Giữ model, session, Policy và UserService ở project; thay phần shell/CRUD renderer lặp lại. Không nhập source sibling vào package cũ hoặc tự chạy migration/seed thật trong lúc chuyển.

### E. P2 — Tài liệu kiến trúc chưa phản ánh contract hiện tại

- `docs/ARCHITECTURE.md:124` vẫn minh họa `permission:admin` và permission dạng array string; app hiện dùng `session.auth`, `can:access-admin`, enum metadata.
- Các phần entry/build/runtime trong cùng tài liệu vẫn dùng `app.js`, `App.init()` và mô tả cũ; pipeline app hiện dùng generated `app.{context}.js`, registry theo context và bootstrap bundle.
- `docs/CONTROLLERS.md:68` dùng `success()`/`error()` trong ví dụ API, trong khi contract hiện dùng `jsonSuccess()`/`jsonError()`.
- Một số phần lịch sử của tài liệu ecosystem mô tả symlink source; starter hiện cài directory từ registry.

**Khắc phục đề xuất:** giữ hướng dẫn starter bám đúng package lock; tài liệu thiết kế source mới cần ghi phiên bản/điều kiện migration. Đánh dấu rõ tài liệu lịch sử để tránh tạo lại helper hoặc dependency đường dẫn sai trong chức năng sau.

## 4. Những ranh giới đã giữ đúng

- Một model User cho authentication, web/admin/API; không thêm model auth thứ hai.
- Quyền host nằm trong project; package không được sửa để import `App` hoặc đoán cột role.
- Policy theo model đích; quyền vào admin không tự cấp mọi CRUD.
- API User có session/CSRF theo module; không bật session/auth cho tất cả API demo.
- Source `.sao` và helper authored nằm trong `resources/saola`; generated Blade/JS do builder sinh.
- App không sửa compiler/vendor/runtime để né lỗi view.
- Base view web từ `configureViews()` khớp namespace compiler; admin dùng base `admin` riêng.
- Registry và bundle tách context; helper dùng chung nằm ở `_common` thay vì chép logic giữa theme/context.
- Source compiler đi qua parser/emitter chung; builder không dùng các converter Blade legacy trong core làm đường compile chính của starter.

## 5. Thứ tự xử lý đề nghị

1. Sửa nhánh persistence profile để giữ contract repository đã công bố, kèm kiểm tra hook/transaction và email verification.
2. Bổ sung regression và xử lý compiler inline outlet tại source; package/release/compiler install là bước riêng, không sửa vendor starter.
3. Đồng bộ các contract notice/tab/status và đưa suite client/admin về xanh; kiểm browser với cả theme được hỗ trợ.
4. Cập nhật tài liệu kiến trúc/controller đang có ví dụ lỗi thời.
5. Nếu project chọn admin package: nâng bộ phiên bản đã kiểm cùng nhau và chuyển User sang Resource/renderer của package, rồi chạy lại nghiệm thu host. Nếu giữ standalone, ghi rõ đó là kiến trúc đang chọn.
6. Chạy gate artifact/registry và E2E bắt buộc trước khi kết luận source mới đủ điều kiện phát hành.

## 6. Giới hạn của đợt kiểm tra

Không chạy security audit trực tuyến hoặc gate clean-install từ registry trong đợt này; không tuyên bố release gate đầy đủ đã đạt. Không kiểm hết mọi project trong workspace `saolabs`: project ứng dụng được nghiệm thu ở đây là `saola`, cộng các suite source core/compiler/builder/client và hợp đồng admin liên quan. Các giá trị phiên bản, commit và kết quả ở trên là snapshot local tại thời điểm kiểm tra.

## Cập nhật 01/11/2026

Snapshot bên trên giữ nguyên để truy vết. Các mục khắc phục đã được triển khai tại checkout; trạng thái hiện hành và giới hạn phát hành xem [UPGRADE_2026-11-01](UPGRADE_2026-11-01.md). User đã chuyển sang registry menu/list/form của admin alpha.11; registry này không yêu cầu Resource subclass của host. Dependencies starter hiện từ registry mới, độc lập source sibling.
