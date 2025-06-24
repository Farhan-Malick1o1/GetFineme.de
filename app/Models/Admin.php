<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Role;
use Illuminate\Database\Eloquent\SoftDeletes;
//use Laratrust\Traits\LaratrustUserTrait;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Admin extends Authenticatable
{
    //use LaratrustUserTrait;
    use HasFactory;
    use Notifiable;
    use SoftDeletes;
    protected $guard = "admin";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function receivesBroadcastNotificationsOn()
    {
        return 'all_admin_notification.'.$this->id;
    }


}
