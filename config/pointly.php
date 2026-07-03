<?php

return [
    'free_limits' => [
        'households' => 1,
        'kids' => 2,
        'tasks' => 5,
        'rewards' => 3,
    ],

    'starter_tasks' => [
        ['name' => 'Se brosser les dents', 'emoji' => '🪥', 'points' => 3],
        ['name' => 'Nourrir le chat', 'emoji' => '🐱', 'points' => 5],
        ['name' => 'Ranger les jouets', 'emoji' => '🧸', 'points' => 3],
        ['name' => 'Faire le lit', 'emoji' => '🛏️', 'points' => 5],
        ['name' => 'Se laver les mains', 'emoji' => '🧼', 'points' => 2],
        ['name' => 'Mettre la table', 'emoji' => '🍽️', 'points' => 5],
        ['name' => 'Préparer le cartable', 'emoji' => '🎒', 'points' => 5],
        ['name' => 'Lire 20 minutes', 'emoji' => '📖', 'points' => 10],
        ['name' => 'Faire les devoirs', 'emoji' => '📝', 'points' => 10],
        ['name' => 'Ranger la chambre', 'emoji' => '🧹', 'points' => 10],
        ['name' => 'Débarrasser la table', 'emoji' => '🍽️', 'points' => 5],
        ['name' => 'Ranger les chaussures', 'emoji' => '👟', 'points' => 3],
        ['name' => 'Aider avec les courses', 'emoji' => '🛒', 'points' => 10],
        ['name' => 'Arroser les plantes', 'emoji' => '🌱', 'points' => 5],
        ['name' => 'Réviser les leçons', 'emoji' => '📚', 'points' => 10],
    ],

    'streak_milestones' => [3, 7, 14, 30],

    'referral_max_months' => 12,

    'referral_qualification' => [
        'min_redemptions' => 2,
        'min_active_days' => 3,
    ],

    'quick_start_rewards' => [
        ['name' => 'Soirée cinéma', 'emoji' => '🎬', 'point_cost' => 100],
        ['name' => 'Glace', 'emoji' => '🍦', 'point_cost' => 75],
        ['name' => '30 min écran', 'emoji' => '📱', 'point_cost' => 50],
    ],

    'billing' => [
        'monthly_price' => '$2 CAD',
        'monthly_label' => 'per month',
        'annual_price' => '$20 CAD',
        'annual_label' => 'per year',
        'annual_savings' => 'save ~17%',
    ],

    'analytics' => [
        'enabled' => env('POINTLY_ANALYTICS_ENABLED', true),
    ],

    'whatsapp' => [
        'enabled' => env('POINTLY_WHATSAPP_ENABLED', false),
        'webhook_url' => env('POINTLY_WHATSAPP_WEBHOOK_URL'),
    ],

    'native' => [
        'app_name' => 'Pointly Famille',
        'bundle_id' => env('POINTLY_BUNDLE_ID', 'tn.pointly.famille'),
        'play_store_url' => env('POINTLY_PLAY_STORE_URL'),
        'app_store_url' => env('POINTLY_APP_STORE_URL'),
    ],

    'reward_cards' => [
        'enabled' => env('POINTLY_REWARD_CARDS_ENABLED', true),
        'pro_plan_name' => env('POINTLY_REWARD_CARDS_PRO_PLAN', 'Pro'),
        'governorates' => [
            'Ariana', 'Béja', 'Ben Arous', 'Bizerte', 'Gabès', 'Gafsa', 'Jendouba',
            'Kairouan', 'Kasserine', 'Kébili', 'Le Kef', 'Mahdia', 'La Manouba', 'Médenine',
            'Monastir', 'Nabeul', 'Sfax', 'Sidi Bouzid', 'Siliana', 'Sousse', 'Tataouine',
            'Tozeur', 'Tunis', 'Zaghouan',
        ],
    ],

    'payments' => [
        'tunisia_enabled' => env('POINTLY_TUNISIA_PAYMENTS_ENABLED', true),
    ],
];
