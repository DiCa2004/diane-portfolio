<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioProfile extends Model
{
    protected $fillable = [
        'full_name',
        'professional_title',
        'tagline',
        'introduction',
        'biography',
        'hobbies',
        'goals',
        'email',
        'location',
        'profile_image_path',
    ];
}
