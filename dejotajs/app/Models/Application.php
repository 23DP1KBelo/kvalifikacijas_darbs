<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'description',
        'dance_group_member_id',
        'admission_id',
    ];

    public function danceGroupMember() {
        return $this->belongsTo(DanceGroupMember::class, 'dance_group_member_id', 'id');
    }

    public function admission() {
        return $this->belongsTo(Admission::class, 'admission_id', 'id');
    }
    
}
