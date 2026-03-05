<?php

namespace App\Models;

use A17\Twill\Models\Behaviors\HasMedias;
use A17\Twill\Models\Behaviors\HasRevisions;
use A17\Twill\Models\Behaviors\HasSlug;
use A17\Twill\Models\Model;

class StaffMember extends Model
{
    use HasSlug, HasMedias, HasRevisions;

    protected $fillable = [
        'title',
        'slug',
        'role',
        'department',
        'qualification',
        'bio',
        'email',
        'is_leadership',
        'published',
        'position',
    ];

    protected $casts = [
        'is_leadership' => 'boolean',
    ];

    public $slugAttributes = ['title'];

    public $mediasParams = [
        'portrait' => ['default' => [['name' => 'default', 'ratio' => 1]]],
    ];

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->title);
        return strtoupper(
            collect($words)->take(2)->map(fn($w) => substr($w, 0, 1))->join('')
        );
    }
}
