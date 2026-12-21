<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationExperience extends Model
{
    protected $fillable = [
        'category',
        'institution',
        'details',
        'year',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }
}
