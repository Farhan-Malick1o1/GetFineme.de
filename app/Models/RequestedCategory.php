<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestedCategory extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'category', 'approval'];  // Include 'approval' in fillable

    public function subcategories()
    {
        return $this->hasMany(RequestedSubcategory::class, 'requested_category_id');  // Corrected foreign key
    }

    public function user()
{
    return $this->belongsTo(User::class);  // Assuming the foreign key is 'user_id'
}
}
