import { spawnSync, execFileSync } from 'node:child_process';
import { readFileSync, writeFileSync } from 'node:fs';
import { resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('../', import.meta.url));
const configuration = JSON.parse(readFileSync(resolve(root, 'sao.config.json'), 'utf8'));
const origin = new URL(configuration.contexts.web.dist.static.origin).origin;
const build = spawnSync(resolve(root, 'node_modules/.bin/sao-dist'), ['web', '--static'], {
    cwd: root,
    env: { ...process.env, APP_URL: origin },
    stdio: 'inherit',
});
if (build.error) throw build.error;
if (build.status !== 0) process.exit(build.status ?? 1);

const siteConfiguration = JSON.parse(execFileSync(process.env.SAOLA_PHP_BINARY || 'php', [
    '-r', 'echo json_encode(require $argv[1]);', resolve(root, 'config/site.php'),
], { encoding: 'utf8' }));
const languages = Object.entries(siteConfiguration.locales);
const defaultLocale = languages.find(([, language]) => language.prefix === '')[0];
const routeInfo = route => {
    const path = route.replace(/^\/+|\/+$/g, '').replace(/\.html$/, '');
    for (const [locale, { prefix }] of languages) {
        if (prefix && (path === prefix || path.startsWith(prefix + '/'))) {
            return { locale, slug: path.slice(prefix.length).replace(/^\//, '') };
        }
    }
    return { locale: defaultLocale, slug: path };
};
const localizedUrl = (slug, locale) => {
    const found = pages.find(page => page.slug === slug && page.locale === locale);
    if (found) return found.route;
    const prefix = siteConfiguration.locales[locale]?.prefix || '';
    const suffix = slug ? `${slug}.html` : '';
    return '/' + [prefix, suffix].filter(Boolean).join('/');
};

const output = resolve(root, 'dist-static/web');
const manifest = JSON.parse(readFileSync(resolve(output, 'saola-dist.json'), 'utf8'));
const pages = manifest.pages.map(({ file, url }) => ({
    file, route: url, ...routeInfo(url),
}));

manifest.redirects = Object.fromEntries(pages.flatMap(({ file, route }) => {
    const old = route.endsWith('.html') ? route.slice(0, -5) : route;
    return [old, old === '/' ? '/' : old + '/', '/' + file, ...(old !== route ? [old + '/index.html'] : [])]
        .filter(alias => alias !== route).map(alias => [alias, route]);
}));
writeFileSync(resolve(output, 'saola-dist.json'), JSON.stringify(manifest, null, 2) + '\n');

for (const { file, route, slug } of pages) {
    const path = resolve(output, file);
    let html = readFileSync(path, 'utf8');
    const canonical = origin + route;
    html = html.replace(/<link rel="canonical" href="[^"]*">/, `<link rel="canonical" href="${canonical}">`);
    html = html.replace(/<meta property="og:url" content="[^"]*">/, `<meta property="og:url" content="${canonical}">`);
    html = html.replace(/<meta name="twitter:url" content="[^"]*">/, `<meta name="twitter:url" content="${canonical}">`);

    const alternates = [...languages.map(([code]) => [code, localizedUrl(slug, code)]), ['x-default', localizedUrl(slug, defaultLocale)]];
    for (const [language, alternate] of alternates) {
        html = html.replace(
            new RegExp(`<link rel="alternate" hreflang="${language}" href="[^"]*">`),
            `<link rel="alternate" hreflang="${language}" href="${origin}${alternate}">`,
        );
    }
    writeFileSync(path, html);
}

const escapeXml = value => value.replaceAll('&', '&amp;').replaceAll('"', '&quot;').replaceAll('<', '&lt;');
const site = escapeXml(origin);
const urls = pages.map(({ route, slug }) => {
    const alternates = [...languages.map(([code]) => [code, localizedUrl(slug, code)]), ['x-default', localizedUrl(slug, defaultLocale)]];
    return `  <url><loc>${site}${escapeXml(route)}</loc>
${alternates.map(([code, path]) => `    <xhtml:link rel="alternate" hreflang="${code}" href="${site}${escapeXml(path)}"/>`).join('\n')}
  </url>`;
}).join('\n');
writeFileSync(resolve(output, 'sitemap.xml'), `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
${urls}
</urlset>\n`);
writeFileSync(resolve(output, 'robots.txt'), `User-agent: *
Allow: /
Sitemap: ${origin}/sitemap.xml
`);
console.log(`Saola static site ready: ${output} (${pages.length} pages)`);
