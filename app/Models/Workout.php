<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Workout extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['user_id', 'date', 'type', 'duration', 'calories_burned', 'notes', 'mood', 'exercises'];

    protected function casts(): array
    {
        return ['date' => 'date', 'exercises' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
