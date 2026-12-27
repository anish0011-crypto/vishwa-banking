<?php

namespace App\Models;

use App\Models\Concerns\HasActiveScope;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasActiveScope;

    protected $fillable = [
        'question',
        'answer_html',
        'show_on_home',
        'home_order',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_on_home' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
