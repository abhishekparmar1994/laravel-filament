<?php

return [

    'single' => [

        'label' => 'પાછું લાવો',

        'modal' => [

            'heading' => ':label પાછું લાવો',

            'actions' => [

                'restore' => [
                    'label' => 'પાછું લાવો',
                ],

            ],

        ],

        'notifications' => [

            'restored' => [
                'title' => 'પાછું લાવવામાં આવ્યું',
            ],

        ],

    ],

    'multiple' => [

        'label' => 'પસંદ કરેલ પાછું લાવો',

        'modal' => [

            'heading' => 'પસંદ કરેલ :label પાછું લાવો',

            'actions' => [

                'restore' => [
                    'label' => 'પાછું લાવો',
                ],

            ],

        ],

        'notifications' => [

            'restored' => [
                'title' => 'પાછું લાવવામાં આવ્યું',
            ],

            'restored_partial' => [
                'title' => ':total માંથી :count પાછા લાવ્યા',
                'missing_authorization_failure_message' => 'તમારી પાસે :count પાછા લાવવાની પરવાનગી નથી.',
                'missing_processing_failure_message' => ':count પાછા લાવી શકાયા નથી.',
            ],

            'restored_none' => [
                'title' => 'પાછું લાવવામાં નિષ્ફળ',
                'missing_authorization_failure_message' => 'તમારી પાસે :count પાછા લાવવાની પરવાનગી નથી.',
                'missing_processing_failure_message' => ':count પાછા લાવી શકાયા નથી.',
            ],

        ],

    ],

];
