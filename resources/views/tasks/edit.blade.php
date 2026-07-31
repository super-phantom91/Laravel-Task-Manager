@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <section class="rounded-lg border border-slate-200 bg-white p-5">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-800">Edit task</h2>
            <a href="{{ route('tasks.index', ['project_id' => $task->project_id]) }}" class="text-sm text-teal-700 hover:underline">
                ← Back to tasks
            </a>
        </div>

        <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Task name</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $task->name) }}"
                    required
                    maxlength="255"
                    class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                >
            </div>

            <div>
                <label for="project_id" class="mb-1 block text-sm font-medium text-slate-700">Project</label>
                <select
                    id="project_id"
                    name="project_id"
                    required
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                >
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}" @selected((int) old('project_id', $task->project_id) === $project->id)>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="rounded-md bg-slate-50 px-3 py-2 text-xs text-slate-500">
                <p>Priority: #{{ $task->priority }} (change by dragging on the task list)</p>
                <p>Created: {{ $task->created_at->toDayDateTimeString() }}</p>
                <p>Updated: {{ $task->updated_at->toDayDateTimeString() }}</p>
            </div>

            <div class="flex gap-3">
                <button
                    type="submit"
                    class="rounded-md bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-500"
                >
                    Save changes
                </button>
                <a
                    href="{{ route('tasks.index', ['project_id' => $task->project_id]) }}"
                    class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Cancel
                </a>
            </div>
        </form>
    </section>
@endsection
