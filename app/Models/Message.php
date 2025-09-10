<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = ['conversation_id', 'sender', 'content'];

    /**
     * Relación: un mensaje pertenece a una conversación.
     */
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }
}
# cGFuZ29saW4=