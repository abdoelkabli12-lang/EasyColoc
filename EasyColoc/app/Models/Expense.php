<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'title',
        'amount',
        'date',
        'category_id',
        'flatshare_id',
        'paid_by',
    ];

    public function flatshare() {
        return $this->belongsTo(Flatshare::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function payer() {
        return $this->belongsTo(User::class, 'paid_by');
    }
}
