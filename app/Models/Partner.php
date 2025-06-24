<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
    use Illuminate\Support\Facades\Log;
    use App\Helpers\RankingHelper;


use App\Models\Like;

class Partner extends Model
{
    use HasFactory;
    protected $guarded=['id'];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

 
    
    
    public function like()
    {
        return $this->belongsTo(Like::class,'partner_id');
    }

    public function categories() //partner category only
    {
        return $this->hasOne(Category::class,'user_id','user_id');
    }
    public function category() //partner category only
    {
        return $this->hasOne(PartnerCategory::class,'id','category_id');
    }
    public function getCoverPhotoAttribute($value)
    {
        return asset($value);
    }
    public function getPriceListAttribute($value)
    {
        if ($value==null) {
           return null;
        } else {
            return asset($value);
        }


    }

//     protected static function boot()
// {
//     parent::boot();

//     static::saving(function ($partner) {
//         Log::info('Saving Event Triggered:', [
//             'partner_id' => $partner->id,
//             'profile_quality_score' => $partner->profile_quality_score,
//         ]);
//     });
// }

}
