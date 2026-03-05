<?php

namespace App\Models;

use A17\Twill\Models\Behaviors\HasMedias;
use A17\Twill\Models\Behaviors\HasRevisions;
use A17\Twill\Models\Model;

class Testimonial extends Model
{
    use HasMedias, HasRevisions;

    protected $fillable = [
        'title',     // author name
        'role',
        'quote',
        'stars',
        'initials',
        'avatar_color',
        'published',
        'position',
    ];

    protected $casts = [
        'stars' => 'integer',
    ];

    public $mediasParams = [
        'avatar' => ['default' => [['name' => 'default', 'ratio' => 1]]],
    ];
}
