<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    /**
     * Show the public portfolio with the latest saved projects.
     */
    public function __invoke(): Response
    {
        return Inertia::render('Portfolio', [
            'projects' => Project::query()->latest()->latest('id')->get(),
        ]);
    }
}
