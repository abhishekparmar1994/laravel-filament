<?php

return [

    'label' => 'પેજિનેશન નેવિગેશન',

    'overview' => '{1} 1 પરિણામ બતાવી રહ્યું છે|[2,*] :total માંથી :first થી :last પરિણામો બતાવી રહ્યા છે',

    'fields' => [

        'records_per_page' => [

            'label' => 'પ્રતિ પેજ',

            'options' => [
                'all' => 'બધા',
            ],

        ],

    ],

    'actions' => [

        'first' => [
            'label' => 'પ્રથમ',
        ],

        'go_to_page' => [
            'label' => 'પેજ :page પર જાઓ',
        ],

        'last' => [
            'label' => 'છેલ્લું',
        ],

        'next' => [
            'label' => 'આગળ',
        ],

        'previous' => [
            'label' => 'પાછળ',
        ],

    ],

];
