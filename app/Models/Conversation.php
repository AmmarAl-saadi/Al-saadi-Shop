<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'guest_token',
        'status',
        'last_message_at',
    ];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
