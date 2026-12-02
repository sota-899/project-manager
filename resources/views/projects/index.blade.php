<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">
                    プロジェクト一覧
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    チーム全体の進捗状況を確認・管理できます
                </p>
            </div>
            <a href="{{ route('projects.create') }}"
               class="inline-flex items-center justify-center bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm hover:bg-blue-700 transition">
                ＋ 新規プロジェクト
            </a>
        </div>
    </x-slot>

    @php
        $totalCount      = $projects->count();
        $notStartedCount = $projects->where('status', 'not_started')->count();
        $inProgressCount = $projects->where('status', 'in_progress')->count();
        $completedCount  = $projects->where('status', 'completed')->count();

        // プロジェクトを作成した人の一覧（重複なし）を取得
        $creators = $projects->pluck('user')->unique('id')->values();
    @endphp

    <div class="py-6" x-data="{ filter: 'all', selectedUser: 'all', search: '' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            {{-- フィルター＆検索バー --}}
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                {{-- ステータスタブ --}}
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="filter = 'all'"
                            :class="filter === 'all' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                        すべて ({{ $totalCount }})
                    </button>
                    <button type="button" @click="filter = 'not_started'"
                            :class="filter === 'not_started' ? 'bg-gray-700 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                        未着手 ({{ $notStartedCount }})
                    </button>
                    <button type="button" @click="filter = 'in_progress'"
                            :class="filter === 'in_progress' ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-700 hover:bg-blue-100'"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                        進行中 ({{ $inProgressCount }})
                    </button>
                    <button type="button" @click="filter = 'completed'"
                            :class="filter === 'completed' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                        完了 ({{ $completedCount }})
                    </button>
                </div>

                {{-- 作成者で絞り込み＆タイトル検索 --}}
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <select x-model="selectedUser"
                            class="rounded-lg border-gray-300 text-sm py-1.5 pl-3 pr-8 focus:border-blue-500 focus:ring-blue-500 bg-white">
                        <option value="all">👤 すべての作成者</option>
                        @foreach ($creators as $creator)
                            <option value="{{ $creator->id }}">
                                {{ $creator->name }}{{ $creator->id === Auth::id() ? '（自分）' : '' }}
                            </option>
                        @endforeach
                    </select>

                    <input type="text" x-model="search" placeholder="プロジェクト名で検索..."
                           class="rounded-lg border-gray-300 text-sm py-1.5 px-3 focus:border-blue-500 focus:ring-blue-500 w-full sm:w-56">
                </div>
            </div>

            {{-- カード一覧 --}}
            @if ($projects->isEmpty())
                <div class="bg-white p-12 rounded-xl shadow-sm border border-gray-100 text-center text-gray-500">
                    <p class="text-base font-medium mb-2">プロジェクトがまだありません</p>
                    <p class="text-xs">右上の「＋ 新規プロジェクト」から最初のプロジェクトを作成しましょう。</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($projects as $project)
                        @php
                            $statusConfig = [
                                'not_started' => ['未着手', 'bg-gray-100 text-gray-700', 'border-t-gray-400'],
                                'in_progress' => ['進行中', 'bg-blue-100 text-blue-700', 'border-t-blue-500'],
                                'completed'   => ['完了', 'bg-emerald-100 text-emerald-700', 'border-t-emerald-500'],
                            ];
                            [$label, $badgeClass, $topBorder] = $statusConfig[$project->status] ?? $statusConfig['not_started'];

                            $totalTasks     = $project->tasks->count();
                            $completedTasks = $project->tasks->where('is_completed', true)->count();
                            $progress       = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                            $barColor       = $progress === 100 ? 'bg-emerald-500' : 'bg-blue-600';

                            $isOverdue = $project->due_date && $project->status !== 'completed' && \Carbon\Carbon::parse($project->due_date)->isPast() && !\Carbon\Carbon::parse($project->due_date)->isToday();
                            $isMine    = $project->user_id === Auth::id();
                        @endphp

                        <a href="{{ route('projects.show', $project) }}"
                           x-show="(filter === 'all' || filter === '{{ $project->status }}')
                                   && (selectedUser === 'all' || selectedUser === '{{ $project->user_id }}')
                                   && (search === '' || '{{ mb_strtolower($project->title) }}'.includes(search.toLowerCase()))"
                           class="group bg-white rounded-xl shadow-sm border border-gray-200 border-t-4 {{ $topBorder }} p-5 flex flex-col justify-between hover:shadow-md hover:-translate-y-0.5 transition duration-150">

                            <div>
                                {{-- 上段：タイトル＆ステータス --}}
                                <div class="flex justify-between items-start gap-2 mb-2">
                                    <h3 class="text-base font-bold text-gray-900 group-hover:text-blue-600 transition line-clamp-1">
                                        {{ $project->title }}
                                    </h3>
                                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $badgeClass }} shrink-0">
                                        {{ $label }}
                                    </span>
                                </div>

                                {{-- 作成者バッジ --}}
                                <div class="flex items-center gap-1.5 mb-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-gray-100 text-xs text-gray-600">
                                        👤 {{ $project->user->name }}
                                    </span>
                                    @if ($isMine)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-blue-50 text-[11px] font-medium text-blue-600">
                                            自分
                                        </span>
                                    @endif
                                </div>

                                {{-- 説明文 --}}
                                <p class="text-xs text-gray-500 mb-4 line-clamp-2 min-h-[2rem]">
                                    {{ $project->description ?: '概要は設定されていません。' }}
                                </p>
                            </div>

                            <div>
                                {{-- 進捗バー --}}
                                <div class="mb-3">
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="font-semibold {{ $progress === 100 ? 'text-emerald-600' : 'text-gray-700' }}">
                                            進捗 {{ $progress }}%
                                        </span>
                                        <span class="text-gray-400">{{ $completedTasks }}/{{ $totalTasks }} タスク</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                                        <div class="{{ $barColor }} h-2 rounded-full transition-all duration-300" style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>

                                {{-- 下段：期限＆詳細リンク --}}
                                <div class="pt-3 border-t border-gray-100 flex justify-between items-center text-xs">
                                    @if ($isOverdue)
                                        <span class="text-red-600 font-semibold">
                                            ⚠ 期限切れ ({{ $project->due_date }})
                                        </span>
                                    @else
                                        <span class="text-gray-500">
                                            📅 {{ $project->due_date ?? '期限未設定' }}
                                        </span>
                                    @endif
                                    <span class="text-blue-600 font-semibold group-hover:translate-x-0.5 transition">
                                        開く →
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>