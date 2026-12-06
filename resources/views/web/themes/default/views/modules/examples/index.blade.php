<?php $__helper->addStyle('.ex-hero {
    margin-bottom: 2.5rem;
}
.ex-sections {
    display: flex;
    flex-direction: column;
    gap: 3rem;
}
.ex-group {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}
.ex-group-header {
    border-bottom: 1px solid var(--border, rgba(0,0,0,0.08));
    padding-bottom: 0.75rem;
}
.ex-group-header h2 {
    font-size: 1.35rem;
    font-weight: 700;
    margin: 0.25rem 0;
}
.ex-group-header p {
    color: var(--text-muted, #666);
    font-size: 0.95rem;
    margin: 0;
}
.ex-badge {
    display: inline-block;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    color: var(--primary, #0284c7);
    text-transform: uppercase;
}
.ex-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 1.25rem;
}
.ex-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: var(--bg-card, #ffffff);
    border: 1px solid var(--border, rgba(0,0,0,0.08));
    border-radius: 12px;
    padding: 1.5rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}
.ex-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    border-color: var(--primary, #0284c7);
}
.ex-tag {
    display: inline-block;
    font-size: 0.75rem;
    font-weight: 600;
    background: rgba(2, 132, 199, 0.08);
    color: var(--primary, #0284c7);
    padding: 0.2rem 0.5rem;
    border-radius: 6px;
    margin-bottom: 0.75rem;
}
.ex-card-body h3 {
    font-size: 1.2rem;
    font-weight: 700;
    margin: 0 0 0.5rem 0;
}
.ex-card-body p {
    font-size: 0.9rem;
    line-height: 1.55;
    color: var(--text-secondary, #4b5563);
    margin-bottom: 1rem;
}
.ex-card-specs {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    font-size: 0.82rem;
    color: var(--text-muted, #6b7280);
    padding: 0.75rem;
    background: rgba(0,0,0,0.02);
    border-radius: 8px;
    margin-bottom: 1.25rem;
}
.ex-card-specs b {
    color: var(--text, #111827);
}
.ex-card-footer {
    padding-top: 0.5rem;
}
.ex-card-footer .button {
    width: 100%;
    text-align: center;
    justify-content: center;
}'); ?>

@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.examples_page.meta.title'))
    @section('meta:description', trans('site.examples_page.meta.description'))
    @section('meta:keywords', trans('site.examples_page.meta.keywords'))

    @block('main')
        <div @class([$__VIEW_ID__ . '-smain-1', 'ex-hero'])>
            <p @class([$__VIEW_ID__ . '-smain-11', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-111'])>{{ trans('site.examples_page.hero.kicker') }}</span></p>
            <h1 @class([$__VIEW_ID__ . '-smain-12'])>{{ trans('site.examples_page.hero.title') }}</h1>
            <p @class([$__VIEW_ID__ . '-smain-13', 'lab-lead'])>
                @startMarker('output', 'smain-13o1'){!! trans('site.examples_page.hero.lead') !!}@endMarker('output', 'smain-13o1')
            </p>
        </div>

        <div @class([$__VIEW_ID__ . '-smain-2', 'ex-sections'])>
            {{-- Nhóm 1: Quản trị Dữ liệu & Bảng biểu --}}
            <section @class([$__VIEW_ID__ . '-smain-21', 'ex-group'])>
                <div @class([$__VIEW_ID__ . '-smain-211', 'ex-group-header'])>
                    <span @class([$__VIEW_ID__ . '-smain-2111', 'ex-badge'])>{{ trans('site.examples_page.items.g1.badge') }}</span>
                    <h2 @class([$__VIEW_ID__ . '-smain-2112'])>{{ trans('site.examples_page.items.g1.title') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-2113'])>{{ trans('site.examples_page.items.g1.desc') }}</p>
                </div>

                <div @class([$__VIEW_ID__ . '-smain-212', 'ex-cards-grid'])>
                    <article @class([$__VIEW_ID__ . '-smain-2121', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-21211', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-212111', 'ex-tag'])>{{ trans('site.examples_page.items.c1.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-212112'])>{{ trans('site.examples_page.items.c1.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-212113'])>{{ trans('site.examples_page.items.c1.desc') }}</p>
                            <div @class([$__VIEW_ID__ . '-smain-212114', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2121141'])>@startMarker('output', 'smain-2121141o1'){!! trans('site.examples_page.items.c1.spec1') !!}@endMarker('output', 'smain-2121141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2121142'])>@startMarker('output', 'smain-2121142o1'){!! trans('site.examples_page.items.c1.spec2') !!}@endMarker('output', 'smain-2121142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-21212', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-212121', 'button', 'button-primary']) @attr(['href' => site_url('examples/grid')])>{{ trans('site.examples_page.items.c1.btn') }}</a>
                        </div>
                    </article>

                    <article @class([$__VIEW_ID__ . '-smain-2122', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-21221', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-212211', 'ex-tag'])>{{ trans('site.examples_page.items.c2.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-212212'])>{{ trans('site.examples_page.items.c2.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-212213'])>@startMarker('output', 'smain-212213o1'){!! trans('site.examples_page.items.c2.desc') !!}@endMarker('output', 'smain-212213o1')</p>
                            <div @class([$__VIEW_ID__ . '-smain-212214', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2122141'])>@startMarker('output', 'smain-2122141o1'){!! trans('site.examples_page.items.c2.spec1') !!}@endMarker('output', 'smain-2122141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2122142'])>@startMarker('output', 'smain-2122142o1'){!! trans('site.examples_page.items.c2.spec2') !!}@endMarker('output', 'smain-2122142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-21222', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-212221', 'button', 'button-primary']) @attr(['href' => site_url('examples/item-editor')])>{{ trans('site.examples_page.items.c2.btn') }}</a>
                        </div>
                    </article>
                </div>
            </section>

            {{-- Nhóm 2: Tương tác & Quy trình --}}
            <section @class([$__VIEW_ID__ . '-smain-22', 'ex-group'])>
                <div @class([$__VIEW_ID__ . '-smain-221', 'ex-group-header'])>
                    <span @class([$__VIEW_ID__ . '-smain-2211', 'ex-badge'])>{{ trans('site.examples_page.items.g2.badge') }}</span>
                    <h2 @class([$__VIEW_ID__ . '-smain-2212'])>{{ trans('site.examples_page.items.g2.title') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-2213'])>{{ trans('site.examples_page.items.g2.desc') }}</p>
                </div>

                <div @class([$__VIEW_ID__ . '-smain-222', 'ex-cards-grid'])>
                    <article @class([$__VIEW_ID__ . '-smain-2221', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-22211', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-222111', 'ex-tag'])>{{ trans('site.examples_page.items.c3.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-222112'])>{{ trans('site.examples_page.items.c3.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-222113'])>@startMarker('output', 'smain-222113o1'){!! trans('site.examples_page.items.c3.desc') !!}@endMarker('output', 'smain-222113o1')</p>
                            <div @class([$__VIEW_ID__ . '-smain-222114', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2221141'])>@startMarker('output', 'smain-2221141o1'){!! trans('site.examples_page.items.c3.spec1') !!}@endMarker('output', 'smain-2221141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2221142'])>@startMarker('output', 'smain-2221142o1'){!! trans('site.examples_page.items.c3.spec2') !!}@endMarker('output', 'smain-2221142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-22212', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-222121', 'button', 'button-primary']) @attr(['href' => site_url('examples/board')])>{{ trans('site.examples_page.items.c3.btn') }}</a>
                        </div>
                    </article>

                    <article @class([$__VIEW_ID__ . '-smain-2222', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-22221', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-222211', 'ex-tag'])>{{ trans('site.examples_page.items.c4.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-222212'])>{{ trans('site.examples_page.items.c4.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-222213'])>{{ trans('site.examples_page.items.c4.desc') }}</p>
                            <div @class([$__VIEW_ID__ . '-smain-222214', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2222141'])>@startMarker('output', 'smain-2222141o1'){!! trans('site.examples_page.items.c4.spec1') !!}@endMarker('output', 'smain-2222141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2222142'])>@startMarker('output', 'smain-2222142o1'){!! trans('site.examples_page.items.c4.spec2') !!}@endMarker('output', 'smain-2222142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-22222', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-222221', 'button', 'button-primary']) @attr(['href' => site_url('todo-list')])>{{ trans('site.examples_page.items.c4.btn') }}</a>
                        </div>
                    </article>
                </div>
            </section>

            {{-- Nhóm 3: Thời gian thực & Luồng --}}
            <section @class([$__VIEW_ID__ . '-smain-23', 'ex-group'])>
                <div @class([$__VIEW_ID__ . '-smain-231', 'ex-group-header'])>
                    <span @class([$__VIEW_ID__ . '-smain-2311', 'ex-badge'])>{{ trans('site.examples_page.items.g3.badge') }}</span>
                    <h2 @class([$__VIEW_ID__ . '-smain-2312'])>{{ trans('site.examples_page.items.g3.title') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-2313'])>{{ trans('site.examples_page.items.g3.desc') }}</p>
                </div>

                <div @class([$__VIEW_ID__ . '-smain-232', 'ex-cards-grid'])>
                    <article @class([$__VIEW_ID__ . '-smain-2321', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-23211', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-232111', 'ex-tag'])>{{ trans('site.examples_page.items.c5.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-232112'])>{{ trans('site.examples_page.items.c5.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-232113'])>{{ trans('site.examples_page.items.c5.desc') }}</p>
                            <div @class([$__VIEW_ID__ . '-smain-232114', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2321141'])>@startMarker('output', 'smain-2321141o1'){!! trans('site.examples_page.items.c5.spec1') !!}@endMarker('output', 'smain-2321141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2321142'])>@startMarker('output', 'smain-2321142o1'){!! trans('site.examples_page.items.c5.spec2') !!}@endMarker('output', 'smain-2321142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-23212', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-232121', 'button', 'button-primary']) @attr(['href' => site_url('examples/market')])>{{ trans('site.examples_page.items.c5.btn') }}</a>
                        </div>
                    </article>

                    <article @class([$__VIEW_ID__ . '-smain-2322', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-23221', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-232211', 'ex-tag'])>{{ trans('site.examples_page.items.c6.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-232212'])>{{ trans('site.examples_page.items.c6.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-232213'])>@startMarker('output', 'smain-232213o1'){!! trans('site.examples_page.items.c6.desc') !!}@endMarker('output', 'smain-232213o1')</p>
                            <div @class([$__VIEW_ID__ . '-smain-232214', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2322141'])>@startMarker('output', 'smain-2322141o1'){!! trans('site.examples_page.items.c6.spec1') !!}@endMarker('output', 'smain-2322141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2322142'])>@startMarker('output', 'smain-2322142o1'){!! trans('site.examples_page.items.c6.spec2') !!}@endMarker('output', 'smain-2322142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-23222', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-232221', 'button', 'button-primary']) @attr(['href' => site_url('examples/stream')])>{{ trans('site.examples_page.items.c6.btn') }}</a>
                        </div>
                    </article>
                </div>
            </section>

            {{-- Nhóm 4: Đồng bộ Đa người dùng & Sự kiện --}}
            <section @class([$__VIEW_ID__ . '-smain-24', 'ex-group'])>
                <div @class([$__VIEW_ID__ . '-smain-241', 'ex-group-header'])>
                    <span @class([$__VIEW_ID__ . '-smain-2411', 'ex-badge'])>{{ trans('site.examples_page.items.g4.badge') }}</span>
                    <h2 @class([$__VIEW_ID__ . '-smain-2412'])>{{ trans('site.examples_page.items.g4.title') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-2413'])>{{ trans('site.examples_page.items.g4.desc') }}</p>
                </div>

                <div @class([$__VIEW_ID__ . '-smain-242', 'ex-cards-grid'])>
                    <article @class([$__VIEW_ID__ . '-smain-2421', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-24211', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-242111', 'ex-tag'])>{{ trans('site.examples_page.items.c7.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-242112'])>{{ trans('site.examples_page.items.c7.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-242113'])>{{ trans('site.examples_page.items.c7.desc') }}</p>
                            <div @class([$__VIEW_ID__ . '-smain-242114', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2421141'])>@startMarker('output', 'smain-2421141o1'){!! trans('site.examples_page.items.c7.spec1') !!}@endMarker('output', 'smain-2421141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2421142'])>@startMarker('output', 'smain-2421142o1'){!! trans('site.examples_page.items.c7.spec2') !!}@endMarker('output', 'smain-2421142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-24212', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-242121', 'button', 'button-primary']) @attr(['href' => site_url('roster')])>{{ trans('site.examples_page.items.c7.btn') }}</a>
                        </div>
                    </article>

                    <article @class([$__VIEW_ID__ . '-smain-2422', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-24221', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-242211', 'ex-tag'])>{{ trans('site.examples_page.items.c8.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-242212'])>{{ trans('site.examples_page.items.c8.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-242213'])>@startMarker('output', 'smain-242213o1'){!! trans('site.examples_page.items.c8.desc') !!}@endMarker('output', 'smain-242213o1')</p>
                            <div @class([$__VIEW_ID__ . '-smain-242214', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2422141'])>@startMarker('output', 'smain-2422141o1'){!! trans('site.examples_page.items.c8.spec1') !!}@endMarker('output', 'smain-2422141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2422142'])>@startMarker('output', 'smain-2422142o1'){!! trans('site.examples_page.items.c8.spec2') !!}@endMarker('output', 'smain-2422142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-24222', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-242221', 'button', 'button-primary']) @attr(['href' => site_url('examples/emit')])>{{ trans('site.examples_page.items.c8.btn') }}</a>
                        </div>
                    </article>
                </div>
            </section>

            {{-- Nhóm 5: Cú pháp View & Runtime --}}
            <section @class([$__VIEW_ID__ . '-smain-25', 'ex-group'])>
                <div @class([$__VIEW_ID__ . '-smain-251', 'ex-group-header'])>
                    <span @class([$__VIEW_ID__ . '-smain-2511', 'ex-badge'])>{{ trans('site.examples_page.items.g5.badge') }}</span>
                    <h2 @class([$__VIEW_ID__ . '-smain-2512'])>{{ trans('site.examples_page.items.g5.title') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-2513'])>{{ trans('site.examples_page.items.g5.desc') }}</p>
                </div>

                <div @class([$__VIEW_ID__ . '-smain-252', 'ex-cards-grid'])>
                    <article @class([$__VIEW_ID__ . '-smain-2521', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-25211', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-252111', 'ex-tag'])>{{ trans('site.examples_page.items.c9.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-252112'])>{{ trans('site.examples_page.items.c9.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-252113'])>@startMarker('output', 'smain-252113o1'){!! trans('site.examples_page.items.c9.desc') !!}@endMarker('output', 'smain-252113o1')</p>
                            <div @class([$__VIEW_ID__ . '-smain-252114', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2521141'])>@startMarker('output', 'smain-2521141o1'){!! trans('site.examples_page.items.c9.spec1') !!}@endMarker('output', 'smain-2521141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2521142'])>@startMarker('output', 'smain-2521142o1'){!! trans('site.examples_page.items.c9.spec2') !!}@endMarker('output', 'smain-2521142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-25212', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-252121', 'button', 'button-primary']) @attr(['href' => site_url('examples/setup')])>{{ trans('site.examples_page.items.c9.btn') }}</a>
                        </div>
                    </article>

                    <article @class([$__VIEW_ID__ . '-smain-2522', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-25221', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-252211', 'ex-tag'])>{{ trans('site.examples_page.items.c10.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-252212'])>{{ trans('site.examples_page.items.c10.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-252213'])>@startMarker('output', 'smain-252213o1'){!! trans('site.examples_page.items.c10.desc') !!}@endMarker('output', 'smain-252213o1')</p>
                            <div @class([$__VIEW_ID__ . '-smain-252214', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2522141'])>@startMarker('output', 'smain-2522141o1'){!! trans('site.examples_page.items.c10.spec1') !!}@endMarker('output', 'smain-2522141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2522142'])>@startMarker('output', 'smain-2522142o1'){!! trans('site.examples_page.items.c10.spec2') !!}@endMarker('output', 'smain-2522142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-25222', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-252221', 'button', 'button-primary']) @attr(['href' => site_url('examples/declarations')])>{{ trans('site.examples_page.items.c10.btn') }}</a>
                        </div>
                    </article>

                    <article @class([$__VIEW_ID__ . '-smain-2523', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-25231', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-252311', 'ex-tag'])>{{ trans('site.examples_page.items.c11.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-252312'])>{{ trans('site.examples_page.items.c11.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-252313'])>{{ trans('site.examples_page.items.c11.desc') }}</p>
                            <div @class([$__VIEW_ID__ . '-smain-252314', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2523141'])>@startMarker('output', 'smain-2523141o1'){!! trans('site.examples_page.items.c11.spec1') !!}@endMarker('output', 'smain-2523141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2523142'])>@startMarker('output', 'smain-2523142o1'){!! trans('site.examples_page.items.c11.spec2') !!}@endMarker('output', 'smain-2523142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-25232', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-252321', 'button', 'button-primary']) @attr(['href' => site_url('examples/tag-directives')])>{{ trans('site.examples_page.items.c11.btn') }}</a>
                        </div>
                    </article>

                    <article @class([$__VIEW_ID__ . '-smain-2524', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-25241', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-252411', 'ex-tag'])>{{ trans('site.examples_page.items.c12.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-252412'])>{{ trans('site.examples_page.items.c12.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-252413'])>@startMarker('output', 'smain-252413o1'){!! trans('site.examples_page.items.c12.desc') !!}@endMarker('output', 'smain-252413o1')</p>
                            <div @class([$__VIEW_ID__ . '-smain-252414', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2524141'])>@startMarker('output', 'smain-2524141o1'){!! trans('site.examples_page.items.c12.spec1') !!}@endMarker('output', 'smain-2524141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2524142'])>@startMarker('output', 'smain-2524142o1'){!! trans('site.examples_page.items.c12.spec2') !!}@endMarker('output', 'smain-2524142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-25242', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-252421', 'button', 'button-primary']) @attr(['href' => site_url('examples/foreach')])>{{ trans('site.examples_page.items.c12.btn') }}</a>
                        </div>
                    </article>

                    <article @class([$__VIEW_ID__ . '-smain-2525', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-25251', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-252511', 'ex-tag'])>{{ trans('site.examples_page.items.c13.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-252512'])>{{ trans('site.examples_page.items.c13.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-252513'])>{{ trans('site.examples_page.items.c13.desc') }}</p>
                            <div @class([$__VIEW_ID__ . '-smain-252514', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2525141'])>@startMarker('output', 'smain-2525141o1'){!! trans('site.examples_page.items.c13.spec1') !!}@endMarker('output', 'smain-2525141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2525142'])>@startMarker('output', 'smain-2525142o1'){!! trans('site.examples_page.items.c13.spec2') !!}@endMarker('output', 'smain-2525142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-25252', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-252521', 'button', 'button-primary']) @attr(['href' => site_url('examples/lifecycle')])>{{ trans('site.examples_page.items.c13.btn') }}</a>
                        </div>
                    </article>

                    <article @class([$__VIEW_ID__ . '-smain-2526', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-25261', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-252611', 'ex-tag'])>{{ trans('site.examples_page.items.c14.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-252612'])>{{ trans('site.examples_page.items.c14.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-252613'])>{{ trans('site.examples_page.items.c14.desc') }}</p>
                            <div @class([$__VIEW_ID__ . '-smain-252614', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2526141'])>@startMarker('output', 'smain-2526141o1'){!! trans('site.examples_page.items.c14.spec1') !!}@endMarker('output', 'smain-2526141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2526142'])>@startMarker('output', 'smain-2526142o1'){!! trans('site.examples_page.items.c14.spec2') !!}@endMarker('output', 'smain-2526142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-25262', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-252621', 'button', 'button-primary']) @attr(['href' => site_url('examples/await')])>{{ trans('site.examples_page.items.c14.btn') }}</a>
                        </div>
                    </article>
                </div>
            </section>

            {{-- Nhóm 6: Quản trị & Mô đun Thực tế --}}
            <section @class([$__VIEW_ID__ . '-smain-26', 'ex-group'])>
                <div @class([$__VIEW_ID__ . '-smain-261', 'ex-group-header'])>
                    <span @class([$__VIEW_ID__ . '-smain-2611', 'ex-badge'])>{{ trans('site.examples_page.items.g6.badge') }}</span>
                    <h2 @class([$__VIEW_ID__ . '-smain-2612'])>{{ trans('site.examples_page.items.g6.title') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-2613'])>{{ trans('site.examples_page.items.g6.desc') }}</p>
                </div>

                <div @class([$__VIEW_ID__ . '-smain-262', 'ex-cards-grid'])>
                    <article @class([$__VIEW_ID__ . '-smain-2621', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-26211', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-262111', 'ex-tag'])>{{ trans('site.examples_page.items.c15.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-262112'])>{{ trans('site.examples_page.items.c15.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-262113'])>@startMarker('output', 'smain-262113o1'){!! trans('site.examples_page.items.c15.desc') !!}@endMarker('output', 'smain-262113o1')</p>
                            <div @class([$__VIEW_ID__ . '-smain-262114', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2621141'])>@startMarker('output', 'smain-2621141o1'){!! trans('site.examples_page.items.c15.spec1') !!}@endMarker('output', 'smain-2621141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2621142'])>@startMarker('output', 'smain-2621142o1'){!! trans('site.examples_page.items.c15.spec2') !!}@endMarker('output', 'smain-2621142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-26212', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-262121', 'button', 'button-primary']) @attr(['href' => site_url('admin/users')])>{{ trans('site.examples_page.items.c15.btn') }}</a>
                        </div>
                    </article>

                    <article @class([$__VIEW_ID__ . '-smain-2622', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-26221', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-262211', 'ex-tag'])>{{ trans('site.examples_page.items.c16.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-262212'])>{{ trans('site.examples_page.items.c16.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-262213'])>{{ trans('site.examples_page.items.c16.desc') }}</p>
                            <div @class([$__VIEW_ID__ . '-smain-262214', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2622141'])>@startMarker('output', 'smain-2622141o1'){!! trans('site.examples_page.items.c16.spec1') !!}@endMarker('output', 'smain-2622141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2622142'])>@startMarker('output', 'smain-2622142o1'){!! trans('site.examples_page.items.c16.spec2') !!}@endMarker('output', 'smain-2622142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-26222', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-262221', 'button', 'button-primary']) @attr(['href' => site_url('users/profile')])>{{ trans('site.examples_page.items.c16.btn') }}</a>
                        </div>
                    </article>
                </div>
            </section>

            {{-- Nhóm 7: Đa ngôn ngữ & Thành phần UI --}}
            <section @class([$__VIEW_ID__ . '-smain-27', 'ex-group'])>
                <div @class([$__VIEW_ID__ . '-smain-271', 'ex-group-header'])>
                    <span @class([$__VIEW_ID__ . '-smain-2711', 'ex-badge'])>{{ trans('site.examples_page.items.g7.badge') }}</span>
                    <h2 @class([$__VIEW_ID__ . '-smain-2712'])>{{ trans('site.examples_page.items.g7.title') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-2713'])>{{ trans('site.examples_page.items.g7.desc') }}</p>
                </div>

                <div @class([$__VIEW_ID__ . '-smain-272', 'ex-cards-grid'])>
                    <article @class([$__VIEW_ID__ . '-smain-2721', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-27211', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-272111', 'ex-tag'])>{{ trans('site.examples_page.items.c17.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-272112'])>{{ trans('site.examples_page.items.c17.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-272113'])>@startMarker('output', 'smain-272113o1'){!! trans('site.examples_page.items.c17.desc') !!}@endMarker('output', 'smain-272113o1')</p>
                            <div @class([$__VIEW_ID__ . '-smain-272114', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2721141'])>@startMarker('output', 'smain-2721141o1'){!! trans('site.examples_page.items.c17.spec1') !!}@endMarker('output', 'smain-2721141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2721142'])>@startMarker('output', 'smain-2721142o1'){!! trans('site.examples_page.items.c17.spec2') !!}@endMarker('output', 'smain-2721142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-27212', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-272121', 'button', 'button-primary']) @attr(['href' => site_url('language-demo')])>{{ trans('site.examples_page.items.c17.btn') }}</a>
                        </div>
                    </article>

                    <article @class([$__VIEW_ID__ . '-smain-2722', 'ex-card'])>
                        <div @class([$__VIEW_ID__ . '-smain-27221', 'ex-card-body'])>
                            <span @class([$__VIEW_ID__ . '-smain-272211', 'ex-tag'])>{{ trans('site.examples_page.items.c18.tag') }}</span>
                            <h3 @class([$__VIEW_ID__ . '-smain-272212'])>{{ trans('site.examples_page.items.c18.title') }}</h3>
                            <p @class([$__VIEW_ID__ . '-smain-272213'])>@startMarker('output', 'smain-272213o1'){!! trans('site.examples_page.items.c18.desc') !!}@endMarker('output', 'smain-272213o1')</p>
                            <div @class([$__VIEW_ID__ . '-smain-272214', 'ex-card-specs'])>
                                <span @class([$__VIEW_ID__ . '-smain-2722141'])>@startMarker('output', 'smain-2722141o1'){!! trans('site.examples_page.items.c18.spec1') !!}@endMarker('output', 'smain-2722141o1')</span>
                                <span @class([$__VIEW_ID__ . '-smain-2722142'])>@startMarker('output', 'smain-2722142o1'){!! trans('site.examples_page.items.c18.spec2') !!}@endMarker('output', 'smain-2722142o1')</span>
                            </div>
                        </div>
                        <div @class([$__VIEW_ID__ . '-smain-27222', 'ex-card-footer'])>
                            <a @class([$__VIEW_ID__ . '-smain-272221', 'button', 'button-primary']) @attr(['href' => site_url('components')])>{{ trans('site.examples_page.items.c18.btn') }}</a>
                        </div>
                    </article>
                </div>
            </section>
        </div>
    @endblock
