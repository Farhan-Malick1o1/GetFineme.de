<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Plan extends Model
{
    use HasFactory;

    protected $casts = [
        'data' => 'array',
    ];

    public function user_subscription()
    {
        return $this->hasOne(PlanSubscription::class)
            ->where('user_id', Auth::user()->id)
            ->where('status','captured')
            ->latest();
    }

    public function user_current_subscription()
    {
        return $this->hasOne(PlanSubscription::class)
            ->where('user_id', Auth::id()) // Get subscriptions for the authenticated user
            ->where('status', 'captured') // Filter only captured subscriptions
            ->orderBy('created_at', 'desc'); // Order by created_at in descending order to get the latest subscription
    }
    
}
