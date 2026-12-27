<?php

namespace App\Models;

use App\Models\Concerns\HasActiveScope;
use App\Models\Concerns\HasInitials;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasActiveScope;
    use HasInitials;

    protected $fillable = [
        'name',
        'role',
        'experience',
        'photo',
        'phone',
        'email',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
