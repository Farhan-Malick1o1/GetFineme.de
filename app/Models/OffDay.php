<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OffDay extends Model
{
    use HasFactory;

    protected $casts = [
        'date' => 'array', // Ensure date is cast to an array when retrieved and stored
    ];

    // Add user_id and other fields you want to allow for mass assignment
    protected $fillable = [
        'user_id', // Add 'user_id' to fillable
        'date',    // You might want to add 'dates' if it's mass-assigned too
        // Add other fields here as needed
    ];
}
