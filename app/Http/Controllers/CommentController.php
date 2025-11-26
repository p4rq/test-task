<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Task;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    use AuthorizesRequests;

    /**
     * Сохранить новый комментарий.
     */
    public function store(StoreCommentRequest $request, Task $task): RedirectResponse
    {
        Comment::create([
            'user_id' => Auth::id(),
            'task_id' => $task->id,
            'message' => $request->validated('message'),
        ]);

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Комментарий успешно добавлен!');
    }

    /**
     * Удалить комментарий.
     */
    public function destroy(Task $task, Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Комментарий успешно удален!');
    }
}
