// @vitest-environment node
/**
 * E2E cho THEME DEMO — build rời, view dạng MÔ TẢ, có `@extends`/`@block` và module lồng (`abc/sub`).
 * Bổ sung cho `aurora-ping`: aurora chứng minh đường bundle → registry → hydrate, demo chứng minh thêm
 *   - hai view của cùng một theme (index + module lồng) và điều hướng SPA giữa chúng,
 *   - view của theme `@extends(__layout__ + "public")` mà theme KHÔNG mang layout → rơi về layout gốc
 *     (header/footer của app vẫn có, chỉ vùng `content` là của theme).
 *
 * Mỗi context chỉ có MỘT theme đang bật, nên suite này và `aurora-ping` KHÔNG thể cùng chạy trên một
 * server: suite nào không thấy dấu hiệu theme của mình thì SKIP (thấy rõ, không xanh im lặng).
 * Chạy: `php artisan saola:theme:install demo --activate=web`, chạy file này, rồi kích hoạt lại aurora.
 */
import { afterAll, beforeAll, describe, expect, it } from 'vitest';
import type { Browser, Page } from 'playwright';
import { BASE, appPath, launchBrowser, norm, openHydrated, probeServer, waitDomSettled, waitHydrated } from './support';

const INDEX = '/abc';
const SUB = '/abc/sub';
const KEYS = ['web.themes.demo.modules.abc.index', 'web.themes.demo.modules.abc.sub.index'];
const INDEX_HEADING = 'abc/index — theme demo';
const SUB_HEADING = 'abc/sub/index — module lồng';

const serverUp = await probeServer(INDEX);
const ssrHtml = serverUp ? await fetch(`${BASE}${INDEX}`).then((r) => r.text()).catch(() => '') : '';
// Dấu hiệu theme đang bật: chuỗi CHỈ có trong view của theme (không dựa vào bundle — bundle hỏng/thiếu phải
// làm test ĐỎ, không phải làm suite bị bỏ qua).
const demoActive = ssrHtml.includes('web.demo.modules.abc.index');
let browser: Browser;

beforeAll(async () => {
    if (serverUp && demoActive) browser = await launchBrowser();
}, 30_000);   // lần mở Chrome đầu có thể quá hookTimeout mặc định 10s
afterAll(async () => {
    await browser?.close();
}, 30_000);

const button = (page: Page) => page.locator('main section.ping button');
const waitN = (page: Page, n: number) =>
    page.waitForFunction((v) => document.querySelector('main section.ping button')?.textContent?.trim() === `n = ${v}`, n);

describe.skipIf(!serverUp || !demoActive).concurrent(`theme demo @ ${BASE}${INDEX}`, { timeout: 60_000 }, () => {
    it('server phát bundle của theme; cả hai trang SSR là của theme', async () => {
        expect(ssrHtml).toMatch(/"bundles":\s*\[[^\]]*themes\\?\/demo\\?\/main\.js\?v=[0-9a-f]+/);
        const sub = await fetch(`${BASE}${SUB}`).then((r) => r.text());
        expect(sub).toContain(SUB_HEADING);
    });

    it('cả hai view của theme vào registry dưới dạng factory dựng từ view mô tả', async () => {
        const { page, errors } = await openHydrated(browser, INDEX);

        const types = await page.evaluate(
            (keys) => keys.map((k) => typeof (window as any).App.View.viewRegistry[k]),
            KEYS,
        );

        expect(types).toEqual(['function', 'function']);
        expect(errors).toEqual([]);
        await page.close();
    });

    it('view của theme chạy trong layout GỐC: header/footer của app còn, content là của theme', async () => {
        const { page, errors } = await openHydrated(browser, INDEX);

        expect(await page.locator('banner, header').count()).toBeGreaterThan(0);
        expect(await page.locator('footer').count()).toBeGreaterThan(0);
        expect(norm(await page.locator('main h1').innerText())).toBe(INDEX_HEADING);
        expect(errors).toEqual([]);
        await page.close();
    });

    it('hydrate KHÔNG nhân đôi DOM và giữ nguyên chữ SSR', async () => {
        const nojs = await browser.newContext({ javaScriptEnabled: false });
        const ssrPage = await nojs.newPage();
        await ssrPage.goto(`${BASE}${INDEX}`);
        const ssrText = norm(await ssrPage.locator('main section.ping').innerText());
        await nojs.close();

        const { page, errors } = await openHydrated(browser, INDEX);
        await waitDomSettled(page);

        expect(await page.locator('main section.ping').count()).toBe(1);
        expect(await page.locator('main h1').count()).toBe(1);
        expect(norm(await page.locator('main section.ping').innerText())).toBe(ssrText);
        expect(errors).toEqual([]);
        await page.close();
    });

    it('nút chạy sau hydrate: mỗi lần bấm tăng đúng một', async () => {
        const { page, errors } = await openHydrated(browser, INDEX);

        expect(norm(await button(page).innerText())).toBe('n = 0');
        for (let i = 1; i <= 3; i++) {
            await button(page).click();
            await waitN(page, i);
        }

        expect(await page.locator('main section.ping').count()).toBe(1);
        expect(errors).toEqual([]);
        await page.close();
    });

    it('điều hướng SPA index → module lồng → index: view theme, không reload, state dựng lại đúng', async () => {
        const { page, errors } = await openHydrated(browser, INDEX);
        await page.evaluate(() => ((window as any).__spaMarker = 'giữ-nguyên'));
        await button(page).click();
        await waitN(page, 1);

        await page.evaluate((p) => (window as any).App.Router.push(p), appPath(SUB));
        await page.waitForFunction((t) => document.querySelector('main h1')?.textContent?.trim() === t, SUB_HEADING, { timeout: 15000 });
        expect(await page.locator('main section.ping').count()).toBe(1);
        expect(await button(page).count()).toBe(0);                         // view lồng không có nút của index

        await page.evaluate((p) => (window as any).App.Router.push(p), appPath(INDEX));
        await page.waitForFunction((t) => document.querySelector('main h1')?.textContent?.trim() === t, INDEX_HEADING, { timeout: 15000 });
        expect(await page.locator('main section.ping').count()).toBe(1);
        await button(page).click();                                         // nút còn phản ứng sau khi quay lại
        await page.waitForFunction(() => /^n = [1-9]/.test(document.querySelector('main section.ping button')?.textContent?.trim() ?? ''));

        expect(await page.evaluate(() => (window as any).__spaMarker)).toBe('giữ-nguyên');
        expect(errors).toEqual([]);
        await page.close();
    });

    it('mở thẳng module lồng: hydrate đúng, không lỗi', async () => {
        const { page, errors } = await openHydrated(browser, SUB);
        await waitDomSettled(page);

        expect(norm(await page.locator('main h1').innerText())).toBe(SUB_HEADING);
        expect(await page.locator('main section.ping').count()).toBe(1);
        expect(errors).toEqual([]);
        await page.close();
    });
});
