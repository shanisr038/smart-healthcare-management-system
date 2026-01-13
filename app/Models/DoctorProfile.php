<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{
    protected $fillable = ['user_id', 'specialization', 'experience', 'phone'];

    public function doctor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
