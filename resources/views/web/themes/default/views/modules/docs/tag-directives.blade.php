
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.tag_directives.meta.title'))
    @section('meta:description', trans('docs.tag_directives.meta.description'))
    @section('meta:keywords', trans('docs.tag_directives.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>05</span> {{ trans('docs.tag_directives.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.tag_directives.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.tag_directives.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>{{ trans('docs.tag_directives.s1.kicker') }}</span> {{ trans('docs.tag_directives.s1.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.tag_directives.s1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.tag_directives.s1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>
            
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2411'])>{{ trans('docs.tag_directives.s1.cards.no_runtime.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('docs.tag_directives.s1.cards.no_runtime.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2413'])>@startMarker('output', 'sdoc-2413o1'){!! trans('docs.tag_directives.s1.cards.no_runtime.desc') !!}@endMarker('output', 'sdoc-2413o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-242', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2421'])>{{ trans('docs.tag_directives.s1.cards.sync.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2422'])>{{ trans('docs.tag_directives.s1.cards.sync.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2423'])>@startMarker('output', 'sdoc-2423o1'){!! trans('docs.tag_directives.s1.cards.sync.desc') !!}@endMarker('output', 'sdoc-2423o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-243', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2431'])>{{ trans('docs.tag_directives.s1.cards.safe_expr.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2432'])>{{ trans('docs.tag_directives.s1.cards.safe_expr.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2433'])>@startMarker('output', 'sdoc-2433o1'){!! trans('docs.tag_directives.s1.cards.safe_expr.desc') !!}@endMarker('output', 'sdoc-2433o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-244', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2441'])>{{ trans('docs.tag_directives.s1.cards.typo_safe.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2442'])>{{ trans('docs.tag_directives.s1.cards.typo_safe.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2443'])>@startMarker('output', 'sdoc-2443o1'){!! trans('docs.tag_directives.s1.cards.typo_safe.desc') !!}@endMarker('output', 'sdoc-2443o1')</p>
                </div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-25', 'ov-sub'])>{{ trans('docs.tag_directives.s1.compare_sub') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-26', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-261'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2611', 'dt-key'])>@startMarker('output', 'sdoc-2611o1'){!! trans('docs.tag_directives.s1.compare.tag_syntax.key') !!}@endMarker('output', 'sdoc-2611o1')</div>
                    <span @class([$__VIEW_ID__ . '-sdoc-2612'])>@startMarker('output', 'sdoc-2612o1'){!! trans('docs.tag_directives.s1.compare.tag_syntax.desc') !!}@endMarker('output', 'sdoc-2612o1')</span>
                    <b @class([$__VIEW_ID__ . '-sdoc-2613'])>{{ trans('docs.tag_directives.s1.compare.tag_syntax.badge') }}</b>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-262'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2621', 'dt-key'])>@startMarker('output', 'sdoc-2621o1'){!! trans('docs.tag_directives.s1.compare.block_syntax.key') !!}@endMarker('output', 'sdoc-2621o1')</div>
                    <span @class([$__VIEW_ID__ . '-sdoc-2622'])>@startMarker('output', 'sdoc-2622o1'){!! trans('docs.tag_directives.s1.compare.block_syntax.desc') !!}@endMarker('output', 'sdoc-2622o1')</span>
                    <b @class([$__VIEW_ID__ . '-sdoc-2623'])>{{ trans('docs.tag_directives.s1.compare.block_syntax.badge') }}</b>
                </div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-27', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-271'])>{{ trans('docs.tag_directives.s2.kicker') }}</span> {{ trans('docs.tag_directives.s2.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-28'])>{{ trans('docs.tag_directives.s2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-29'])>@startMarker('output', 'sdoc-29o1'){!! trans('docs.tag_directives.s2.desc') !!}@endMarker('output', 'sdoc-29o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e10_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_111'])>#if="expr"</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_12'])>@startMarker('output', 'sdoc-2e10_12o1'){!! trans('docs.tag_directives.s2.items.if.desc') !!}@endMarker('output', 'sdoc-2e10_12o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_13'])>{{ trans('docs.tag_directives.s2.items.if.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_211'])>#elseif="expr"</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_22'])>@startMarker('output', 'sdoc-2e10_22o1'){!! trans('docs.tag_directives.s2.items.elseif.desc') !!}@endMarker('output', 'sdoc-2e10_22o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_23'])>{{ trans('docs.tag_directives.s2.items.elseif.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_311'])>#else</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_32'])>@startMarker('output', 'sdoc-2e10_32o1'){!! trans('docs.tag_directives.s2.items.else.desc') !!}@endMarker('output', 'sdoc-2e10_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_33'])>{{ trans('docs.tag_directives.s2.items.else.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_411'])>#switch="expr"</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_42'])>@startMarker('output', 'sdoc-2e10_42o1'){!! trans('docs.tag_directives.s2.items.switch.desc') !!}@endMarker('output', 'sdoc-2e10_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_43'])>{{ trans('docs.tag_directives.s2.items.switch.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_5'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_51', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_511'])>#case="val"</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_52'])>@startMarker('output', 'sdoc-2e10_52o1'){!! trans('docs.tag_directives.s2.items.case.desc') !!}@endMarker('output', 'sdoc-2e10_52o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_53'])>{{ trans('docs.tag_directives.s2.items.case.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_6'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_61', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_611'])>#default</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_62'])>@startMarker('output', 'sdoc-2e10_62o1'){!! trans('docs.tag_directives.s2.items.default.desc') !!}@endMarker('output', 'sdoc-2e10_62o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_63'])>{{ trans('docs.tag_directives.s2.items.default.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_7'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_71', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_711'])>#foreach="arr as item"</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_72'])>@startMarker('output', 'sdoc-2e10_72o1'){!! trans('docs.tag_directives.s2.items.foreach.desc') !!}@endMarker('output', 'sdoc-2e10_72o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_73'])>{{ trans('docs.tag_directives.s2.items.foreach.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_8'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_81', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_811'])>#for="init; cond; step"</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_82'])>@startMarker('output', 'sdoc-2e10_82o1'){!! trans('docs.tag_directives.s2.items.for.desc') !!}@endMarker('output', 'sdoc-2e10_82o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_83'])>{{ trans('docs.tag_directives.s2.items.for.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_9'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_91', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_911'])>#while="cond"</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_92'])>@startMarker('output', 'sdoc-2e10_92o1'){!! trans('docs.tag_directives.s2.items.while.desc') !!}@endMarker('output', 'sdoc-2e10_92o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_93'])>{{ trans('docs.tag_directives.s2.items.while.badge') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e10_e10_'])><div @class([$__VIEW_ID__ . '-sdoc-2e10_e10_1', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e10_e10_11'])>#key="expr"</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e10_e10_2'])>@startMarker('output', 'sdoc-2e10_e10_2o1'){!! trans('docs.tag_directives.s2.items.key.desc') !!}@endMarker('output', 'sdoc-2e10_e10_2o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e10_e10_3'])>{{ trans('docs.tag_directives.s2.items.key.badge') }}</b></div>
            </div>

            <div @class([$__VIEW_ID__ . '-sdoc-2e11_', 'ov-note']) @attr(['style' => 'margin-top: 24px;'])>
                @startMarker('output', 'sdoc-2e11_o1'){!! trans('docs.tag_directives.s2.note') !!}@endMarker('output', 'sdoc-2e11_o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e12_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e12_1'])>{{ trans('docs.tag_directives.s3.kicker') }}</span> {{ trans('docs.tag_directives.s3.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e13_'])>{{ trans('docs.tag_directives.s3.title') }}</h2>
            
            <p @class([$__VIEW_ID__ . '-sdoc-2e14_'])>@startMarker('output', 'sdoc-2e14_o1'){!! trans('docs.tag_directives.s3.p1') !!}@endMarker('output', 'sdoc-2e14_o1')</p>
            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
<!-- Viết trên thẻ -->
&lt;p class="notice" #if="hasError"&gt;{{ errorMessage }}&lt;/p&gt;

<!-- Compiler hạ thành -->
&#64;if(hasError)
&lt;p class="notice"&gt;{{ errorMessage }}&lt;/p&gt;
&#64;endif
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'sdoc-2c1')

            <p @class([$__VIEW_ID__ . '-sdoc-2e15_'])>@startMarker('output', 'sdoc-2e15_o1'){!! trans('docs.tag_directives.s3.p2') !!}@endMarker('output', 'sdoc-2e15_o1')</p>
            @startMarker('component', 'sdoc-2c2')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@verbatim
&lt;div class="status-wrap"&gt;
    &lt;span class="badge success" #if="status === done"&gt;Hoàn tất&lt;/span&gt;
    &lt;span class="badge warning" #elseif="status === pending"&gt;Đang chờ&lt;/span&gt;
    &lt;span class="badge danger" #else&gt;Thất bại&lt;/span&gt;
&lt;/div&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_1'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__1_content])
@endMarker('component', 'sdoc-2c2')

            <p @class([$__VIEW_ID__ . '-sdoc-2e16_'])>@startMarker('output', 'sdoc-2e16_o1'){!! trans('docs.tag_directives.s3.p3') !!}@endMarker('output', 'sdoc-2e16_o1')</p>
            @startMarker('component', 'sdoc-2c3')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_2'))
@verbatim
&lt;div class="modal-backdrop" #if="isOpen"&gt;
    &lt;div class="modal-dialog"&gt;
        &lt;header class="modal-head"&gt;
            &lt;h3&gt;{{ modalTitle }}&lt;/h3&gt;
            &lt;button &#64;click(closeModal())&gt;✕&lt;/button&gt;
        &lt;/header&gt;
        &lt;div class="modal-body"&gt;
            &lt;p&gt;Nội dung bên trong giữ nguyên tính năng reactivity độc lập.&lt;/p&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_2'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__2_content])
@endMarker('component', 'sdoc-2c3')

            <p @class([$__VIEW_ID__ . '-sdoc-2e17_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e17_1'])>{{ trans('docs.tag_directives.s4.kicker') }}</span> {{ trans('docs.tag_directives.s4.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e18_'])>{{ trans('docs.tag_directives.s4.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e19_'])>@startMarker('output', 'sdoc-2e19_o1'){!! trans('docs.tag_directives.s4.desc') !!}@endMarker('output', 'sdoc-2e19_o1')</p>

            @startMarker('component', 'sdoc-2c4')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_3'))
@verbatim
&lt;!-- Thẻ div.tab-content luôn hiện diện trong DOM --&gt;
&lt;div class="tab-content" #switch="currentTab"&gt;
    &lt;section class="pane" #case="overview"&gt;Tổng quan hệ thống&lt;/section&gt;
    &lt;section class="pane" #case="analytics"&gt;Báo cáo số liệu&lt;/section&gt;
    &lt;section class="pane" #case="settings"&gt;Cấu hình tài khoản&lt;/section&gt;
    &lt;section class="pane" #default&gt;Vui lòng chọn tab hợp lệ&lt;/section&gt;
&lt;/div&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__3_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_3'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__3_content])
@endMarker('component', 'sdoc-2c4')

            <p @class([$__VIEW_ID__ . '-sdoc-2e20_'])>@startMarker('output', 'sdoc-2e20_o1'){!! trans('docs.tag_directives.s4.after_lower') !!}@endMarker('output', 'sdoc-2e20_o1')</p>
            @startMarker('component', 'sdoc-2c5')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_4'))
@verbatim
&lt;div class="tab-content"&gt;
    &#64;switch(currentTab)
    &#64;case(overview)
    &lt;section class="pane"&gt;Tổng quan hệ thống&lt;/section&gt;
    &#64;break
    &#64;case(analytics)
    &lt;section class="pane"&gt;Báo cáo số liệu&lt;/section&gt;
    &#64;break
    &#64;case(settings)
    &lt;section class="pane"&gt;Cấu hình tài khoản&lt;/section&gt;
    &#64;break
    &#64;default
    &lt;section class="pane"&gt;Vui lòng chọn tab hợp lệ&lt;/section&gt;
    &#64;endswitch
&lt;/div&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__4_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_4'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__4_content])
@endMarker('component', 'sdoc-2c5')

            <div @class([$__VIEW_ID__ . '-sdoc-2e21_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e21_o1'){!! trans('docs.tag_directives.s4.note') !!}@endMarker('output', 'sdoc-2e21_o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e22_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e22_1'])>{{ trans('docs.tag_directives.s5.kicker') }}</span> {{ trans('docs.tag_directives.s5.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e23_'])>{{ trans('docs.tag_directives.s5.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e24_'])>@startMarker('output', 'sdoc-2e24_o1'){!! trans('docs.tag_directives.s5.desc') !!}@endMarker('output', 'sdoc-2e24_o1')</p>

            @startMarker('component', 'sdoc-2c6')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_5'))
@verbatim
&lt;ul class="user-list"&gt;
    &lt;li class="user-row" #foreach="users as user" #key="user[id]"&gt;
        &lt;span class="name"&gt;{{ user[name] }}&lt;/span&gt;
        &lt;span class="role"&gt;{{ user[role] }}&lt;/span&gt;
    &lt;/li&gt;
&lt;/ul&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__5_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_5'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__5_content])
@endMarker('component', 'sdoc-2c6')

            <div @class([$__VIEW_ID__ . '-sdoc-2e25_', 'ov-grid'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e25_1', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e25_11'])>{{ trans('docs.tag_directives.s5.cards.order.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e25_12'])>{{ trans('docs.tag_directives.s5.cards.order.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e25_13'])>@startMarker('output', 'sdoc-2e25_13o1'){!! trans('docs.tag_directives.s5.cards.order.desc') !!}@endMarker('output', 'sdoc-2e25_13o1')</p>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e25_2', 'ov-card'])>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e25_21'])>{{ trans('docs.tag_directives.s5.cards.perf.tag') }}</span>
                    <h3 @class([$__VIEW_ID__ . '-sdoc-2e25_22'])>{{ trans('docs.tag_directives.s5.cards.perf.title') }}</h3>
                    <p @class([$__VIEW_ID__ . '-sdoc-2e25_23'])>@startMarker('output', 'sdoc-2e25_23o1'){!! trans('docs.tag_directives.s5.cards.perf.desc') !!}@endMarker('output', 'sdoc-2e25_23o1')</p>
                </div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e26_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e26_1'])>{{ trans('docs.tag_directives.s6.kicker') }}</span> {{ trans('docs.tag_directives.s6.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e27_'])>{{ trans('docs.tag_directives.s6.title') }}</h2>

            <div @class([$__VIEW_ID__ . '-sdoc-2e28_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e28_1'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e28_11', 'dt-key'])>@startMarker('output', 'sdoc-2e28_11o1'){!! trans('docs.tag_directives.s6.rules.r1.key') !!}@endMarker('output', 'sdoc-2e28_11o1')</div>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e28_12'])>@startMarker('output', 'sdoc-2e28_12o1'){!! trans('docs.tag_directives.s6.rules.r1.desc') !!}@endMarker('output', 'sdoc-2e28_12o1')</span>
                    <b @class([$__VIEW_ID__ . '-sdoc-2e28_13'])>{{ trans('docs.tag_directives.s6.rules.r1.badge') }}</b>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e28_2'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e28_21', 'dt-key'])>@startMarker('output', 'sdoc-2e28_21o1'){!! trans('docs.tag_directives.s6.rules.r2.key') !!}@endMarker('output', 'sdoc-2e28_21o1')</div>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e28_22'])>@startMarker('output', 'sdoc-2e28_22o1'){!! trans('docs.tag_directives.s6.rules.r2.desc') !!}@endMarker('output', 'sdoc-2e28_22o1')</span>
                    <b @class([$__VIEW_ID__ . '-sdoc-2e28_23'])>{{ trans('docs.tag_directives.s6.rules.r2.badge') }}</b>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e28_3'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e28_31', 'dt-key'])>@startMarker('output', 'sdoc-2e28_31o1'){!! trans('docs.tag_directives.s6.rules.r3.key') !!}@endMarker('output', 'sdoc-2e28_31o1')</div>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e28_32'])>@startMarker('output', 'sdoc-2e28_32o1'){!! trans('docs.tag_directives.s6.rules.r3.desc') !!}@endMarker('output', 'sdoc-2e28_32o1')</span>
                    <b @class([$__VIEW_ID__ . '-sdoc-2e28_33'])>{{ trans('docs.tag_directives.s6.rules.r3.badge') }}</b>
                </div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e28_4'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2e28_41', 'dt-key'])>@startMarker('output', 'sdoc-2e28_41o1'){!! trans('docs.tag_directives.s6.rules.r4.key') !!}@endMarker('output', 'sdoc-2e28_41o1')</div>
                    <span @class([$__VIEW_ID__ . '-sdoc-2e28_42'])>@startMarker('output', 'sdoc-2e28_42o1'){!! trans('docs.tag_directives.s6.rules.r4.desc') !!}@endMarker('output', 'sdoc-2e28_42o1')</span>
                    <b @class([$__VIEW_ID__ . '-sdoc-2e28_43'])>{{ trans('docs.tag_directives.s6.rules.r4.badge') }}</b>
                </div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e29_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e29_1'])>{{ trans('docs.tag_directives.s7.kicker') }}</span> {{ trans('docs.tag_directives.s7.sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e30_'])>{{ trans('docs.tag_directives.s7.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e31_'])>{{ trans('docs.tag_directives.s7.desc') }}</p>

            <div @class([$__VIEW_ID__ . '-sdoc-2e32_', 'ov-note']) @attr(['style' => 'margin-top: 16px; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e32_1'])>
                    @startMarker('output', 'sdoc-2e32_1o1'){!! trans('docs.tag_directives.s7.demo_note') !!}@endMarker('output', 'sdoc-2e32_1o1')
                </div>
                <a @class([$__VIEW_ID__ . '-sdoc-2e32_2', 'button', 'button-primary']) @attr(['href' => site_url('examples/tag-directives'), 'style' => 'white-space: nowrap;'])>{{ trans('docs.tag_directives.s7.demo_btn') }}</a>
            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/reactivity')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.tag_directives.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.tag_directives.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.tag_directives.next.button') }}</span>
        </a>
    @endblock
