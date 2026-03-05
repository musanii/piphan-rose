<?php

namespace App\Models;

use A17\Twill\Models\Behaviors\HasRevisions;
use A17\Twill\Models\Model;

class Notice extends Model
{
    use HasRevisions;

    protected $fillable = [
        'title',
        'body',
        'audience',
        'priority',
        'expires_at',
        'published',
        'position',
    ];

    protected $casts = [
        'expires_at' => 'date',
    ];

    public function getPriorityColorAttribute(): string
    {
        return match ($this->priority) {
            'urgent'    => 'var(--red)',
            'important' => 'var(--royal-bright)',
            default     => 'var(--green)',
        };
    }
}
