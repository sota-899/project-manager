<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                プロジェクト一覧
            </h2>
            <a href="{{ route('projects.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">
                ＋ 新規プロジェクト
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            @if ($projects->isEmpty())
                <div class="bg-white p-8 rounded-lg shadow text-center text-gray-500">
                    プロジェクトがまだありません。右上の「＋ 新規プロジェクト」から作成してください。
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($projects as $project)
                        @php
                            $statusLabels = [
                                'not_started' => ['未着手', 'bg-gray-100 text-gray-700'],
                                'in_progress' => ['進行中', 'bg-blue-100 text-blue-700'],
                                'completed'   => ['完了', 'bg-green-100 text-green-700'],
                            ];
                            [$label, $badgeClass] = $statusLabels[$project->status] ?? ['未着手', 'bg-gray-100 text-gray-700'];

                            $totalTasks = $project->tasks->count();
                            $completedTasks = $project->tasks->where('is_completed', true)->count();
                            $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                        @endphp

                        <div class="bg-white p-6 rounded-lg shadow flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start gap-2 mb-2">
                                    <a href="{{ route('projects.show', $project) }}" class="text-lg font-bold text-gray-900 hover:text-blue-600">
                                        {{ $project->title }}
                                    </a>
                                    <span class="px-2 py-1 text-xs font-semibold rounded {{ $badgeClass }} shrink-0">
                                        {{ $label }}
                                    </span>
                                </div>

                                @if ($project->description)
                                    <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $project->description }}</p>
                                @endif

                                {{-- ミニ進捗バー --}}
                                <div class="mb-4">
                                    <div class="flex justify-between text-xs text-gray-500 mb-1">
                                        <span>進捗: {{ $progress }}%</span>
                                        <span>{{ $completedTasks }}/{{ $totalTasks }} タスク</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-gray-100 flex justify-between items-center text-xs text-gray-500">
                                <span>期限: {{ $project->due_date ?? '未設定' }}</span>
                                <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:underline font-medium">
                                    詳細を見る →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>