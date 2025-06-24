<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Partner;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CommonController extends Controller
{
    //ajaxImageUpload
    public function ajaxImageUpload(Request $request){
        $user= User::find(Auth::user()->id);

        if($request->name == 'avatar'){ //if upload avatar image
            if($user->avatar != '' && $user->avatar != getOption('default_avatar'))
            {
                if($user->avatar != "assets/logo/1673363216-21959.png" && $user->avatar != "assets/logo/1680512184-50598.png") {
                    $photo_path = base_path() . '/public/' . $user->avatar;
                    //remove domain because of api added domain with path
                    $photo_path = str_replace(url('/'), '', $photo_path);
                    if (file_exists($photo_path)) {
                        unlink($photo_path);
                    }
                }
            }

            $folderPath = public_path('uploads/avatar/');
            $image_name = uniqid() . '.png';
            $filepath = 'uploads/avatar/'.$image_name;
            $image_parts = explode(";base64,", $request->image);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);
            $file = $folderPath . $image_name;

            file_put_contents($file, $image_base64);

            $user->avatar = $filepath;
            $user->update();
            $src =  asset($filepath);
        }//end if

        if($request->name == 'cover_photo'){ //if upload cover_photo image
            $partner = Partner::where('user_id',Auth::user()->id)->first();

            if($partner->cover_photo != '' && $partner->cover_photo != getOption('default_shop_cover_photo'))
            {
                if($user->avatar != "assets/logo/1673363216-21959.png" && $user->avatar != "assets/logo/1680512184-50598.png") {
                    $photo_path = base_path() . '/public/' . $partner->cover_photo;
                    //remove domain because of api added domain with path
                    $photo_path = str_replace(url('/'), '', $photo_path);
                    if (file_exists($photo_path)) {
                        unlink($photo_path);
                    }
                }
            }
            $folderPath = public_path('uploads/cover_photo/');
            $image_name = uniqid() . '.png';
            $filepath = 'uploads/cover_photo/'.$image_name;
            $image_parts = explode(";base64,", $request->image);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);
            $file = $folderPath . $image_name;

            file_put_contents($file, $image_base64);

            $partner->cover_photo = $filepath;
            $partner->update();
            $src =  asset($filepath);
        }//end if

        return response()->json([
            'success' => true,
            'src' => $src
        ], 200);
    }


     public function all_notifications(Request $request){

        /*
        $notificationsAll = Notification::where('notifiable_id',auth()->user()->id)->orderby('created_at','desc')->get();

        $data = [];

        foreach($notificationsAll as $notfications){
            $data[] = [
                'id'                => $notfications->id,
                'type'              => $notfications->type,
                'notifiable_type'   => $notfications->notifiable_type,
                'notifiable_id'     => $notfications->notifiable_id,
                'data'              => json_decode($notfications->data),
                'read_at'           => $notfications->read_at,
                'created_at'        => $notfications->created_at->format('d-m-Y H:i:s'),
            ];
        }

        */

        $notificationsAll   = Notification::where('notifiable_id',auth()->user()->id)->orderby('created_at','desc')->get(['data']);

        $data               = [];

        foreach($notificationsAll as $notfications)
        {

            $data[]         = json_decode($notfications->data);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ], 200);

    }
}
