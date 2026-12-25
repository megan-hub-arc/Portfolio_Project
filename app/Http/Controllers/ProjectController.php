<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function manage(): Response
    {
        return Inertia::render('Projects/Manage', [
            'projects' => Project::query()->latest()->latest('id')->get(),
        ]);
    }

    public function store(ProjectRequest $request): JsonResponse
    {
        // Use the fields that passed ProjectRequest validation.
        $project = Project::create($request->validated());

        return response()->json($project, 201);
    }

    public function update(ProjectRequest $request, Project $project): JsonResponse
    {
        $project->update($request->validated());

        return response()->json($project);
    }

    public function destroy(Project $project): HttpResponse
    {
        $project->delete();

        return response()->noContent();
    }
}
