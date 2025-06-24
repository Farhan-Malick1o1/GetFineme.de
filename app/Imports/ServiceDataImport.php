<?php

namespace App\Imports;

use App\Models\Employee;
use App\Models\Gender;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use App\Models\Product;
use App\Models\PartnerCategory;
use App\Models\Category;
use App\Models\User;
use Auth;
class ServiceDataImport implements ToModel , WithHeadingRow, SkipsEmptyRows
{
    /**
    * @param Collection $collection
    */
    /*public function collection(Collection $collection)
    {
        //
    }*/

    public function model(array $row)
    {
        //dd($row);
        $super_category 	= isset($row['super_category']) ? $row['super_category'] : null;
        $parent_category 	= isset($row['parent_category']) ? $row['parent_category'] : null;
        $sub_category 		= isset($row['sub_category']) ? $row['sub_category'] : null;
        $service_name 		= isset($row['service_name']) ? $row['service_name'] : null;
        $employees_username = isset($row['employees_username']) ? $row['employees_username'] : null;
        $full_price 		= isset($row['full_price']) ? $row['full_price'] : 0;
        $price 				= isset($row['price']) ? $row['price'] : 0;
        $duration_hours 	= isset($row['duration_hours']) ? $row['duration_hours'] : null;
        $duration_mins 		= isset($row['duration_mins']) ? $row['duration_mins'] : null;
        $gender 			= isset($row['gender']) ? $row['gender'] : null;
		$descriptions 		= isset($row['descriptions']) ? $row['descriptions'] : null;

		$user_id        =   Auth::user()->id;
        $parentCatID    =   0;
        $subCatID       =   0;
		if(isset($super_category) && $super_category!= null)
		{
			$superCategory = PartnerCategory::where('name',$super_category)->first();

			if(isset($superCategory) && $superCategory != null && isset($parent_category)){

                $existing_main_category = Category::where('user_id',$user_id)->where('super_category',$superCategory->id)->where('parent_id',0)->where('name',trim($parent_category))->first();
                if(isset($existing_main_category) && $existing_main_category != null){
                    $parentCatID 					= $existing_main_category->id;
                }else{
                    $categorySave 					= new Category;
                    $categorySave->user_id 			= $user_id;
                    $categorySave->super_category 	= $superCategory->id;
                    $categorySave->parent_id 		= 0;
                    $categorySave->name 			= trim($parent_category);
                    $categorySave->status 			= 1;
                    $categorySave->order_main 		= 0;
                    $categorySave->save();
                    $parentCatID 						= $categorySave->id;
                }


				if(isset($parentCatID) && $parentCatID != null && isset($sub_category)){
                    $existing_sub_category              = Category::where('user_id',$user_id)->where('super_category',$superCategory->id)->where('parent_id',$parentCatID)->where('name',trim($sub_category))->first();
                    if(isset($existing_sub_category) && $existing_sub_category != null){
                        $subCatID 							= $existing_sub_category->id;
                    } else {
                        $subCategorySave 					= new Category;
                        $subCategorySave->user_id 			= $user_id;
                        $subCategorySave->super_category 	= $superCategory->id;
                        $subCategorySave->parent_id 		= $parentCatID;
                        $subCategorySave->name 				= trim($sub_category);
                        $subCategorySave->status 			= 1;
                        $subCategorySave->order_sub 		= 0;
                        $subCategorySave->save();

                        $subCatID 							= $subCategorySave->id;
                    }

				}
			}
        }
         //   json_encode($request->employees)
        $employeesAll = Employee::where('partner_id',$user_id)->select('user_id')->get();
        $employees = [];
        if(isset($employees_username)){
            $usernames = explode( ',', $employees_username);
            //$totalEmployees = count($usernames);
            foreach($employeesAll as $employee){
                $selected_employee = User::where('id',$employee->user_id)->first();
                if(isset($selected_employee->username)) {
                    if (in_array($selected_employee->username, $usernames)) {
                        $employees[] = $selected_employee->id;
                    }
                }
            }
        }

        if(!isset($employees)){
            $employees[] = Auth::user()->id;
        }

        $genderData = Gender::where('eng',ucfirst($gender))->first();
        if(isset($genderData)){
            $genderId = $genderData->id;
        }else{
            $genderId = 4;
        }

        logger($employees);

        return new Product([
            'user_id' => Auth::user()->id,
            'employees' => json_encode($employees),
            'category_id' => $subCatID,
            'parent_cat_id' => $parentCatID,
            'name' => $service_name,
            'slug' => slugGenerate($service_name),
            'price' => $price,
            'old_price' => $full_price,
			'duration_minutes' => $duration_mins,
            'duration_hours' => $duration_hours,
            'gender_id' => $genderId,
            'details' => $descriptions
        ]);

    }

    public function startRow(): int
    {
        return 2; // Skip the first row and start from the second row
    }
}
