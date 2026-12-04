<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'phone_number', 'address', 'district_id', 'status', 'activate_token', 'email_verified_at'];

    use Notifiable;

    protected $hidden = ['password', 'remember_token', 'activate_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'status' => 'boolean', 'email_verified_at' => 'datetime'];
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
