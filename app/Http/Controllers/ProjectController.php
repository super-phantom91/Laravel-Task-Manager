<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;

class ProjectController extends Controller
{
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $project = Project::query()->create([
            'name' => $request->string('name')->toString(),
        ]);

        return redirect()
            ->route('tasks.index', ['project_id' => $project->id])
            ->with('success', 'Project created.');
    }
}
