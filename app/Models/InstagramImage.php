<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstagramImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'instagram_id',
        'caption',
        'media_type',
        'media_url',
        'posted_at',
    ];
}
