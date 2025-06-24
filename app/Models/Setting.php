<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Setting extends Model
{
    use HasFactory,SoftDeletes;

    static function getOption($option_name){
        $data = Setting::where('name',$option_name)->first();
        if(empty($data)){
            Setting::insert([
                'name' => $option_name,
                'value' => $option_name,
                'type' => 1,
                'comment' => 'settings',
            ]);
            $data = Setting::where('name',$option_name)->first();
        }
        return $data->value;
    }

}
