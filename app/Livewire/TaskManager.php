<?php

namespace App\Livewire;

use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class TaskManager extends Component
{
    use AuthorizesRequests;
    use WithPagination;

    public string $search = '';

    public string $statusFilter = 'all';

    public ?int $editingTaskId = null;

    public string $title = '';

    public string $notes = '';

    public string $status = 'todo';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['todo', 'in_progress', 'done'])],
        ];
    }

    public function save(): void
    {
        $validated = $this->validate();

        if ($this->editingTaskId) {
            $task = Task::query()->findOrFail($this->editingTaskId);
            $this->authorize('update', $task);

            $task->update($validated);
            session()->flash('status', 'Tugasan berjaya dikemas kini.');
        } else {
            $this->authorize('create', Task::class);

            $user = Auth::user();
            abort_unless($user !== null, 403);

            $user->tasks()->create($validated);
            session()->flash('status', 'Tugasan baharu berjaya ditambah.');
        }

        $this->resetForm();
    }

    public function edit(int $taskId): void
    {
        $task = Task::query()->findOrFail($taskId);
        $this->authorize('update', $task);

        $this->editingTaskId = $task->id;
        $this->title = $task->title;
        $this->notes = (string) $task->notes;
        $this->status = $task->status;
    }

    public function delete(int $taskId): void
    {
        $task = Task::query()->findOrFail($taskId);
        $this->authorize('delete', $task);

        $task->delete();

        if ($this->editingTaskId === $taskId) {
            $this->resetForm();
        }

        session()->flash('status', 'Tugasan dipadam.');
    }

    public function resetForm(): void
    {
        $this->editingTaskId = null;
        $this->title = '';
        $this->notes = '';
        $this->status = 'todo';
        $this->resetValidation();
    }

    /**
     * @return array{total: int, todo: int, in_progress: int, done: int}
     */
    #[Computed]
    public function stats(): array
    {
        $counts = Task::query()
            ->where('user_id', Auth::id())
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $todo = (int) ($counts['todo'] ?? 0);
        $inProgress = (int) ($counts['in_progress'] ?? 0);
        $done = (int) ($counts['done'] ?? 0);

        return [
            'total' => $todo + $inProgress + $done,
            'todo' => $todo,
            'in_progress' => $inProgress,
            'done' => $done,
        ];
    }

    /**
     * @return LengthAwarePaginator<int, Task>
     */
    #[Computed]
    public function tasks(): LengthAwarePaginator
    {
        return Task::query()
            ->where('user_id', Auth::id())
            ->when($this->search !== '', function ($query): void {
                $term = '%'.trim($this->search).'%';
                $query->where('title', 'like', $term);
            })
            ->when($this->statusFilter !== 'all', function ($query): void {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);
    }

    public function render(): View
    {
        return view('livewire.task-manager');
    }
}
