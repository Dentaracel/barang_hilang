<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Message extends Model
{
    use Prunable;

    public const EXPIRATION_HOURS = 24;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'body',
        'image_path',
        'read_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('expires_at', '>', now());
    }

    public function prunable(): Builder
    {
        return static::where('expires_at', '<=', now());
    }

    protected function pruning(): void
    {
        if ($this->image_path) {
            Storage::disk('public')->delete($this->image_path);
        }
    }

    public static function pruneExpired(): int
    {
        $expired = static::where('expires_at', '<=', now());
        $paths = (clone $expired)->whereNotNull('image_path')->pluck('image_path')->all();

        if (! empty($paths)) {
            Storage::disk('public')->delete($paths);
        }

        return $expired->delete();
    }
}
