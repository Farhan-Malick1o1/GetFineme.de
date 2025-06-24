<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Events\SendVerificationMail;

class VerificationToken extends Model
{
    use HasFactory;

    protected $dispatchesEvents = [
        'saved' => SendVerificationMail::class,
    ];
}
