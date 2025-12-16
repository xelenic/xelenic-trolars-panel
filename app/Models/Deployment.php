<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deployment extends Model
{
    protected $fillable = [
        'website_id',
        'status',
        'type',
        'commit_hash',
        'logs',
    ];

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }
}
