<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
// use Cviebrock\EloquentSluggable\Sluggable;
// use Cviebrock\EloquentSluggable\SluggableScopeHelpers;

use Illuminate\Support\Facades\Log;

class PartnerCategory extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name', 'translations', 'slug', 'status','created_at', 'updated_at', 
    ];

        public $timestamps = true; // ✅ Because your table has created_at and updated_at

    public $translatable = ['name','translations'];

    // Define slug source per language
   
    public function getNameAttribute($value)
    {
        // return __($value);
        return $value;

    }
    // public function getTranslatedSlug($locale)
    // {
    //     // Decode the translations JSON into an associative array
    //     $translations = is_string($this->translations) 
    //         ? json_decode($this->translations, true) 
    //         : $this->translations;
    
    //     if (isset($translations[$locale]['slug'])) {
    //         return $translations[$locale]['slug'];
    //     }
    //    log::info('Translations for PartnerCategory:', [
    //         'translations' => $translations,
    //         'locale' => $locale,
    //     ]);
    //     // dd($this->translations, json_decode($this->translations, true));

    //     // Fallback to `cat_slug`
    //     return $this->cat_slug;
    // }
    public function getTranslatedName($locale = null)
{
    $locale = $locale ?? app()->getLocale();
    return $this->translations[$locale]['name'] ?? $this->name;
}

public function getTranslatedSlug($locale = null)
{
    $locale = $locale ?? app()->getLocale();
    return $this->translations[$locale]['slug'] ?? $this->cat_slug;
}

    
    
}

