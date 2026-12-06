# Dependencies từ registry

Ứng dụng dùng registry và lockfile: `saola/core` **2.7.1**, `saola/compiler` **3.1.0**, `saola/admin` **0.1.0-alpha.11**, `@saolabs/client` **1.5.2**, `@saolabs/builder` **1.3.3**. Không cần các repo sibling để cài/build starter. Bản admin alpha được pin chính xác; mọi môi trường dùng cùng lockfile. Xem [nâng cấp 01/11/2026](UPGRADE_2026-11-01.md) về migrations, namespace theme và các bản sửa source chưa phát hành.

Context admin dùng `Permission::ACCESS` và Gate `access-admin`; capability metadata không tự cấp quyền. Admin frontend được publish bằng package, kiểm hash trong `.publish-state.json`, rồi build riêng context admin. Panel mặc định tắt.

## Cài cho development

```bash
composer install --prefer-dist --no-interaction
npm ci --include=dev
npm run dev
```

## Cài dependencies và build cho production

Chạy trong thư mục repo đã cấu hình môi trường Laravel:

```bash
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
npm ci --include=dev
npm run build:all
```

Builder, Vite, TypeScript và Tailwind là devDependencies cần ở bước build. Vì vậy bước build dùng `--include=dev` kể cả khi `NODE_ENV=production`. Runtime PHP dùng dependencies đã cài trong `vendor`; frontend dùng bundle đã build trong `public/static/saola`.

Commit `composer.json`, `composer.lock`, `package.json`, `package-lock.json` và `vite.config.js`. Máy triển khai chạy `composer install` và `npm ci` từ lockfile đã commit; không chạy `update` để tự chọn phiên bản mới khi deploy. Việc cấu hình web server, database và workers thực hiện theo hướng dẫn triển khai của ứng dụng.
