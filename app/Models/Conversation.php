<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'title'];

    /**
     * Relación: una conversación pertenece a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación: una conversación tiene muchos mensajes.
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
# cGFuZ29saW4=