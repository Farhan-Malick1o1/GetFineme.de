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

    $distance = $partner->distance ?? 0;
    $rawDistanceFactor = exp(-$distanceDecay * $distance); // base factor

    $whatsappCount = $partner->whatsapp_count ?? 0;
    $callCount = $partner->call_count ?? 0;
    $visitCount = $partner->visit_count ?? 0;
    $impressionCount = $partner->impression_count ?? 0;

    $totalInquiries = $whatsappCount + $callCount;
    $totalRotations = $visitCount + $impressionCount;

    $maxMonthlyInquiries = config('ranking.max_monthly_inquiries', 10);
    $inquiryTotal = $visitCount + $totalInquiries;

    if ($inquiryTotal <= $maxMonthlyInquiries) {
        $inquiryFactor = 1;
    } else {
        $inquiryFactor = max(0.3, 1 - (($inquiryTotal - $maxMonthlyInquiries) / $maxMonthlyInquiries));
    }

    $rotationFactor = max(0.8, 1 / (1 + log(1 + $totalRotations) * 0.5));

    // ✅ Adjust distanceFactor if non-partner has exceeded max inquiries
    if ($isNonRegistered) {
        if ($inquiryTotal > $maxMonthlyInquiries) {
            // Cut the distance impact in half
            $distanceFactor = $rawDistanceFactor * 0.5;
        } else {
            $distanceFactor = $rawDistanceFactor;
        }

        // === NON-PARTNER LOGIC ===
        $rankingScore = (
            ($distanceWeight * $distanceFactor) +
            ($inquiryWeight * $inquiryFactor) +
            ($rotationWeight * $rotationFactor)
        );

        // ✅ JSON Log for Non-Partner
        // Log::channel('daily')->info(json_encode([
        //     'type' => 'NON_PARTNER_RANKING',
        //     'slug' => $partner->slug ?? null,
        //     'weights' => [
        //         'distance' => $distanceWeight,
        //         'inquiry' => $inquiryWeight,
        //         'rotation' => $rotationWeight,
        //     ],
        //     'inputs' => [
        //         'distance' => $distance,
        //         'distanceRawFactor' => round($rawDistanceFactor, 4),
        //         'distanceFactor' => round($distanceFactor, 4),
        //         'visitCount' => $visitCount,
        //         'whatsappCount' => $whatsappCount,
        //         'callCount' => $callCount,
        //         'impressionCount' => $impressionCount,
        //         'totalInquiries' => $totalInquiries,
        //         'totalRotations' => $totalRotations,
        //     ],
        //     'factors' => [
        //         'inquiryFactor' => round($inquiryFactor, 4),
        //         'rotationFactor' => round($rotationFactor, 4),
        //     ],
        //     'ranking_score' => round($rankingScore, 2),
        // ]));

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

    // ✅ Force premium partners to the top
    if ($isPremium) {
        return 9999;
    }

    return round($finalScore, 2);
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

//     $distance = $partner->distance ?? 0;
//     $distanceFactor = exp(-$distanceDecay * $distance);

//     $whatsappCount = $partner->whatsapp_count ?? 0;
//     $callCount = $partner->call_count ?? 0;
//     $visitCount = $partner->visit_count ?? 0;
//     $impressionCount = $partner->impression_count ?? 0;

//     $totalInquiries = $whatsappCount + $callCount;
//     $totalRotations = $visitCount + $impressionCount;

//     $maxMonthlyInquiries = config('ranking.max_monthly_inquiries', 10);
//     $inquiryFactor = 1 - min(($visitCount + $totalInquiries) / $maxMonthlyInquiries, 1);
//     // $rotationFactor = max(0.8, 1 / (1 + log(1 + $totalRotations) * 0.5));
//     $inquiryTotal = $visitCount + $totalInquiries;
//     if ($inquiryTotal <= $maxMonthlyInquiries) {
//         $inquiryFactor = 1;
//     } else {
//         $inquiryFactor = max(0.3, 1 - (($inquiryTotal - $maxMonthlyInquiries) / $maxMonthlyInquiries));
//     }
//     $rotationFactor = max(0.8, 1 / (1 + log(1 + $totalRotations) * 0.5));

//     if ($isNonRegistered) {
//         // === NON-PARTNER LOGIC ===
//         $rankingScore = (
//             ($distanceWeight * $distanceFactor) +
//             ($inquiryWeight * $inquiryFactor) +
//             ($rotationWeight * $rotationFactor)
//         );

//         // ✅ JSON Log for Non-Partner
//         Log::channel('daily')->info(json_encode([
//             'type' => 'NON_PARTNER_RANKING',
//             'slug' => $partner->slug ?? null,
//             'weights' => [
//                 'distance' => $distanceWeight,
//                 'inquiry' => $inquiryWeight,
//                 'rotation' => $rotationWeight,
//             ],
//             'inputs' => [
//                 'distance' => $distance,
//                 'distanceFactor' => round($distanceFactor, 4),
//                 'visitCount' => $visitCount,
//                 'whatsappCount' => $whatsappCount,
//                 'callCount' => $callCount,
//                 'impressionCount' => $impressionCount,
//                 'totalInquiries' => $totalInquiries,
//                 'totalRotations' => $totalRotations,
//             ],
//             'factors' => [
//                 'inquiryFactor' => round($inquiryFactor, 4),
//                 'rotationFactor' => round($rotationFactor, 4),
//             ],
//             'ranking_score' => round($rankingScore, 2),
//         ]));

//         return round($rankingScore, 2);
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

//     // ✅ JSON Log for Partner
//     // Log::channel('daily')->info(json_encode([
//     //     'type' => 'PARTNER_RANKING',
//     //     'user_id' => $partner->user_id ?? null,
//     //     'username' => $partner->username ?? '',
//     //     'weights' => [
//     //         'inquiry' => $inquiryWeight,
//     //         'rotation' => $rotationWeight,
//     //         'profile' => $profileWeight,
//     //         'premiumBoost' => $premiumBoost,
//     //     ],
//     //     'inputs' => [
//     //         'visitCount' => $visitCount,
//     //         'whatsappCount' => $whatsappCount,
//     //         'callCount' => $callCount,
//     //         'impressionCount' => $impressionCount,
//     //         'totalInquiries' => $totalInquiries,
//     //         'totalRotations' => $totalRotations,
//     //         'profileScore' => $profileQualityScore,
//     //         'isPremium' => $isPremium,
//     //     ],
//     //     'factors' => [
//     //         'inquiryFactor' => round($inquiryFactor, 4),
//     //         'rotationFactor' => round($rotationFactor, 4),
//     //         'premiumMultiplier' => round($premiumMultiplier, 2),
//     //     ],
//     //     'ranking_score' => round($finalScore, 2),
//     // ]));

//     return round($finalScore, 2);
// }

   

}
