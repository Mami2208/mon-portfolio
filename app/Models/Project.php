<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_fr',
        'title_en',
        'description_fr',
        'description_en',
        'technologies',
        'github_link',
        'demo_link',
        'image',
    ];
}
