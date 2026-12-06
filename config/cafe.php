<?php

return [
    'timezone' => 'Asia/Colombo',

    'currency' => [
        'code' => 'LKR',
        'symbol' => 'Rs.',
    ],

    'booking' => [
        'duration_minutes' => (int) env('CAFE_BOOKING_DURATION', 90),
        'buffer_minutes' => (int) env('CAFE_BOOKING_BUFFER', 15),
        'slot_interval_minutes' => (int) env('CAFE_BOOKING_SLOT_INTERVAL', 30),
        'advance_days' => (int) env('CAFE_BOOKING_ADVANCE_DAYS', 90),
        'opening_time' => env('CAFE_OPENING_TIME', '08:00'),
        'closing_time' => env('CAFE_CLOSING_TIME', '22:00'),
        'cancellation_window_hours' => (int) env('CAFE_CANCELLATION_WINDOW', 2),
        'max_guests' => (int) env('CAFE_BOOKING_MAX_GUESTS', 12),
    ],
];
