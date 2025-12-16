<?php

return [

    /*
    |--------------------------------------------------------------------------
    | View Storage Paths
    |--------------------------------------------------------------------------
    |
    | Most templating systems load templates from disk. Here you may specify
    | an array of paths that should be checked for your views. Of course
    | the usual Laravel view path has already been registered for you.
    |
    */

    'admin' => [
        'booking' => [
            'name' =>  'Hotel Booking',
            'actions' => [
                'room_booking' => 'admin/room_booking',
                'event_booking' =>  'admin/event_booking'
            ],
            'icon' => 'ti-control-forward'
        ],
        'event' => [
            'name' => 'Hotel Event',
            'actions' => [
                'view' => 'admin/event',
            ],
            'icon' => 'ti-ticket'
        ],
        'food' => [
            'name' => 'Food Menu',
            'actions' => [
                'view' => 'admin/food',
            ],
            'icon' => 'ti-pencil-alt'
        ],
        'room_type' => [
            'name' => 'Room Type',
            'actions' => [
                'view' => 'admin/room_type',
            ],
            'icon' => 'ti-home'
        ],
        'room_damage' => [
            'name' => 'Room Damages',
            'actions' => [
                'view' => 'admin/room_damage',
            ],
            'icon' => 'ti-home'
        ],
        'payments' => [
            'name' => 'Payments',
            'actions' => [
                'view' => 'admin/payments',
            ],
            'icon' => 'ti-ticket'
        ],
        'facility' => [
            'name' => 'Facility',
            'actions' => [
                'view' => 'admin/facility',
            ],
            'icon' => 'ti-crown'
        ],
        'user' => [
            'name' => 'User',
            'actions' => [
                'view' => 'admin/user',
            ],
            'icon' => 'ti-user'
        ],
        'slider' => [
            'name' => 'Slider Carousel',
            'actions' => [
                'view' => 'admin/slider',
            ],
            'icon' => 'ti-layout-grid2'
        ],
        'Review' => [
            'name' => 'Review',
            'actions' => [
                'view' => 'admin/review',
            ],
            'icon' => 'ti-star'
        ],
        'Page' => [
            'name' => 'Page',
            'actions' => [
                'view' => 'admin/page',
            ],
            'icon' => 'ti-star'
        ],

        'Employee' => [
            'name' => 'Employees',
            'actions' => [
                'view' => 'admin/employee',
            ],
            'icon' => 'ti-star'
        ],

        'settings' => [
            'name' =>  'Settings',
            'actions' => [
                'company_settings' =>  'admin/settings',
                'cancellation_policy' =>  'admin/cancellation_policy'
            ],
            'icon' => 'ti-control-forward'
        ],

        'inventory' => [
            'name' =>  'Inventory',
            'actions' => [
                'linen' => 'admin/linen',
                'store_item' =>  'admin/store_item',
                'restaurant_item' =>  'admin/restaurant_item'
            ],
            'icon' => 'ti-control-forward'
        ],
    ],
];
