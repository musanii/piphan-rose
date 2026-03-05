<?php

namespace App\Models;

use A17\Twill\Models\Behaviors\HasBlocks;
use A17\Twill\Models\Behaviors\HasMedias;
use A17\Twill\Models\Behaviors\HasRevisions;
use A17\Twill\Models\Behaviors\HasSlug;
use A17\Twill\Models\Behaviors\HasTranslation;
use A17\Twill\Models\Model;

class Programme extends Model
{
    use HasBlocks, HasTranslation, HasSlug, HasMedias, HasRevisions;

    protected $fillable = [
        'title',
        'slug',
        'level',
        'icon_emoji',
        'color_class',
        'age_range',
        'excerpt',
        'published',
        'position',
    ];

    public $translatedAttributes = ['title', 'excerpt', 'description'];
    public $slugAttributes       = ['title'];

    public $mediasParams = [
        'cover' => ['default' => [['name' => 'default', 'ratio' => 4 / 3]]],
    ];

    public function getLevelLabelAttribute(): string
    {
        return match ($this->level) {
            'ecd'            => 'Early Childhood',
            'primary'        => 'Primary School',
            'secondary'      => 'Secondary School',
            'extracurricular' => 'Co-Curricular',
            default          => ucfirst($this->level),
        };
    }
}
