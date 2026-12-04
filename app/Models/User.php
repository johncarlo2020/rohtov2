<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Developer;
use App\Models\VoucherClaim;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'heard',
        'code',
        'follow',
        'appeal',
        'existing',
        'social_media',
        'existing', 
        'email',
        'otp',
        'company',
        'otp_verified',
        'fname',
        'lname',
        'number',
        'find',
        'dob',
        'password',
        'last_login_at',
        'race',
        'country',
        'baby_img',
        'baby_name',
        'charname',
        'marketing',
        'source_of_channel',
        'property_budget',
        'is_early_bird',
        'chagee_redeemed',
        'grc_id',
        'guardian_consent',
        'terms_accepted_at',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];



    public function stationUser()
    {
        return $this->hasMany(StationUser::class);
    }

    public function hasCompletedAllStations(): bool
    {
        $completed = $this->stationUser()->distinct('station_id')->count('station_id');
        return $completed >= 6;
    }

    public function isUnder18(): bool
    {
        if (empty($this->dob)) {
            return false;
        }

        return Carbon::parse($this->dob)->age < 18;
    }

    public function hasAcceptedAllCheckboxes(): bool
    {
        if (empty($this->terms_accepted_at)) {
            return false;
        }

        return $this->isUnder18() ? (bool) $this->guardian_consent : true;
    }

    public function userGift()
    {
        return $this->hasOne(UserGift::class);
    }

    /**
     * Completed station IDs for admin reporting, including Station 7 when gift is redeemed.
     */
    public function completedAdminStationIds(): array
    {
        $ids = $this->stationUser ? $this->stationUser->pluck('station_id')->all() : [];
        if ($this->userGift?->is_redeemed && !in_array(7, $ids)) {
            $ids[] = 7;
        }
        return $ids;
    }

    public function developers()
    {
        return $this->belongsToMany(Developer::class)
            ->withPivot('isCompleted')
            ->withTimestamps();
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class,'user_question')
            ->withPivot('is_correct')
            ->withTimestamps();
    }

    public function voucherClaims()
    {
        return $this->hasMany(VoucherClaim::class);
    }

    /**
     * Name accessor / mutator mapping to fname
     */
    public function getNameAttribute(): ?string
    {
        return $this->fname;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['fname'] = $value;
    }

    /**
     * Check if the user is a protected admin user
     */
    public function isProtectedAdmin()
    {
        $protectedEmails = ['admin@gmail.com', 'superadmin@gmail.com', 'manager@gmail.com', 'support@gmail.com'];
        
        return in_array($this->email, $protectedEmails) 
            || ($this->relationLoaded('roles') ? $this->roles->contains('name', 'admin') : $this->hasRole('admin'));
    }
}
