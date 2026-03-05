<?php

namespace App\Models;

use A17\Twill\Models\Behaviors\HasBlocks;
use A17\Twill\Models\Behaviors\HasMedias;
use A17\Twill\Models\Behaviors\HasRevisions;
use A17\Twill\Models\Behaviors\HasSlug;
use A17\Twill\Models\Behaviors\HasTranslation;
use A17\Twill\Models\Model;
use Illuminate\Database\Eloquent\Builder;

class News extends Model
{
    use HasBlocks, HasTranslation, HasSlug, HasMedias, HasRevisions;

    protected $table = 'news';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'published_at',
        'featured',
        'published',
        'position',
    ];

    protected $casts = [
        'published_at' => 'date',
        'featured'     => 'boolean',
    ];

    public $translatedAttributes = ['title', 'excerpt', 'content'];
    public $slugAttributes       = ['title'];

    public $mediasParams = [
        'thumbnail' => ['default' => [['name' => 'default', 'ratio' => 16 / 9]]],
    ];

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'achievement' => 'Achievement',
            'announcement' => 'Announcement',
            'sports' => 'Sports',
            'academics' => 'Academics',
            'admissions' => 'Admissions',
            'facilities' => 'Facilities',
            default => 'News',
        };
    }
}
