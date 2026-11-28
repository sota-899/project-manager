<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // タスクの新規追加
    public function store(Request $request, Project $project)
    {
        abort_if($project->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'due_date' => ['nullable', 'date'],
        ]);

        $project->tasks()->create($validated);

        return redirect()->route('projects.show', $project)->with('success', 'タスクを追加しました。');
    }

    // タスクの完了・未完了の切り替え
    public function toggle(Task $task)
    {
        abort_if($task->project->user_id !== auth()->id(), 403);

        $task->update([
            'is_completed' => ! $task->is_completed,
        ]);

        return redirect()->route('projects.show', $task->project);
    }

    // タスクの削除
    public function destroy(Task $task)
    {
        abort_if($task->project->user_id !== auth()->id(), 403);

        $project = $task->project;
        $task->delete();

        return redirect()->route('projects.show', $project)->with('success', 'タスクを削除しました。');
    }
}