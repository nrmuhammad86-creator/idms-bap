<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BapDocument extends Model
{
    protected $fillable = [
        'user_id',
        'bap_number',
        'bap_type',
        'title',
        'sop_code',
        'file_path',
        'matched_keywords',
        'verification_status',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'matched_keywords' => 'array',
        'verified_at' => 'datetime',
    ];

    public function checklistItems(): HasMany
    {
        return $this->hasMany(BapChecklistItem::class);
    }
}