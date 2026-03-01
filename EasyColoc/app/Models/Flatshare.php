<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flatshare extends Model
{
    //

    protected $fillable = [
        'name',
        'owner_id'
    ];

    public function members() {
        return $this->belongsToMany(User::class, 'memberships')->withPivot('role', 'joined_at', 'left_at');
    }

    public function owner() {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function expenses() {
        return $this->hasMany(Expense::class);
    }

    public function categories (){
        return $this->hasMany(Category::class);
    }

    public function invitations(){
        return $this->hasMany(Invitation::class);
    }

    public function payments(){
        return $this->hasMany(Payment::class);
    }

    public function activeMembers() {
        return $this->members()->whereNull('memberships.left_at')->where('users.id', '!=', $this->owner_id);
    }


    public function totalExpensesAmount(): float
    {
        return (float) $this->expenses()->sum('amount');
    }

    public function splitAmountPerMember(): float
    {
        $count = $this->activeMembers()->count();
        if ($count === 0) return 0.0;

        return round($this->totalExpensesAmount() / $count, 2);
    }
}
