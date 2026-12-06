import { execFileSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

// Use Laravel's locale catalog in the standalone client too.
const site = JSON.parse(execFileSync(process.env.SAOLA_PHP_BINARY || 'php', [
    '-r', 'echo json_encode(require $argv[1]);', fileURLToPath(new URL('./config/site.php', import.meta.url)),
], { encoding: 'utf8' }));

export default {
    contexts: {
        web: {
            assets: [
                {
                    from: 'public/downloads/saola-language-support-1.2.2.vsix',
                    to: 'downloads/saola-language-support-1.2.2.vsix',
                },
                {
                    from: 'public/assets/img/og',
                    to: 'assets/img/og',
                },
            ],
            view: {
                systemData: {
                    __site__: {
                        locales: site.locales,
                        pages: Object.keys(site.pages || {}),
                    },
                },
            },
        },
    },
};

