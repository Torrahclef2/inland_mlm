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
        'password',
        'username',
        'avatar',
        'sponsor_id',
        'parent_id',
        'position',
        'package_id',
        'wallet_balance',
        'commission_balance',
        'personal_volume',
        'left_count',
        'right_count',
        'left_business',
        'right_business',
        'is_active',
        'phone',
        'address',
        'activation_date',
        // KYC fields
        'kyc_status',
        'kyc_rejection_reason',
        'id_type',
        'id_number',
        'id_front_image',
        'id_back_image',
        'selfie_image',
        'date_of_birth',
        'country',
        'state',
        'city',
        'postal_code',
        // Bank details
        'bank_name',
        'bank_account_name',
        'bank_account_number',
        'bank_swift_code',
        'bank_iban',
        // Crypto details
        'crypto_type',
        'crypto_wallet_address',
        'crypto_network',
        'kyc_submitted_at',
        'kyc_verified_at',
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
            'activation_date' => 'date',
            'date_of_birth' => 'date',
            'is_active' => 'boolean',
            'kyc_submitted_at' => 'datetime',
            'kyc_verified_at' => 'datetime',
        ];
    }

    // Relationships
    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function sponsor()
    {
        return $this->belongsTo(User::class, 'sponsor_id', 'username');
    }

    public function children()
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    public function leftChild()
    {
        return $this->hasOne(User::class, 'parent_id')->where('position', 'left');
    }

    public function rightChild()
    {
        return $this->hasOne(User::class, 'parent_id')->where('position', 'right');
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'sponsor_id', 'username');
    }

    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function packageSubscriptions()
    {
        return $this->hasMany(PackageSubscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(PackageSubscription::class)->where('status', 'active');
    }

    public function kycInfoRequests()
    {
        return $this->hasMany(KYCInfoRequest::class);
    }

    public function pendingKYCRequests()
    {
        return $this->kycInfoRequests()->pending();
    }
}
