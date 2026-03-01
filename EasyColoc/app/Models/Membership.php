<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{

    protected $fillable = [
        'user_id',
        'flatshare_id',
        'role',
        'joined_at',
        'left_at',
    ];


    public function user() {
        return $this->belongsTo(User::class);
    }

    public function flatshare() {
        return $this->belongsTo(Flatshare::class);
    }
}
