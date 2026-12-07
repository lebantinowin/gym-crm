<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MoodCheckin extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'date', 'mood', 'notes', 'archived', 'starred'];

    protected function casts(): array
    {
        return ['date' => 'date', 'archived' => 'boolean', 'starred' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
