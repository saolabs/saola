// @vitest-environment node
/**
 * E2E cho `/ping` của THEME AURORA — theme build rời, view dạng MÔ TẢ (không import runtime, không
 * extends; runtime dựng View và truyền App). Đây là lưới tự động cho đường đi mà trước đây chỉ kiểm tay:
 *
 *   server phát `APP_CONFIGS.bundles` → client nạp `themes/aurora/main.js` TRƯỚC `App.start()` →
 *   registry nhận view mô tả → SSR (HTML theme) hydrate bằng view đó → state phản ứng.
 *
 * Bắt được các lỗi câm của hướng này: theme không vào registry (trang vẫn vẽ bằng view gốc, hydrate lệch),
 * hydrate nhân đôi DOM (marker id Blade/JS lệch), main.js kéo theo runtime thứ hai (hai Application).
 *
 * Cần: aurora đã cài VÀ kích hoạt cho context web (`php artisan saola:theme:install aurora --activate=web`),
 * client có `ViewDescriptor`. Thiếu một trong hai thì suite bị SKIP thấy rõ, không pass im lặng.
 */
import { afterAll, beforeAll, describe, expect, it } from 'vitest';
import type { Browser } from 'playwright';
import { BASE, appPath, launchBrowser, norm, openHydrated, probeServer, waitDomSettled, waitHydrated } from './support';

const PAGE = '/ping';
const VIEW_KEY = 'web.themes.aurora.modules.ping.index';
const HEADING = 'Ping — theme Aurora';

const serverUp = await probeServer(PAGE);
const ssrHtml = serverUp ? await fetch(`${BASE}${PAGE}`).then((r) => r.text()).catch(() => '') : '';
// Theme có đang bật không: SSR của theme chứa tiêu đề riêng của nó.
const auroraActive = ssrHtml.includes(HEADING);
let browser: Browser;

beforeAll(async () => {
    if (serverUp && auroraActive) browser = await launchBrowser();
}, 30_000);   // lần mở Chrome đầu có thể quá hookTimeout mặc định 10s
afterAll(async () => {
    await browser?.close();
}, 30_000);   // đóng Chrome thật có thể quá hookTimeout mặc định 10s khi nhiều trang vừa chạy song song

const countText = (page: import('playwright').Page) => page.locator('section.ping span').innerText().then(norm);

describe.skipIf(!serverUp || !auroraActive).concurrent(`theme aurora @ ${BASE}${PAGE}`, { timeout: 60_000 }, () => {
    it('server phát bundle của theme và HTML SSR là của theme', () => {
        // APP_CONFIGS là JSON trong <script>: dấu `/` có thể bị escape thành `\/`.
        expect(ssrHtml).toMatch(/"bundles":\s*\[[^\]]*themes\\?\/aurora\\?\/main\.js\?v=[0-9a-f]+/);
        expect(ssrHtml).toContain(HEADING);
    });

    it('theme vào registry dưới dạng factory dựng từ view mô tả; helper/service của theme cũng nạp', async () => {
        const { page, errors } = await openHydrated(browser, PAGE);

        const info = await page.evaluate((key) => {
            const App = (window as any).App;
            const entry = App.View.viewRegistry[key];
            return {
                inRegistry: typeof entry === 'function',
                auroraTag: typeof App.Helper?.auroraTag,
                service: Boolean(App.get?.('AuroraInfo')),
            };
        }, VIEW_KEY);

        expect(info).toEqual({ inRegistry: true, auroraTag: 'function', service: true });
        expect(errors).toEqual([]);
        await page.close();
    });

    it('hydrate KHÔNG nhân đôi DOM và giữ nguyên chữ SSR', async () => {
        const page = await browser.newPage();
        // Chụp text SSR TRƯỚC khi client chạy: chặn JS, lấy innerText, rồi mới mở lại có JS.
        const nojs = await browser.newContext({ javaScriptEnabled: false });
        const ssrPage = await nojs.newPage();
        await ssrPage.goto(`${BASE}${PAGE}`);
        const ssrText = norm(await ssrPage.locator('section.ping').innerText());
        await nojs.close();

        const errors: string[] = [];
        page.on('pageerror', (e) => errors.push(e.message));
        page.on('console', (m) => m.type() === 'error' && !/favicon/i.test(m.text()) && errors.push(m.text()));
        await page.goto(`${BASE}${PAGE}`);
        await waitHydrated(page);
        await waitDomSettled(page);

        expect(await page.locator('section.ping').count()).toBe(1);
        expect(await page.locator('main h1').count()).toBe(1);
        expect(norm(await page.locator('section.ping').innerText())).toBe(ssrText);
        expect(errors).toEqual([]);
        await page.close();
    });

    it('nút +1 chạy sau hydrate: mỗi lần bấm tăng đúng một, chỉ có một section', async () => {
        const { page, errors } = await openHydrated(browser, PAGE);
        const button = page.getByRole('button', { name: 'Ping (+1)' });

        expect(await countText(page)).toBe('Count: 0');
        for (let i = 1; i <= 3; i++) {
            await button.click();
            await page.waitForFunction(
                (n) => document.querySelector('section.ping span')?.textContent?.trim() === `Count: ${n}`,
                i,
            );
        }

        expect(await countText(page)).toBe('Count: 3');
        expect(await page.locator('section.ping').count()).toBe(1);
        expect(errors).toEqual([]);
        await page.close();
    });

    it('mỗi lần mở trang là một instance mới: state không rò từ lần trước', async () => {
        const first = await openHydrated(browser, PAGE);
        await first.page.getByRole('button', { name: 'Ping (+1)' }).click();
        await first.page.waitForFunction(() => document.querySelector('section.ping span')?.textContent?.includes('1'));
        await first.page.close();

        const second = await openHydrated(browser, PAGE);
        expect(await countText(second.page)).toBe('Count: 0');
        expect(second.errors).toEqual([]);
        await second.page.close();
    });

    it('điều hướng SPA từ trang khác sang /ping dùng view của theme (không reload)', async () => {
        const { page, errors } = await openHydrated(browser, '/');
        await page.evaluate(() => ((window as any).__spaMarker = 'giữ-nguyên'));

        await page.evaluate((p) => (window as any).App.Router.push(p), appPath(PAGE));
        await page.waitForSelector('section.ping', { timeout: 15000 });

        expect(await page.evaluate(() => (window as any).__spaMarker)).toBe('giữ-nguyên');   // không nạp lại tài liệu
        expect(await page.locator('main h1').innerText().then(norm)).toBe(HEADING);
        expect(await countText(page)).toBe('Count: 0');

        await page.getByRole('button', { name: 'Ping (+1)' }).click();
        await page.waitForFunction(() => document.querySelector('section.ping span')?.textContent?.trim() === 'Count: 1');
        expect(errors).toEqual([]);
        await page.close();
    });
});
