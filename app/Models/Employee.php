<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory;

    public function user_info()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }
    public function partner_info()
    {
        return $this->hasOne(Partner::class, 'id', 'user_id');
    }

    public function partnerInfo()
    {
        return $this->belongsTo(Partner::class, 'partner_id', 'user_id');
    }

}
