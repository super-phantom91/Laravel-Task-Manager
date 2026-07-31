<?php $__env->startSection('title', 'Tasks'); ?>

<?php $__env->startSection('content'); ?>
    <section class="mb-6 rounded-lg border border-slate-200 bg-white p-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <form method="GET" action="<?php echo e(route('tasks.index')); ?>" class="flex-1">
                <label for="project_id" class="mb-1 block text-sm font-medium text-slate-700">Project</label>
                <select
                    id="project_id"
                    name="project_id"
                    onchange="this.form.submit()"
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                    <?php if($projects->isEmpty()): echo 'disabled'; endif; ?>
                >
                    <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <option value="<?php echo e($project->id); ?>" <?php if($selectedProject?->id === $project->id): echo 'selected'; endif; ?>>
                            <?php echo e($project->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <option value="">No projects yet</option>
                    <?php endif; ?>
                </select>
            </form>

            <form method="POST" action="<?php echo e(route('projects.store')); ?>" class="flex flex-1 gap-2 sm:max-w-xs">
                <?php echo csrf_field(); ?>
                <div class="flex-1">
                    <label for="new_project_name" class="mb-1 block text-sm font-medium text-slate-700">New project</label>
                    <input
                        id="new_project_name"
                        type="text"
                        name="name"
                        value="<?php echo e(old('name')); ?>"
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

    <?php if($selectedProject): ?>
        <section class="mb-6 rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-500">Add task</h2>
            <form method="POST" action="<?php echo e(route('tasks.store')); ?>" class="flex flex-col gap-3 sm:flex-row">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="project_id" value="<?php echo e($selectedProject->id); ?>">
                <input
                    type="text"
                    name="name"
                    value="<?php echo e(old('name')); ?>"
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
                    Tasks — <?php echo e($selectedProject->name); ?>

                </h2>
                <p class="text-xs text-slate-400">Drag to reorder (#1 = highest priority)</p>
            </div>

            <?php if($tasks->isEmpty()): ?>
                <p class="rounded-md border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">
                    No tasks in this project yet. Create one above.
                </p>
            <?php else: ?>
                <ul
                    id="task-list"
                    class="space-y-2"
                    data-reorder-url="<?php echo e(route('tasks.reorder')); ?>"
                    data-project-id="<?php echo e($selectedProject->id); ?>"
                >
                    <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li
                            class="task-item flex cursor-grab items-center gap-3 rounded-md border border-slate-200 bg-slate-50 px-3 py-3 active:cursor-grabbing"
                            data-id="<?php echo e($task->id); ?>"
                        >
                            <span class="drag-handle select-none text-slate-400" aria-hidden="true" title="Drag to reorder">
                                ⋮⋮
                            </span>
                            <span class="priority-badge inline-flex min-w-8 items-center justify-center rounded bg-teal-100 px-2 py-0.5 text-xs font-semibold text-teal-800">
                                #<?php echo e($task->priority); ?>

                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-slate-800"><?php echo e($task->name); ?></p>
                                <p class="text-xs text-slate-400">
                                    Updated <?php echo e($task->updated_at->diffForHumans()); ?>

                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <a
                                    href="<?php echo e(route('tasks.edit', $task)); ?>"
                                    class="rounded-md px-2 py-1 text-sm text-teal-700 hover:bg-teal-50"
                                >
                                    Edit
                                </a>
                                <form method="POST" action="<?php echo e(route('tasks.destroy', $task)); ?>" onsubmit="return confirm('Delete this task?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="rounded-md px-2 py-1 text-sm text-red-600 hover:bg-red-50">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <p id="reorder-status" class="mt-3 hidden text-xs text-slate-500" aria-live="polite"></p>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <p class="rounded-lg border border-dashed border-slate-300 bg-white px-4 py-10 text-center text-sm text-slate-500">
            Create a project to start adding tasks.
        </p>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\7\Documents\project\Laravel\temp-laravel\resources\views/tasks/index.blade.php ENDPATH**/ ?>