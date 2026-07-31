@extends('layouts.app')

@section('title', 'Tasks')

@section('content')
    <section class="mb-6 rounded-lg border border-slate-200 bg-white p-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <form method="GET" action="{{ route('tasks.index') }}" class="flex-1">
                <label for="project_id" class="mb-1 block text-sm font-medium text-slate-700">Project</label>
                <select
                    id="project_id"
                    name="project_id"
                    onchange="this.form.submit()"
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                    @disabled($projects->isEmpty())
                >
                    @forelse ($projects as $project)
                        <option value="{{ $project->id }}" @selected($selectedProject?->id === $project->id)>
                            {{ $project->name }}
                        </option>
                    @empty
                        <option value="">No projects yet</option>
                    @endforelse
                </select>
            </form>

            <form method="POST" action="{{ route('projects.store') }}" class="flex flex-1 gap-2 sm:max-w-xs">
                @csrf
                <div class="flex-1">
                    <label for="new_project_name" class="mb-1 block text-sm font-medium text-slate-700">New project</label>
                    <input
                        id="new_project_name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Project name"
                        required
                        maxlength="255"
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                    >
                </div>
                <button
                    type="submit"
                    class="mt-6 rounded-md bg-slate-800 px-3 py-2 text-sm font-medium text-white hover:bg-slate-700"
                >
                    Add
                </button>
            </form>
        </div>
    </section>

    @if ($selectedProject)
        <section class="mb-6 rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-500">Add task</h2>
            <form method="POST" action="{{ route('tasks.store') }}" class="flex flex-col gap-3 sm:flex-row">
                @csrf
                <input type="hidden" name="project_id" value="{{ $selectedProject->id }}">
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Task name"
                    required
                    maxlength="255"
                    class="flex-1 rounded-md border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                >
                <button
                    type="submit"
                    class="rounded-md bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-500"
                >
                    Create task
                </button>
            </form>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-5">
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                    Tasks — {{ $selectedProject->name }}
                </h2>
                <p class="text-xs text-slate-400">Drag to reorder (#1 = highest priority)</p>
            </div>

            @if ($tasks->isEmpty())
                <p class="rounded-md border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">
                    No tasks in this project yet. Create one above.
                </p>
            @else
                <ul
                    id="task-list"
                    class="space-y-2"
                    data-reorder-url="{{ route('tasks.reorder') }}"
                    data-project-id="{{ $selectedProject->id }}"
                >
                    @foreach ($tasks as $task)
                        <li
                            class="task-item flex cursor-grab items-center gap-3 rounded-md border border-slate-200 bg-slate-50 px-3 py-3 active:cursor-grabbing"
                            data-id="{{ $task->id }}"
                        >
                            <span class="drag-handle select-none text-slate-400" aria-hidden="true" title="Drag to reorder">
                                ⋮⋮
                            </span>
                            <span class="priority-badge inline-flex min-w-8 items-center justify-center rounded bg-teal-100 px-2 py-0.5 text-xs font-semibold text-teal-800">
                                #{{ $task->priority }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-800">{{ $task->name }}</p>
                                <p class="text-xs text-slate-400">
                                    Updated {{ $task->updated_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <a
                                    href="{{ route('tasks.edit', $task) }}"
                                    class="rounded-md px-2 py-1 text-sm text-teal-700 hover:bg-teal-50"
                                >
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md px-2 py-1 text-sm text-red-600 hover:bg-red-50">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <p id="reorder-status" class="mt-3 hidden text-xs text-slate-500" aria-live="polite"></p>
            @endif
        </section>
    @else
        <p class="rounded-lg border border-dashed border-slate-300 bg-white px-4 py-10 text-center text-sm text-slate-500">
            Create a project to start adding tasks.
        </p>
    @endif
@endsection
