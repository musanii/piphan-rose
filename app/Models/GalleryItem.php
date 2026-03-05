<?php

namespace App\Models;

use A17\Twill\Models\Behaviors\HasMedias;
use A17\Twill\Models\Behaviors\HasRevisions;
use A17\Twill\Models\Model;

class GalleryItem extends Model
{
    use HasMedias, HasRevisions;

    protected $fillable = [
        'title',
        'category',
        'caption',
        'featured',
        'published',
        'position',
    ];

    protected $casts = [
        'featured' => 'boolean',
    ];

    public $mediasParams = [
        'photo' => [
            'default' => [
                ['name' => 'default', 'ratio' => 16 / 9],
                ['name' => 'square',  'ratio' => 1],
            ],
        ],
    ];
}
