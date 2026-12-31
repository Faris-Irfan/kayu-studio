<div class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-6">
    {{-- Dashboard: Ringkasan status tugasan pengguna --}}
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <button
            type="button"
            wire:click="$set('statusFilter', 'all')"
            class="rounded-lg border bg-white p-4 text-left shadow-sm transition hover:border-slate-400 {{ $statusFilter === 'all' ? 'ring-2 ring-slate-900' : '' }}"
        >
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Jumlah</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $this->stats['total'] }}</p>
        </button>

        <button
            type="button"
            wire:click="$set('statusFilter', 'todo')"
            class="rounded-lg border bg-white p-4 text-left shadow-sm transition hover:border-amber-400 {{ $statusFilter === 'todo' ? 'ring-2 ring-amber-500' : '' }}"
        >
            <p class="text-xs font-medium uppercase tracking-wide text-amber-700">Todo</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $this->stats['todo'] }}</p>
        </button>

        <button
            type="button"
            wire:click="$set('statusFilter', 'in_progress')"
            class="rounded-lg border bg-white p-4 text-left shadow-sm transition hover:border-blue-400 {{ $statusFilter === 'in_progress' ? 'ring-2 ring-blue-500' : '' }}"
        >
            <p class="text-xs font-medium uppercase tracking-wide text-blue-700">In Progress</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $this->stats['in_progress'] }}</p>
        </button>

        <button
            type="button"
            wire:click="$set('statusFilter', 'done')"
            class="rounded-lg border bg-white p-4 text-left shadow-sm transition hover:border-emerald-400 {{ $statusFilter === 'done' ? 'ring-2 ring-emerald-500' : '' }}"
        >
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Done</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $this->stats['done'] }}</p>
        </button>
    </div>

    @if (session('status'))
        <div role="status" class="rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Borang & senarai: Layout responsif 1 kolum di mobile, 3 kolum di desktop --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <form wire:submit="save" novalidate class="space-y-4 rounded-lg border bg-white p-5 shadow-sm lg:col-span-1">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-slate-900">
                    {{ $editingTaskId ? 'Kemaskini Tugasan' : 'Tambah Tugasan' }}
                </h2>
                <span class="text-xs text-slate-400" wire:loading wire:target="save">Menyimpan...</span>
            </div>

            <div>
                <label for="task-title" class="block text-sm font-medium text-slate-700">
                    Tajuk <span class="text-red-600">*</span>
                </label>
                <input
                    id="task-title"
                    type="text"
                    wire:model.blur="title"
                    placeholder="Contoh: Semak API tempahan"
                    aria-invalid="@error('title') true @else false @enderror"
                    class="mt-1 w-full rounded-md border px-3 py-2 text-sm @error('title') border-red-500 bg-red-50/40 @else border-slate-300 @enderror"
                />
                @error('title')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="task-notes" class="block text-sm font-medium text-slate-700">Catatan</label>
                <textarea
                    id="task-notes"
                    wire:model.blur="notes"
                    rows="3"
                    placeholder="Butiran ringkas tugasan (pilihan)"
                    aria-invalid="@error('notes') true @else false @enderror"
                    class="mt-1 w-full rounded-md border px-3 py-2 text-sm @error('notes') border-red-500 bg-red-50/40 @else border-slate-300 @enderror"
                ></textarea>
                @error('notes')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="task-status" class="block text-sm font-medium text-slate-700">Status</label>
                <select
                    id="task-status"
                    wire:model="status"
                    aria-invalid="@error('status') true @else false @enderror"
                    class="mt-1 w-full rounded-md border px-3 py-2 text-sm @error('status') border-red-500 bg-red-50/40 @else border-slate-300 @enderror"
                >
                    <option value="todo">Todo</option>
                    <option value="in_progress">In Progress</option>
                    <option value="done">Done</option>
                </select>
                @error('status')
                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-2 pt-1">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="inline-flex flex-1 items-center justify-center rounded-md bg-slate-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-800 disabled:opacity-60"
                >
                    {{ $editingTaskId ? 'Simpan Perubahan' : 'Tambah Tugasan' }}
                </button>
                @if ($editingTaskId)
                    <button
                        type="button"
                        wire:click="resetForm"
                        class="rounded-md border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Batal
                    </button>
                @endif
            </div>
        </form>

        <div class="space-y-4 lg:col-span-2">
            <div class="flex flex-col gap-3 rounded-lg border bg-white p-4 shadow-sm sm:flex-row">
                <div class="flex-1">
                    <label for="task-search" class="sr-only">Cari tajuk tugasan</label>
                    <input
                        id="task-search"
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari tajuk tugasan..."
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm"
                    />
                </div>
                <div class="sm:w-44">
                    <label for="task-filter" class="sr-only">Tapis status</label>
                    <select id="task-filter" wire:model.live="statusFilter" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                        <option value="all">Semua Status</option>
                        <option value="todo">Todo</option>
                        <option value="in_progress">In Progress</option>
                        <option value="done">Done</option>
                    </select>
                </div>
            </div>

            {{-- Mobile: Kad senarai --}}
            <div class="space-y-3 md:hidden">
                @forelse ($this->tasks as $task)
                    <div class="rounded-lg border bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-semibold text-slate-900">{{ $task->title }}</h3>
                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-medium
                                {{ $task->status === 'done' ? 'bg-emerald-100 text-emerald-800' : ($task->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                {{ str_replace('_', ' ', ucfirst($task->status)) }}
                            </span>
                        </div>
                        @if ($task->notes)
                            <p class="mt-2 text-sm text-slate-600">{{ $task->notes }}</p>
                        @endif
                        <div class="mt-4 flex gap-4 border-t pt-3 text-sm">
                            <button type="button" wire:click="edit({{ $task->id }})" class="font-medium text-slate-700 underline">Edit</button>
                            <button
                                type="button"
                                wire:click="delete({{ $task->id }})"
                                wire:confirm="Padam tugasan ini?"
                                class="font-medium text-red-600 underline"
                            >
                                Padam
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="rounded-lg border bg-white p-6 text-center text-sm text-slate-500">
                        Tiada tugasan ditemui.
                    </div>
                @endforelse
            </div>

            {{-- Desktop: Jadual --}}
            <div class="hidden overflow-x-auto rounded-lg border bg-white shadow-sm md:block">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-b bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Tajuk</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Catatan</th>
                            <th class="px-4 py-3 text-right font-semibold">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($this->tasks as $task)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $task->title }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium
                                        {{ $task->status === 'done' ? 'bg-emerald-100 text-emerald-800' : ($task->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ str_replace('_', ' ', ucfirst($task->status)) }}
                                    </span>
                                </td>
                                <td class="max-w-xs truncate px-4 py-3 text-slate-600">{{ $task->notes }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-right space-x-3">
                                    <button type="button" wire:click="edit({{ $task->id }})" class="font-medium text-slate-700 underline">Edit</button>
                                    <button
                                        type="button"
                                        wire:click="delete({{ $task->id }})"
                                        wire:confirm="Padam tugasan ini?"
                                        class="font-medium text-red-600 underline"
                                    >
                                        Padam
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-500">
                                    Tiada tugasan ditemui.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $this->tasks->links() }}
            </div>
        </div>
    </div>
</div>
