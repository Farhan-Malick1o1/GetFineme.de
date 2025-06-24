<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'super_category', // Add this field to allow mass assignment
        'name',
        'user_id',
        // add other fields you want to allow for mass assignment
    ];

    public function user()
    {
        return $this->hasOne(User::class,'id','user_id');
    }


    public function parent_category(){
        return $this->hasOne(Category::class,'id','parent_id');
    }
    public function super_category(){
        return $this->hasOne(PartnerCategory::class,'id','super_category');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }

    public function recursiveDelete()
    {
        $this->children()->each(function ($child) {
            $child->recursiveDelete();
        });

        $this->delete();
    }
}
