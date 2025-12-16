<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SSHKey extends Model
{
    protected $table = 'ssh_keys';

    protected $fillable = [
        'user_id',
        'name',
        'public_key',
        'private_key',
    ];

    protected $casts = [
        'private_key' => 'encrypted',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
