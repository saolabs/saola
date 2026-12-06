
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.sao_file.meta.title'))
    @section('meta:description', trans('docs.sao_file.meta.description'))
    @section('meta:keywords', trans('docs.sao_file.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>03</span> {{ trans('docs.sao_file.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.sao_file.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.sao_file.hero_desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>SFC</span> {{ trans('docs.sao_file.s1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.sao_file.s1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.sao_file.s1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-24', 'stack-diagram'])>
                <article @class([$__VIEW_ID__ . '-sdoc-241'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2411'])>01 / DECLARATIONS</span>
                    <strong @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('docs.sao_file.s1.p1_title') }}</strong>
                    <div @class([$__VIEW_ID__ . '-sdoc-2413', 'stack-detail'])>
                        <p @class([$__VIEW_ID__ . '-sdoc-24131'])>@startMarker('output', 'sdoc-24131o1'){!! trans('docs.sao_file.p1_desc') !!}@endMarker('output', 'sdoc-24131o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-24132'])>@startMarker('output', 'sdoc-24132o1'){!! trans('docs.sao_file.p1_note') !!}@endMarker('output', 'sdoc-24132o1')</p>
                    </div>
                </article>
                <article @class([$__VIEW_ID__ . '-sdoc-242'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2421'])>02 / TEMPLATE</span>
                    <strong @class([$__VIEW_ID__ . '-sdoc-2422'])>{{ trans('docs.sao_file.s1.p2_title') }}</strong>
                    <div @class([$__VIEW_ID__ . '-sdoc-2423', 'stack-detail'])>
                        <p @class([$__VIEW_ID__ . '-sdoc-24231'])>@startMarker('output', 'sdoc-24231o1'){!! trans('docs.sao_file.p2_desc') !!}@endMarker('output', 'sdoc-24231o1')</p>
                    </div>
                </article>
                <article @class([$__VIEW_ID__ . '-sdoc-243'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2431'])>03 / SCRIPT SETUP</span>
                    <strong @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('docs.sao_file.s1.p3_title') }} ({{ trans('docs.sao_file.p3_sub') }})</strong>
                    <div @class([$__VIEW_ID__ . '-sdoc-2433', 'stack-detail'])>
                        <p @class([$__VIEW_ID__ . '-sdoc-24331'])>@startMarker('output', 'sdoc-24331o1'){!! trans('docs.sao_file.p3_desc1') !!}@endMarker('output', 'sdoc-24331o1')</p>
                        <p @class([$__VIEW_ID__ . '-sdoc-24332'])>@startMarker('output', 'sdoc-24332o1'){!! trans('docs.sao_file.p3_desc2') !!}@endMarker('output', 'sdoc-24332o1')</p>
                    </div>
                </article>
                <article @class([$__VIEW_ID__ . '-sdoc-244'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2441'])>04 / STYLE</span>
                    <strong @class([$__VIEW_ID__ . '-sdoc-2442'])>{{ trans('docs.sao_file.s1.p4_title') }}</strong>
                    <div @class([$__VIEW_ID__ . '-sdoc-2443', 'stack-detail'])>
                        <p @class([$__VIEW_ID__ . '-sdoc-24431'])>@startMarker('output', 'sdoc-24431o1'){!! trans('docs.sao_file.p4_desc') !!}@endMarker('output', 'sdoc-24431o1')</p>
                    </div>
                </article>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-25', 'ov-sub'])>{{ trans('docs.sao_file.script_setup_title') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-26'])>{{ trans('docs.sao_file.script_setup_desc') }}</p>

            <div @class([$__VIEW_ID__ . '-sdoc-27', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-271'])><div @class([$__VIEW_ID__ . '-sdoc-2711', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27111'])>{{ trans('docs.sao_file.script_setup_table.fn_key') }}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2712'])>@startMarker('output', 'sdoc-2712o1'){!! trans('docs.sao_file.script_setup_table.fn') !!}@endMarker('output', 'sdoc-2712o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2713'])>methods</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-272'])><div @class([$__VIEW_ID__ . '-sdoc-2721', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27211'])>{{ trans('docs.sao_file.script_setup_table.state_key') }}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2722'])>@startMarker('output', 'sdoc-2722o1'){!! trans('docs.sao_file.script_setup_table.state') !!}@endMarker('output', 'sdoc-2722o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2723'])>closure</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-273'])><div @class([$__VIEW_ID__ . '-sdoc-2731', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27311'])>{{ trans('docs.sao_file.script_setup_table.lifecycle_key') }}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2732'])>@startMarker('output', 'sdoc-2732o1'){!! trans('docs.sao_file.script_setup_table.lifecycle') !!}@endMarker('output', 'sdoc-2732o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2733'])>lifecycle</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-274'])><div @class([$__VIEW_ID__ . '-sdoc-2741', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-27411'])>{{ trans('docs.sao_file.script_setup_table.vars_key') }}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2742'])>@startMarker('output', 'sdoc-2742o1'){!! trans('docs.sao_file.script_setup_table.vars') !!}@endMarker('output', 'sdoc-2742o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2743'])>scope</b></div>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-28', 'ov-note'])>
                @startMarker('output', 'sdoc-28o1'){!! trans('docs.sao_file.backward_compat') !!}@endMarker('output', 'sdoc-28o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-29', 'ov-sub'])>{{ trans('docs.sao_file.modern_vs_legacy_title') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e10_'])>{{ trans('docs.sao_file.modern_vs_legacy_desc') }}</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e11_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_111'])>{{ trans('docs.sao_file.modern_table.var_key') }}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_12'])>@startMarker('output', 'sdoc-2e11_12o1'){!! trans('docs.sao_file.modern_table.var') !!}@endMarker('output', 'sdoc-2e11_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_13'])>expression</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_211'])>{{ trans('docs.sao_file.modern_table.loop_key') }}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_22'])>@startMarker('output', 'sdoc-2e11_22o1'){!! trans('docs.sao_file.modern_table.loop') !!}@endMarker('output', 'sdoc-2e11_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_23'])>control</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_311'])>Object Literal</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_32'])>Modern: <code @class([$__VIEW_ID__ . '-sdoc-2e11_321'])>&#123;key: value&#125;</code> &nbsp;—&nbsp; Legacy: <code @class([$__VIEW_ID__ . '-sdoc-2e11_322'])>['key' =&gt; $value]</code></span><b @class([$__VIEW_ID__ . '-sdoc-2e11_33'])>literal</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_411'])>{{ trans('docs.sao_file.modern_table.concat_key') }}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_42'])>@startMarker('output', 'sdoc-2e11_42o1'){!! trans('docs.sao_file.modern_table.concat') !!}@endMarker('output', 'sdoc-2e11_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_43'])>string</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e11_5'])><div @class([$__VIEW_ID__ . '-sdoc-2e11_51', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e11_511'])>{{ trans('docs.sao_file.modern_table.ternary_key') }}</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e11_52'])>@startMarker('output', 'sdoc-2e11_52o1'){!! trans('docs.sao_file.modern_table.ternary') !!}@endMarker('output', 'sdoc-2e11_52o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e11_53'])>operator</b></div>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e12_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e12_o1'){!! trans('docs.sao_file.preprocessor_note') !!}@endMarker('output', 'sdoc-2e12_o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e13_', 'kicker']) @attr(['style' => 'margin-top: 56px;'])><span @class([$__VIEW_ID__ . '-sdoc-2e13_1'])>{{ trans('docs.sao_file.full_example.kicker') }}</span> {{ trans('docs.sao_file.full_example.title') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e14_'])>{{ trans('docs.sao_file.full_source_title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e15_'])>@startMarker('output', 'sdoc-2e15_o1'){!! trans('docs.sao_file.full_source_desc') !!}@endMarker('output', 'sdoc-2e15_o1')</p>

            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
<!-- 1. KHAI BÁO ĐẦU FILE (Giữ đúng thứ tự) -->
&#64;import('web.components.user-avatar')
&#64;vars(currentUser: User, title: string = 'Hồ sơ người dùng')
&#64;props({ theme: 'dark', showBio: true }: { theme: string; showBio: boolean })
&#64;states({ count: 0, isEditing: false }: { count: number; isEditing: boolean })
&#64;const(MAX_BIO_LENGTH: number = 250)
&#64;let(canEdit: boolean = currentUser.id === 1)

<!-- 2. TEMPLATE (Giao diện + Directives) -->
&lt;template&gt;
    &#64;extends(__layout__ + "public")
    &#64;block('content')
        &lt;div class="profile-card profile-card--{{ theme }}"&gt;
            &lt;user-avatar :user="currentUser" size="large" /&gt;
            &lt;h2&gt;{{ currentUser.name }}&lt;/h2&gt;
            &lt;p class="title"&gt;{{ title }}&lt;/p&gt;

            &#64;if(showBio)
                &lt;p class="bio"&gt;{{ currentUser.bio }}&lt;/p&gt;
            &#64;endif

            &lt;div class="actions"&gt;
                &lt;button &#64;click(setCount(count + 1))&gt;
                    👍 {{ trans('docs.sao_file.full_example.likes') }}: {{ count }}
                &lt;/button&gt;
                &#64;if(canEdit)
                    &lt;button &#64;click(setIsEditing(!isEditing))&gt;
                        {{ isEditing ? trans('docs.sao_file.full_example.close') : trans('docs.sao_file.full_example.edit') }}
                    &lt;/button&gt;
                &#64;endif
            &lt;/div&gt;
        &lt;/div&gt;
    &#64;endblock
&lt;/template&gt;

<!-- 3. SCRIPT SETUP (Logic tương tác Client) -->
&lt;script setup lang="ts"&gt;
    function started() {
        console.log('Component mounted for user:', currentUser.name);
    }

    function customMethod() {
        setCount(0);
    }
&lt;/script&gt;

<!-- 4. STYLE (CSS Scoped hoặc Global) -->
&lt;style scoped&gt;
    .profile-card {
        padding: 24px;
        border-radius: 12px;
        background: #ffffff;
    }
    .profile-card--dark {
        background: #18181b;
        color: #ffffff;
    }
    .actions {
        display: flex;
        gap: 12px;
        margin-top: 16px;
    }
&lt;/style&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'sdoc-2c1')
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/directives')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.sao_file.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.sao_file.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.sao_file.next.button') }}</span>
        </a>
    @endblock
