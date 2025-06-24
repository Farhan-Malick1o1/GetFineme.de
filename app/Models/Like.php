<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'liker_id', 'partner_id'
    ];

    public function partner()
    {
        return $this->hasOne(User::class,'id','partner_id');
    }
    
    public function partner_details()
    {
        return $this->hasOne(Partner::class,'user_id','partner_id');
    }
    
}
