<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // プロジェクト一覧画面
    public function index()
    {
        // ログイン中ユーザーのプロジェクトだけを取得（新しい順）
        $projects = auth()->user()->projects()->with('tasks')->latest()->get();

        return view('projects.index', compact('projects'));
    }

    // 新規作成画面
    public function create()
    {
        return view('projects.create');
    }

    // 新規保存処理
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:not_started,in_progress,completed'],
            'due_date' => ['nullable', 'date'],
        ]);

        auth()->user()->projects()->create($validated);

        return redirect()->route('projects.index')->with('success', 'プロジェクトを作成しました。');
    }

    // 詳細画面（タスク一覧もここに表示する予定）
    public function show(Project $project)
    {
        abort_if($project->user_id !== auth()->id(), 403);

        $project->load('tasks');

        return view('projects.show', compact('project'));
    }

    // 編集画面
    public function edit(Project $project)
    {
        abort_if($project->user_id !== auth()->id(), 403);

        return view('projects.edit', compact('project'));
    }

    // 更新処理
    public function update(Request $request, Project $project)
    {
        abort_if($project->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:not_started,in_progress,completed'],
            'due_date' => ['nullable', 'date'],
        ]);

        $project->update($validated);

        return redirect()->route('projects.show', $project)->with('success', 'プロジェクトを更新しました。');
    }

    // 削除処理
    public function destroy(Project $project)
    {
        abort_if($project->user_id !== auth()->id(), 403);

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'プロジェクトを削除しました。');
    }
}