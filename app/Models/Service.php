<?php

namespace App\Models;

use App\Models\Concerns\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasActiveScope;

    protected $fillable = [
        'slug',
        'title',
        'icon',
        'short_description',
        'lead_text',
        'highlights',
        'note_text',
        'extra_cta_label',
        'extra_cta_route',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
