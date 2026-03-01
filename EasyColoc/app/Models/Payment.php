<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'payer_id',
        'receiver_id',
        'amount',
        'flatshare_id',
        'status',
        'notes',
    ];

    public function flatshare() {
        return $this->belongsTo(Flatshare::class);
    }

    public function payer() {
        return $this->belongsTo(User::class, 'payer_id');
    }

    public function receiver() {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
