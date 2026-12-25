<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $table = 'projects';

    // Allow these validated fields to be assigned together.
    protected $fillable = ['title', 'description', 'category', 'project_url', 'technologies', 'image_url'];
}
