<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Admission extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'descripition',
        'start_date',
        'end_date',
        'required_level',
        'age_group_id',
    ];

    public function ageGroup() {
        return $this->belongsTo(AgeGroup::class, 'age_group_id', 'id');
    }

    public function applications() {
        return $this->hasMany(Application::class, 'admission_id', 'id');
    }
}
