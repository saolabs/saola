@addScriptSrc('https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js', ['data-manual' => true])
@addScriptSrc('https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-markup-templating.min.js')
@addScriptSrc('https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-php.min.js')
@addScriptSrc('https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-json.min.js')
@addScriptSrc('https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-typescript.min.js')
@addScriptSrc('https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-rust.min.js')
@addScriptSrc('https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-toml.min.js')
@addScriptSrc('https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-bash.min.js')
@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

<?php if(!array_key_exists('docsTrack', get_defined_vars())) $docsTrack = 'php'; ?>
@extends($__layout__ . "public")
    @block('content')
        <div @class([$__VIEW_ID__ . '-scontent-1', 'docs-shell'])>
            <aside @class([$__VIEW_ID__ . '-scontent-11', 'docs-nav']) @attr(['aria-label' => trans('site.docs.aria.navigation')])>
                <div @class([$__VIEW_ID__ . '-scontent-111', 'docs-nav-inner'])>
                    <div @class([$__VIEW_ID__ . '-scontent-1111', 'docs-track-switcher']) @attr(['role' => 'navigation', 'aria-label' => trans('site.docs.aria.runtime_switcher')])>
                        <a @class([$__VIEW_ID__ . '-scontent-11111', 'is-active'=> $docsTrack !== 'rust']) @attr(['href' => site_url('docs'), 'data-track-link' => 'php'])>Laravel PHP</a>
                        <a @class([$__VIEW_ID__ . '-scontent-11112', 'is-active'=> $docsTrack === 'rust']) @attr(['href' => site_url('docs/rust'), 'data-track-link' => 'rust'])>Laravel Rust</a>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-1112', 'docs-nav-track', 'is-hidden'=> $docsTrack === 'rust']) @attr(['data-docs-track' => 'php'])>
                        <p @class([$__VIEW_ID__ . '-scontent-11121', 'docs-nav-group'])>{{ trans('site.docs.groups.getting_started') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-11122']) @attr(['href' => site_url('docs')])>{{ trans('site.docs.links.overview') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-11123']) @attr(['href' => site_url('docs/getting-started')])>{{ trans('site.docs.links.getting_started') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-11124']) @attr(['href' => site_url('docs/architecture')])>{{ trans('site.docs.links.architecture') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-11125']) @attr(['href' => site_url('docs/sao-file')])>{{ trans('site.docs.links.sao_file') }}</a>

                        <p @class([$__VIEW_ID__ . '-scontent-11126', 'docs-nav-group'])>{{ trans('site.docs.groups.syntax') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-11127']) @attr(['href' => site_url('docs/directives')])>{{ trans('site.docs.links.directives') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-11128']) @attr(['href' => site_url('docs/tag-directives')])>{{ trans('site.docs.links.tag_directives') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-11129']) @attr(['href' => site_url('docs/system-vars')])>{{ trans('site.docs.links.system_vars') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e10_']) @attr(['href' => site_url('docs/helpers')])>{{ trans('site.docs.links.helpers') }}</a>

                        <p @class([$__VIEW_ID__ . '-scontent-1112e11_', 'docs-nav-group'])>{{ trans('site.docs.groups.reactivity') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e12_']) @attr(['href' => site_url('docs/reactivity')])>{{ trans('site.docs.links.reactivity') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e13_']) @attr(['href' => site_url('docs/lifecycle')])>{{ trans('site.docs.links.lifecycle') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e14_']) @attr(['href' => site_url('docs/runtime')])>{{ trans('site.docs.links.runtime') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e15_']) @attr(['href' => site_url('docs/router')])>{{ trans('site.docs.links.router') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e16_']) @attr(['href' => site_url('docs/client-services')])>{{ trans('site.docs.links.client_services') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e17_']) @attr(['href' => site_url('docs/context-packages')])>{{ trans('site.docs.links.context_packages') }}</a>

                        <p @class([$__VIEW_ID__ . '-scontent-1112e18_', 'docs-nav-group'])>{{ trans('site.docs.groups.backend') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e19_']) @attr(['href' => site_url('docs/contexts')])>{{ trans('site.docs.links.contexts') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e20_']) @attr(['href' => site_url('docs/services')])>{{ trans('site.docs.links.services') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e21_']) @attr(['href' => site_url('docs/repository')])>{{ trans('site.docs.links.repository') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e22_']) @attr(['href' => site_url('docs/mask')])>{{ trans('site.docs.links.mask') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e23_']) @attr(['href' => site_url('docs/validator')])>{{ trans('site.docs.links.validator') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e24_']) @attr(['href' => site_url('docs/response')])>{{ trans('site.docs.links.response') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e25_']) @attr(['href' => site_url('docs/core-kit')])>{{ trans('site.docs.links.core_kit') }}</a>

                        <p @class([$__VIEW_ID__ . '-scontent-1112e26_', 'docs-nav-group'])>{{ trans('site.docs.groups.extend_admin') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e27_']) @attr(['href' => site_url('docs/admin')])>{{ trans('site.docs.links.admin') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e28_']) @attr(['href' => site_url('docs/permission')])>{{ trans('site.docs.links.permission') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e29_']) @attr(['href' => site_url('docs/user-module')])>{{ trans('site.docs.links.user_module') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e30_']) @attr(['href' => site_url('docs/language')])>{{ trans('site.docs.links.language') }}</a>

                        <p @class([$__VIEW_ID__ . '-scontent-1112e31_', 'docs-nav-group'])>{{ trans('site.docs.groups.practice') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e32_']) @attr(['href' => site_url('examples')])>{{ trans('site.docs.links.examples') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e33_']) @attr(['href' => site_url('language-demo')])>{{ trans('site.docs.links.language_demo') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e34_']) @attr(['href' => site_url('users/profile')])>{{ trans('site.docs.links.profile') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e35_']) @attr(['href' => site_url('components')])>{{ trans('site.docs.links.components') }}</a>

                        <p @class([$__VIEW_ID__ . '-scontent-1112e36_', 'docs-nav-group'])>{{ trans('site.docs.groups.tooling') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e37_']) @attr(['href' => site_url('docs/compiler')])>{{ trans('site.docs.links.compiler') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e38_']) @attr(['href' => site_url('docs/build')])>{{ trans('site.docs.links.build') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1112e39_']) @attr(['href' => site_url('docs/status')])>{{ trans('site.docs.links.status') }}</a>
                    </div>

                    <div @class([$__VIEW_ID__ . '-scontent-1113', 'docs-nav-track', 'is-hidden'=> $docsTrack !== 'rust']) @attr(['data-docs-track' => 'rust'])>
                        <p @class([$__VIEW_ID__ . '-scontent-11131', 'docs-nav-group'])>{{ trans('site.docs.rust_groups.getting_started') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-11132']) @attr(['href' => site_url('docs/rust')])>{{ trans('site.docs.rust_links.overview') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-11133']) @attr(['href' => site_url('docs/rust/getting-started')])>{{ trans('site.docs.rust_links.getting_started') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-11134']) @attr(['href' => site_url('docs/rust/architecture')])>{{ trans('site.docs.rust_links.architecture') }}</a>

                        <p @class([$__VIEW_ID__ . '-scontent-11135', 'docs-nav-group'])>{{ trans('site.docs.rust_groups.backend') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-11136']) @attr(['href' => site_url('docs/rust/saola-kit')])>{{ trans('site.docs.rust_links.saola_kit') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-11137']) @attr(['href' => site_url('docs/rust/auth-admin')])>{{ trans('site.docs.rust_links.auth_admin') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-11138']) @attr(['href' => site_url('docs/rust/migration')])>{{ trans('site.docs.rust_links.migration') }}</a>

                        <p @class([$__VIEW_ID__ . '-scontent-11139', 'docs-nav-group'])>{{ trans('site.docs.rust_groups.shared_sao') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-1113e10_']) @attr(['href' => site_url('docs/sao-file')])>{{ trans('site.docs.links.sao_file') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1113e11_']) @attr(['href' => site_url('docs/directives')])>{{ trans('site.docs.links.directives') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1113e12_']) @attr(['href' => site_url('docs/tag-directives')])>{{ trans('site.docs.links.tag_directives') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1113e13_']) @attr(['href' => site_url('docs/system-vars')])>{{ trans('site.docs.links.system_vars') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1113e14_']) @attr(['href' => site_url('docs/helpers')])>{{ trans('site.docs.links.helpers') }}</a>

                        <p @class([$__VIEW_ID__ . '-scontent-1113e15_', 'docs-nav-group'])>{{ trans('site.docs.rust_groups.shared_client') }}</p>
                        <a @class([$__VIEW_ID__ . '-scontent-1113e16_']) @attr(['href' => site_url('docs/reactivity')])>{{ trans('site.docs.links.reactivity') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1113e17_']) @attr(['href' => site_url('docs/lifecycle')])>{{ trans('site.docs.links.lifecycle') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1113e18_']) @attr(['href' => site_url('docs/runtime')])>{{ trans('site.docs.links.runtime') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1113e19_']) @attr(['href' => site_url('docs/router')])>{{ trans('site.docs.links.router') }}</a>
                        <a @class([$__VIEW_ID__ . '-scontent-1113e20_']) @attr(['href' => site_url('docs/client-services')])>{{ trans('site.docs.links.client_services') }}</a>
                    </div>
                </div>
            </aside>

            <main @class([$__VIEW_ID__ . '-scontent-12', 'docs-main'])>
                @startMarker('blockoutlet', 'scontent-12b1')
                @useBlock('doc')
                @endMarker('blockoutlet', 'scontent-12b1')
            </main>

            <aside @class([$__VIEW_ID__ . '-scontent-13', 'docs-toc']) @attr(['aria-label' => trans('site.docs.aria.toc')])>
                <div @class([$__VIEW_ID__ . '-scontent-131', 'docs-toc-inner'])>
                    <p @class([$__VIEW_ID__ . '-scontent-1311', 'docs-toc-title'])>{{ trans('site.docs.toc.title') }}</p>
                    <ul @class([$__VIEW_ID__ . '-scontent-1312', 'docs-toc-list']) @attr(['id' => 'docs-toc-list'])>
                        <!-- Sẽ được populate tự động bằng script hoặc khai báo trong trang -->
                    </ul>
                </div>
            </aside>
        </div>
    @endblock
