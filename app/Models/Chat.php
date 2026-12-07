<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chat extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'message', 'is_ai', 'created_at'];

    protected function casts(): array
    {
        return ['is_ai' => 'boolean', 'created_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
