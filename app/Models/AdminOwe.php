<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminOwe extends Model
{
    use HasFactory;
    public function partner()
    {
        return $this->belongsTo(User::class, 'partner_id', 'id');
    }
}
