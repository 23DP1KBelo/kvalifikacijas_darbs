<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatGroup extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'dance_group_id',
    ];

    public function danceGroup() {
        return $this->belongsTo(DanceGroup::class, 'dance_group_id', 'id');
    }

    public function chatMembers() {
        return $this->hasMany(ChatMember::class, 'chat_group_id', 'id');
    }
}
