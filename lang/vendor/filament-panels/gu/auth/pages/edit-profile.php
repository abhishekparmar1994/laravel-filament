<?php

return [

    'label' => 'પ્રોફાઇલ',

    'form' => [

        'email' => [
            'label' => 'ઇમેઇલ સરનામું',
        ],

        'name' => [
            'label' => 'નામ',
        ],

        'password' => [
            'label' => 'નવો પાસવર્ડ',
            'validation_attribute' => 'પાસવર્ડ',
        ],

        'password_confirmation' => [
            'label' => 'નવો પાસવર્ડ પુષ્ટિ કરો',
            'validation_attribute' => 'પાસવર્ડ પુષ્ટિ',
        ],

        'current_password' => [
            'label' => 'વર્તમાન પાસવર્ડ',
            'below_content' => 'સુરક્ષા માટે, કૃપા કરીને ચાલુ રાખવા માટે તમારો પાસવર્ડ પુષ્ટિ કરો.',
            'validation_attribute' => 'વર્તમાન પાસવર્ડ',
        ],

        'actions' => [

            'save' => [
                'label' => 'ફેરફારો સાચવો',
            ],

        ],

    ],

    'multi_factor_authentication' => [
        'label' => 'ટુ-ફેક્ટર ઓથેન્ટિકેશન (2FA)',
    ],

    'notifications' => [

        'email_change_verification_sent' => [
            'title' => 'ઇમેઇલ બદલવાની વિનંતી મોકલવામાં આવી છે',
            'body' => 'તમારું ઇમેઇલ :email પર બદલવાની વિનંતી મોકલી છે. ચકાસવા માટે ઇમેઇલ જુઓ.',
        ],

        'saved' => [
            'title' => 'સાચવેલ',
        ],

        'throttled' => [
            'title' => 'ઘણી બધી વિનંતીઓ. કૃપા કરીને :seconds સેકન્ડ પછી પ્રયાસ કરો.',
            'body' => 'કૃપા કરીને :seconds સેકન્ડ પછી પ્રયાસ કરો.',
        ],

    ],

    'actions' => [

        'cancel' => [
            'label' => 'રદ કરો',
        ],

    ],

];
