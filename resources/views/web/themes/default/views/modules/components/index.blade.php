
@useState($count, 0)
@useState($name, 'Saola')
@useState($agree, true)
@useState($tone, 'sky')
@useState($textSize, 'md')
@useState($status, 'ready')
@useState($runtime, 'blade')
@useState($items, [
        [ 'id'=> 1, 'label'=> 'Blade SSR' ],
        [ 'id'=> 2, 'label'=> 'Hydrate' ],
        [ 'id'=> 3, 'label'=> 'SPA takeover' ]
    ])
@useState($nextId, 4)
@useState($draft, '')
@useState($visible, true)
@useState($locked, false)
@useState($clicks, 0)
@useState($onceLeft, 1)
@useState($selfHits, 0)
@useState($price, 120)
@useState($qty, 2)
@exec($__ONE_COMPONENT_REGISTRY__ = ['statcard' => $__module__ . 'components.statcard']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . "docs")
    @section('meta:title', trans('site.components_page.meta.title'))
    @section('meta:description', trans('site.components_page.meta.description'))
    @section('meta:keywords', trans('site.components_page.meta.keywords'))
    @block('doc')
        <header @class([$__VIEW_ID__ . '-sdoc-1', 'page-hero'])>
            <div @class([$__VIEW_ID__ . '-sdoc-11'])>
                <p @class([$__VIEW_ID__ . '-sdoc-111', 'kicker'])><span @class([$__VIEW_ID__ . '-sdoc-1111'])>10</span> {{ trans('site.components_page.hero.kicker') }}</p>
                <h1 @class([$__VIEW_ID__ . '-sdoc-112'])>{{ trans('site.components_page.hero.title') }}</h1>
            </div>
            <div @class([$__VIEW_ID__ . '-sdoc-12', 'page-hero-aside'])>
                <p @class([$__VIEW_ID__ . '-sdoc-121'])>@startMarker('output', 'sdoc-121o1'){!! trans('site.components_page.hero.desc') !!}@endMarker('output', 'sdoc-121o1')</p>
            </div>
        </header>

        <div @class([$__VIEW_ID__ . '-sdoc-2', 'cmp-page'])>
            <div @class([$__VIEW_ID__ . '-sdoc-21', 'cmp-groups'])>

                <section @class([$__VIEW_ID__ . '-sdoc-211', 'cmp-group'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2111', 'cmp-group-head'])>
                        <h2 @class([$__VIEW_ID__ . '-sdoc-21111'])>{{ trans('site.components_page.groups.g1.title') }}</h2>
                        <p @class([$__VIEW_ID__ . '-sdoc-21112'])>{{ trans('site.components_page.groups.g1.desc') }}</p>
                    </div>
                    <div @class([$__VIEW_ID__ . '-sdoc-2112', 'cmp-list'])>

                        <article @class([$__VIEW_ID__ . '-sdoc-21121', 'cmp-item'])>
                            <div @class([$__VIEW_ID__ . '-sdoc-211211', 'cmp-head'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112111'])>
                                    <h3 @class([$__VIEW_ID__ . '-sdoc-21121111'])>@startMarker('output', 'sdoc-21121111o1'){{ trans('site.components_page.items.counter.title') }}@endMarker('output', 'sdoc-21121111o1')</h3>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21121112'])>@startMarker('output', 'sdoc-21121112o1'){{ trans('site.components_page.items.counter.desc') }}@endMarker('output', 'sdoc-21121112o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112112', 'ov-tags'])><span @class([$__VIEW_ID__ . '-sdoc-21121121', 'ov-tag', 'ov-tag--brand'])>&#64;states</span><span @class([$__VIEW_ID__ . '-sdoc-21121122', 'ov-tag'])>&#64;click</span></div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sdoc-211212', 'cmp-body'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112121', 'cmp-preview'])>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21121211', 'cmp-num'])>@startMarker('output', 'sdoc-21121211o1'){{ $count }}@endMarker('output', 'sdoc-21121211o1')</div>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21121212', 'cmp-row'])>
                                        <button @class([$__VIEW_ID__ . '-sdoc-211212121'])>−</button>
                                        <button @class([$__VIEW_ID__ . '-sdoc-211212122', 'is-primary'])>+</button>
                                        <button @class([$__VIEW_ID__ . '-sdoc-211212123'])>@startMarker('output', 'sdoc-211212123o1'){{ trans('site.components_page.items.counter.reset') }}@endMarker('output', 'sdoc-211212123o1')</button>
                                    </div>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112122', 'cmp-source'])>
                                    <pre @class([$__VIEW_ID__ . '-sdoc-21121221'])><code @class([$__VIEW_ID__ . '-sdoc-211212211'])><span @class([$__VIEW_ID__ . '-sdoc-2112122111', 'code-line'])>&#64;states({ count: 0 })</span><span @class([$__VIEW_ID__ . '-sdoc-2112122112', 'code-line'])></span><span @class([$__VIEW_ID__ . '-sdoc-2112122113', 'code-line'])>&lt;div&gt;<span @class([$__VIEW_ID__ . '-sdoc-21121221131', 'mustache-token'])>count</span>&lt;/div&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2112122114', 'code-line'])>&lt;button &#64;click(setCount(count + 1))&gt;+&lt;/button&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2112122115', 'code-line'])>&lt;button &#64;click(setCount(0))&gt;Reset&lt;/button&gt;</span></code></pre>
                                </div>
                            </div>
                        </article>

                        <article @class([$__VIEW_ID__ . '-sdoc-21122', 'cmp-item'])>
                            <div @class([$__VIEW_ID__ . '-sdoc-211221', 'cmp-head'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112211'])>
                                    <h3 @class([$__VIEW_ID__ . '-sdoc-21122111'])>@startMarker('output', 'sdoc-21122111o1'){{ trans('site.components_page.items.modifier.title') }}@endMarker('output', 'sdoc-21122111o1')</h3>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21122112'])>@startMarker('output', 'sdoc-21122112o1'){!! trans('site.components_page.items.modifier.desc') !!}@endMarker('output', 'sdoc-21122112o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112212', 'ov-tags'])><span @class([$__VIEW_ID__ . '-sdoc-21122121', 'ov-tag', 'ov-tag--brand'])>.once</span><span @class([$__VIEW_ID__ . '-sdoc-21122122', 'ov-tag', 'ov-tag--brand'])>.self</span><span @class([$__VIEW_ID__ . '-sdoc-21122123', 'ov-tag'])>.stop</span></div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sdoc-211222', 'cmp-body'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112221', 'cmp-preview'])>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21122211', 'cmp-row'])>
                                        <button @class([$__VIEW_ID__ . '-sdoc-211222111'])>@startMarker('output', 'sdoc-211222111o1'){{ trans('site.components_page.items.modifier.btn_once') }}@endMarker('output', 'sdoc-211222111o1')</button>
                                        <span @class([$__VIEW_ID__ . '-sdoc-211222112', 'cmp-chip', 'cmp-chip--slate'])>@startMarker('output', 'sdoc-211222112o1'){{ trans('site.components_page.items.modifier.remaining') }}@endMarker('output', 'sdoc-211222112o1') @startMarker('output', 'sdoc-211222112o2'){{ $onceLeft }}@endMarker('output', 'sdoc-211222112o2')</span>
                                    </div>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21122212', 'cmp-box'])>
                                        @startMarker('output', 'sdoc-21122212o1'){{ trans('site.components_page.items.modifier.click_bg') }}@endMarker('output', 'sdoc-21122212o1')
                                        <button @class([$__VIEW_ID__ . '-sdoc-211222121'])>@startMarker('output', 'sdoc-211222121o1'){{ trans('site.components_page.items.modifier.btn_inside') }}@endMarker('output', 'sdoc-211222121o1')</button>
                                        @startMarker('output', 'sdoc-21122212o2'){{ trans('site.components_page.items.modifier.click_no') }}@endMarker('output', 'sdoc-21122212o2')
                                    </div>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21122213', 'cmp-note'])>@startMarker('output', 'sdoc-21122213o1'){{ trans('site.components_page.items.modifier.note_bg') }}@endMarker('output', 'sdoc-21122213o1'): @startMarker('output', 'sdoc-21122213o2'){{ $selfHits }}@endMarker('output', 'sdoc-21122213o2') · @startMarker('output', 'sdoc-21122213o3'){{ trans('site.components_page.items.modifier.note_btn') }}@endMarker('output', 'sdoc-21122213o3'): @startMarker('output', 'sdoc-21122213o4'){{ $clicks }}@endMarker('output', 'sdoc-21122213o4')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112222', 'cmp-source'])>
                                    <pre @class([$__VIEW_ID__ . '-sdoc-21122221'])><code @class([$__VIEW_ID__ . '-sdoc-211222211'])><span @class([$__VIEW_ID__ . '-sdoc-2112222111', 'code-line'])>&lt;button &#64;click.once(setOnceLeft(0))&gt;…&lt;/button&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2112222112', 'code-line'])></span><span @class([$__VIEW_ID__ . '-sdoc-2112222113', 'code-line'])>&lt;div &#64;click.self(setSelfHits(selfHits + 1))&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2112222114', 'code-line'])>  &lt;button &#64;click.stop(setClicks(clicks + 1))&gt;…&lt;/button&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2112222115', 'code-line'])>&lt;/div&gt;</span></code></pre>
                                </div>
                            </div>
                        </article>

                        <article @class([$__VIEW_ID__ . '-sdoc-21123', 'cmp-item'])>
                            <div @class([$__VIEW_ID__ . '-sdoc-211231', 'cmp-head'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112311'])>
                                    <h3 @class([$__VIEW_ID__ . '-sdoc-21123111'])>@startMarker('output', 'sdoc-21123111o1'){{ trans('site.components_page.items.derived.title') }}@endMarker('output', 'sdoc-21123111o1')</h3>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21123112'])>@startMarker('output', 'sdoc-21123112o1'){!! trans('site.components_page.items.derived.desc') !!}@endMarker('output', 'sdoc-21123112o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112312', 'ov-tags'])><span @class([$__VIEW_ID__ . '-sdoc-21123121', 'ov-tag', 'ov-tag--brand'])>output</span><span @class([$__VIEW_ID__ . '-sdoc-21123122', 'ov-tag'])>stateKeys</span></div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sdoc-211232', 'cmp-body'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112321', 'cmp-preview'])>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21123211', 'cmp-row'])>
                                        <label @class([$__VIEW_ID__ . '-sdoc-211232111'])>@startMarker('output', 'sdoc-211232111o1'){{ trans('site.components_page.items.derived.lbl_price') }}@endMarker('output', 'sdoc-211232111o1') <input @class([$__VIEW_ID__ . '-sdoc-2112321111']) @attr(['type' => 'number']) @bind($price)></label>
                                        <label @class([$__VIEW_ID__ . '-sdoc-211232112'])>@startMarker('output', 'sdoc-211232112o1'){{ trans('site.components_page.items.derived.lbl_qty') }}@endMarker('output', 'sdoc-211232112o1') <input @class([$__VIEW_ID__ . '-sdoc-2112321121']) @attr(['type' => 'number']) @bind($qty)></label>
                                    </div>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21123212', 'cmp-out'])>@startMarker('output', 'sdoc-21123212o1'){{ trans('site.components_page.items.derived.out_total') }}@endMarker('output', 'sdoc-21123212o1') @startMarker('output', 'sdoc-21123212o2'){{ $price * $qty }}@endMarker('output', 'sdoc-21123212o2')</div>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2112322', 'cmp-source'])>
                                    <pre @class([$__VIEW_ID__ . '-sdoc-21123221'])><code @class([$__VIEW_ID__ . '-sdoc-211232211'])><span @class([$__VIEW_ID__ . '-sdoc-2112322111', 'code-line'])>&#64;states({ price: 120, qty: 2 })</span><span @class([$__VIEW_ID__ . '-sdoc-2112322112', 'code-line'])></span><span @class([$__VIEW_ID__ . '-sdoc-2112322113', 'code-line'])>&lt;input type="number" &#64;bind(price)&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2112322114', 'code-line'])>&lt;input type="number" &#64;bind(qty)&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2112322115', 'code-line'])>&lt;div&gt;Thành tiền: <span @class([$__VIEW_ID__ . '-sdoc-21123221151', 'mustache-token'])>price * qty</span>&lt;/div&gt;</span></code></pre>
                                </div>
                            </div>
                        </article>

                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-sdoc-212', 'cmp-group'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2121', 'cmp-group-head'])>
                        <h2 @class([$__VIEW_ID__ . '-sdoc-21211'])>{{ trans('site.components_page.groups.g2.title') }}</h2>
                        <p @class([$__VIEW_ID__ . '-sdoc-21212'])>{{ trans('site.components_page.groups.g2.desc') }}</p>
                    </div>
                    <div @class([$__VIEW_ID__ . '-sdoc-2122', 'cmp-list'])>

                        <article @class([$__VIEW_ID__ . '-sdoc-21221', 'cmp-item'])>
                            <div @class([$__VIEW_ID__ . '-sdoc-212211', 'cmp-head'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2122111'])>
                                    <h3 @class([$__VIEW_ID__ . '-sdoc-21221111'])>@startMarker('output', 'sdoc-21221111o1'){{ trans('site.components_page.items.text_input.title') }}@endMarker('output', 'sdoc-21221111o1')</h3>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21221112'])>@startMarker('output', 'sdoc-21221112o1'){{ trans('site.components_page.items.text_input.desc') }}@endMarker('output', 'sdoc-21221112o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2122112', 'ov-tags'])><span @class([$__VIEW_ID__ . '-sdoc-21221121', 'ov-tag', 'ov-tag--brand'])>&#64;bind</span></div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sdoc-212212', 'cmp-body'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2122121', 'cmp-preview'])>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21221211', 'cmp-row'])>
                                        <input @class([$__VIEW_ID__ . '-sdoc-212212111']) @attr(['type' => 'text', 'placeholder' => trans('site.components_page.items.text_input.ph_name')]) @bind($name)>
                                        <button @class([$__VIEW_ID__ . '-sdoc-212212112'])>@startMarker('output', 'sdoc-212212112o1'){{ trans('site.components_page.items.text_input.btn_reset') }}@endMarker('output', 'sdoc-212212112o1')</button>
                                    </div>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21221212', 'cmp-out'])>@startMarker('output', 'sdoc-21221212o1'){{ trans('site.components_page.items.text_input.out_hello') }}@endMarker('output', 'sdoc-21221212o1') @startMarker('output', 'sdoc-21221212o2'){{ $name }}@endMarker('output', 'sdoc-21221212o2').</div>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2122122', 'cmp-source'])>
                                    <pre @class([$__VIEW_ID__ . '-sdoc-21221221'])><code @class([$__VIEW_ID__ . '-sdoc-212212211'])><span @class([$__VIEW_ID__ . '-sdoc-2122122111', 'code-line'])>&#64;states({ name: 'Saola' })</span><span @class([$__VIEW_ID__ . '-sdoc-2122122112', 'code-line'])></span><span @class([$__VIEW_ID__ . '-sdoc-2122122113', 'code-line'])>&lt;input type="text" &#64;bind(name)&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2122122114', 'code-line'])>&lt;div&gt;Xin chào, <span @class([$__VIEW_ID__ . '-sdoc-21221221141', 'mustache-token'])>name</span>.&lt;/div&gt;</span></code></pre>
                                </div>
                            </div>
                        </article>

                        <article @class([$__VIEW_ID__ . '-sdoc-21222', 'cmp-item'])>
                            <div @class([$__VIEW_ID__ . '-sdoc-212221', 'cmp-head'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2122211'])>
                                    <h3 @class([$__VIEW_ID__ . '-sdoc-21222111'])>@startMarker('output', 'sdoc-21222111o1'){{ trans('site.components_page.items.select_check.title') }}@endMarker('output', 'sdoc-21222111o1')</h3>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21222112'])>@startMarker('output', 'sdoc-21222112o1'){!! trans('site.components_page.items.select_check.desc') !!}@endMarker('output', 'sdoc-21222112o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2122212', 'ov-tags'])><span @class([$__VIEW_ID__ . '-sdoc-21222121', 'ov-tag', 'ov-tag--brand'])>&#64;bind</span><span @class([$__VIEW_ID__ . '-sdoc-21222122', 'ov-tag'])>&#64;disabled</span></div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sdoc-212222', 'cmp-body'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2122221', 'cmp-preview'])>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21222211', 'cmp-row'])>
                                        <select @class([$__VIEW_ID__ . '-sdoc-212222111']) @bind($tone)>
                                            <option @class([$__VIEW_ID__ . '-sdoc-2122221111']) @attr(['value' => 'sky'])>sky</option>
                                            <option @class([$__VIEW_ID__ . '-sdoc-2122221112']) @attr(['value' => 'indigo'])>indigo</option>
                                            <option @class([$__VIEW_ID__ . '-sdoc-2122221113']) @attr(['value' => 'slate'])>slate</option>
                                        </select>
                                        <label @class([$__VIEW_ID__ . '-sdoc-212222112'])><input @class([$__VIEW_ID__ . '-sdoc-2122221121']) @attr(['type' => 'checkbox']) @bind($agree)> @startMarker('output', 'sdoc-212222112o1'){{ trans('site.components_page.items.select_check.chk_agree') }}@endMarker('output', 'sdoc-212222112o1')</label>
                                        <button @class([$__VIEW_ID__ . '-sdoc-212222113', 'is-primary']) @disabled(!$agree)>@startMarker('output', 'sdoc-212222113o1'){{ trans('site.components_page.items.select_check.btn_send') }}@endMarker('output', 'sdoc-212222113o1')</button>
                                    </div>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21222212', 'cmp-row'])>
                                        <span @class([$__VIEW_ID__ . '-sdoc-212222121', 'cmp-chip', 'cmp-chip--sky'=> $tone === 'sky', 'cmp-chip--indigo'=> $tone === 'indigo', 'cmp-chip--slate'=> $tone === 'slate'])>tone = @startMarker('output', 'sdoc-212222121o1'){{ $tone }}@endMarker('output', 'sdoc-212222121o1')</span>
                                    </div>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2122222', 'cmp-source'])>
                                    <pre @class([$__VIEW_ID__ . '-sdoc-21222221'])><code @class([$__VIEW_ID__ . '-sdoc-212222211'])><span @class([$__VIEW_ID__ . '-sdoc-2122222111', 'code-line'])>&lt;select &#64;bind(tone)&gt;…&lt;/select&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2122222112', 'code-line'])>&lt;input type="checkbox" &#64;bind(agree)&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2122222113', 'code-line'])>&lt;button &#64;disabled(!agree)&gt;Gửi&lt;/button&gt;</span></code></pre>
                                </div>
                            </div>
                        </article>

                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-sdoc-213', 'cmp-group'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2131', 'cmp-group-head'])>
                        <h2 @class([$__VIEW_ID__ . '-sdoc-21311'])>{{ trans('site.components_page.groups.g3.title') }}</h2>
                        <p @class([$__VIEW_ID__ . '-sdoc-21312'])>{{ trans('site.components_page.groups.g3.desc') }}</p>
                    </div>
                    <div @class([$__VIEW_ID__ . '-sdoc-2132', 'cmp-list'])>

                        <article @class([$__VIEW_ID__ . '-sdoc-21321', 'cmp-item'])>
                            <div @class([$__VIEW_ID__ . '-sdoc-213211', 'cmp-head'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2132111'])>
                                    <h3 @class([$__VIEW_ID__ . '-sdoc-21321111'])>@startMarker('output', 'sdoc-21321111o1'){{ trans('site.components_page.items.dyn_class.title') }}@endMarker('output', 'sdoc-21321111o1')</h3>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21321112'])>@startMarker('output', 'sdoc-21321112o1'){{ trans('site.components_page.items.dyn_class.desc') }}@endMarker('output', 'sdoc-21321112o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2132112', 'ov-tags'])><span @class([$__VIEW_ID__ . '-sdoc-21321121', 'ov-tag', 'ov-tag--brand'])>&#64;class</span></div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sdoc-213212', 'cmp-body'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2132121', 'cmp-preview'])>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21321211', 'cmp-row'])>
                                        <button @class([$__VIEW_ID__ . '-sdoc-213212111'])>@startMarker('output', 'sdoc-213212111o1'){{ trans('site.components_page.items.dyn_class.btn_sm') }}@endMarker('output', 'sdoc-213212111o1')</button>
                                        <button @class([$__VIEW_ID__ . '-sdoc-213212112'])>@startMarker('output', 'sdoc-213212112o1'){{ trans('site.components_page.items.dyn_class.btn_md') }}@endMarker('output', 'sdoc-213212112o1')</button>
                                        <button @class([$__VIEW_ID__ . '-sdoc-213212113'])>@startMarker('output', 'sdoc-213212113o1'){{ trans('site.components_page.items.dyn_class.btn_lg') }}@endMarker('output', 'sdoc-213212113o1')</button>
                                    </div>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21321212', 'cmp-box', 'txt-sm'=> $textSize === 'sm', 'txt-lg'=> $textSize === 'lg'])>@startMarker('output', 'sdoc-21321212o1'){{ trans('site.components_page.items.dyn_class.out_size') }}@endMarker('output', 'sdoc-21321212o1') @startMarker('output', 'sdoc-21321212o2'){{ $textSize }}@endMarker('output', 'sdoc-21321212o2').</div>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2132122', 'cmp-source'])>
                                    <pre @class([$__VIEW_ID__ . '-sdoc-21321221'])><code @class([$__VIEW_ID__ . '-sdoc-213212211'])><span @class([$__VIEW_ID__ . '-sdoc-2132122111', 'code-line'])>&#64;states({ textSize: 'md' })</span><span @class([$__VIEW_ID__ . '-sdoc-2132122112', 'code-line'])></span><span @class([$__VIEW_ID__ . '-sdoc-2132122113', 'code-line'])>&lt;div &#64;class({'box', 'txt-lg': textSize === 'lg'})&gt;…&lt;/div&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2132122114', 'code-line'])>&lt;button &#64;click(setTextSize('lg'))&gt;Lớn&lt;/button&gt;</span></code></pre>
                                </div>
                            </div>
                        </article>

                        <article @class([$__VIEW_ID__ . '-sdoc-21322', 'cmp-item'])>
                            <div @class([$__VIEW_ID__ . '-sdoc-213221', 'cmp-head'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2132211'])>
                                    <h3 @class([$__VIEW_ID__ . '-sdoc-21322111'])>@startMarker('output', 'sdoc-21322111o1'){{ trans('site.components_page.items.toggle_readonly.title') }}@endMarker('output', 'sdoc-21322111o1')</h3>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21322112'])>@startMarker('output', 'sdoc-21322112o1'){{ trans('site.components_page.items.toggle_readonly.desc') }}@endMarker('output', 'sdoc-21322112o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2132212', 'ov-tags'])><span @class([$__VIEW_ID__ . '-sdoc-21322121', 'ov-tag', 'ov-tag--brand'])>&#64;class</span><span @class([$__VIEW_ID__ . '-sdoc-21322122', 'ov-tag', 'ov-tag--brand'])>&#64;readonly</span></div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sdoc-213222', 'cmp-body'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2132221', 'cmp-preview'])>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21322211', 'cmp-row'])>
                                        <button @class([$__VIEW_ID__ . '-sdoc-213222111'])>@startMarker('output', 'sdoc-213222111o1'){{ trans('site.components_page.items.toggle_readonly.btn_toggle') }}@endMarker('output', 'sdoc-213222111o1')</button>
                                        <label @class([$__VIEW_ID__ . '-sdoc-213222112'])><input @class([$__VIEW_ID__ . '-sdoc-2132221121']) @attr(['type' => 'checkbox']) @bind($locked)> @startMarker('output', 'sdoc-213222112o1'){{ trans('site.components_page.items.toggle_readonly.chk_lock') }}@endMarker('output', 'sdoc-213222112o1')</label>
                                    </div>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21322212', 'cmp-box', 'is-hidden'=> !$visible])>@startMarker('output', 'sdoc-21322212o1'){{ trans('site.components_page.items.toggle_readonly.box_hidden') }}@endMarker('output', 'sdoc-21322212o1')</div>
                                    <input @class([$__VIEW_ID__ . '-sdoc-21322213']) @attr(['type' => 'text', 'placeholder' => trans('site.components_page.items.toggle_readonly.ph_draft')]) @bind($draft) @readonly($locked)>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2132222', 'cmp-source'])>
                                    <pre @class([$__VIEW_ID__ . '-sdoc-21322221'])><code @class([$__VIEW_ID__ . '-sdoc-213222211'])><span @class([$__VIEW_ID__ . '-sdoc-2132222111', 'code-line'])>&lt;div &#64;class({'box', 'is-hidden': !visible})&gt;…&lt;/div&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2132222112', 'code-line'])>&lt;input &#64;bind(draft) &#64;readonly(locked)&gt;</span></code></pre>
                                </div>
                            </div>
                        </article>

                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-sdoc-214', 'cmp-group'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2141', 'cmp-group-head'])>
                        <h2 @class([$__VIEW_ID__ . '-sdoc-21411'])>{{ trans('site.components_page.groups.g4.title') }}</h2>
                        <p @class([$__VIEW_ID__ . '-sdoc-21412'])>{{ trans('site.components_page.groups.g4.desc') }}</p>
                    </div>
                    <div @class([$__VIEW_ID__ . '-sdoc-2142', 'cmp-list'])>

                        <article @class([$__VIEW_ID__ . '-sdoc-21421', 'cmp-item'])>
                            <div @class([$__VIEW_ID__ . '-sdoc-214211', 'cmp-head'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142111'])>
                                    <h3 @class([$__VIEW_ID__ . '-sdoc-21421111'])>@startMarker('output', 'sdoc-21421111o1'){{ trans('site.components_page.items.if_else.title') }}@endMarker('output', 'sdoc-21421111o1')</h3>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21421112'])>@startMarker('output', 'sdoc-21421112o1'){{ trans('site.components_page.items.if_else.desc') }}@endMarker('output', 'sdoc-21421112o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142112', 'ov-tags'])><span @class([$__VIEW_ID__ . '-sdoc-21421121', 'ov-tag', 'ov-tag--brand'])>&#64;if</span><span @class([$__VIEW_ID__ . '-sdoc-21421122', 'ov-tag'])>&#64;elseif</span><span @class([$__VIEW_ID__ . '-sdoc-21421123', 'ov-tag'])>&#64;else</span></div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sdoc-214212', 'cmp-body'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142121', 'cmp-preview'])>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21421211', 'cmp-row'])>
                                        <button @class([$__VIEW_ID__ . '-sdoc-214212111'])>ready</button>
                                        <button @class([$__VIEW_ID__ . '-sdoc-214212112'])>building</button>
                                        <button @class([$__VIEW_ID__ . '-sdoc-214212113'])>error</button>
                                    </div>
                                    @startMarker('reactive', 'sdoc-2142121r1', ['stateKey' => ['status'], 'type' => 'if'])
                                    @if($status === 'ready')
<div @class([$__VIEW_ID__ . '-sdoc-2142121r1k11', 'cmp-out'])>@startMarker('output', 'sdoc-2142121r1k11o1'){{ trans('site.components_page.items.if_else.out_ready') }}@endMarker('output', 'sdoc-2142121r1k11o1')</div>
                                    @elseif($status === 'building')
<div @class([$__VIEW_ID__ . '-sdoc-2142121r1k21', 'cmp-box'])>@startMarker('output', 'sdoc-2142121r1k21o1'){{ trans('site.components_page.items.if_else.out_building') }}@endMarker('output', 'sdoc-2142121r1k21o1')</div>
                                    @else
<div @class([$__VIEW_ID__ . '-sdoc-2142121r1k31', 'cmp-box'])>@startMarker('output', 'sdoc-2142121r1k31o1'){!! trans('site.components_page.items.if_else.out_error') !!}@endMarker('output', 'sdoc-2142121r1k31o1')</div>
@endif
@endMarker('reactive', 'sdoc-2142121r1')
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142122', 'cmp-source'])>
                                    <pre @class([$__VIEW_ID__ . '-sdoc-21421221'])><code @class([$__VIEW_ID__ . '-sdoc-214212211'])><span @class([$__VIEW_ID__ . '-sdoc-2142122111', 'code-line'])>&#64;if(status === 'ready')</span><span @class([$__VIEW_ID__ . '-sdoc-2142122112', 'code-line'])>    &lt;div&gt;Sẵn sàng…&lt;/div&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2142122113', 'code-line'])>&#64;elseif(status === 'building')</span><span @class([$__VIEW_ID__ . '-sdoc-2142122114', 'code-line'])>    &lt;div&gt;Đang biên dịch…&lt;/div&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2142122115', 'code-line'])>&#64;else</span><span @class([$__VIEW_ID__ . '-sdoc-2142122116', 'code-line'])>    &lt;div&gt;Có lỗi…&lt;/div&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2142122117', 'code-line'])>&#64;endif</span></code></pre>
                                </div>
                            </div>
                        </article>

                        <article @class([$__VIEW_ID__ . '-sdoc-21422', 'cmp-item'])>
                            <div @class([$__VIEW_ID__ . '-sdoc-214221', 'cmp-head'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142211'])>
                                    <h3 @class([$__VIEW_ID__ . '-sdoc-21422111'])>@startMarker('output', 'sdoc-21422111o1'){{ trans('site.components_page.items.switch.title') }}@endMarker('output', 'sdoc-21422111o1')</h3>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21422112'])>@startMarker('output', 'sdoc-21422112o1'){{ trans('site.components_page.items.switch.desc') }}@endMarker('output', 'sdoc-21422112o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142212', 'ov-tags'])><span @class([$__VIEW_ID__ . '-sdoc-21422121', 'ov-tag', 'ov-tag--brand'])>&#64;switch</span><span @class([$__VIEW_ID__ . '-sdoc-21422122', 'ov-tag'])>&#64;case</span></div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sdoc-214222', 'cmp-body'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142221', 'cmp-preview'])>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21422211', 'cmp-row'])>
                                        <button @class([$__VIEW_ID__ . '-sdoc-214222111'])>Blade</button>
                                        <button @class([$__VIEW_ID__ . '-sdoc-214222112'])>Client</button>
                                        <button @class([$__VIEW_ID__ . '-sdoc-214222113'])>API</button>
                                    </div>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21422212'])>
@startMarker('reactive', 'sdoc-21422212r1', ['stateKey' => ['runtime'], 'type' => 'switch'])
@switch($runtime)
@case('blade')
<div @class([$__VIEW_ID__ . '-sdoc-21422212r1k11', 'cmp-out'])>@startMarker('output', 'sdoc-21422212r1k11o1'){{ trans('site.components_page.items.switch.out_blade') }}@endMarker('output', 'sdoc-21422212r1k11o1')</div>
@break
@case('client')
<div @class([$__VIEW_ID__ . '-sdoc-21422212r1k21', 'cmp-out'])>@startMarker('output', 'sdoc-21422212r1k21o1'){{ trans('site.components_page.items.switch.out_client') }}@endMarker('output', 'sdoc-21422212r1k21o1')</div>
@break
@default
<div @class([$__VIEW_ID__ . '-sdoc-21422212r1k31', 'cmp-out'])>@startMarker('output', 'sdoc-21422212r1k31o1'){{ trans('site.components_page.items.switch.out_default') }}@endMarker('output', 'sdoc-21422212r1k31o1')</div>
@endswitch
@endMarker('reactive', 'sdoc-21422212r1')
</div>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142222', 'cmp-source'])>
                                    <pre @class([$__VIEW_ID__ . '-sdoc-21422221'])><code @class([$__VIEW_ID__ . '-sdoc-214222211'])><span @class([$__VIEW_ID__ . '-sdoc-2142222111', 'code-line'])>&#64;switch(runtime)</span><span @class([$__VIEW_ID__ . '-sdoc-2142222112', 'code-line'])>    &#64;case('blade')</span><span @class([$__VIEW_ID__ . '-sdoc-2142222113', 'code-line'])>        &lt;div&gt;Server render…&lt;/div&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2142222114', 'code-line'])>        &#64;break</span><span @class([$__VIEW_ID__ . '-sdoc-2142222115', 'code-line'])>    &#64;default</span><span @class([$__VIEW_ID__ . '-sdoc-2142222116', 'code-line'])>        &lt;div&gt;Context api…&lt;/div&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2142222117', 'code-line'])>&#64;endswitch</span></code></pre>
                                </div>
                            </div>
                        </article>

                        <article @class([$__VIEW_ID__ . '-sdoc-21423', 'cmp-item'])>
                            <div @class([$__VIEW_ID__ . '-sdoc-214231', 'cmp-head'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142311'])>
                                    <h3 @class([$__VIEW_ID__ . '-sdoc-21423111'])>@startMarker('output', 'sdoc-21423111o1'){{ trans('site.components_page.items.foreach_key.title') }}@endMarker('output', 'sdoc-21423111o1')</h3>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21423112'])>@startMarker('output', 'sdoc-21423112o1'){{ trans('site.components_page.items.foreach_key.desc') }}@endMarker('output', 'sdoc-21423112o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142312', 'ov-tags'])><span @class([$__VIEW_ID__ . '-sdoc-21423121', 'ov-tag', 'ov-tag--brand'])>&#64;foreach</span><span @class([$__VIEW_ID__ . '-sdoc-21423122', 'ov-tag', 'ov-tag--brand'])>&#64;key</span></div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sdoc-214232', 'cmp-body'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142321', 'cmp-preview'])>
                                    <div @class([$__VIEW_ID__ . '-sdoc-21423211', 'cmp-row'])>
                                        <input @class([$__VIEW_ID__ . '-sdoc-214232111']) @attr(['type' => 'text', 'placeholder' => trans('site.components_page.items.foreach_key.ph_draft')]) @bind($draft)>
                                        <button @class([$__VIEW_ID__ . '-sdoc-214232112', 'is-primary'])>@startMarker('output', 'sdoc-214232112o1'){{ trans('site.components_page.items.foreach_key.btn_add') }}@endMarker('output', 'sdoc-214232112o1')</button>
                                    </div>
                                    <ul @class([$__VIEW_ID__ . '-sdoc-21423212', 'cmp-ul'])>
                                        @startMarker('reactive', 'sdoc-21423212l1', ['stateKey' => ['items'], 'type' => 'foreach'])
                                        @foreach($items as $item)
<li @class([$__VIEW_ID__ . "-sdoc-21423212l11-{$item['id']}"])>
                                            <span @class([$__VIEW_ID__ . "-sdoc-21423212l111-{$item['id']}"])>@startMarker('output', "sdoc-21423212l111o1-{$item['id']}"){{ $item['label'] }}@endMarker('output', "sdoc-21423212l111o1-{$item['id']}")</span>
                                            <button @class([$__VIEW_ID__ . "-sdoc-21423212l112-{$item['id']}"])>@startMarker('output', "sdoc-21423212l112o1-{$item['id']}"){{ trans('site.components_page.items.foreach_key.btn_delete') }}@endMarker('output', "sdoc-21423212l112o1-{$item['id']}")</button>
                                        </li>
@endforeach
@endMarker('reactive', 'sdoc-21423212l1')
                                    </ul>
                                    @startMarker('reactive', 'sdoc-2142321r1', ['stateKey' => ['count', 'items'], 'type' => 'if'])
                                    @if(count($items) === 0)
<p @class([$__VIEW_ID__ . '-sdoc-2142321r1k11', 'cmp-note'])>@startMarker('output', 'sdoc-2142321r1k11o1'){{ trans('site.components_page.items.foreach_key.empty') }}@endMarker('output', 'sdoc-2142321r1k11o1')</p>
@endif
@endMarker('reactive', 'sdoc-2142321r1')
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2142322', 'cmp-source'])>
                                    <pre @class([$__VIEW_ID__ . '-sdoc-21423221'])><code @class([$__VIEW_ID__ . '-sdoc-214232211'])><span @class([$__VIEW_ID__ . '-sdoc-2142322111', 'code-line'])>&#64;foreach(items as item)</span><span @class([$__VIEW_ID__ . '-sdoc-2142322112', 'code-line'])>    &#64;key(item['id'])</span><span @class([$__VIEW_ID__ . '-sdoc-2142322113', 'code-line'])>    &lt;li&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2142322114', 'code-line'])>        &lt;span&gt;<span @class([$__VIEW_ID__ . '-sdoc-21423221141', 'mustache-token'])>item['label']</span>&lt;/span&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2142322115', 'code-line'])>        &lt;button &#64;click(removeItem(item['id']))&gt;Xoá&lt;/button&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2142322116', 'code-line'])>    &lt;/li&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2142322117', 'code-line'])>&#64;endforeach</span></code></pre>
                                </div>
                            </div>
                        </article>

                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-sdoc-215', 'cmp-group'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2151', 'cmp-group-head'])>
                        <h2 @class([$__VIEW_ID__ . '-sdoc-21511'])>{{ trans('site.components_page.groups.g5.title') }}</h2>
                        <p @class([$__VIEW_ID__ . '-sdoc-21512'])>{{ trans('site.components_page.groups.g5.desc') }}</p>
                    </div>
                    <div @class([$__VIEW_ID__ . '-sdoc-2152', 'cmp-list'])>

                        <article @class([$__VIEW_ID__ . '-sdoc-21521', 'cmp-item'])>
                            <div @class([$__VIEW_ID__ . '-sdoc-215211', 'cmp-head'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2152111'])>
                                    <h3 @class([$__VIEW_ID__ . '-sdoc-21521111'])>@startMarker('output', 'sdoc-21521111o1'){{ trans('site.components_page.items.props_children.title') }}@endMarker('output', 'sdoc-21521111o1')</h3>
                                    <p @class([$__VIEW_ID__ . '-sdoc-21521112'])>@startMarker('output', 'sdoc-21521112o1'){{ trans('site.components_page.items.props_children.desc') }}@endMarker('output', 'sdoc-21521112o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2152112', 'ov-tags'])><span @class([$__VIEW_ID__ . '-sdoc-21521121', 'ov-tag', 'ov-tag--brand'])>&#64;include</span><span @class([$__VIEW_ID__ . '-sdoc-21521122', 'ov-tag', 'ov-tag--brand'])>&#64;props</span><span @class([$__VIEW_ID__ . '-sdoc-21521123', 'ov-tag'])>&#64;children</span></div>
                            </div>
                            <div @class([$__VIEW_ID__ . '-sdoc-215212', 'cmp-body'])>
                                <div @class([$__VIEW_ID__ . '-sdoc-2152121', 'cmp-preview'])>
                                    @startMarker('component', 'sdoc-2152121c1')
                                    @include($__module__ . 'components.statcard', ['label' => trans('site.components_page.items.props_children.stat_label'), 'value' => $count, 'tone' => $tone])
                                    @endMarker('component', 'sdoc-2152121c1')
                                    <p @class([$__VIEW_ID__ . '-sdoc-21521211', 'cmp-note'])>@startMarker('output', 'sdoc-21521211o1'){{ trans('site.components_page.items.props_children.note') }}@endMarker('output', 'sdoc-21521211o1')</p>
                                </div>
                                <div @class([$__VIEW_ID__ . '-sdoc-2152122', 'cmp-source'])>
                                    <pre @class([$__VIEW_ID__ . '-sdoc-21521221'])><code @class([$__VIEW_ID__ . '-sdoc-215212211'])><span @class([$__VIEW_ID__ . '-sdoc-2152122111', 'code-line'])>&#64;props({ label: 'Label', value: '0', tone: 'sky' })</span><span @class([$__VIEW_ID__ . '-sdoc-2152122112', 'code-line'])></span><span @class([$__VIEW_ID__ . '-sdoc-2152122113', 'code-line'])>&lt;div &#64;class({'card', 'card--indigo': tone === 'indigo'})&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2152122114', 'code-line'])>  &lt;span&gt;<span @class([$__VIEW_ID__ . '-sdoc-21521221141', 'mustache-token'])>label</span>&lt;/span&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2152122115', 'code-line'])>  &lt;strong&gt;<span @class([$__VIEW_ID__ . '-sdoc-21521221151', 'mustache-token'])>value</span>&lt;/strong&gt;</span><span @class([$__VIEW_ID__ . '-sdoc-2152122116', 'code-line'])>  &#64;children</span><span @class([$__VIEW_ID__ . '-sdoc-2152122117', 'code-line'])>&lt;/div&gt;</span></code></pre>
                                </div>
                            </div>
                        </article>

                    </div>
                </section>

                <section @class([$__VIEW_ID__ . '-sdoc-216', 'cmp-group'])>
                    <div @class([$__VIEW_ID__ . '-sdoc-2161', 'cmp-group-head'])>
                        <h2 @class([$__VIEW_ID__ . '-sdoc-21611'])>{{ trans('site.components_page.groups.g6.title') }}</h2>
                        <p @class([$__VIEW_ID__ . '-sdoc-21612'])>{{ trans('site.components_page.groups.g6.desc') }}</p>
                    </div>
                    <div @class([$__VIEW_ID__ . '-sdoc-2162', 'ov-grid', 'ov-grid--3'])>
                        <a @class([$__VIEW_ID__ . '-sdoc-21621', 'ov-card']) @attr(['href' => site_url('examples')])>
                            <span @class([$__VIEW_ID__ . '-sdoc-216211'])>{{ trans('site.components_page.groups.g6.card1_tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-sdoc-216212'])>Showcase &amp; Examples →</h3>
                            <p @class([$__VIEW_ID__ . '-sdoc-216213'])>{{ trans('site.components_page.groups.g6.card1_desc') }}</p>
                        </a>
                        <a @class([$__VIEW_ID__ . '-sdoc-21622', 'ov-card']) @attr(['href' => site_url('todo-list')])>
                            <span @class([$__VIEW_ID__ . '-sdoc-216221'])>{{ trans('site.components_page.groups.g6.card2_tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-sdoc-216222'])>Todo workspace →</h3>
                            <p @class([$__VIEW_ID__ . '-sdoc-216223'])>{{ trans('site.components_page.groups.g6.card2_desc') }}</p>
                        </a>
                        <a @class([$__VIEW_ID__ . '-sdoc-21623', 'ov-card']) @attr(['href' => site_url('roster')])>
                            <span @class([$__VIEW_ID__ . '-sdoc-216231'])>{{ trans('site.components_page.groups.g6.card3_tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-sdoc-216232'])>Roster sync →</h3>
                            <p @class([$__VIEW_ID__ . '-sdoc-216233'])>{{ trans('site.components_page.groups.g6.card3_desc') }}</p>
                        </a>
                    </div>
                </section>

            </div>
        </div>

        <a @class([$__VIEW_ID__ . '-sdoc-3', 'doc-next']) @attr(['href' => site_url('docs')])>
            <div @class([$__VIEW_ID__ . '-sdoc-31'])><span @class([$__VIEW_ID__ . '-sdoc-311'])>{{ trans('site.components_page.footer.back') }}</span><strong @class([$__VIEW_ID__ . '-sdoc-312'])>{{ trans('site.components_page.footer.docs_toc') }}</strong></div>
            <span @class([$__VIEW_ID__ . '-sdoc-32', 'button', 'button-primary'])>{{ trans('site.components_page.footer.open_docs') }}</span>
        </a>
    @endblock
