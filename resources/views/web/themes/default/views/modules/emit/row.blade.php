@exec($__ONE_COMPONENT_REGISTRY__ = []) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}

<?php if(!array_key_exists('row', get_defined_vars())) $row = null; if(!array_key_exists('origin', get_defined_vars())) $origin = ''; ?>
@wrapper
<li @class([$__VIEW_ID__ . '-e1', 'em-row'])>
        <div @class([$__VIEW_ID__ . '-e11', 'em-row-header'])>
            <span @class([$__VIEW_ID__ . '-e111', 'em-title'])>@startMarker('output', 'e111o1'){{ $origin }}@endMarker('output', 'e111o1') · @startMarker('output', 'e111o2'){{ $row['title'] }}@endMarker('output', 'e111o2')</span>
            <span @class([$__VIEW_ID__ . '-e112', 'em-row-id'])>#@startMarker('output', 'e112o1'){{ $row['id'] }}@endMarker('output', 'e112o1')</span>
        </div>

        <div @class([$__VIEW_ID__ . '-e12', 'em-row-actions'])>
            {{-- payload đơn --}}
            <button @class([$__VIEW_ID__ . '-e121', 'em-pick']) @attr(['type' => 'button'])>@startMarker('output', 'e121o1'){{ trans('site.emit_page.row.btn_pick') }}@endMarker('output', 'e121o1')</button>

            {{-- HAI payload — cha phải nhận đủ cả hai --}}
            <button @class([$__VIEW_ID__ . '-e122', 'em-rename']) @attr(['type' => 'button'])>@startMarker('output', 'e122o1'){{ trans('site.emit_page.row.btn_rename') }}@endMarker('output', 'e122o1')</button>

            {{-- tên sự kiện có ':' + payload là object --}}
            <button @class([$__VIEW_ID__ . '-e123', 'em-tag']) @attr(['type' => 'button'])>@startMarker('output', 'e123o1'){{ trans('site.emit_page.row.btn_tag') }}@endMarker('output', 'e123o1')</button>

            {{-- không payload --}}
            <button @class([$__VIEW_ID__ . '-e124', 'em-bump']) @attr(['type' => 'button'])>@startMarker('output', 'e124o1'){{ trans('site.emit_page.row.btn_bump') }}@endMarker('output', 'e124o1')</button>

            {{-- emit trong <script setup>, và cha trả lời được --}}
            <button @class([$__VIEW_ID__ . '-e125', 'em-close']) @attr(['type' => 'button'])>@startMarker('output', 'e125o1'){{ trans('site.emit_page.row.btn_close') }}@endMarker('output', 'e125o1')</button>
        </div>
    </li>
@endWrapper
