<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Booking;
class UserTransaction extends Model
{
    use HasFactory;

  public function booking(){
         return $this->belongsTo(Booking::class,'booking_id');
    }

}
