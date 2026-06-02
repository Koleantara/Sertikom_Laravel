<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function response()
    {
        return $this->hasMany(Response::class, 'complaint_id');
    }
    protected $fillable = [
        'user_id',
        'title',
        'desc',
        'location',
        'photo',
        'status'
    ];

    public function complaint()
    {
        return $this->hasMany(Complaint::class, 'complaint_id');
    }
}
