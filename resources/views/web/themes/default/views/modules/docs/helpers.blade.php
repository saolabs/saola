
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.helpers.meta.title'))
    @section('meta:description', trans('docs.helpers.meta.description'))
    @section('meta:keywords', trans('docs.helpers.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>14</span> {{ trans('docs.helpers.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>@startMarker('output', 'sdoc-112o1'){!! trans('docs.helpers.hero.title') !!}@endMarker('output', 'sdoc-112o1')</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>{{ trans('docs.helpers.hero.desc') }}</p>
                <dl @class([$__VIEW_ID__ . '-sdoc-122'])><div @class([$__VIEW_ID__ . '-sdoc-1221'])><dt @class([$__VIEW_ID__ . '-sdoc-12211'])>{{ trans('docs.helpers.stats.both') }}</dt><dd @class([$__VIEW_ID__ . '-sdoc-12212'])>52</dd></div><div @class([$__VIEW_ID__ . '-sdoc-1222'])><dt @class([$__VIEW_ID__ . '-sdoc-12221'])>{{ trans('docs.helpers.stats.disparity') }}</dt><dd @class([$__VIEW_ID__ . '-sdoc-12222'])>41</dd></div></dl>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>{{ trans('docs.helpers.kicker1') }}</span> {{ trans('docs.helpers.kicker1_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.helpers.title1') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>{{ trans('docs.helpers.desc1') }}</p>
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'code-window', 'code-window-dark'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241', 'window-bar'])><span @class([$__VIEW_ID__ . '-sdoc-2411'])>{{ trans('docs.helpers.box_tag') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2412'])>{{ trans('docs.helpers.box_title') }}</b></div>
                <pre @class([$__VIEW_ID__ . '-sdoc-242'])><code @class([$__VIEW_ID__ . '-sdoc-2421'])><span @class([$__VIEW_ID__ . '-sdoc-24211', 'code-line'])>&lt;p&gt;&#123;&#123; number_format(total) &#125;&#125;&lt;/p&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-24212', 'code-line', 'code-gap'])></span><span @class([$__VIEW_ID__ . '-sdoc-24213', 'code-line', 'code-indent-1'])>├─ blade  →  &#123;&#123; number_format($total) &#125;&#125;        (hàm builtin của PHP)</span><span @class([$__VIEW_ID__ . '-sdoc-24214', 'code-line', 'code-indent-1'])>└─ js     →  App.Helper.number_format(total)   (method của HelperService)</span></code></pre>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-25', 'ov-note', 'ov-note--warn'])>
                @startMarker('output', 'sdoc-25o1'){!! trans('docs.helpers.consequence') !!}@endMarker('output', 'sdoc-25o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-26', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-261'])>{{ trans('docs.helpers.kicker2') }}</span> {{ trans('docs.helpers.kicker2_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-27'])>{{ trans('docs.helpers.title2') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-28'])>@startMarker('output', 'sdoc-28o1'){!! trans('docs.helpers.desc2') !!}@endMarker('output', 'sdoc-28o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-29', 'ov-tags'])>
                <span @class([$__VIEW_ID__ . '-sdoc-291', 'ov-tag'])>count</span><span @class([$__VIEW_ID__ . '-sdoc-292', 'ov-tag'])>strlen</span><span @class([$__VIEW_ID__ . '-sdoc-293', 'ov-tag'])>substr</span><span @class([$__VIEW_ID__ . '-sdoc-294', 'ov-tag'])>trim</span><span @class([$__VIEW_ID__ . '-sdoc-295', 'ov-tag'])>ltrim</span><span @class([$__VIEW_ID__ . '-sdoc-296', 'ov-tag'])>rtrim</span><span @class([$__VIEW_ID__ . '-sdoc-297', 'ov-tag'])>strtolower</span><span @class([$__VIEW_ID__ . '-sdoc-298', 'ov-tag'])>strtoupper</span><span @class([$__VIEW_ID__ . '-sdoc-299', 'ov-tag'])>ucfirst</span><span @class([$__VIEW_ID__ . '-sdoc-29e10_', 'ov-tag'])>lcfirst</span><span @class([$__VIEW_ID__ . '-sdoc-29e11_', 'ov-tag'])>str_replace</span><span @class([$__VIEW_ID__ . '-sdoc-29e12_', 'ov-tag'])>explode</span><span @class([$__VIEW_ID__ . '-sdoc-29e13_', 'ov-tag'])>implode</span><span @class([$__VIEW_ID__ . '-sdoc-29e14_', 'ov-tag'])>number_format</span>
                <span @class([$__VIEW_ID__ . '-sdoc-29e15_', 'ov-tag'])>abs</span><span @class([$__VIEW_ID__ . '-sdoc-29e16_', 'ov-tag'])>min</span><span @class([$__VIEW_ID__ . '-sdoc-29e17_', 'ov-tag'])>max</span><span @class([$__VIEW_ID__ . '-sdoc-29e18_', 'ov-tag'])>ceil</span><span @class([$__VIEW_ID__ . '-sdoc-29e19_', 'ov-tag'])>floor</span><span @class([$__VIEW_ID__ . '-sdoc-29e20_', 'ov-tag'])>round</span><span @class([$__VIEW_ID__ . '-sdoc-29e21_', 'ov-tag'])>sqrt</span>
                <span @class([$__VIEW_ID__ . '-sdoc-29e22_', 'ov-tag'])>is_array</span><span @class([$__VIEW_ID__ . '-sdoc-29e23_', 'ov-tag'])>is_null</span><span @class([$__VIEW_ID__ . '-sdoc-29e24_', 'ov-tag'])>is_numeric</span><span @class([$__VIEW_ID__ . '-sdoc-29e25_', 'ov-tag'])>is_string</span><span @class([$__VIEW_ID__ . '-sdoc-29e26_', 'ov-tag'])>isset</span><span @class([$__VIEW_ID__ . '-sdoc-29e27_', 'ov-tag'])>empty</span>
                <span @class([$__VIEW_ID__ . '-sdoc-29e28_', 'ov-tag'])>in_array</span><span @class([$__VIEW_ID__ . '-sdoc-29e29_', 'ov-tag'])>array_key_exists</span><span @class([$__VIEW_ID__ . '-sdoc-29e30_', 'ov-tag'])>array_merge</span><span @class([$__VIEW_ID__ . '-sdoc-29e31_', 'ov-tag'])>array_push</span><span @class([$__VIEW_ID__ . '-sdoc-29e32_', 'ov-tag'])>array_pop</span><span @class([$__VIEW_ID__ . '-sdoc-29e33_', 'ov-tag'])>array_unique</span>
                <span @class([$__VIEW_ID__ . '-sdoc-29e34_', 'ov-tag'])>json_encode</span><span @class([$__VIEW_ID__ . '-sdoc-29e35_', 'ov-tag'])>json_decode</span><span @class([$__VIEW_ID__ . '-sdoc-29e36_', 'ov-tag'])>md5</span><span @class([$__VIEW_ID__ . '-sdoc-29e37_', 'ov-tag'])>sha1</span><span @class([$__VIEW_ID__ . '-sdoc-29e38_', 'ov-tag'])>base64_encode</span><span @class([$__VIEW_ID__ . '-sdoc-29e39_', 'ov-tag'])>base64_decode</span>
                <span @class([$__VIEW_ID__ . '-sdoc-29e40_', 'ov-tag'])>date</span><span @class([$__VIEW_ID__ . '-sdoc-29e41_', 'ov-tag'])>time</span><span @class([$__VIEW_ID__ . '-sdoc-29e42_', 'ov-tag'])>mktime</span><span @class([$__VIEW_ID__ . '-sdoc-29e43_', 'ov-tag'])>strtotime</span><span @class([$__VIEW_ID__ . '-sdoc-29e44_', 'ov-tag'])>now</span><span @class([$__VIEW_ID__ . '-sdoc-29e45_', 'ov-tag'])>today</span>
                <span @class([$__VIEW_ID__ . '-sdoc-29e46_', 'ov-tag'])>collect</span><span @class([$__VIEW_ID__ . '-sdoc-29e47_', 'ov-tag'])>href</span><span @class([$__VIEW_ID__ . '-sdoc-29e48_', 'ov-tag'])>asset</span><span @class([$__VIEW_ID__ . '-sdoc-29e49_', 'ov-tag'])>url</span><span @class([$__VIEW_ID__ . '-sdoc-29e50_', 'ov-tag'])>old</span><span @class([$__VIEW_ID__ . '-sdoc-29e51_', 'ov-tag'])>dd</span><span @class([$__VIEW_ID__ . '-sdoc-29e52_', 'ov-tag'])>dump</span>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-2e10_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e10_o1'){!! trans('docs.helpers.href_note') !!}@endMarker('output', 'sdoc-2e10_o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e11_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e11_1'])>{{ trans('docs.helpers.kicker3') }}</span> {{ trans('docs.helpers.kicker3_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e12_'])>{{ trans('docs.helpers.title3') }}</h2>

            <p @class([$__VIEW_ID__ . '-sdoc-2e13_', 'ov-sub'])>{{ trans('docs.helpers.g1_title') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e14_'])>@startMarker('output', 'sdoc-2e14_o1'){!! trans('docs.helpers.g1_desc') !!}@endMarker('output', 'sdoc-2e14_o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e15_', 'ov-tags', 'ov-tags--warn'])>
                <span @class([$__VIEW_ID__ . '-sdoc-2e15_1', 'ov-tag'])>config</span><span @class([$__VIEW_ID__ . '-sdoc-2e15_2', 'ov-tag'])>env</span><span @class([$__VIEW_ID__ . '-sdoc-2e15_3', 'ov-tag'])>auth</span><span @class([$__VIEW_ID__ . '-sdoc-2e15_4', 'ov-tag'])>request</span><span @class([$__VIEW_ID__ . '-sdoc-2e15_5', 'ov-tag'])>response</span><span @class([$__VIEW_ID__ . '-sdoc-2e15_6', 'ov-tag'])>session</span><span @class([$__VIEW_ID__ . '-sdoc-2e15_7', 'ov-tag'])>cache</span><span @class([$__VIEW_ID__ . '-sdoc-2e15_8', 'ov-tag'])>logger</span><span @class([$__VIEW_ID__ . '-sdoc-2e15_9', 'ov-tag'])>abort</span><span @class([$__VIEW_ID__ . '-sdoc-2e15_e10_', 'ov-tag'])>redirect</span><span @class([$__VIEW_ID__ . '-sdoc-2e15_e11_', 'ov-tag'])>mix</span>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-2e16_', 'ov-note'])>
                {{ trans('docs.helpers.g1_workaround') }}
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e17_', 'ov-sub'])>{{ trans('docs.helpers.g2_title') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e18_'])>@startMarker('output', 'sdoc-2e18_o1'){!! trans('docs.helpers.g2_desc') !!}@endMarker('output', 'sdoc-2e18_o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e19_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e19_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e19_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e19_111'])>addDays</code> <code @class([$__VIEW_ID__ . '-sdoc-2e19_112'])>addHours</code> <code @class([$__VIEW_ID__ . '-sdoc-2e19_113'])>addMinutes</code><br @class([$__VIEW_ID__ . '-sdoc-2e19_114'])><code @class([$__VIEW_ID__ . '-sdoc-2e19_115'])>subDays</code> <code @class([$__VIEW_ID__ . '-sdoc-2e19_116'])>subHours</code> <code @class([$__VIEW_ID__ . '-sdoc-2e19_117'])>subMinutes</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e19_12'])>{{ trans('docs.helpers.g2_carbon_1') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e19_13'])>{{ trans('docs.helpers.tag_datetime') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e19_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e19_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e19_211'])>diffInDays</code> <code @class([$__VIEW_ID__ . '-sdoc-2e19_212'])>diffInHours</code><br @class([$__VIEW_ID__ . '-sdoc-2e19_213'])><code @class([$__VIEW_ID__ . '-sdoc-2e19_214'])>diffInMinutes</code> <code @class([$__VIEW_ID__ . '-sdoc-2e19_215'])>diffInSeconds</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e19_22'])>{{ trans('docs.helpers.g2_carbon_2') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e19_23'])>{{ trans('docs.helpers.tag_datetime') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e19_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e19_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e19_311'])>formatDate</code> <code @class([$__VIEW_ID__ . '-sdoc-2e19_312'])>formatNumber</code> <code @class([$__VIEW_ID__ . '-sdoc-2e19_313'])>formatCurrency</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e19_32'])>@startMarker('output', 'sdoc-2e19_32o1'){!! trans('docs.helpers.g2_format_snake') !!}@endMarker('output', 'sdoc-2e19_32o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e19_33'])>{{ trans('docs.helpers.tag_format') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e19_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e19_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e19_411'])>slug</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e19_42'])>@startMarker('output', 'sdoc-2e19_42o1'){!! trans('docs.helpers.g2_slug') !!}@endMarker('output', 'sdoc-2e19_42o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e19_43'])>{{ trans('docs.helpers.tag_string') }}</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e19_5'])><div @class([$__VIEW_ID__ . '-sdoc-2e19_51', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e19_511'])>truncate</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e19_52'])>@startMarker('output', 'sdoc-2e19_52o1'){!! trans('docs.helpers.g2_truncate') !!}@endMarker('output', 'sdoc-2e19_52o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e19_53'])>{{ trans('docs.helpers.tag_string') }}</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e20_', 'ov-sub'])>{{ trans('docs.helpers.g3_title') }}</p>
            <p @class([$__VIEW_ID__ . '-sdoc-2e21_'])>@startMarker('output', 'sdoc-2e21_o1'){!! trans('docs.helpers.g3_desc') !!}@endMarker('output', 'sdoc-2e21_o1')</p>
            <div @class([$__VIEW_ID__ . '-sdoc-2e22_', 'ov-tags', 'ov-tags--warn'])>
                <span @class([$__VIEW_ID__ . '-sdoc-2e22_1', 'ov-tag'])>isMobile</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_2', 'ov-tag'])>isTablet</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_3', 'ov-tag'])>isDesktop</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_4', 'ov-tag'])>getDeviceType</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_5', 'ov-tag'])>scrollTo</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_6', 'ov-tag'])>copyToClipboard</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_7', 'ov-tag'])>isInViewport</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_8', 'ov-tag'])>getUrlParams</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_9', 'ov-tag'])>buildUrl</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_e10_', 'ov-tag'])>updateTitle</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_e11_', 'ov-tag'])>updateDescription</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_e12_', 'ov-tag'])>updateKeywords</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_e13_', 'ov-tag'])>format</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_e14_', 'ov-tag'])>parse</span><span @class([$__VIEW_ID__ . '-sdoc-2e22_e15_', 'ov-tag'])>createFromFormat</span>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-2e23_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e23_o1'){!! trans('docs.helpers.g3_workaround') !!}@endMarker('output', 'sdoc-2e23_o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e24_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e24_1'])>{{ trans('docs.helpers.kicker4') }}</span> {{ trans('docs.helpers.kicker4_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e25_'])>@startMarker('output', 'sdoc-2e25_o1'){!! trans('docs.helpers.title4') !!}@endMarker('output', 'sdoc-2e25_o1')</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e26_'])>@startMarker('output', 'sdoc-2e26_o1'){!! trans('docs.helpers.desc4') !!}@endMarker('output', 'sdoc-2e26_o1')</p>
            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
<p>{{ collect(orders).where('status', 'paid').sum('total') }}</p>
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "SAO", 'title' => "modules/report/index.sao", 'lang' => "html", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')
            <div @class([$__VIEW_ID__ . '-sdoc-2e27_', 'ov-tags'])>
                <span @class([$__VIEW_ID__ . '-sdoc-2e27_1', 'ov-tag'])>map</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_2', 'ov-tag'])>filter</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_3', 'ov-tag'])>reject</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_4', 'ov-tag'])>reduce</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_5', 'ov-tag'])>each</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_6', 'ov-tag'])>pluck</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_7', 'ov-tag'])>where</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_8', 'ov-tag'])>whereIn</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_9', 'ov-tag'])>whereNotIn</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e10_', 'ov-tag'])>first</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e11_', 'ov-tag'])>last</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e12_', 'ov-tag'])>sum</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e13_', 'ov-tag'])>avg</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e14_', 'ov-tag'])>min</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e15_', 'ov-tag'])>max</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e16_', 'ov-tag'])>count</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e17_', 'ov-tag'])>sortBy</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e18_', 'ov-tag'])>sortByDesc</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e19_', 'ov-tag'])>groupBy</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e20_', 'ov-tag'])>keyBy</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e21_', 'ov-tag'])>unique</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e22_', 'ov-tag'])>flatten</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e23_', 'ov-tag'])>chunk</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e24_', 'ov-tag'])>take</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e25_', 'ov-tag'])>skip</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e26_', 'ov-tag'])>merge</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e27_', 'ov-tag'])>reverse</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e28_', 'ov-tag'])>values</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e29_', 'ov-tag'])>keys</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e30_', 'ov-tag'])>contains</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e31_', 'ov-tag'])>isEmpty</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e32_', 'ov-tag'])>isNotEmpty</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e33_', 'ov-tag'])>toArray</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e34_', 'ov-tag'])>join</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e35_', 'ov-tag'])>tap</span><span @class([$__VIEW_ID__ . '-sdoc-2e27_e36_', 'ov-tag'])>pipe</span>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e28_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e28_1'])>{{ trans('docs.helpers.kicker5') }}</span> {{ trans('docs.helpers.kicker5_sub') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e29_'])>{{ trans('docs.helpers.title5') }}</h2>
            <ul @class([$__VIEW_ID__ . '-sdoc-2e30_', 'check-list'])>
                <li @class([$__VIEW_ID__ . '-sdoc-2e30_1'])>@startMarker('output', 'sdoc-2e30_1o1'){!! trans('docs.helpers.rule1') !!}@endMarker('output', 'sdoc-2e30_1o1')</li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e30_2'])>@startMarker('output', 'sdoc-2e30_2o1'){!! trans('docs.helpers.rule2') !!}@endMarker('output', 'sdoc-2e30_2o1')</li>
                <li @class([$__VIEW_ID__ . '-sdoc-2e30_3'])>{{ trans('docs.helpers.rule3') }}</li>
            </ul>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/runtime')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.helpers.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.helpers.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.helpers.next.button') }}</span>
        </a>
    @endblock
