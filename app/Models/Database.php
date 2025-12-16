<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Database extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'database_name',
        'username',
        'password',
        'host',
        'port',
    ];

    protected $casts = [
        'password' => 'encrypted',
        'port' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
