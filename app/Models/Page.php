<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    public function language()
    {
        return $this->belongsTo(Language::class);
    }
    protected $fillable = [
        'title', 'language_id', 'slug', 'heading', 'details', 'meta_title', 'meta_key', 'meta_des'
    ];
}
