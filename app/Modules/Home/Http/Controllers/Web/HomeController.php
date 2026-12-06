<?php

namespace App\Modules\Home\Http\Controllers\Web;

use App\Http\Controllers\WebController;
use App\Modules\Home\Services\TodoStore;
use App\Support\Site;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class HomeController extends WebController
{
    protected $module = 'home';

    public function show(): View|JsonResponse
    {
        [$locale, $slug] = Site::resolve(request()->path());
        $view = config('site.pages')[$slug] ?? null;
        abort_unless($view, 404);
        app()->setLocale($locale);

        return $this->responseModule([], $view);
    }

    public function index(): View|JsonResponse
    {
        return $this->show();
    }

    public function about(): View|JsonResponse
    {
        return $this->show();
    }

    public function privacy(): View|JsonResponse
    {
        return $this->show();
    }

    public function terms(): View|JsonResponse
    {
        return $this->show();
    }

    public function contact(): View|JsonResponse
    {
        return $this->show();
    }

    public function languageDemo(Request $request)
    {
        abort_unless(config('sao.i18n.demo_enabled'), 404);
        $locale = $request->query('locale', $request->getPreferredLanguage() ?: config('app.locale'));
        abort_unless(is_string($locale) && preg_match('/^[a-zA-Z]{2,3}(?:[-_][a-zA-Z0-9]{2,8})*$/D', $locale), 422);
        app()->setLocale($locale);
        try {
            $i18n = app(\Saola\Core\Language\ClientCatalogs::class)->clientConfig('language-demo', $locale);
            $request->attributes->set('saola.i18n', $i18n);
        } catch (\Throwable $e) {
            // Khi chưa có kết nối DB (vd static build hoặc môi trường chưa migrate)
        }
        $dictionaryRoute = Route::has('system.language.dictionary') ? 'system.language.dictionary' : 'saola.language.dictionary';
        return $this->response([
            'dictionaryBase' => str_replace('_locale_', '', route($dictionaryRoute, ['scope' => 'language-demo', 'locale' => '_locale_'])),
        ]);
    }

    public function todo(TodoStore $store)
    {
        // Nêu view tường minh: tên route bản tiếng Việt (`todo.vi`) không suy ra
        // được view, và khi đó response() trả JSON cho cả trình duyệt.
        return $this->responseModule($this->todoData($store->all()), 'todo');
    }

    public function storeTodo(Request $request, TodoStore $store)
    {
        $input = $request->validate(['text' => ['required', 'string', 'max:500']]);
        return $this->response($this->todoData($store->create($input['text'])), null, ['forceJson' => true, 'status' => 201]);
    }

    public function updateTodo(Request $request, TodoStore $store, int $id)
    {
        $input = $request->validate(['completed' => ['required', 'boolean']]);
        return $this->response($this->todoData($store->update($id, (bool) $input['completed'])), null, ['forceJson' => true]);
    }

    public function deleteTodo(TodoStore $store, int $id)
    {
        return $this->response($this->todoData($store->delete($id)), null, ['forceJson' => true]);
    }

    public function clearCompletedTodos(TodoStore $store)
    {
        return $this->response($this->todoData($store->clearCompleted()), null, ['forceJson' => true]);
    }

    private function todoData(array $todos): array
    {
        $completed = count(array_filter($todos, fn ($todo) => $todo['completed']));
        return [
            'initialTodos' => $todos,
            'initialActiveCount' => count($todos) - $completed,
            'initialCompletedCount' => $completed,
        ];
    }
}
