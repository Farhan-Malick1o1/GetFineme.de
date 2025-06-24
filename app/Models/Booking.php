<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Http\Controllers\CommonController;
use App\Models\UserInstruction;

class Booking extends Model
{
    use HasFactory;

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }


     public function userInstruction()
    {
        return $this->hasOne(UserInstruction::class,'booking_id');
    }

    public function partner()
    {
        return $this->hasOne(User::class,'id','partner_id');
    }

    public function partner_info()
    {
        return $this->hasOne(Partner::class,'user_id','partner_id');
    }

    public function employee()
    {
        return $this->hasOne(User::class,'id','employee_id');
    }

    public function customer()
    {
        return $this->hasOne(User::class,'id','customer_id');
    }

     public function guest_customer()
    {
        return $this->hasOne(GuestUser::class, 'id', 'guest_user_id');
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class,'booking_id','id');
    }

    public function review()
    {
        return $this->hasOne(Review::class,'booking_id','id');
    }

    //call event when booking updated
    protected static function booted()
    {
        static::updated(function ($booking) {

            if($booking->status == 'completed'){

                //update level
                $common_controller = new CommonController();
                $common_controller->updateLevel($booking->customer_id);
                $common_controller->updateLevel($booking->partner_id);
                //call laxofficce invoice create method
                // dd($booking->commission_percentage > 0 && $booking->lexoffice_invoice_id == null );
                if( $booking->commission_percentage > 0 && $booking->lexoffice_invoice_id == null && $booking->lexoffice_invoice_id == ''){
                    $common_controller->createInvoiceForLexOffice($booking);
                }
           }
        });
    }


}
