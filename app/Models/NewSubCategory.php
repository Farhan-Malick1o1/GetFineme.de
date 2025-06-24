<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewSubCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'sub_category',
        'new_category_id', // Foreign key to reference NewCategory
    ];

    public function category()
    {
        return $this->belongsTo(NewCategory::class, 'new_category_id');
    }
}
