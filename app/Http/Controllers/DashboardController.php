<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show the dashboard summary.
     */
    public function __invoke(): Response
    {
        $isOwner = Gate::allows('manage-projects');

        return Inertia::render('Dashboard', [
            'isOwner' => $isOwner,
            'projectCount' => $isOwner ? Project::count() : null,
            'categoryCount' => $isOwner ? Project::query()->distinct()->count('category') : null,
            'latestProject' => $isOwner ? Project::query()->latest()->latest('id')->first() : null,
            // Every project, newest first, for the overview table and preview panel.
            'projects' => $isOwner ? Project::query()->latest()->latest('id')->get() : null,
        ]);
    }
}
