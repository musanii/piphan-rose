<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Enquiry extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'enquiry_type',
        'message',
        'read',
        'replied',
        'admin_notes',
    ];

    protected $casts = [
        'read'    => 'boolean',
        'replied' => 'boolean',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('read', false);
    }
}
