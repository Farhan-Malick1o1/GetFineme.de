<?php

namespace App\Helpers;

use App\Models\PortfolioImage;
use App\Models\Schedule;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use DB;
use  Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class RankingHelper
{
    public static function calculateProfileQuality($partner){
        $profileWeights = config('ranking.profile_weights', []); // Default to empty array
        $profileScore = 0; // Always start with a fresh score
    
        // Fetch user data
        $user = $partner->user; // Assuming there is a relationship between Partner and User
    
        // Contact fields (0.15 weight distributed among mobile, website, instagram, and email)
        $contactWeight = $profileWeights['contact'] ?? 0.15;
        $contactFields = ['mobile', 'website', 'instagram', 'email'];
        $contactScore = 0;
    
        $fieldWeight = $contactWeight / count($contactFields); // Each field gets an equal share
    
        if (!empty($user->mobile)) {
            $contactScore += $fieldWeight;
        }
        if (!empty($partner->website)) {
            $contactScore += $fieldWeight;
        }
        if (!empty($partner->instagram)) {
            $contactScore += $fieldWeight;
        }
        if (!empty($user->email)) {
            $contactScore += $fieldWeight;
        }
    
        $profileScore += $contactScore;
    
        // Services (0.20 weight)
        $servicesWeight = $profileWeights['services'] ?? 0.20;
        $services = \App\Models\Product::where('user_id', $partner->user_id)->get();
        $totalServices = $services->count();
        $pricedServices = $services->filter(function ($service) {
            return !empty($service->price) && $service->price > 0;
        })->count();
        
        $serviceScore = 0;
        if ($totalServices > 0) {
            $serviceScore = ($pricedServices / $totalServices) * $servicesWeight;
        }

        // \Log::info('Services Score Calculation:', [
        //     'total_services' => $totalServices,
        //     'priced_services' => $pricedServices,
        //     'services_weight' => $servicesWeight,
        //     'service_score' => $serviceScore,
        // ]);

        if ($services->count() > 0) {
            $profileScore += $servicesWeight + $serviceScore;
        }
        
        // Categories (0.15 weight)
        $categoriesWeight = $profileWeights['categories'] ?? 0.15;
        $categoriesCount = \App\Models\Product::where('user_id', $partner->user_id)
            ->whereNotNull('p_cat') // Check for parent category
            ->whereNotNull('sub_cat') // Check for subcategory
            ->count();
    
        if ($categoriesCount > 0) {
            $profileScore += $categoriesWeight;
        }
    
        // Gallery (0.15 weight)
        $galleryWeight = $profileWeights['gallery'] ?? 0.15;
        $galleryCount = \App\Models\PortfolioImage::where('user_id', $partner->user_id)->count();
        if ($galleryCount > 0) {
            $profileScore += $galleryWeight;
        }
    
        // Opening Hours (0.15 weight)
        $hoursWeight = $profileWeights['hours'] ?? 0.15;
        $schedule = \App\Models\Schedule::where('user_id', $partner->user_id)->first();
        $hoursScore = 0;
    
        if ($schedule) {
            $scheduleData = json_decode($schedule->json_data, true);
            $validDays = array_filter($scheduleData, function ($day) {
                return isset($day['closed']) && $day['closed'] == 0 && !empty($day['open_time']) && !empty($day['close_time']);
            });
    
            if (count($validDays) > 0) {
                $hoursScore = $hoursWeight;
            }
        }
    
        $profileScore += $hoursScore;
    
        // Log the hours score for debugging
        // \Log::info('Opening Hours Score Calculation:', [
        //     'valid_days_count' => isset($validDays) ? count($validDays) : 0,
        //     'hours_weight' => $hoursWeight,
        //     'hours_score' => $hoursScore,
        // ]);
    
        // Round the score to 2 decimal places
        $finalScore = round($profileScore, 2);
    
        // Update the profile_quality_score in the partners table
        $partner->profile_quality_score = $finalScore;
    
        // \Log::info('Final Profile Quality Score:', [
        //     'partner_id' => $partner->id,
        //     'profile_quality_score' => $finalScore,
        // ]);
    
        // Save the updated partner
        if ($partner->save()) {
            \Log::info('Profile Quality Score Updated in Database:', [
                'partner_id' => $partner->id,
                'profile_quality_score' => $finalScore,
            ]);
        } else {
            \Log::error('Failed to Save Profile Quality Score:', [
                'partner_id' => $partner->id,
                'profile_quality_score' => $finalScore,
            ]);
        }
    
        return $finalScore;
    }
    // public static function calculateRankingScore($partner, $phase = 'initial_phase', $userLocation = null)
    // {
    //     $weights = config("ranking.$phase", []);

    //     $distanceWeight = $weights['distance_weight'] ?? 0;
    //     $inquiryWeight = $weights['inquiry_weight'] ?? 0;
    //     $rotationWeight = $weights['rotation_weight'] ?? 0;
    //     $profileWeight = $weights['profile_weight'] ?? 0;
    //     $premiumBoost = $weights['premium_boost'] ?? 1.0;
    //     $distanceDecay = $weights['distance_decay'] ?? 0.05;

    //     $isNonRegistered = isset($partner->seo_partner) && $partner->seo_partner == 1;

    //     if ($isNonRegistered) {
    //         // === LOGIC FOR NON-PARTNERS ===

    //         $distance = isset($partner->distance) ? $partner->distance : 0;
    //         $distanceFactor = exp(-$distanceDecay * $distance); // same as registered

    //         $totalInquiries = ($partner->whatsapp_count ?? 0) + ($partner->call_count ?? 0);
    //         $visitCount = $partner->visit_count ?? 0;
    //         $maxMonthlyInquiries = config('ranking.max_monthly_inquiries', 10);

    //         $inquiryFactor = 1 - min(($visitCount + $totalInquiries) / $maxMonthlyInquiries, 1);

    //         $impressionCount = $partner->impression_count ?? 0;
    //         $maxRotationDays = $weights['max_rotation_days'] ?? 14;

    //         // ✅ Normalize rotation factor between 0 and 1
    //         $totalRotations = $impressionCount + $visitCount;
    //         $rotationFactor = min(1, $totalRotations / $maxRotationDays);

    //         $rankingScore = (
    //             ($distanceWeight * $distanceFactor) +
    //             ($inquiryWeight * $inquiryFactor) +
    //             ($rotationWeight * $rotationFactor)
    //         );

    //         // \Log::info('Non-Partner Ranking:', [
    //         //     'slug' => $partner->slug ?? null,
    //         //     'inquiry_factor' => $inquiryFactor,
    //         //     'total_inquiries' => $totalInquiries,
    //         //     'visit_count' => $visitCount,
    //         //     'rotation_factor' => $rotationFactor,
    //         //     'ranking_score' => round($rankingScore, 2)
    //         // ]);
    //         //     \Log::info('Non-Partner Inquiry Factor:', [
    //         //     'slug' => $partner->slug ?? null,
    //         //     'impression_count' => $impressionCount,
    //         //     'visit_count' => $visitCount,
    //         //     'whatsapp_count' => $partner->whatsapp_count ?? 0,
    //         //     'call_count' => $partner->call_count ?? 0,
    //         //     'total_inquiries' => $totalInquiries,
    //         //     'maxMonthlyInquiries' => $maxMonthlyInquiries,
    //         //     'formula' => "1 - min(($visitCount + $totalInquiries) / $maxMonthlyInquiries, 1)",
    //         //     'inquiry_factor' => $inquiryFactor,
    //         // ]);


    //         return round($rankingScore, 2);
    //         }


    //     // === LOGIC FOR REGISTERED PARTNERS ===
    //     $distance = isset($partner->distance) ? $partner->distance : 0;
    //     $maxDistance = 20000; // 20km max distance score range
    //     $distanceFactor = max(0, 1 - ($distance / $maxDistance));

    //     $totalInquiries = ($partner->whatsapp_count ?? 0) + ($partner->call_count ?? 0);
    //     $maxMonthlyInquiries = config('ranking.max_monthly_inquiries', 10);
    //     $visitCount = $partner->visit_count ?? 0;

    //     $inquiryFactor = 1 - min(($visitCount + $totalInquiries) / $maxMonthlyInquiries, 1);

    //     // Combine impression + visits for fair rotation tracking
    //     $impressionCount = $partner->impression_count ?? 0;
    //     $maxRotationDays = $weights['max_rotation_days'] ?? 14;

    //     $totalRotations = $impressionCount + $visitCount;
    //     $rotationFactor = $totalRotations > 0 ? min($totalRotations / $maxRotationDays, 1.0) : 1.0;

    //     $profileQualityScore = $partner->profile_quality_score ?? 0;

    //     $isPremium = DB::table('plan_subscriptions')
    //         ->where('user_id', $partner->user_id)
    //         ->where('status', 'captured')
    //         ->exists();

    //     $premiumMultiplier = $isPremium ? $premiumBoost : 1.0;

    //     $finalScore = (
    //         // ($distanceWeight * $distanceFactor) +
    //         ($inquiryWeight * $inquiryFactor) +
    //         ($rotationWeight * $rotationFactor) +
    //         ($profileWeight * $profileQualityScore)
    //     ) * $premiumMultiplier;

    //     // \Log::info('Raw Partner Data:', [
    //     //     'user_id' => $partner->user_id ?? null,
    //     //     'visit_count' => $partner->visit_count ?? null,
    //     // ]);
    //     // \Log::info('Partner Ranking:', [
    //     //     'user_id' => $partner->user_id ?? null,
    //     //     'inquiry_factor' => $inquiryFactor,
    //     //     'rotation_factor' => $rotationFactor,
    //     //     'total_inquiries' => $totalInquiries,
    //     //     'visit_count' => $visitCount,
    //     //     'impression_count' => $impressionCount,
    //     //     'whatsapp_count' => $partner->whatsapp_count ?? 0,
    //     //     'call_count' => $partner->call_count ?? 0,
    //     //     'profile_quality_score' => $profileQualityScore,
    //     //     'premium_multiplier' => $premiumMultiplier,
    //     //     'ranking_score' => round($finalScore, 2)
    //     // ]);

    //     return round($finalScore, 2);

    // }

    public static function calculateRankingScore($partner, $phase = 'initial_phase', $userLocation = null)
{
    $weights = config("ranking.$phase", []);

    $distanceWeight = $weights['distance_weight'] ?? 0;
    $inquiryWeight = $weights['inquiry_weight'] ?? 0;
    $rotationWeight = $weights['rotation_weight'] ?? 0;
    $profileWeight = $weights['profile_weight'] ?? 0;
    $premiumBoost = $weights['premium_boost'] ?? 1.0;
    $distanceDecay = $weights['distance_decay'] ?? 0.05;

    $isNonRegistered = isset($partner->seo_partner) && $partner->seo_partner == 1;

    // Shared values
    $distance = $partner->distance ?? 0;
    $distanceFactor = exp(-$distanceDecay * $distance);

    $whatsappCount = $partner->whatsapp_count ?? 0;
    $callCount = $partner->call_count ?? 0;
    $visitCount = $partner->visit_count ?? 0;
    $impressionCount = $partner->impression_count ?? 0;

    $totalInquiries = $whatsappCount + $callCount;
    $totalRotations = $visitCount + $impressionCount;

    $maxMonthlyInquiries = config('ranking.max_monthly_inquiries', 10);
    $inquiryFactor = 1 - min(($visitCount + $totalInquiries) / $maxMonthlyInquiries, 1);

    $rotationFactor = max(0.8, 1 / (1 + log(1 + $totalRotations) * 0.5));

    if ($isNonRegistered) {
        // === NON-PARTNER LOGIC ===
        $rankingScore = (
            ($distanceWeight * $distanceFactor) +
            ($inquiryWeight * $inquiryFactor) +
            ($rotationWeight * $rotationFactor)
        );

        // ✅ LOG
        \Log::info('Non-Partner Ranking:', [
            'slug' => $partner->slug ?? null,
            'inquiry_factor' => round($inquiryFactor, 4),
            'rotation_factor' => round($rotationFactor, 4),
            'total_inquiries' => $totalInquiries,
            'visit_count' => $visitCount,
            'ranking_score' => round($rankingScore, 2),
        ]);
        

        \Log::info('Non-Partner Inquiry Details:', [
            'slug' => $partner->slug ?? null,
            'impression_count' => $impressionCount,
            'visit_count' => $visitCount,
            'whatsapp_count' => $whatsappCount,
            'call_count' => $callCount,
            'total_inquiries' => $totalInquiries,
            'maxMonthlyInquiries' => $maxMonthlyInquiries,
            'formula' => "1 - min(($visitCount + $totalInquiries) / $maxMonthlyInquiries, 1)",
            'inquiry_factor' => round($inquiryFactor, 4),
        ]);

        return round($rankingScore, 2);
    }

    // === REGISTERED PARTNER LOGIC ===
    $profileQualityScore = $partner->profile_quality_score ?? 0;

    $isPremium = DB::table('plan_subscriptions')
        ->where('user_id', $partner->user_id)
        ->where('status', 'captured')
        ->exists();

    $premiumMultiplier = $isPremium ? $premiumBoost : 1.0;

    $finalScore = (
        ($inquiryWeight * $inquiryFactor) +
        ($rotationWeight * $rotationFactor) +
        ($profileWeight * $profileQualityScore)
    ) * $premiumMultiplier;

    // ✅ LOG
    \Log::info('Partner Ranking:', [
        'user_id' => $partner->user_id ?? null,
        'inquiry_factor' => round($inquiryFactor, 4),
        'rotation_factor' => round($rotationFactor, 4),
        'total_inquiries' => $totalInquiries,
        'visit_count' => $visitCount,
        'impression_count' => $impressionCount,
        'whatsapp_count' => $whatsappCount,
        'call_count' => $callCount,
        'profile_quality_score' => $profileQualityScore,
        'premium_multiplier' => $premiumMultiplier,
        'ranking_score' => round($finalScore, 2),
    ]);

    return round($finalScore, 2);
}


//    public static function calculateRankingScore($partner, $phase = 'initial_phase', $userLocation = null)
// {
//     $weights = config("ranking.$phase", []);

//     $distanceWeight = $weights['distance_weight'] ?? 0;
//     $inquiryWeight = $weights['inquiry_weight'] ?? 0;
//     $rotationWeight = $weights['rotation_weight'] ?? 0;
//     $profileWeight = $weights['profile_weight'] ?? 0;
//     $premiumBoost = $weights['premium_boost'] ?? 1.0;
//     $distanceDecay = $weights['distance_decay'] ?? 0.01;

//     $isNonRegistered = isset($partner->seo_partner) && $partner->seo_partner == 1;

//     $distance = $partner->distance ?? 0;
//     $distanceFactor = exp(-$distanceDecay * $distance);

//     $whatsappCount = $partner->whatsapp_count ?? 0;
//     $callCount = $partner->call_count ?? 0;
//     $visitCount = $partner->visit_count ?? 0;
//     $impressionCount = $partner->impression_count ?? 0;

//     $totalInquiries = $whatsappCount + $callCount;
//     $totalRotations = $impressionCount + $visitCount;

//     $maxMonthlyInquiries = config('ranking.max_monthly_inquiries', 10);
//     $inquiryFactor = 1 - min(($visitCount + $totalInquiries) / $maxMonthlyInquiries, 1);
//     $rotationFactor = max(0.8, 1 / (1 + log(1 + $totalRotations) * 0.5));

//     if ($isNonRegistered) {
//         $rankingScore = (
//             ($distanceWeight * $distanceFactor) +
//             ($inquiryWeight * $inquiryFactor) +
//             ($rotationWeight * $rotationFactor)
//         );

//         Log::info('Partner Ranking:', [
//             // 'user_id' => $partner->user_id ?? null,
//             'is_non_registered' => true,
//             'slug' => $partner->slug ?? null,
//             'distance' => $distance,
//             'distance_factor' => round($distanceFactor, 4),
//             'inquiry_factor' => round($inquiryFactor, 4),
//             'rotation_factor' => round($rotationFactor, 4),
//             'total_inquiries' => $totalInquiries,
//             'visit_count' => $visitCount,
//             'impression_count' => $impressionCount,
//             'whatsapp_count' => $whatsappCount,
//             'call_count' => $callCount,
//             'profile_quality_score' => null,
//             'premium_multiplier' => null,
//             'ranking_score' => round($rankingScore, 2),
//         ]);

//         return round($rankingScore, 4);
//     }

//     // === REGISTERED PARTNER LOGIC ===
//     $profileQualityScore = $partner->profile_quality_score ?? 0;

//     $isPremium = DB::table('plan_subscriptions')
//         ->where('user_id', $partner->user_id)
//         ->where('status', 'captured')
//         ->exists();

//     $premiumMultiplier = $isPremium ? $premiumBoost : 1.0;

//     $finalScore = (
//         ($inquiryWeight * $inquiryFactor) +
//         ($rotationWeight * $rotationFactor) +
//         ($profileWeight * $profileQualityScore)
//     ) * $premiumMultiplier;

//     Log::info('Partner Ranking:', [
//         // 'user_id' => $partner->user_id ?? null,
//         'is_non_registered' => false,
//         'distance' => $distance,
//         'distance_factor' => round($distanceFactor, 4),
//         'inquiry_factor' => round($inquiryFactor, 4),
//         'rotation_factor' => round($rotationFactor, 4),
//         'total_inquiries' => $totalInquiries,
//         'visit_count' => $visitCount,
//         'impression_count' => $impressionCount,
//         'whatsapp_count' => $whatsappCount,
//         'call_count' => $callCount,
//         'profile_quality_score' => $profileQualityScore,
//         'premium_multiplier' => $premiumMultiplier,
//         'ranking_score' => round($finalScore, 2),
//     ]);

//     return round($finalScore, 4);
// }

   

}
