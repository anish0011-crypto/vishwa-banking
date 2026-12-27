<?php

namespace App\Models;

use App\Models\Concerns\HasActiveScope;
use App\Models\Concerns\HasInitials;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasActiveScope;
    use HasInitials;

    protected $fillable = [
        'name',
        'place',
        'photo',
        'stars',
        'text',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'stars' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
