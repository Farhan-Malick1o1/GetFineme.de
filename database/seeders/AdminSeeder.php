<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bookingTimes = Admin::select('id')->get();

        if ($bookingTimes->count() === 0) {
            $role = new Role();
            $role->name = 'Super Admin';
            $role->save();
    
            $user = new Admin();
            $user->name = 'Super Admin';
            $user->username = 'admin';
            $user->email = 'admin@example.com';
            $user->isSuperAdmin = 1;
            $user->role_id = $role->id;
            $user->password = Hash::make(123456);
            $user->save();
    
            $settings = \File::get(base_path('settings.json'));
            $settings = \json_decode($settings);
    
            foreach($settings as  $value){
                $setting = new Setting();
                $setting->id = $value->id;
                $setting->name = $value->name;
                $setting->value = $value->value;
                $setting->type = $value->type;
                $setting->comment = $value->comment;
                $setting->save();
            }

        }



    }
}
