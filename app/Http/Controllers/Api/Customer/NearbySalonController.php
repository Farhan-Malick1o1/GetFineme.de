<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Partner;
use App\Models\Schedule;
use Auth,Carbon\Carbon,DB;

class NearbySalonController extends Controller
{

    //get neares salon
    public function getNearbySalon(Request $request){

        $partners = Partner::select(['users.username','partners.slug', 'partners.user_id', 'partners.cover_photo', 'partners.latitude','partners.longitude','partners.shop_name', 'partners.address', 'partners.category_id as main_category_id', 'partner_categories.name as main_category_name', 'partners.minimum_booking_price', 'partners.service_types as service_for', DB::raw("(CASE WHEN partners.is_self_service_provider='1' THEN 'true' ELSE 'false' END) as is_self_service_provider")])
        ->join('users', 'users.id', 'partners.user_id')
        ->join('partner_categories', 'partner_categories.id', 'partners.category_id')
        ->join('schedules', 'schedules.user_id', 'partners.user_id')
        ->join('categories', 'categories.user_id', 'partners.user_id')
        ->where('partners.isPublished', 1)
        ->where('users.status', 1)
        ->where('users.is_verified_partner', 1)
        ->when($request->longitude and $request->latitude, function ($query) use ($request) {
            $query->addSelect(DB::raw("(6371000 * acos(
        cos(radians($request->latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($request->longitude)) +
        sin(radians($request->latitude)) * sin(radians(latitude))
    )) AS distance"));

            $query->orderBy('distance');
            $query->having('distance', '>=', ((int) $request->min_distance * 1000));
            $query->having('distance', '<=', ((int) $request->max_distance * 1000));
        })
        ->when($request->category_id, function ($query, $category_id) {
            // $query->where('partners.category_id', $category_id);
            $query->where('categories.super_category', $category_id);
        })
        ->when($request->shop_name, function ($query, $shop_name) {
            $query->where('partners.shop_name', 'like', "%{$shop_name}%");
        })
        ->when($request->is_self_service_provider, function ($query, $is_self_service_provider) {
            $query->where('partners.is_self_service_provider', $is_self_service_provider);
        })
        ->when($request->service_type, function ($query, $service_types) {
            // $query->whereIn('partners.service_types', $service_types);
            $new_service_types = [];
            foreach ($service_types as $service_type) {
                if ($service_type == 'men') {
                    array_push($new_service_types, 'Herren', 'herren', 'men');
                }
                if ($service_type == 'women') {
                    array_push($new_service_types, 'Damen', 'damen', 'women');
                }
                if ($service_type == 'toddlers') {
                    array_push($new_service_types, 'Kinder', 'kinder', 'toddlers');
                }
            }

            $query->whereHas('categories', function ($query) use ($new_service_types) {
                $query->whereIn('name', $new_service_types);
            });
        })
        ->addSelect(DB::raw("(SELECT count(*) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as total_reviews"))
        ->addSelect(DB::raw("(SELECT ROUND(AVG(star), 1) FROM reviews WHERE reviews.partner_id = partners.user_id AND reviews.type = 'customer') as average_ratings"))
        ->orderBy('total_reviews', 'desc');


        $partners = $partners->limit(25)->get();


        $data_array = [];
        foreach($partners as $partner){
            //check if open today
            $schedule_data = Schedule::where('user_id', $partner->user_id)->first();
            $schedule_data = json_decode($schedule_data->json_data);
            if(isset($request->desired_date) && $request->desired_date != ""){
                if($request->desired_date == 'today'){
                    $day = date('l', strtotime(Carbon::today()));
                }else{
                    $day = date('l', strtotime(Carbon::now()->addDays(1)));
                }
            }else{
                $day = date('l', strtotime(Carbon::today()));
            }

            $sch_collection = collect($schedule_data); //create new collection
            $today_shop_schedule = $sch_collection->where('day', $day)->first();
            $user = User::where('id', $partner->user_id)->first();
            if(!$today_shop_schedule->closed){
                $data_array[] = [
                    "category" => $partner->main_category_name,
                    "shop_name" => $partner->shop_name,
                    "description" => $partner->description,
                    "address" => $partner->address,
                    "longitude" => $partner->longitude,
                    "latitude" => $partner->latitude,
                    "avatar" => $user->avatar,
                    "total_reviews" => isset($partner->total_reviews) ? $partner->total_reviews : 0,
                    "average_ratings" => isset($partner->average_ratings) ? $partner->average_ratings : 0,
                    "distance" => isset($partner->distance) ? round(($partner->distance / 1000) , 2) : 0,
                    'username' => $partner->username,
                    'open_time' => $today_shop_schedule->open_time,
                    'close_time' =>$today_shop_schedule->close_time,
                ];
            }

        }
        return response()->json([
            'success' => true,
            'data' => $data_array,
        ]);
    }


}
