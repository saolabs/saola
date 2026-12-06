
@useState($clientMode, 'browser')
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-window' => $__component__ . 'code-window']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('docs.response.meta.title'))
    @section('meta:description', trans('docs.response.meta.description'))
    @section('meta:keywords', trans('docs.response.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>11</span> {{ trans('docs.response.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('docs.response.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('docs.response.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'doc-body'])>
            <p @class([$__VIEW_ID__ . '-sdoc-21', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-211'])>OUTPUTS</span> {{ trans('docs.response.s1.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-22'])>{{ trans('docs.response.s1.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-23'])>@startMarker('output', 'sdoc-23o1'){!! trans('docs.response.s1.desc') !!}@endMarker('output', 'sdoc-23o1')</p>
            @startMarker('component', 'sdoc-2c1')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@verbatim
class RosterController extends WebController
{
    protected $module = 'roster';

    public function index()
    {
        return $this->response([]);
    }
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_0'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/Roster/Http/Controllers/Web/RosterController.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__0_content])
@endMarker('component', 'sdoc-2c1')
            <div @class([$__VIEW_ID__ . '-sdoc-24', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-241'])><div @class([$__VIEW_ID__ . '-sdoc-2411', 'dt-key'])>Browser</div><span @class([$__VIEW_ID__ . '-sdoc-2412'])>@startMarker('output', 'sdoc-2412o1'){!! trans('docs.response.s1.browser') !!}@endMarker('output', 'sdoc-2412o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2413'])>view</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-242'])><div @class([$__VIEW_ID__ . '-sdoc-2421', 'dt-key'])>Fetch / API</div><span @class([$__VIEW_ID__ . '-sdoc-2422'])>@startMarker('output', 'sdoc-2422o1'){!! trans('docs.response.s1.api') !!}@endMarker('output', 'sdoc-2422o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2423'])>json</b></div>
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-25', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-251'])>SIMULATOR</span> {{ trans('docs.response.demo.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-26'])>{{ trans('docs.response.demo.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-27'])>@startMarker('output', 'sdoc-27o1'){!! trans('docs.response.demo.desc') !!}@endMarker('output', 'sdoc-27o1')</p>

            <div @class([$__VIEW_ID__ . '-sdoc-28', 'ov-card']) @attr(['style' => 'margin-bottom: 2.5rem; border-color: var(--primary, #0284c7); padding: 1.5rem;'])>
                <div @class([$__VIEW_ID__ . '-sdoc-281']) @attr(['style' => 'display: flex; gap: 0.5rem; margin-bottom: 1.25rem; flex-wrap: wrap;'])>
                    <button @class([$__VIEW_ID__ . '-sdoc-2811', 'button', 'button-sm', 'button-primary'=> $clientMode === 'browser']) @attr(['type' => 'button'])>
                        {{ trans('docs.response.demo.btn_browser') }}
                    </button>
                    <button @class([$__VIEW_ID__ . '-sdoc-2812', 'button', 'button-sm', 'button-primary'=> $clientMode === 'spa']) @attr(['type' => 'button'])>
                        {{ trans('docs.response.demo.btn_spa') }}
                    </button>
                    <button @class([$__VIEW_ID__ . '-sdoc-2813', 'button', 'button-sm', 'button-primary'=> $clientMode === 'api']) @attr(['type' => 'button'])>
                        {{ trans('docs.response.demo.btn_api') }}
                    </button>
                </div>

                @startMarker('reactive', 'sdoc-28r1', ['stateKey' => ['clientMode'], 'type' => 'if'])
                @if($clientMode === 'browser')
<div @class([$__VIEW_ID__ . '-sdoc-28r1k11'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-28r1k111']) @attr(['style' => 'background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; padding: 1rem; margin-bottom: 1rem;'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28r1k1111']) @attr(['style' => 'color: #38bdf8; font-family: monospace; font-size: 0.85rem; margin-bottom: 0.5rem; font-weight: 600;'])>{{ trans('docs.response.demo.headers_browser') }}</div>
                        <pre @class([$__VIEW_ID__ . '-sdoc-28r1k1112']) @attr(['style' => 'margin: 0; font-size: 0.82rem; color: #94a3b8; font-family: monospace; white-space: pre-wrap;'])>GET /products/42 HTTP/1.1
Host: saola.test
Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8
User-Agent: Mozilla/5.0 ... Chrome/128.0</pre>
                    </div>
                    <div @class([$__VIEW_ID__ . '-sdoc-28r1k112']) @attr(['style' => 'background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 8px; padding: 1rem;'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28r1k1121']) @attr(['style' => 'color: #34d399; font-family: monospace; font-size: 0.85rem; margin-bottom: 0.5rem; font-weight: 600;'])>{{ trans('docs.response.demo.res_browser') }}</div>
                        <pre @class([$__VIEW_ID__ . '-sdoc-28r1k1122']) @attr(['style' => 'margin: 0; font-size: 0.82rem; color: #cbd5e1; font-family: monospace; white-space: pre-wrap;'])>HTTP/1.1 200 OK
Content-Type: text/html; charset=UTF-8

&lt;!DOCTYPE html&gt;
&lt;html lang="vi"&gt;
  &lt;head&gt;&lt;title&gt;{{ trans('docs.response.demo.sample_product_title') }}&lt;/title&gt;&lt;/head&gt;
  &lt;body&gt;
    &lt;div id="app"&gt;
      &lt;!--s:v:web.products.show-s--&gt;
      &lt;div class="product-detail"&gt;
        &lt;h1&gt;{{ trans('docs.response.demo.sample_product') }}&lt;/h1&gt;
        &lt;span class="badge"&gt;120.00 USD&lt;/span&gt;
      &lt;/div&gt;
      &lt;!--s:v:web.products.show-e--&gt;
    &lt;/div&gt;
  &lt;/body&gt;
&lt;/html&gt;</pre>
                    </div>
                </div>
                @elseif($clientMode === 'spa')
<div @class([$__VIEW_ID__ . '-sdoc-28r1k21'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-28r1k211']) @attr(['style' => 'background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; padding: 1rem; margin-bottom: 1rem;'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28r1k2111']) @attr(['style' => 'color: #38bdf8; font-family: monospace; font-size: 0.85rem; margin-bottom: 0.5rem; font-weight: 600;'])>{{ trans('docs.response.demo.headers_spa') }}</div>
                        <pre @class([$__VIEW_ID__ . '-sdoc-28r1k2112']) @attr(['style' => 'margin: 0; font-size: 0.82rem; color: #94a3b8; font-family: monospace; white-space: pre-wrap;'])>GET /products/42 HTTP/1.1
Host: saola.test
Accept: application/json
X-Requested-With: XMLHttpRequest
X-Saola-Navigation: true</pre>
                    </div>
                    <div @class([$__VIEW_ID__ . '-sdoc-28r1k212']) @attr(['style' => 'background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 8px; padding: 1rem;'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28r1k2121']) @attr(['style' => 'color: #34d399; font-family: monospace; font-size: 0.85rem; margin-bottom: 0.5rem; font-weight: 600;'])>{{ trans('docs.response.demo.res_spa') }}</div>
                        <pre @class([$__VIEW_ID__ . '-sdoc-28r1k2122']) @attr(['style' => 'margin: 0; font-size: 0.82rem; color: #cbd5e1; font-family: monospace; white-space: pre-wrap;'])>HTTP/1.1 200 OK
Content-Type: application/json; charset=UTF-8

{
  "code": 200,
  "view": "web.products.show",
  "data": {
    "item": {
      "id": 42,
      "title": "{{ trans('docs.response.demo.sample_product') }}",
      "price": 120.00
    }
  },
  "meta": {
    "title": "{{ trans('docs.response.demo.sample_product_title') }}"
  }
}</pre>
                    </div>
                </div>
                @else
<div @class([$__VIEW_ID__ . '-sdoc-28r1k31'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-28r1k311']) @attr(['style' => 'background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; padding: 1rem; margin-bottom: 1rem;'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28r1k3111']) @attr(['style' => 'color: #38bdf8; font-family: monospace; font-size: 0.85rem; margin-bottom: 0.5rem; font-weight: 600;'])>{{ trans('docs.response.demo.headers_api') }}</div>
                        <pre @class([$__VIEW_ID__ . '-sdoc-28r1k3112']) @attr(['style' => 'margin: 0; font-size: 0.82rem; color: #94a3b8; font-family: monospace; white-space: pre-wrap;'])>GET /api/v1/products/42 HTTP/1.1
Host: saola.test
Accept: application/json
Authorization: Bearer saola_token_xyz</pre>
                    </div>
                    <div @class([$__VIEW_ID__ . '-sdoc-28r1k312']) @attr(['style' => 'background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 8px; padding: 1rem;'])>
                        <div @class([$__VIEW_ID__ . '-sdoc-28r1k3121']) @attr(['style' => 'color: #34d399; font-family: monospace; font-size: 0.85rem; margin-bottom: 0.5rem; font-weight: 600;'])>{{ trans('docs.response.demo.res_api') }}</div>
                        <pre @class([$__VIEW_ID__ . '-sdoc-28r1k3122']) @attr(['style' => 'margin: 0; font-size: 0.82rem; color: #cbd5e1; font-family: monospace; white-space: pre-wrap;'])>HTTP/1.1 200 OK
Content-Type: application/json; charset=UTF-8

{
  "code": 200,
  "message": "success",
  "data": {
    "item": {
      "id": 42,
      "title": "{{ trans('docs.response.demo.sample_product') }}",
      "price": 120.00
    }
  }
}</pre>
                    </div>
                </div>
@endif
@endMarker('reactive', 'sdoc-28r1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-29', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-291'])>RESOLUTION</span> {{ trans('docs.response.s2.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e10_'])>{{ trans('docs.response.s2.title') }}</h2>
            <p @class([$__VIEW_ID__ . '-sdoc-2e11_'])>@startMarker('output', 'sdoc-2e11_o1'){!! trans('docs.response.s2.desc') !!}@endMarker('output', 'sdoc-2e11_o1')</p>
            @startMarker('component', 'sdoc-2c2')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@verbatim
// 16 route /docs/* share this single method;
// view resolves by route name web.docs.{slug}
public function page()
{
    return $this->response([]);
}
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__1_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_1'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "app/Modules/Docs/.../DocsController.php", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__1_content])
@endMarker('component', 'sdoc-2c2')
            <div @class([$__VIEW_ID__ . '-sdoc-2e12_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e12_o1'){!! trans('docs.response.s2.note') !!}@endMarker('output', 'sdoc-2e12_o1')
            </div>

            <p @class([$__VIEW_ID__ . '-sdoc-2e13_', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-2e13_1'])>PARAMETERS</span> {{ trans('docs.response.s3.kicker') }}</p>
            <h2 @class([$__VIEW_ID__ . '-sdoc-2e14_'])>{{ trans('docs.response.s3.title') }}</h2>
            @startMarker('component', 'sdoc-2c3')
            @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@verbatim
$this->response(array $data = [], ?string $bladePath = null, array $options = [])
@endverbatim
@exec($__env->stopSection())
@exec($__code_window__2_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-window'].'_2'))
@include($__component__ . 'code-window', ['label' => "PHP", 'title' => "Signature", 'lang' => "php", '__ONE_CHILDREN_CONTENT__' => $__code_window__2_content])
@endMarker('component', 'sdoc-2c3')
            <div @class([$__VIEW_ID__ . '-sdoc-2e15_', 'directive-table'])>
                <div @class([$__VIEW_ID__ . '-sdoc-2e15_1'])><div @class([$__VIEW_ID__ . '-sdoc-2e15_11', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e15_111'])>$data</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e15_12'])>{{ trans('docs.response.s3.p_data') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e15_13'])>array</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e15_2'])><div @class([$__VIEW_ID__ . '-sdoc-2e15_21', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e15_211'])>$bladePath</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e15_22'])>{{ trans('docs.response.s3.p_blade') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e15_23'])>string</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e15_3'])><div @class([$__VIEW_ID__ . '-sdoc-2e15_31', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e15_311'])>status</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e15_32'])>{{ trans('docs.response.s3.p_status') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e15_33'])>option</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e15_4'])><div @class([$__VIEW_ID__ . '-sdoc-2e15_41', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e15_411'])>headers</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e15_42'])>{{ trans('docs.response.s3.p_headers') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e15_43'])>option</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e15_5'])><div @class([$__VIEW_ID__ . '-sdoc-2e15_51', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e15_511'])>forceJson</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e15_52'])>{{ trans('docs.response.s3.p_force_json') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e15_53'])>option</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e15_6'])><div @class([$__VIEW_ID__ . '-sdoc-2e15_61', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e15_611'])>forceView</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e15_62'])>{{ trans('docs.response.s3.p_force_view') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e15_63'])>option</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e15_7'])><div @class([$__VIEW_ID__ . '-sdoc-2e15_71', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e15_711'])>includeView</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e15_72'])>{{ trans('docs.response.s3.p_include_view') }}</span><b @class([$__VIEW_ID__ . '-sdoc-2e15_73'])>option</b></div>
                <div @class([$__VIEW_ID__ . '-sdoc-2e15_8'])><div @class([$__VIEW_ID__ . '-sdoc-2e15_81', 'dt-key'])><code @class([$__VIEW_ID__ . '-sdoc-2e15_811'])>jsonOptions</code></div><span @class([$__VIEW_ID__ . '-sdoc-2e15_82'])>@startMarker('output', 'sdoc-2e15_82o1'){!! trans('docs.response.s3.p_json_opt') !!}@endMarker('output', 'sdoc-2e15_82o1')</span><b @class([$__VIEW_ID__ . '-sdoc-2e15_83'])>option</b></div>
            </div>
            <p @class([$__VIEW_ID__ . '-sdoc-2e16_'])>@startMarker('output', 'sdoc-2e16_o1'){!! trans('docs.response.s3.note_wants') !!}@endMarker('output', 'sdoc-2e16_o1')</p>

            <p @class([$__VIEW_ID__ . '-sdoc-2e17_', 'ov-note'])>
                @startMarker('output', 'sdoc-2e17_o1'){!! trans('docs.response.s3.note_model') !!}@endMarker('output', 'sdoc-2e17_o1')
            </p>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs/core-kit')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('docs.response.next.label') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('docs.response.next.title') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('docs.response.next.button') }}</span>
        </a>
    @endblock
