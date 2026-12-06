# Testing

Nguồn web của starter hiện nằm ở `resources/saola/web/themes/default/views`; output `resources/js/saola/web/views` và namespace là `web.themes.default.views`.

Browser tests dùng config riêng `vitest.e2e.config.js`. Khởi động server kiểm thử trước, rồi chạy:

```sh
E2E_BASE_URL=http://localhost:8686 E2E_REQUIRED=true npm run test:e2e
```

`E2E_REQUIRED=true` làm cổng thất bại khi server không có, thay vì skip. Nếu máy dùng Chrome cài sẵn, có thể đặt `E2E_BROWSER_EXECUTABLE` tới executable để dùng thay browser mặc định của Playwright. Bộ unit test tiếp tục loại `tests/e2e/`; browser config đưa chúng vào tường minh để tránh quy tắc exclude của Vitest loại hết test.

## Stack

- **PHP**: [Pest 4](https://pestphp.com/) (trên PHPUnit 12)
- **JavaScript**: [Vitest 4](https://vitest.dev/)

## Chạy Tests

```bash
# Tất cả PHP tests
php artisan test

# Hoặc trực tiếp Pest
./vendor/bin/pest

# Chỉ unit tests
./vendor/bin/pest --group=unit
# hoặc
./vendor/bin/pest tests/Unit

# Chỉ feature tests
./vendor/bin/pest tests/Feature

# JavaScript tests
npm test
```

## Cấu Trúc Test

```
tests/
├── Pest.php              # Pest configuration
├── TestCase.php          # Base test case
├── CreatesApplication.php
├── setup.js              # Vitest setup
├── Unit/
│   ├── Exceptions/
│   ├── Http/
│   │   └── Controllers/
│   ├── Middleware/
│   └── Services/
├── Feature/
│   └── ExampleTest.php
├── core/                 # Core framework tests
├── Helpers/              # Test helpers
└── performance/          # Performance tests
```

## Viết PHP Test

Sử dụng Pest syntax:

```php
<?php

use App\Modules\User\Models\User;

test('user can be created', function () {
    $user = User::factory()->create();

    expect($user)->toBeInstanceOf(User::class);
    expect($user->id)->toBeInt();
});

test('homepage returns 200', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
```

## Viết JavaScript Test

Sử dụng Vitest:

```js
import { describe, it, expect } from 'vitest';

describe('Component', () => {
    it('should render correctly', () => {
        expect(true).toBe(true);
    });
});
```

## Configuration

### phpunit.xml

```xml
<env name="APP_ENV" value="testing"/>
<env name="CACHE_STORE" value="array"/>
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
<env name="MAIL_MAILER" value="array"/>
<env name="PULSE_ENABLED" value="false"/>
<env name="QUEUE_CONNECTION" value="sync"/>
<env name="SESSION_DRIVER" value="array"/>
<env name="BROADCAST_CONNECTION" value="null"/>
<env name="DB_URL" value=""/>
```

### vitest.config.js

Test JavaScript files tại `tests/` với setup file `tests/setup.js`.

## Nghiệm thu nâng cấp 01/11/2026

Chạy `npm run test:unit` cho 24 test frontend; Vitest loại cả `tests/e2e` và `vendor` để không chạy test package trong môi trường jsdom của host. PHP dùng SQLite in-memory và bật `SAOLA_ADMIN_ENABLED=true` riêng trong phpunit.xml. UserAccessTest kiểm CSRF thật, quyền theo record, read-only editor, retry, revision/audit và panel disabled. UserModuleTest kiểm repository events, rollback và connection.

`npm run build:all` build hai context có source là web/admin; mobile chưa có entry. Xem [báo cáo nâng cấp](UPGRADE_2026-11-01.md) để phân biệt kết quả starter, source package và smoke browser với DB tạm.
