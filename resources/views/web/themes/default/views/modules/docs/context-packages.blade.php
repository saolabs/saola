@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.context_packages.meta.title'))
    @section('meta:description', trans('docs.context_packages.meta.description'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>{{ trans('docs.context_packages.hero.kicker_badge') }}</span> {{ trans('docs.context_packages.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.context_packages.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.context_packages.hero.desc') }}</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <div @class([$__VIEW_ID__ . '-sdoc-21', 'ov-note'])>
                {{ trans('docs.context_packages.note1') }}
            </div>

            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.context_packages.h2_structure') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>{{ trans('docs.context_packages.p_structure') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2411'])>SOURCE</span><b @class([$__VIEW_ID__ . '-sdoc-2412'])>resources/saola/studio/</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-242'])><code @class([$__VIEW_ID__ . '-sdoc-2421'])>app/                     # bootstrap, service, controller, types
assets/                  # shared resources
views/pages/home.sao     # custom views</code></pre>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-25'])>@startMarker('output', 'sdoc-25o1'){!! trans('docs.context_packages.p_env') !!}@endMarker('output', 'sdoc-25o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-26', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-261', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2611'])>ENV</span><b @class([$__VIEW_ID__ . '-sdoc-2612'])>.env</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-262'])><code @class([$__VIEW_ID__ . '-sdoc-2621'])>SAOLA_CONTEXT_MODE=auto
SAOLA_STUDIO_MODE=standalone</code></pre>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-27', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-271'])><div @class([$__VIEW_ID__ . '-sdoc-2711', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27111'])>standalone</code></div><span @class([$__VIEW_ID__ . '-sdoc-2712'])>{{ trans('docs.context_packages.mode_standalone') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2713'])>local</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-272'])><div @class([$__VIEW_ID__ . '-sdoc-2721', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27211'])>theme</code></div><span @class([$__VIEW_ID__ . '-sdoc-2722'])>{{ trans('docs.context_packages.mode_theme') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2723'])>local</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-273'])><div @class([$__VIEW_ID__ . '-sdoc-2731', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27311'])>package</code></div><span @class([$__VIEW_ID__ . '-sdoc-2732'])>{{ trans('docs.context_packages.mode_package') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2733'])>package</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-274'])><div @class([$__VIEW_ID__ . '-sdoc-2741', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27411'])>published</code></div><span @class([$__VIEW_ID__ . '-sdoc-2742'])>{{ trans('docs.context_packages.mode_published') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2743'])>compat</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-275'])><div @class([$__VIEW_ID__ . '-sdoc-2751', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27511'])>auto</code></div><span @class([$__VIEW_ID__ . '-sdoc-2752'])>{{ trans('docs.context_packages.mode_auto') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2753'])>default</b></div>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-28'])>@startMarker('output', 'sdoc-28o1'){!! trans('docs.context_packages.p_env_rules') !!}@endMarker('output', 'sdoc-28o1')</p>

            <h2 @class([$__VIEW_ID__ . '-sdoc-29'])>{{ trans('docs.context_packages.h2_app') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e10_'])>{{ trans('docs.context_packages.p_app1') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e11_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e11_11'])>TS</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_12'])>studio/app/bootstrap.ts</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e11_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_21'])>import {defineBundle} from '&#64;saolabs/client';

class Demo {
    next(value: number): number { return value + 1; }
}

export default defineBundle({
    name: 'project/studio',
    services: {Demo},
});</code></pre>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-2e12_'])>@startMarker('output', 'sdoc-2e12_o1'){!! trans('docs.context_packages.p_app2') !!}@endMarker('output', 'sdoc-2e12_o1')</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e13_'])>{{ trans('docs.context_packages.p_app3') }}</p>

            <h2 @class([$__VIEW_ID__ . '-sdoc-2e14_'])>{{ trans('docs.context_packages.h2_theme') }}</h2>
            <div @class([$__VIEW_ID__ . '-sdoc-2e15_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e15_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e15_11'])>SOURCE</span><b @class([$__VIEW_ID__ . '-sdoc-2e15_12'])>resources/saola/studio/</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e15_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e15_21'])>app/
assets/
themes/paper/views/pages/home.sao
themes/paper/assets/css/app.css
themes/night/views/pages/home.sao
themes/night/assets/css/app.css</code></pre>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-2e16_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e16_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e16_11'])>ENV</span><b @class([$__VIEW_ID__ . '-sdoc-2e16_12'])>Local Theme</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e16_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e16_21'])>SAOLA_STUDIO_MODE=theme
SAOLA_STUDIO_THEME=paper</code></pre>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-2e17_'])>@startMarker('output', 'sdoc-2e17_o1'){!! trans('docs.context_packages.p_theme_detail') !!}@endMarker('output', 'sdoc-2e17_o1')</p>

            <h2 @class([$__VIEW_ID__ . '-sdoc-2e18_'])>{{ trans('docs.context_packages.h2_build') }}</h2>
            <div @class([$__VIEW_ID__ . '-sdoc-2e19_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e19_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e19_11'])>JS</span><b @class([$__VIEW_ID__ . '-sdoc-2e19_12'])>vite.config.mjs</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e19_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e19_21'])>import {defineConfig} from 'vite';
import saola from '&#64;saolabs/builder/vite';
export default defineConfig({plugins: [saola({context: 'studio'})]});</code></pre>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-2e20_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e20_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e20_11'])>CLI</span><b @class([$__VIEW_ID__ . '-sdoc-2e20_12'])>Compile &amp; bundle</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e20_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e20_21'])>npx sao-compile studio
npx vite build</code></pre>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-2e21_'])>@startMarker('output', 'sdoc-2e21_o1'){!! trans('docs.context_packages.p_build1') !!}@endMarker('output', 'sdoc-2e21_o1')</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e22_'])>{{ trans('docs.context_packages.p_build2') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e23_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e23_o1'){!! trans('docs.context_packages.note2') !!}@endMarker('output', 'sdoc-2e23_o1')
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/compiler')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.context_packages.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.context_packages.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.context_packages.next.button') }}</span>
        </a>
    @endblock
