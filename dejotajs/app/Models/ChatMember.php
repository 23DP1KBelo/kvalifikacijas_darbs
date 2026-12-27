<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatMember extends Model
{
     use SoftDeletes;

    protected $fillable = [
        'chat_group_id',
        'user_id',
    ];

    public function chatGroup() {
        return $this->belongsTo(ChatGroup::class, 'chat_group_id', 'id');
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function messages() {
        return $this->hasMany(Message::class, 'chat_member_id', 'id');
    }
}
