<?php $__helper->addStyle('.todo-row.completed strong.s65ba99a8 { text-decoration: line-through; color: #79808b; }
    .todo-row.completed .todo-check.s65ba99a8 { background: var(--river); border-color: var(--river); color: white; }'); ?>

@vars($initialTodos =  [], $initialActiveCount = 0, $initialCompletedCount = 0)
@useState($todos, $initialTodos)
@useState($newTodo, '')
@useState($filter, 'all')
@useState($activeCount, $initialActiveCount)
@useState($completedCount, $initialCompletedCount)
@useState($busy, false)
@useState($syncError, '')
@exec($__ONE_COMPONENT_REGISTRY__ = ['code-block' => $__component__ . 'code-block']) {{-- Khai báo để sử dụng các component đã đăng ký trong $__ONE_COMPONENT_REGISTRY__ --}}
@await
@extends($__layout__ . 'lab')
    @section('meta:title', trans('site.todo_page.meta.title'))
    @section('meta:description', trans('site.todo_page.meta.description'))
    @section('meta:keywords', trans('site.todo_page.meta.keywords'))
    @block('main')
        <p @class([$__VIEW_ID__ . '-smain-1', 's65ba99a8', 'kicker'])><span @class([$__VIEW_ID__ . '-smain-11', 's65ba99a8'])>{{ trans('site.todo_page.hero.kicker') }}</span></p>
        <div @class([$__VIEW_ID__ . '-smain-2', 's65ba99a8', 'workspace-topbar'])>
            <div @class([$__VIEW_ID__ . '-smain-21', 's65ba99a8'])>
                <h1 @class([$__VIEW_ID__ . '-smain-211', 's65ba99a8'])>{{ trans('site.todo_page.hero.title') }}</h1>
                <p @class([$__VIEW_ID__ . '-smain-212', 's65ba99a8', 'lab-lead'])>@startMarker('output', 'smain-212o1'){!! trans('site.todo_page.hero.lead') !!}@endMarker('output', 'smain-212o1')</p>
            </div>
            <div @class([$__VIEW_ID__ . '-smain-22', 's65ba99a8', 'completion-ring'])>
                <strong @class([$__VIEW_ID__ . '-smain-221', 's65ba99a8'])>@startMarker('output', 'smain-221o1'){{ $completedCount }}@endMarker('output', 'smain-221o1')/@startMarker('output', 'smain-221o2'){{ count($todos) }}@endMarker('output', 'smain-221o2')</strong><span @class([$__VIEW_ID__ . '-smain-222', 's65ba99a8'])>complete</span>
            </div>
        </div>

        <section @class([$__VIEW_ID__ . '-smain-3', 's65ba99a8', 'todo-board'])>
            @startMarker('reactive', 'smain-3r1', ['stateKey' => ['syncError'], 'type' => 'if'])
            @if($syncError !== '')
<p @class([$__VIEW_ID__ . '-smain-3r1k11', 's65ba99a8']) @attr(['role' => 'alert'])>@startMarker('output', 'smain-3r1k11o1'){{ $syncError }}@endMarker('output', 'smain-3r1k11o1')</p>
@endif
@endMarker('reactive', 'smain-3r1')
            <form @class([$__VIEW_ID__ . '-smain-31', 's65ba99a8', 'todo-entry'])>
                <label @class([$__VIEW_ID__ . '-smain-311', 's65ba99a8']) @attr(['for' => 'new-task'])>{{ trans('site.todo_page.form.label') }}</label>
                <div @class([$__VIEW_ID__ . '-smain-312', 's65ba99a8'])>
                    <input @class([$__VIEW_ID__ . '-smain-3121', 's65ba99a8']) @attr(['id' => 'new-task', 'type' => 'text', 'maxlength' => '500', 'placeholder' => trans('site.todo_page.form.placeholder')]) @bind($newTodo)>
                    <button @class([$__VIEW_ID__ . '-smain-3122', 's65ba99a8']) @attr(['type' => 'submit']) @disabled($busy)>{{ trans('site.todo_page.form.submit') }} <span @class([$__VIEW_ID__ . '-smain-31221', 's65ba99a8'])>+</span></button>
                </div>
            </form>
            <div @class([$__VIEW_ID__ . '-smain-32', 's65ba99a8', 'todo-toolbar'])>
                <div @class([$__VIEW_ID__ . '-smain-321', 's65ba99a8'])>
                    <button @class([$__VIEW_ID__ . '-smain-3211', 's65ba99a8', 'active'=> $filter === 'all'])>@startMarker('output', 'smain-3211o1'){{ trans('site.todo_page.filter.all') }}@endMarker('output', 'smain-3211o1') <span @class([$__VIEW_ID__ . '-smain-32111', 's65ba99a8'])>@startMarker('output', 'smain-32111o1'){{ count($todos) }}@endMarker('output', 'smain-32111o1')</span></button>
                    <button @class([$__VIEW_ID__ . '-smain-3212', 's65ba99a8', 'active'=> $filter === 'active'])>@startMarker('output', 'smain-3212o1'){{ trans('site.todo_page.filter.active') }}@endMarker('output', 'smain-3212o1') <span @class([$__VIEW_ID__ . '-smain-32121', 's65ba99a8'])>@startMarker('output', 'smain-32121o1'){{ $activeCount }}@endMarker('output', 'smain-32121o1')</span></button>
                    <button @class([$__VIEW_ID__ . '-smain-3213', 's65ba99a8', 'active'=> $filter === 'done'])>@startMarker('output', 'smain-3213o1'){{ trans('site.todo_page.filter.done') }}@endMarker('output', 'smain-3213o1') <span @class([$__VIEW_ID__ . '-smain-32131', 's65ba99a8'])>@startMarker('output', 'smain-32131o1'){{ $completedCount }}@endMarker('output', 'smain-32131o1')</span></button>
                </div>
                <button @class([$__VIEW_ID__ . '-smain-322', 's65ba99a8', 'clear-button']) @disabled($busy)>@startMarker('output', 'smain-322o1'){{ trans('site.todo_page.filter.refresh') }}@endMarker('output', 'smain-322o1')</button>
                <button @class([$__VIEW_ID__ . '-smain-323', 's65ba99a8', 'clear-button']) @disabled($busy || $completedCount === 0)>@startMarker('output', 'smain-323o1'){{ trans('site.todo_page.filter.clear') }}@endMarker('output', 'smain-323o1')</button>
            </div>
            <div @class([$__VIEW_ID__ . '-smain-33', 's65ba99a8', 'todo-list'])>
                @startMarker('reactive', 'smain-33r1', ['stateKey' => ['todos'], 'type' => 'if'])
                @if(count($todos) === 0)
<div @class([$__VIEW_ID__ . '-smain-33r1k11', 's65ba99a8', 'empty-state'])>
                    <span @class([$__VIEW_ID__ . '-smain-33r1k111', 's65ba99a8'])>○</span>
                    <h2 @class([$__VIEW_ID__ . '-smain-33r1k112', 's65ba99a8'])>{{ trans('site.todo_page.empty.title') }}</h2>
                    <p @class([$__VIEW_ID__ . '-smain-33r1k113', 's65ba99a8'])>{{ trans('site.todo_page.empty.desc') }}</p>
                </div>
@endif
@endMarker('reactive', 'smain-33r1')
                @startMarker('reactive', 'smain-33l2', ['stateKey' => ['todos'], 'type' => 'foreach'])
                @foreach($todos as $todo)
@startMarker('reactive', "smain-33l2r1-{$todo['id']}", ['stateKey' => ['filter'], 'type' => 'if'])
@if($filter === 'all' || ($filter === 'active' && !$todo['completed']) || ($filter === 'done' && $todo['completed']))
<article @class([$__VIEW_ID__ . "-smain-33l2r1k11-{$todo['id']}", 's65ba99a8', 'todo-row', 'completed'=> $todo['completed']])>
                    <button @class([$__VIEW_ID__ . "-smain-33l2r1k111-{$todo['id']}", 's65ba99a8', 'todo-check']) @attr(['aria-label' => 'Toggle task']) @disabled($busy)>
                        @startMarker('reactive', "smain-33l2r1k111r1-{$todo['id']}", ['stateKey' => [], 'type' => 'if'])
                        @if($todo['completed'])
<span @class([$__VIEW_ID__ . "-smain-33l2r1k111r1k11-{$todo['id']}", 's65ba99a8'])>✓</span>
@endif
@endMarker('reactive', "smain-33l2r1k111r1-{$todo['id']}")
                    </button>
                    <div @class([$__VIEW_ID__ . "-smain-33l2r1k112-{$todo['id']}", 's65ba99a8'])><strong @class([$__VIEW_ID__ . "-smain-33l2r1k1121-{$todo['id']}", 's65ba99a8'])>@startMarker('output', "smain-33l2r1k1121o1-{$todo['id']}"){{ $todo['text'] }}@endMarker('output', "smain-33l2r1k1121o1-{$todo['id']}")</strong><small @class([$__VIEW_ID__ . "-smain-33l2r1k1122-{$todo['id']}", 's65ba99a8'])>SAOLA DEMO · TASK @startMarker('output', "smain-33l2r1k1122o1-{$todo['id']}"){{ $todo['id'] }}@endMarker('output', "smain-33l2r1k1122o1-{$todo['id']}")</small></div>
                    <button @class([$__VIEW_ID__ . "-smain-33l2r1k113-{$todo['id']}", 's65ba99a8', 'todo-delete']) @attr(['aria-label' => 'Delete task']) @disabled($busy)>×</button>
                </article>
@endif
@endMarker('reactive', "smain-33l2r1-{$todo['id']}")
@endforeach
@endMarker('reactive', 'smain-33l2')
            </div>
            <footer @class([$__VIEW_ID__ . '-smain-34', 's65ba99a8', 'todo-summary'])><p @class([$__VIEW_ID__ . '-smain-341', 's65ba99a8'])><span @class([$__VIEW_ID__ . '-smain-3411', 's65ba99a8'])>@startMarker('output', 'smain-3411o1'){{ $activeCount }}@endMarker('output', 'smain-3411o1')</span> items still need attention.</p><a @class([$__VIEW_ID__ . '-smain-342', 's65ba99a8']) @attr(['href' => site_url('about')])>Why Saola handles this differently →</a></footer>
        </section>
    @endblock

    @block('source')
        <h2 @class([$__VIEW_ID__ . '-ssource-1', 's65ba99a8', 'lab-source-title'])>{{ trans('site.todo_page.source_title') }}</h2>
        <p @class([$__VIEW_ID__ . '-ssource-2', 's65ba99a8', 'lab-source-note'])>{{ trans('site.todo_page.source_note') }}</p>
        @startMarker('component', 'ssource-c1')
        @exec($__env->startSection($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@verbatim
&#64;vars(initialTodos: Todo[] = [])
&#64;await
&#64;states({
    todos: initialTodos,
    newTodo: '',
    filter: 'all'
})

&lt;template&gt;
    &lt;form &#64;submit(addTodo(event))&gt;
        &lt;input type="text" &#64;bind(newTodo)&gt;
        &lt;button type="submit"&gt;Add task +&lt;/button&gt;
    &lt;/form&gt;

    &#64;foreach(todos as todo)
        &#64;key(todo['id'])
        &lt;article &#64;class({'completed': todo['completed']})&gt;
            &lt;button &#64;click(toggleTodo(todo['id']))&gt;✓&lt;/button&gt;
            &lt;strong&gt;{{ todo['text'] }}&lt;/strong&gt;
            &lt;button &#64;click(deleteTodo(todo['id']))&gt;×&lt;/button&gt;
        &lt;/article&gt;
    &#64;endforeach
&lt;/template&gt;
@endverbatim
@exec($__env->stopSection())
@exec($__code_block__0_content = $__env->yieldContent($__ONE_COMPONENT_REGISTRY__['code-block'].'_0'))
@include($__component__ . 'code-block', ['lang' => "sao", '__ONE_CHILDREN_CONTENT__' => $__code_block__0_content])
@endMarker('component', 'ssource-c1')
    @endblock

    @block('aside')
        <h2 @class([$__VIEW_ID__ . '-saside-1', 's65ba99a8'])>{{ trans('site.todo_page.aside_title') }}</h2>
        <ul @class([$__VIEW_ID__ . '-saside-2', 's65ba99a8', 'check-list'])>
            <li @class([$__VIEW_ID__ . '-saside-21', 's65ba99a8'])>@startMarker('output', 'saside-21o1'){!! trans('site.todo_page.aside_item1') !!}@endMarker('output', 'saside-21o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-22', 's65ba99a8'])>@startMarker('output', 'saside-22o1'){!! trans('site.todo_page.aside_item2') !!}@endMarker('output', 'saside-22o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-23', 's65ba99a8'])>@startMarker('output', 'saside-23o1'){!! trans('site.todo_page.aside_item3') !!}@endMarker('output', 'saside-23o1')</li>
            <li @class([$__VIEW_ID__ . '-saside-24', 's65ba99a8'])>@startMarker('output', 'saside-24o1'){!! trans('site.todo_page.aside_item4') !!}@endMarker('output', 'saside-24o1')</li>
        </ul>
    @endblock
