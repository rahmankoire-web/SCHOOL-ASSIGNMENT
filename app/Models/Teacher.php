<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $fillable = [
        'user_id',
        'staff_number',
        'first_name',
        'last_name',
        'email',
        'phone',
        'qualification',
    ];
}
