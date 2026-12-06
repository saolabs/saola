
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.language.meta.title'))
    @section('meta:description', trans('docs.language.meta.description'))
    @section('meta:keywords', trans('docs.language.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>05</span> {{ trans('docs.language.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.language.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.language.hero.desc') }}</p>
                <dl @class([$__VIEW_ID__ . '-sdoc-122'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-1221'])><dt @class([$__VIEW_ID__ . '-sdoc-12211'])>Seeds</dt><dd @class([$__VIEW_ID__ . '-sdoc-12212'])>{{ trans('docs.language.hero.seed_source') }}</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1222'])><dt @class([$__VIEW_ID__ . '-sdoc-12221'])>Runtime</dt><dd @class([$__VIEW_ID__ . '-sdoc-12222'])>{{ trans('docs.language.hero.client_runtime') }}</dd></div>
                    <div @class([$__VIEW_ID__ . '-sdoc-1223'])><dt @class([$__VIEW_ID__ . '-sdoc-12231'])>Network</dt><dd @class([$__VIEW_ID__ . '-sdoc-12232'])>{{ trans('docs.language.hero.network_opt') }}</dd></div>
                </dl>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <div @class([$__VIEW_ID__ . '-sdoc-21', 'ov-note'])>
                @startMarker('output', 'sdoc-21o1'){!! trans('docs.language.demo_note') !!}@endMarker('output', 'sdoc-21o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-22', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-221'])>{{ trans('docs.language.s1_kicker') }}</span> {{ trans('docs.language.s1_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-23'])>{{ trans('docs.language.s1_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-24'])>@startMarker('output', 'sdoc-24o1'){!! trans('docs.language.s1_desc') !!}@endMarker('output', 'sdoc-24o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-25', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-251', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2511'])>PHP</span><b @class([$__VIEW_ID__ . '-sdoc-2512'])>lang/vi/saola.php</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-252'])><code @class([$__VIEW_ID__ . '-sdoc-2521', 'language-php'])>&lt;?php

return [
    'save' => 'Lưu thay đổi',
    'auth' => [
        'keep_login' => 'Duy trì đăng nhập trên thiết bị này',
    ],
    'language_demo' => [
        'title'       => 'Trải nghiệm Đa Ngôn Ngữ Saola',
        'description' => 'Chuyển đổi giao diện tức thì mà không cần tải lại toàn bộ trang web.',
        'draft'       => 'Gõ ghi chú thử nghiệm:',
        'clear'       => 'Xóa ô nháp',
        'blocked'     => 'Không thể chuyển ngôn ngữ khi đang có nội dung chưa lưu!',
    ],
];</code></pre>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-26', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-261'])>{{ trans('docs.language.s2_kicker') }}</span> {{ trans('docs.language.s2_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-27'])>{{ trans('docs.language.s2_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-28'])>@startMarker('output', 'sdoc-28o1'){!! trans('docs.language.s2_desc') !!}@endMarker('output', 'sdoc-28o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-29', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-291'])><div @class([$__VIEW_ID__ . '-sdoc-2911', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-29111'])>Blade SSR</code></div><span @class([$__VIEW_ID__ . '-sdoc-2912'])>@startMarker('output', 'sdoc-2912o1'){!! trans('docs.language.ssr_desc') !!}@endMarker('output', 'sdoc-2912o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2913'])>server</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-292'])><div @class([$__VIEW_ID__ . '-sdoc-2921', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-29211'])>Client SPA</code></div><span @class([$__VIEW_ID__ . '-sdoc-2922'])>@startMarker('output', 'sdoc-2922o1'){!! trans('docs.language.csr_desc') !!}@endMarker('output', 'sdoc-2922o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2923'])>client</b></div>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e10_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e10_11'])>SAO</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_12'])>resources/saola/web/themes/default/views/modules/home/language-demo.sao</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e10_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_21', 'language-html'])>&lt;h1&gt;&#123;&#123; __('language_demo.title') &#125;&#125;&lt;/h1&gt;
&lt;p&gt;&#123;&#123; __('language_demo.description') &#125;&#125;&lt;/p&gt;

&lt;div class="actions"&gt;
    &lt;button type="button" &#64;click(switchLanguage('en'))&gt;English&lt;/button&gt;
    &lt;button type="button" &#64;click(switchLanguage('vi'))&gt;Tiếng Việt&lt;/button&gt;
&lt;/div&gt;

&lt;p&gt;&#123;&#123; __('save') &#125;&#125;&lt;/p&gt;
&lt;p&gt;&#123;&#123; __('auth.keep_login') &#125;&#125;&lt;/p&gt;</code></pre>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e11_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e11_1'])>{{ trans('docs.language.s3_kicker') }}</span> {{ trans('docs.language.s3_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e12_'])>{{ trans('docs.language.s3_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e13_'])>@startMarker('output', 'sdoc-2e13_o1'){!! trans('docs.language.s3_desc') !!}@endMarker('output', 'sdoc-2e13_o1')</p>
            <ul @class([$__VIEW_ID__ . '-sdoc-2e14_'])>
                <li @class([$__VIEW_ID__ . '-sdoc-2e14_1'])>{{ trans('docs.language.s3_li1') }}</li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e14_2'])>@startMarker('output', 'sdoc-2e14_2o1'){!! trans('docs.language.s3_li2') !!}@endMarker('output', 'sdoc-2e14_2o1')</li>
            </ul>

            <p @class([$__VIEW_ID__ . '-sdoc-2e15_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e15_1'])>{{ trans('docs.language.s4_kicker') }}</span> {{ trans('docs.language.s4_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e16_'])>{{ trans('docs.language.s4_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e17_'])>@startMarker('output', 'sdoc-2e17_o1'){!! trans('docs.language.s4_desc') !!}@endMarker('output', 'sdoc-2e17_o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e18_', 'code-window'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e18_1', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2e18_11'])>TYPESCRIPT</span><b @class([$__VIEW_ID__ . '-sdoc-2e18_12'])>Script Setup</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-2e18_2'])><code @class([$__VIEW_ID__ . '-sdoc-2e18_21', 'language-typescript'])>async function switchLanguage(locale: string) {
    const changed = await App.Helper.changeLanguage(
        locale,
        async (code: string) => {
            const res = await fetch(`/system/languages/language-demo/${code}`);
            return res.json();
        },
        () => draft === ''
    );

    if (!changed && draft !== '') {
        setNotice('language_demo.blocked');
    }
}</code></pre>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e19_', 'doc-next-steps'])>
                <h3 @class([$__VIEW_ID__ . '-sdoc-2e19_1'])>{{ trans('docs.language.next_title') }}</h3>
                <div @class([$__VIEW_ID__ . '-sdoc-2e19_2', 'next-links'])>
                    <a @class([$__VIEW_ID__ . '-sdoc-2e19_21', 'button', 'button-primary']) @attr(['href' => site_url('language-demo')])>{{ trans('docs.language.btn_demo') }}</a>
                    <a @class([$__VIEW_ID__ . '-sdoc-2e19_22', 'button', 'button-outline']) @attr(['href' => site_url('docs/admin')])>{{ trans('docs.language.btn_admin') }}</a>
                </div>
            </div>
        </div>
    @endblock
