<?php

return [
    // Profile Quality Weights (total = 100%)
    'profile_weights' => [
        'services' => 0.20,      // Services offered and categories = 0.35
        'categories' => 0.15,    // Service categories
        'prices' => 0.20,        // Price listings
        'gallery' => 0.15,       // Photo gallery
        'hours' => 0.15,         // Opening hours
        'contact' => 0.15,       // Contact information
    ],

  
    // Ranking Weights - Initial Phase
    'initial_phase' => [
        'distance_weight' => 0.5,    // Distance factor (wd)
        'inquiry_weight' => 0.3,     // Recent inquiries factor (wi)
        // 'rotation_weight' => 0.2,    // Rotation factor (wr)
        'rotation_weight' => 0.15,  // 🧠 Try 0.1 to 0.2
        'profile_weight' => 0.2,     // Profile quality factor (wq)
        'premium_boost' => 1.3,      // Premium user multiplier
        'distance_decay' => 0.001,    // Distance decay rate
        'max_rotation_days' => 14,   // Maximum rotation period (R)
    ],
    
    // Ranking Weights - Established Phase
    'established_phase' => [
        'distance_weight' => 0.6,    // Distance factor (wd)
        'inquiry_weight' => 0.4,     // Recent inquiries factor (wi)
        'profile_weight' => 0.2,     // Profile quality factor (wq)
        'premium_boost' => 2.0,      // Premium user multiplier
        'distance_decay' => 0.1,     // Distance decay rate
    ],
    
    // System Parameters
    'max_monthly_inquiries' => 10,   // Maximum free inquiries per month
];