<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'content',
        'chat_member_id',
    ];

    public function chatMember() {
        return $this->belongsTo(ChatMember::class, 'chat_member_id', 'id');
    }
}
