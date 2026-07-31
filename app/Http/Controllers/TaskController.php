<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderTasksRequest;
use App\Http\Requests\TaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()->orderBy('name')->get();

        $selectedProject = $projects->firstWhere('id', $request->integer('project_id'))
            ?? $projects->first();

        $tasks = $selectedProject
            ? $selectedProject->tasks()->get()
            : collect();

        return view('tasks.index', [
            'projects' => $projects,
            'selectedProject' => $selectedProject,
            'tasks' => $tasks,
        ]);
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        $projectId = $request->integer('project_id');

        $priority = Task::query()
            ->where('project_id', $projectId)
            ->max('priority');

        Task::query()->create([
            'project_id' => $projectId,
            'name' => $request->string('name')->toString(),
            'priority' => ($priority ?? 0) + 1,
        ]);

        return redirect()
            ->route('tasks.index', ['project_id' => $projectId])
            ->with('success', 'Task created.');
    }

    public function edit(Task $task): View
    {
        $projects = Project::query()->orderBy('name')->get();

        return view('tasks.edit', [
            'task' => $task,
            'projects' => $projects,
        ]);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        $previousProjectId = $task->project_id;
        $newProjectId = $request->integer('project_id');

        DB::transaction(function () use ($request, $task, $previousProjectId, $newProjectId): void {
            if ($previousProjectId !== $newProjectId) {
                $priority = Task::query()
                    ->where('project_id', $newProjectId)
                    ->max('priority');

                $task->update([
                    'name' => $request->string('name')->toString(),
                    'project_id' => $newProjectId,
                    'priority' => ($priority ?? 0) + 1,
                ]);

                $this->resequenceProject($previousProjectId);
            } else {
                $task->update([
                    'name' => $request->string('name')->toString(),
                    'project_id' => $newProjectId,
                ]);
            }
        });

        return redirect()
            ->route('tasks.index', ['project_id' => $newProjectId])
            ->with('success', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $projectId = $task->project_id;

        DB::transaction(function () use ($task, $projectId): void {
            $task->delete();
            $this->resequenceProject($projectId);
        });

        return redirect()
            ->route('tasks.index', ['project_id' => $projectId])
            ->with('success', 'Task deleted.');
    }

    public function reorder(ReorderTasksRequest $request): JsonResponse|RedirectResponse
    {
        $projectId = $request->integer('project_id');
        /** @var list<int> $order */
        $order = array_map('intval', $request->input('order'));

        DB::transaction(function () use ($order, $projectId): void {
            $taskIds = Task::query()
                ->where('project_id', $projectId)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            $sortedOrder = collect($order)
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            if ($taskIds !== $sortedOrder) {
                abort(422, 'The submitted order must include every task in the project.');
            }

            foreach ($order as $index => $taskId) {
                Task::query()
                    ->whereKey($taskId)
                    ->update(['priority' => $index + 1]);
            }
        });

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Task order saved.']);
        }

        return redirect()
            ->route('tasks.index', ['project_id' => $projectId])
            ->with('success', 'Task order saved.');
    }

    /**
     * Keep priorities contiguous starting at 1 after deletes or moves.
     */
    private function resequenceProject(int $projectId): void
    {
        $tasks = Task::query()
            ->where('project_id', $projectId)
            ->orderBy('priority')
            ->get();

        foreach ($tasks as $index => $task) {
            $expected = $index + 1;

            if ($task->priority !== $expected) {
                $task->update(['priority' => $expected]);
            }
        }
    }
}
