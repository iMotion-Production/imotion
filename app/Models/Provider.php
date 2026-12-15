<?php

namespace App\Models;

use App\Notifications\ResetProviderPassword;
use App\Notifications\VerifyProviderEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/** A printing provider. Kept apart from `users` so open sign-up can never reach the mailbox portal or admin pages. */
class Provider extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    public const PENDING = 'pending';

    public const APPROVED = 'approved';

    public const SUSPENDED = 'suspended';

    /** Changing one of these after approval sends the profile back for checking. */
    public const REVIEWED_FIELDS = ['business_name', 'ssm_number', 'address'];

    /** `status` is left out on purpose: only the admin pages set it. */
    protected $fillable = [
        'business_name', 'contact_name', 'email', 'password', 'ssm_number', 'whatsapp', 'address', 'state',
        'products', 'min_quantity', 'lead_days', 'price_note', 'is_available',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $attributes = ['status' => self::PENDING, 'is_available' => true];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'password' => 'hashed',
            'products' => 'array',
            'is_available' => 'boolean',
        ];
    }

    /** The only providers customers may ever see. */
    public function scopeListable(Builder $query): void
    {
        $query->where('status', self::APPROVED)->whereNotNull('email_verified_at')->where('is_available', true);
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyProviderEmail);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetProviderPassword($token));
    }
}
