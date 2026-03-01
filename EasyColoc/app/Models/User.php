<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'profile_photo_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function memberships() {
        return $this->hasMany(Membership::class);
    }

    public function flatshares(){
        return $this->belongsToMany(Flatshare::class, 'memberships')->withPivot('role', 'joined_at', 'left_at');
    }

    public function flatshare()
{
    return $this->hasOne(Flatshare::class, 'owner_id');
}



    public function expensesPaid() {
        return $this->hasMany(Expense::class);
    }

    public function paymentsSent(){
        return $this->hasMany(Payment::class, 'payer_id');
    }

    public function paymentsReceived() {
        return $this->hasMany(Payment::class, 'receiver_id');
    }



    // helper
    public function hasActiveOwnedFlatshare(): bool
    {
        return Flatshare::query()
            ->where('owner_id', $this->id)
            ->where('status', 'active')
            ->exists();
    }

    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (! $this->profile_photo_path) {
            return null;
        }

        return asset('storage/' . ltrim($this->profile_photo_path, '/'));
    }
}
