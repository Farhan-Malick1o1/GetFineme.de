<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
//use Illuminate\Database\Eloquent\Relations\HasOne;
//use Laratrust\Traits\LaratrustUserTrait;

class User extends Authenticatable implements MustVerifyEmail
{
    //use LaratrustUserTrait;
    use HasApiTokens, HasFactory, Notifiable ,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'fcm_token',
        'google_id',
        'facebook_id',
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
        // 'is_verified_partner' => 'boolean',
    ];

    protected $dispatchesEvents = [

    ];

    public function partner_info()
    {
        return $this->hasOne(Partner::class, 'user_id', 'id');
    }

    public function employee()
    {
        return $this->hasOne(Employee::class, 'user_id', 'id');
    }

    public function address()
    {
        return $this->hasOne(Address::class, 'id', 'address_id');
    }

    public function portfolio()
    {
        //return $this->hasMany(PortfolioImage::class);
        return $this->hasMany(PortfolioImage::class)->orderBy('image_order', 'asc');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'partner_id', 'id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'user_id', 'id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'partner_id', 'id');
    }

    public function planSubscription()
    {

        return $this->hasOne(PlanSubscription::class)
            ->where('expiry_time', '>', now())
            ->where('status', 'captured')
            // Ensure subscription is not expired
            ->latest() // Get the latest subscription based on created_at;
            ->with('plan'); // Eager load the plan relationship

    }

    public function receivesBroadcastNotificationsOn()
    {
        return 'all_notification.' . $this->id;
    }

    public function getAvatarAttribute($value)
    {
        if ($value==null) {
            return null;
        } else {
            return asset($value);
        }
    }

}
