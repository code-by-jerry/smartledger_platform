<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'business_id',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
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
            'is_admin' => 'boolean',
        ];
    }

    public function parties()
    {
        return $this->hasMany(Party::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function ensureBusiness(): Business
    {
        if ($this->business_id && $this->business) {
            return $this->business;
        }

        $business = Business::create([
            'name' => $this->name . "'s Business",
            'owner_id' => $this->id,
        ]);

        $this->forceFill([
            'business_id' => $business->id,
            'role' => $this->role ?: 'owner',
        ])->save();

        return $business;
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function canEditRecords(): bool
    {
        return ($this->role ?? 'owner') !== 'viewer';
    }

    public function canDeleteRecords(): bool
    {
        return in_array($this->role ?? 'owner', ['owner', 'admin'], true) || $this->isAdmin();
    }
}
