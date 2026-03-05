<?php

namespace App\Models;

use A17\Twill\Models\Behaviors\HasBlocks;
use A17\Twill\Models\Behaviors\HasMedias;
use A17\Twill\Models\Behaviors\HasRevisions;
use A17\Twill\Models\Behaviors\HasSlug;
use A17\Twill\Models\Behaviors\HasTranslation;
use A17\Twill\Models\Model;

class Page extends Model
{
    use HasBlocks, HasTranslation, HasSlug, HasMedias, HasRevisions;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'meta_title',
        'meta_description',
        'published',
        'position',
    ];

    public $translatedAttributes = ['title', 'description'];

    public $slugAttributes = ['title'];

    public $mediasParams = [
        'hero' => ['default' => [['name' => 'default', 'ratio' => 16 / 9]]],
        'og'   => ['default' => [['name' => 'default', 'ratio' => 1200 / 630]]],
    ];
}
