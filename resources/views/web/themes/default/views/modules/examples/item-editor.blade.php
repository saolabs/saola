<?php $__helper->addStyle('.editor-toolbar.sb5479736 {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin: 24px 0 28px;
    }

    .editor-pill-group.sb5479736 {
        display: flex;
        align-items: center;
        margin-left: auto;
    }

    .editor-pill.sb5479736 {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        background: var(--fog);
        border: 1px solid var(--line);
        font-size: 13px;
        color: var(--muted);
    }

    .editor-pill strong.sb5479736 {
        color: var(--ink);
        font-variant-numeric: tabular-nums;
    }

    /* User List */
    .user-list.sb5479736 {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 20px;
    }

    .user-card.sb5479736 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: var(--r-card);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }

    .user-card.sb5479736:hover {
        border-color: rgba(217, 58, 17, 0.35);
        box-shadow: var(--shadow-card);
        transform: translateY(-1px);
    }

    .user-card__lead.sb5479736 {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .user-avatar.sb5479736 {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, rgba(217, 58, 17, 0.12), rgba(255, 138, 101, 0.18));
        color: var(--river);
    }

    .user-info.sb5479736 {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .user-title-row.sb5479736 {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .user-name.sb5479736 {
        font-size: 15.5px;
        font-weight: 700;
        color: var(--ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-id.sb5479736 {
        font-size: 11px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 999px;
        background: var(--fog);
        color: var(--muted);
        font-variant-numeric: tabular-nums;
    }

    .user-email.sb5479736 {
        font-size: 13px;
        color: var(--muted);
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-card__tail.sb5479736 {
        display: flex;
        align-items: center;
        gap: 18px;
        flex-shrink: 0;
    }

    .status-badge.sb5479736 {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-active.sb5479736 {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.25);
    }

    .status-inactive.sb5479736 {
        background: rgba(107, 114, 128, 0.1);
        color: #4b5563;
        border: 1px solid rgba(107, 114, 128, 0.25);
    }

    .user-card__actions.sb5479736 {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-action.sb5479736 {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 34px;
        padding: 0 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid var(--line);
        background: var(--paper);
        cursor: pointer;
        transition: all .2s ease;
        color: var(--text);
    }

    .btn-edit.sb5479736:hover {
        border-color: var(--river);
        color: var(--river);
        background: var(--sky-soft);
    }

    .btn-delete.sb5479736:hover {
        border-color: #ef4444;
        color: #dc2626;
        background: #fef2f2;
    }

    /* Empty state */
    .empty-state.sb5479736 {
        text-align: center;
        padding: 56px 24px;
        background: var(--paper);
        border: 2px dashed var(--line);
        border-radius: var(--r-card);
        margin-top: 20px;
    }

    .empty-icon.sb5479736 {
        font-size: 44px;
        line-height: 1;
        margin-bottom: 12px;
    }

    .empty-state h3.sb5479736 {
        margin: 0 0 6px;
        font-size: 18px;
        font-weight: 800;
        color: var(--ink);
    }

    .empty-state p.sb5479736 {
        margin: 0 0 20px;
        font-size: 14px;
        color: var(--muted);
    }

    /* Modal */
    .modal-overlay.sb5479736 {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 1000;
        animation: editorFadeIn .2s ease;
    }

    .modal-dialog.sb5479736 {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1001;
        width: min(480px, calc(100vw - 32px));
        max-height: calc(100vh - 48px);
        overflow-y: auto;
        background: var(--paper);
        border-radius: var(--r-card);
        border: 1px solid var(--line);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        animation: editorModalIn .25s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .modal-content.sb5479736 {
        display: flex;
        flex-direction: column;
    }

    .modal-header.sb5479736 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 24px 16px;
        border-bottom: 1px solid var(--line);
    }

    .modal-header h2.sb5479736 {
        margin: 0;
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -.02em;
        color: var(--ink);
    }

    .modal-close-btn.sb5479736 {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border: none;
        background: transparent;
        border-radius: 8px;
        font-size: 24px;
        line-height: 1;
        color: var(--muted);
        cursor: pointer;
        transition: all .2s ease;
    }

    .modal-close-btn.sb5479736:hover {
        background: var(--fog);
        color: var(--ink);
    }

    .modal-alert.sb5479736 {
        margin: 16px 24px 0;
        padding: 10px 14px;
        border-radius: var(--r);
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        font-size: 13.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .modal-body.sb5479736 {
        padding: 20px 24px 24px;
    }

    .modal-form.sb5479736 {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .form-group.sb5479736 {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-group label.sb5479736 {
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
    }

    .text-danger.sb5479736 {
        color: #dc2626;
        margin-left: 2px;
    }

    .form-group input.sb5479736, .form-group select.sb5479736 {
        width: 100%;
        height: 44px;
        padding: 0 14px;
        border: 1px solid var(--line);
        border-radius: var(--r);
        font-size: 14px;
        color: var(--ink);
        background: var(--paper);
        transition: border-color .2s, box-shadow .2s;
        outline: none;
    }

    .form-group input.sb5479736:focus, .form-group select.sb5479736:focus {
        border-color: var(--river);
        box-shadow: 0 0 0 3px rgba(217, 58, 17, 0.12);
    }

    .modal-footer.sb5479736 {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 8px;
        padding-top: 16px;
        border-top: 1px solid var(--line);
    }

    @keyframes editorFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes editorModalIn {
        from {
            opacity: 0;
            transform: translate(-50%, -46%) scale(0.96);
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }
    }

    @media (max-width: 640px) {
        .user-card.sb5479736 {
            flex-direction: column;
            align-items: stretch;
            gap: 14px;
        }

        .user-card__tail.sb5479736 {
            justify-content: space-between;
        }

        .editor-pill-group.sb5479736 {
            margin-left: 0;
            width: 100%;
        }
    }'); ?>

<?php if(!array_key_exists('users', get_defined_vars())) $users = [
        [ 'id'=> 1, 'name'=> 'Nguyễn Văn An', 'email'=> 'an.nguyen@saola.dev', 'status'=> 'active' ],
        [ 'id'=> 2, 'name'=> 'Trần Thị Bình', 'email'=> 'binh.tran@saola.dev', 'status'=> 'inactive' ],
        [ 'id'=> 3, 'name'=> 'Lê Hoàng Cường', 'email'=> 'cuong.le@saola.dev', 'status'=> 'active' ]
    ]; ?>
@useState($userList, $users)
@useState($showForm, false)
@useState($isEdit, false)
@useState($formId, 0)
@useState($formName, '')
@useState($formEmail, '')
@useState($formStatus, 'active')
@useState($formError, '')
@useState($nextId, 4)
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.item_editor_page.meta.title'))
    @section('meta:description', trans('site.item_editor_page.meta.description'))
    @section('meta:keywords', 'saola modal editor, quan ly item, bind directive, key reconciliation, crud demo')

    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 'sb5479736', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11', 'sb5479736'])>{{ trans('site.item_editor_page.hero.kicker') }}</span></p>
        <h1 @class([$__VIEW_ID__ . '-smain-2', 'sb5479736'])>{{ trans('site.item_editor_page.hero.title') }}</h1>
        <p @class([$__VIEW_ID__ . '-smain-3', 'sb5479736', 'lab-lead'])>
            @startMarker('output', 'smain-3o1'){!! trans('site.item_editor_page.hero.lead') !!}@endMarker('output', 'smain-3o1')
        </p>
        <div @class([$__VIEW_ID__ . '-smain-4', 'sb5479736', 'lab-toolbar', 'editor-toolbar'])>
            <button @class([$__VIEW_ID__ . '-smain-41', 'sb5479736', 'button', 'button-primary'])>
                <span @class([$__VIEW_ID__ . '-smain-411', 'sb5479736'])>{{ trans('site.item_editor_page.hero.btn_add') }}</span>
            </button>
            <button @class([$__VIEW_ID__ . '-smain-42', 'sb5479736', 'button'])>
                <span @class([$__VIEW_ID__ . '-smain-421', 'sb5479736'])>{{ trans('site.item_editor_page.hero.btn_reverse') }}</span>
            </button>
            <button @class([$__VIEW_ID__ . '-smain-43', 'sb5479736', 'button'])>
                <span @class([$__VIEW_ID__ . '-smain-431', 'sb5479736'])>{{ trans('site.item_editor_page.hero.btn_reset') }}</span>
            </button>
            <div @class([$__VIEW_ID__ . '-smain-44', 'sb5479736', 'editor-pill-group'])>
                <span @class([$__VIEW_ID__ . '-smain-441', 'sb5479736', 'editor-pill'])>{{ trans('site.item_editor_page.hero.total') }} <strong @class([$__VIEW_ID__ . '-smain-4411', 'sb5479736'])>@startMarker('output', 'smain-4411o1'){{ count($userList) }}@endMarker('output', 'smain-4411o1')</strong></span>
            </div>
        </div>

        @startMarker('reactive', 'smain-r1', ['stateKey' => ['showForm'], 'type' => 'if'])
        @if($showForm)
            <div @class([$__VIEW_ID__ . '-smain-r1k11', 'sb5479736', 'modal-overlay'])></div>
            <div @class([$__VIEW_ID__ . '-smain-r1k12', 'sb5479736', 'modal-dialog']) @attr(['role' => 'dialog', 'aria-modal' => 'true'])>
                <div @class([$__VIEW_ID__ . '-smain-r1k121', 'sb5479736', 'modal-content'])>
                    <div @class([$__VIEW_ID__ . '-smain-r1k1211', 'sb5479736', 'modal-header'])>
                        <h2 @class([$__VIEW_ID__ . '-smain-r1k12111', 'sb5479736'])>@startMarker('output', 'smain-r1k12111o1'){{ $isEdit ? trans('site.item_editor_page.hero.modal_edit') : trans('site.item_editor_page.hero.modal_new') }}@endMarker('output', 'smain-r1k12111o1')</h2>
                        <button @class([$__VIEW_ID__ . '-smain-r1k12112', 'sb5479736', 'modal-close-btn']) @attr(['aria-label' => trans('site.item_editor_page.modal.close_aria')])>&times;</button>
                    </div>

                    @startMarker('reactive', 'smain-r1k121r1', ['stateKey' => ['formError'], 'type' => 'if'])
                    @if($formError !== '')
<div @class([$__VIEW_ID__ . '-smain-r1k121r1k11', 'sb5479736', 'modal-alert']) @attr(['role' => 'alert'])>
                        <span @class([$__VIEW_ID__ . '-smain-r1k121r1k111', 'sb5479736'])>⚠️</span> @startMarker('output', 'smain-r1k121r1k11o1'){{ $formError }}@endMarker('output', 'smain-r1k121r1k11o1')
                    </div>
@endif
@endMarker('reactive', 'smain-r1k121r1')

                    <div @class([$__VIEW_ID__ . '-smain-r1k1212', 'sb5479736', 'modal-body'])>
                        <form @class([$__VIEW_ID__ . '-smain-r1k12121', 'sb5479736', 'modal-form'])>
                            <div @class([$__VIEW_ID__ . '-smain-r1k121211', 'sb5479736', 'form-group'])>
                                <label @class([$__VIEW_ID__ . '-smain-r1k1212111', 'sb5479736']) @attr(['for' => 'name'])>{{ trans('site.item_editor_page.hero.lbl_name') }} <span @class([$__VIEW_ID__ . '-smain-r1k12121111', 'sb5479736', 'text-danger'])>*</span></label>
                                <input @class([$__VIEW_ID__ . '-smain-r1k1212112', 'sb5479736']) @attr(['type' => 'text', 'id' => 'name', 'placeholder' => trans('site.item_editor_page.modal.ph_name')]) @bind($formName) />
                            </div>

                            <div @class([$__VIEW_ID__ . '-smain-r1k121212', 'sb5479736', 'form-group'])>
                                <label @class([$__VIEW_ID__ . '-smain-r1k1212121', 'sb5479736']) @attr(['for' => 'email'])>{{ trans('site.item_editor_page.hero.lbl_email') }} <span @class([$__VIEW_ID__ . '-smain-r1k12121211', 'sb5479736', 'text-danger'])>*</span></label>
                                <input @class([$__VIEW_ID__ . '-smain-r1k1212122', 'sb5479736']) @attr(['type' => 'email', 'id' => 'email', 'placeholder' => trans('site.item_editor_page.modal.ph_email')]) @bind($formEmail) />
                            </div>

                            <div @class([$__VIEW_ID__ . '-smain-r1k121213', 'sb5479736', 'form-group'])>
                                <label @class([$__VIEW_ID__ . '-smain-r1k1212131', 'sb5479736']) @attr(['for' => 'status'])>{{ trans('site.item_editor_page.hero.lbl_status') }}</label>
                                <select @class([$__VIEW_ID__ . '-smain-r1k1212132', 'sb5479736']) @attr(['id' => 'status']) @bind($formStatus)>
                                    <option @class([$__VIEW_ID__ . '-smain-r1k12121321', 'sb5479736']) @attr(['value' => 'active'])>{{ trans('site.item_editor_page.modal.status_active') }}</option>
                                    <option @class([$__VIEW_ID__ . '-smain-r1k12121322', 'sb5479736']) @attr(['value' => 'inactive'])>{{ trans('site.item_editor_page.modal.status_inactive') }}</option>
                                </select>
                            </div>

                            <div @class([$__VIEW_ID__ . '-smain-r1k121214', 'sb5479736', 'modal-footer'])>
                                <button @class([$__VIEW_ID__ . '-smain-r1k1212141', 'sb5479736', 'button']) @attr(['type' => 'button'])>{{ trans('site.item_editor_page.hero.btn_cancel') }}</button>
                                <button @class([$__VIEW_ID__ . '-smain-r1k1212142', 'sb5479736', 'button', 'button-primary']) @attr(['type' => 'submit'])>@startMarker('output', 'smain-r1k1212142o1'){{ $isEdit ? trans('site.item_editor_page.hero.btn_save_edit') : trans('site.item_editor_page.hero.btn_save_new') }}@endMarker('output', 'smain-r1k1212142o1')</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
        @endMarker('reactive', 'smain-r1')

        <div @class([$__VIEW_ID__ . '-smain-5', 'sb5479736', 'user-list'])>
            @startMarker('reactive', 'smain-5l1', ['stateKey' => ['userList'], 'type' => 'foreach'])
            @foreach($userList as $user)
<div @class([$__VIEW_ID__ . "-smain-5l11-{$user['id']}", 'sb5479736', 'user-card'])>
                <div @class([$__VIEW_ID__ . "-smain-5l111-{$user['id']}", 'sb5479736', 'user-card__lead'])>
                    <div @class([$__VIEW_ID__ . "-smain-5l1111-{$user['id']}", 'sb5479736', 'user-avatar'])>
                        <svg @class([$__VIEW_ID__ . "-smain-5l11111-{$user['id']}", 'sb5479736']) @attr(['viewBox' => '0 0 24 24', 'width' => '20', 'height' => '20', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '2', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round'])>
                            <path @class([$__VIEW_ID__ . "-smain-5l111111-{$user['id']}", 'sb5479736']) @attr(['d' => 'M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2'])></path>
                            <circle @class([$__VIEW_ID__ . "-smain-5l111112-{$user['id']}", 'sb5479736']) @attr(['cx' => '12', 'cy' => '7', 'r' => '4'])></circle>
                        </svg>
                    </div>
                    <div @class([$__VIEW_ID__ . "-smain-5l1112-{$user['id']}", 'sb5479736', 'user-info'])>
                        <div @class([$__VIEW_ID__ . "-smain-5l11121-{$user['id']}", 'sb5479736', 'user-title-row'])>
                            <strong @class([$__VIEW_ID__ . "-smain-5l111211-{$user['id']}", 'sb5479736', 'user-name'])>@startMarker('output', "smain-5l111211o1-{$user['id']}"){{ $user['name'] }}@endMarker('output', "smain-5l111211o1-{$user['id']}")</strong>
                            <span @class([$__VIEW_ID__ . "-smain-5l111212-{$user['id']}", 'sb5479736', 'user-id'])>#@startMarker('output', "smain-5l111212o1-{$user['id']}"){{ $user['id'] }}@endMarker('output', "smain-5l111212o1-{$user['id']}")</span>
                        </div>
                        <div @class([$__VIEW_ID__ . "-smain-5l11122-{$user['id']}", 'sb5479736', 'user-email'])>@startMarker('output', "smain-5l11122o1-{$user['id']}"){{ $user['email'] }}@endMarker('output', "smain-5l11122o1-{$user['id']}")</div>
                    </div>
                </div>
                <div @class([$__VIEW_ID__ . "-smain-5l112-{$user['id']}", 'sb5479736', 'user-card__tail'])>
                    <span @class([$__VIEW_ID__ . "-smain-5l1121-{$user['id']}", 'sb5479736', 'status-badge', 'status-active'=> $user['status'] === 'active', 'status-inactive'=> $user['status'] !== 'active'])>
                        @startMarker('output', "smain-5l1121o1-{$user['id']}"){{ $user['status'] === 'active' ? trans('site.item_editor_page.table.status_active_dot') : trans('site.item_editor_page.table.status_inactive_dot') }}@endMarker('output', "smain-5l1121o1-{$user['id']}")
                    </span>
                    <div @class([$__VIEW_ID__ . "-smain-5l1122-{$user['id']}", 'sb5479736', 'user-card__actions'])>
                        <button @class([$__VIEW_ID__ . "-smain-5l11221-{$user['id']}", 'sb5479736', 'btn-action', 'btn-edit']) @attr(['title' => trans('site.item_editor_page.hero.btn_edit_title')])>
                            <span @class([$__VIEW_ID__ . "-smain-5l112211-{$user['id']}", 'sb5479736'])>@startMarker('output', "smain-5l112211o1-{$user['id']}"){{ trans('site.item_editor_page.table.btn_edit') }}@endMarker('output', "smain-5l112211o1-{$user['id']}")</span>
                        </button>
                        <button @class([$__VIEW_ID__ . "-smain-5l11222-{$user['id']}", 'sb5479736', 'btn-action', 'btn-delete']) @attr(['title' => trans('site.item_editor_page.hero.btn_delete_title')])>
                            <span @class([$__VIEW_ID__ . "-smain-5l112221-{$user['id']}", 'sb5479736'])>@startMarker('output', "smain-5l112221o1-{$user['id']}"){{ trans('site.item_editor_page.table.btn_delete') }}@endMarker('output', "smain-5l112221o1-{$user['id']}")</span>
                        </button>
                    </div>
                </div>
            </div>
@endforeach
@endMarker('reactive', 'smain-5l1')
        </div>

        @startMarker('reactive', 'smain-r2', ['stateKey' => ['userList'], 'type' => 'if'])
        @if(count($userList) === 0)
<div @class([$__VIEW_ID__ . '-smain-r2k11', 'sb5479736', 'empty-state'])>
                <div @class([$__VIEW_ID__ . '-smain-r2k111', 'sb5479736', 'empty-icon'])>👥</div>
                <h3 @class([$__VIEW_ID__ . '-smain-r2k112', 'sb5479736'])>{{ trans('site.item_editor_page.table.empty_title') }}</h3>
                <p @class([$__VIEW_ID__ . '-smain-r2k113', 'sb5479736'])>{{ trans('site.item_editor_page.table.empty_desc') }}</p>
                <button @class([$__VIEW_ID__ . '-smain-r2k114', 'sb5479736', 'button', 'button-primary'])>{{ trans('site.item_editor_page.hero.btn_add') }}</button>
            </div>
@endif
@endMarker('reactive', 'smain-r2')
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1', 'sb5479736'])>{{ trans('site.item_editor_page.hero.aside_title') }}</h2>
        <ul @class([$__VIEW_ID__ . '-saside-2', 'sb5479736', 'check-list'])>
            <li @class([$__VIEW_ID__ . '-saside-21', 'sb5479736'])>@startMarker('output', 'saside-21o1'){!! trans('site.item_editor_page.aside_item1') !!}@endMarker('output', 'saside-21o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-22', 'sb5479736'])>@startMarker('output', 'saside-22o1'){!! trans('site.item_editor_page.aside_item2') !!}@endMarker('output', 'saside-22o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-23', 'sb5479736'])>@startMarker('output', 'saside-23o1'){!! trans('site.item_editor_page.aside_item3') !!}@endMarker('output', 'saside-23o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-24', 'sb5479736'])>@startMarker('output', 'saside-24o1'){!! trans('site.item_editor_page.aside_item4') !!}@endMarker('output', 'saside-24o1')</li>
        </ul>
        <p @class([$__VIEW_ID__ . '-saside-3', 'sb5479736', 'lab-note'])>
            {{ trans('site.item_editor_page.aside_tip') }}
        </p>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 'sb5479736', 'lab-source-title'])>{{ trans('site.item_editor_page.hero.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 'sb5479736', 'lab-source-note'])>{{ trans('site.item_editor_page.hero.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&#64;props({ users: [] }: { users: UserItem[] })

&#64;states({
    userList: users,
    showForm: false,
    formName: ''
})

&lt;template&gt;
    &#64;foreach(userList as user)
        &#64;key(user['id'])
        &lt;tr&gt;
            &lt;td&gt;{{ user['name'] }}&lt;/td&gt;
            &lt;td&gt;&lt;button &#64;click(showEditForm(user))&gt;Sửa&lt;/button&gt;&lt;/td&gt;
        &lt;/tr&gt;
    &#64;endforeach

    &#64;if(showForm)
        &lt;form &#64;submit.prevent(save())&gt;
            &lt;input type="text" &#64;bind(formName)&gt;
        &lt;/form&gt;
    &#64;endif
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'ssource-c1')
    @endblock
