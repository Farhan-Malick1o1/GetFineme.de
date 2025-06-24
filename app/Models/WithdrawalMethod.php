<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawalMethod extends Model
{
    use HasFactory;
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function shop_name()
    {
        return $this->belongsTo(Partner::class, 'user_id', 'user_id');
    }
}
