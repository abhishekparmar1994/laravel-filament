<?php

return [

    'single' => [

        'label' => 'કાઢી નાખો',

        'modal' => [

            'heading' => ':label કાઢી નાખો',

            'actions' => [

                'delete' => [
                    'label' => 'કાઢી નાખો',
                ],

            ],

        ],

        'notifications' => [

            'deleted' => [
                'title' => 'કાઢી નાખવામાં આવ્યું',
            ],

        ],

    ],

    'multiple' => [

        'label' => 'પસંદ કરેલ કાઢી નાખો',

        'modal' => [

            'heading' => 'પસંદ કરેલ :label કાઢી નાખો',

            'actions' => [

                'delete' => [
                    'label' => 'કાઢી નાખો',
                ],

            ],

        ],

        'notifications' => [

            'deleted' => [
                'title' => 'કાઢી નાખવામાં આવ્યું',
            ],

            'deleted_partial' => [
                'title' => ':total માંથી :count કાઢી નાખ્યા',
                'missing_authorization_failure_message' => 'તમારી પાસે :count કાઢી નાખવાની પરવાનગી નથી.',
                'missing_processing_failure_message' => ':count કાઢી શકાયા નથી.',
            ],

            'deleted_none' => [
                'title' => 'કાઢી નાખવામાં નિષ્ફળ',
                'missing_authorization_failure_message' => 'તમારી પાસે :count કાઢી નાખવાની પરવાનગી નથી.',
                'missing_processing_failure_message' => ':count કાઢી શકાયા નથી.',
            ],

        ],

    ],

];
