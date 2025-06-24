<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoCategories extends Model
{
    use HasFactory;

    protected $table = 'seo_cities_categories';
    protected $guarded = [];
    protected $fillable = [
        'keyword', 'city', 'url', 'search_vol', // Added 'search_vol'
        'category_id', 'category_name', 'city_breadcrumb', 
        'title_h1', 'meta_description', 'introduction', 
        'title_h2', 'end_long_text'
    ];
}

