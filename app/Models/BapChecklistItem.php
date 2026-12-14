<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BapChecklistItem extends Model
{
    protected $fillable = [
        'bap_document_id',
        'item_name',
        'requirement_type',
        'is_fulfilled',
        'notes',
    ];

    protected $casts = [
        'is_fulfilled' => 'boolean',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(BapDocument::class, 'bap_document_id');
    }
}