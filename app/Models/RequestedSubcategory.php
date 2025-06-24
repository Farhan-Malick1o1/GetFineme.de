<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestedSubcategory extends Model
{
    use HasFactory;
    protected $fillable = ['requested_category_id', 'subcategory', 'approval'];  // Include 'approval' in fillable

    public function category()
{
    return $this->belongsTo(RequestedCategory::class, 'requested_category_id'); // Define inverse relationship if needed
}

}
