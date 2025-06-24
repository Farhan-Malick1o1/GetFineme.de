<?php

namespace App;

use Image;
use App\Models\Setting;
use App\Models\User;
use App\Models\Product;
use App\Models\PublicHoliday;

class Helper
{
	//usernameGenerate
	public static function usernameGenerate($email){
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$username = str_slug($email);
		}else{
			$usernames = explode("@", $email);
			$username = $usernames[0]; // username
		}
		$i = 0;
		while(User::whereUsername($username)->exists())
		{
			$i++;
			$username = $username . $i;
		}

		return $username;
	}

	//slugGenerate
	public static function slugGenerate($title){
		$slug = str_slug( $title);

		$i = 0;
		while(Product::where('slug',$slug)->exists())
		{
			$i++;
			$slug = $slug . $i;
		}

		return $slug;
	}



}//<--- End Class
