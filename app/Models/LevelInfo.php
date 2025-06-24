<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LevelInfo extends Model
{
    use HasFactory;

    //table
    protected $table = 'level_info';

    protected $fillable = [
        'id', 'user_id', 'level','gift_features','details', 'created_at', 'updated_at'
    ];
}
