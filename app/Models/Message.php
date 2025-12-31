<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'sender_type',
        'sender_id',
        'message',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    /**
     * Sender type constants
     */
    const SENDER_USER = 'user';
    const SENDER_BOT = 'bot';
    const SENDER_ADMIN = 'admin';

    /**
     * Get the conversation that owns the message
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * Get the sender (user or admin)
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Check if message is from user
     */
    public function isFromUser(): bool
    {
        return $this->sender_type === self::SENDER_USER;
    }

    /**
     * Check if message is from bot
     */
    public function isFromBot(): bool
    {
        return $this->sender_type === self::SENDER_BOT;
    }

    /**
     * Check if message is from admin
     */
    public function isFromAdmin(): bool
    {
        return $this->sender_type === self::SENDER_ADMIN;
    }

    /**
     * Get sender name for display
     */
    public function getSenderNameAttribute(): string
    {
        if ($this->isFromBot()) {
            return 'Asisten Laundry';
        }

        if ($this->sender) {
            return $this->sender->name;
        }

        return ucfirst($this->sender_type);
    }
}
