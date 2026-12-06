// @vitest-environment node
/**
 * `<style>` của view `.sao` qua đủ ba đường: SSR → hydrate → điều hướng SPA.
 *
 * Trước đây CSS này chỉ tới tay client (AssetManager chèn lúc mount, sau khi JS
 * boot) nên phần tử SSR vẽ trần một nhịp rồi mới nhảy vào chỗ. Nay server in nó
 * trong <head> (`<style data-sao-style>`), client ADOPT node đó theo nội dung.
 * Ba bất biến được gác:
 *
 *   1. SSR ĐỦ     — tắt JS vẫn thấy mọi `<style>` của trang, và chỉ trong <head>.
 *   2. HYDRATE    — client nhận đúng các node SSR (`data-sao-asset`), KHÔNG tự tạo
 *                   thẻ nào. Tạo thêm = server thiếu (FOUC) hoặc hai bên lệch nội
 *                   dung (thẻ đôi).
 *   3. CSR        — điều hướng SPA ra ĐÚNG tập CSS của SSR, mỗi nội dung một thẻ;
 *                   rời trang thì gỡ hết, quay lại (PageCache) thì có lại đúng một.
 *
 * Chạy:  npm run test:e2e   (cần server đang chạy — không có thì SKIP cả suite)
 */
import { afterAll, beforeAll, describe, expect, it } from 'vitest';
import type { Browser, Page } from 'playwright';
import { BASE, appPath, collectErrors, launchBrowser, probeServer, waitDomSettled, waitHydrated, waitViewSettled } from './support';

/** Trang có `<style>`: global và scoped, view `.js` và `.ts` (setup, item-editor). */
const ROUTES = ['/examples', '/examples/setup', '/examples/item-editor', '/todo-list', '/contact.html'];
/** Trang không view nào có `<style>` — điểm vào/ra của đường CSR. */
const PLAIN = '/about.html';

type Style = { css: string; ssr: boolean; owned: boolean; inHead: boolean };

/** Mọi `<style>` do Saola quản: server in (`data-sao-style`) hoặc client giữ (`data-sao-asset`). */
const readStyles = (page: Page): Promise<Style[]> =>
    page.evaluate(() =>
        [...document.querySelectorAll('style')]
            .filter((s) => s.hasAttribute('data-sao-style') || s.hasAttribute('data-sao-asset'))
            .map((s) => ({
                css: s.textContent ?? '',
                ssr: s.hasAttribute('data-sao-style'),
                owned: s.hasAttribute('data-sao-asset'),
                inHead: document.head.contains(s),
            })),
    );

/** Tập nội dung, đã sắp — so tập chứ không so thứ tự chèn. */
const cssSet = (styles: Style[]) => styles.map((s) => s.css).sort();

async function settle(page: Page): Promise<void> {
    await waitViewSettled(page);
    await waitDomSettled(page);
}

async function spaTo(page: Page, path: string): Promise<void> {
    await page.evaluate((p) => (window as any).App.Router.push(p), appPath(path));
    await page.waitForURL(`**${path}`, { timeout: 15000 });
    await settle(page);
}

async function historyBack(page: Page, path: string): Promise<void> {
    await page.evaluate(() => history.back());
    await page.waitForURL(`**${path}`, { timeout: 15000 });
    await settle(page);
}

const serverUp = await probeServer(ROUTES[0]);
let browser: Browser;
/** Tập CSS mỗi trang lấy từ HTML server (tắt JS) — chuẩn để so hai đường còn lại. */
const ssrCss: Record<string, string[]> = {};

beforeAll(async () => {
    if (!serverUp) return;
    browser = await launchBrowser();
    const ctx = await browser.newContext({ javaScriptEnabled: false });
    const page = await ctx.newPage();
    for (const path of [...ROUTES, PLAIN]) {
        await page.goto(`${BASE}${path}`);
        ssrCss[path] = cssSet(await readStyles(page));
    }
    await ctx.close();
});
afterAll(async () => {
    await browser?.close();
});

describe.skipIf(!serverUp)('<style> của view: SSR → hydrate → SPA', () => {
    it(`${PLAIN} không có <style> nào (điểm vào/ra của CSR phải sạch)`, () => {
        expect(ssrCss[PLAIN]).toEqual([]);
    });

    describe.each(ROUTES)('%s', (path) => {
        it('SSR: đủ <style>, chỉ trong <head>, không trùng', async () => {
            const ctx = await browser.newContext({ javaScriptEnabled: false });
            const page = await ctx.newPage();
            try {
                await page.goto(`${BASE}${path}`);
                const styles = await readStyles(page);
                expect(styles.length).toBeGreaterThan(0);
                expect(styles.every((s) => s.ssr && s.inHead)).toBe(true);
                expect(new Set(styles.map((s) => s.css)).size).toBe(styles.length);
            } finally {
                await ctx.close();
            }
        });

        it('hydrate: adopt đúng node SSR, không tạo thêm; rời rồi quay lại vẫn đúng một thẻ', async () => {
            const page = await browser.newPage();
            const errors = collectErrors(page);
            try {
                await page.goto(`${BASE}${path}`);
                await waitHydrated(page);
                await settle(page);

                const styles = await readStyles(page);
                expect(styles.filter((s) => !s.ssr).map((s) => s.css)).toEqual([]); // client không tự tạo
                expect(styles.filter((s) => !s.owned).map((s) => s.css)).toEqual([]); // không node SSR nào mồ côi
                expect(cssSet(styles)).toEqual(ssrCss[path]);

                // Node đã adopt phải gỡ được khi view rời trang (pause vào PageCache)…
                await spaTo(page, PLAIN);
                expect(await readStyles(page)).toEqual([]);
                // …và resume chèn lại đúng một bản.
                await historyBack(page, path);
                const back = await readStyles(page);
                expect(cssSet(back)).toEqual(ssrCss[path]);
                expect(back.every((s) => s.owned && s.inHead)).toBe(true);
                expect(errors).toEqual([]);
            } finally {
                await page.close();
            }
        });
    });

    it('CSR: đi SPA qua mọi trang rồi lùi lại — mỗi điểm dừng đúng tập CSS của SSR, không sót của trang trước', async () => {
        const page = await browser.newPage();
        const errors = collectErrors(page);
        try {
            await page.goto(`${BASE}${PLAIN}`);
            await waitHydrated(page);
            await settle(page);

            for (const path of ROUTES) {
                await spaTo(page, path);
                const styles = await readStyles(page);
                expect(cssSet(styles), path).toEqual(ssrCss[path]);
                expect(styles.every((s) => s.owned && s.inHead && !s.ssr), path).toBe(true);
            }
            for (const path of [...ROUTES].reverse().slice(1).concat(PLAIN)) {
                await historyBack(page, path);
                expect(cssSet(await readStyles(page)), `back → ${path}`).toEqual(ssrCss[path]);
            }
            expect(errors).toEqual([]);
        } finally {
            await page.close();
        }
    });
});
