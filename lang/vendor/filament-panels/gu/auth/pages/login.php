<?php

return [

    'title' => 'લૉગિન',

    'heading' => 'સાઇન ઇન કરો',

    'actions' => [

        'register' => [
            'before' => 'અથવા',
            'label' => 'નવું એકાઉન્ટ બનાવો',
        ],

        'request_password_reset' => [
            'label' => 'પાસવર્ડ ભૂલી ગયા છો?',
        ],

    ],

    'form' => [

        'email' => [
            'label' => 'ઇમેઇલ સરનામું',
        ],

        'password' => [
            'label' => 'પાસવર્ડ',
        ],

        'remember' => [
            'label' => 'મને યાદ રાખો',
        ],

        'actions' => [

            'authenticate' => [
                'label' => 'સાઇન ઇન',
            ],

        ],

    ],

    'multi_factor' => [

        'heading' => 'તમારી ઓળખ ચકાસો',

        'subheading' => 'સાઇન ઇન ચાલુ રાખવા માટે કૃપા કરીને તમારી ઓળખ ચકાસો.',

        'form' => [

            'provider' => [
                'label' => 'તમે કેવી રીતે ચકાસણી કરવા માંગો છો?',
            ],

            'actions' => [

                'authenticate' => [
                    'label' => 'સાઇન ઇન પુષ્ટિ કરો',
                ],

            ],

        ],

    ],

    'messages' => [

        'failed' => 'આ વિગતો અમારા રેકોર્ડ સાથે મેળ ખાતી નથી.',

    ],

    'notifications' => [

        'throttled' => [
            'title' => 'ઘણા બધા લૉગિન પ્રયાસો',
            'body' => 'કૃપા કરીને :seconds સેકન્ડ પછી ફરી પ્રયાસ કરો.',
        ],

    ],

];
