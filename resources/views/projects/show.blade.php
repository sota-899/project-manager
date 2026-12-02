<x-app-layout>
   <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $project->title }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    作成者: {{ $project->user->name }}
                </p>
            </div>

            @if ($project->user_id === Auth::id())
                <div class="flex gap-2">
                    <a href="{{ route('projects.edit', $project) }}" class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">
                        編集
                    </a>
                    <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('このプロジェクトを削除しますか？関連するタスクもすべて消えます。')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md text-sm hover:bg-red-700">
                            削除
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot><x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $project->title }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    作成者: {{ $project->user->name }}
                </p>
            </div>

            @if ($project->user_id === Auth::id())
                <div class="flex gap-2">
                    <a href="{{ route('projects.edit', $project) }}" class="bg-gray-600 text-white px-4 py-2 rounded-md text-sm hover:bg-gray-700">
                        編集
                    </a>
                    <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('このプロジェクトを削除しますか？関連するタスクもすべて消えます。')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md text-sm hover:bg-red-700">
                            削除
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    @php
        $totalTasks = $project->tasks->count();
        $completedTasks = $project->tasks->where('is_completed', true)->count();
        $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
    @endphp

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- プロジェクト概要と進捗バー --}}
            <div class="bg-white p-6 rounded-lg shadow space-y-4">
                <div class="text-sm text-gray-500">
                    期限: <span class="font-medium text-gray-800">{{ $project->due_date ?? '未設定' }}</span>
                </div>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $project->description ?: '概要はありません。' }}</p>

                <div class="pt-4 border-t border-gray-100">
                    <div class="flex justify-between items-center text-sm mb-1">
                        <span class="font-medium text-gray-700">進捗率</span>
                        <span class="font-bold text-blue-600">{{ $progress }}%（{{ $completedTasks }} / {{ $totalTasks }} 完了）</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-blue-600 h-3 rounded-full transition-all duration-300" style="width: {{ $progress }}%"></div>
                    </div>
                </div>
            </div>

            {{-- タスク追加フォーム --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">タスクを追加</h3>
                <form method="POST" action="{{ route('tasks.store', $project) }}" class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="タスク名を入力..." required
                           class="flex-1 rounded-md border-gray-300 shadow-sm text-sm">
                    <input type="date" name="due_date" value="{{ old('due_date') }}"
                           class="rounded-md border-gray-300 shadow-sm text-sm">
                    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-blue-700 shrink-0">
                        追加
                    </button>
                </form>
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- タスク一覧 --}}
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">タスク一覧</h3>

                @if ($project->tasks->isEmpty())
                    <p class="text-sm text-gray-500 text-center py-4">まだタスクがありません。上のフォームから追加してください。</p>
                @else
                    <ul class="divide-y divide-gray-100">
                        @foreach ($project->tasks as $task)
                            <li class="py-3 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-5 h-5 rounded border flex items-center justify-center {{ $task->is_completed ? 'bg-blue-600 border-blue-600 text-white' : 'border-gray-300 bg-white hover:border-blue-500' }}">
                                            @if ($task->is_completed)
                                                ✓
                                            @endif
                                        </button>
                                    </form>
                                    <div>
                                        <p class="text-sm font-medium {{ $task->is_completed ? 'line-through text-gray-400' : 'text-gray-800' }}">
                                            {{ $task->title }}
                                        </p>
                                        @if ($task->due_date)
                                            <p class="text-xs text-gray-400">期限: {{ $task->due_date }}</p>
                                        @endif
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('このタスクを削除しますか？')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-500 hover:underline">
                                        削除
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div>
                <a href="{{ route('projects.index') }}" class="text-sm text-blue-600 hover:underline">
                    ← プロジェクト一覧に戻る
                </a>
            </div>
        </div>
    </div>
</x-app-layout>