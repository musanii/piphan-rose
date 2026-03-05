<?php

namespace App\Models;

use A17\Twill\Models\Behaviors\HasBlocks;
use A17\Twill\Models\Behaviors\HasMedias;
use A17\Twill\Models\Behaviors\HasRevisions;
use A17\Twill\Models\Behaviors\HasSlug;
use A17\Twill\Models\Behaviors\HasTranslation;
use A17\Twill\Models\Model;

class Event extends Model
{
    use HasBlocks, HasTranslation, HasSlug, HasMedias, HasRevisions;

    protected $fillable = [
        'title',
        'slug',
        'event_type',
        'start_date',
        'end_date',
        'start_time',
        'venue',
        'description',
        'all_day',
        'published',
        'position',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'all_day'    => 'boolean',
    ];

    public $translatedAttributes = ['title', 'description'];
    public $slugAttributes       = ['title'];

    public $mediasParams = [
        'cover' => ['default' => [['name' => 'default', 'ratio' => 16 / 9]]],
    ];

    public function getFormattedDateAttribute(): string
    {
        if ($this->end_date && $this->end_date->ne($this->start_date)) {
            return $this->start_date->format('d M') . ' – ' . $this->end_date->format('d M Y');
        }
        return $this->start_date->format('d M Y');
    }
}
