<?php

return [

    'column_manager' => [

        'heading' => 'કૉલમ્સ',

        'position' => 'સ્થાન :position / :count.',

        'position_in_group' => ':group માં સ્થાન :position / :count.',

        'reordered' => ':column ને સ્થાન :position / :count પર ખસેડ્યું.',

        'reordered_deferred' => ':column ને સ્થાન :position પર ખસેડ્યું. સાચવવા માટે કૉલમ્સ લાગુ કરો.',

        'reordered_in_group' => ':group માં :column ને સ્થાન :position પર ખસેડ્યું.',

        'reordered_in_group_deferred' => ':group માં :column ને ખસેડ્યું. સાચવવા કૉલમ્સ લાગુ કરો.',

        'actions' => [

            'apply' => [
                'label' => 'કૉલમ્સ લાગુ કરો',
            ],

            'move_up' => [
                'label' => ':column ઉપર ખસેડો',
            ],

            'move_down' => [
                'label' => ':column નીચે ખસેડો',
            ],

            'reorder' => [
                'label' => 'કૉલમ ક્રમ બદલો',
            ],

            'reset' => [
                'label' => 'રીસેટ કરો',
            ],

        ],

    ],

    'columns' => [

        'actions' => [
            'label' => 'ક્રિયા|ક્રિયાઓ',
        ],

        'editable' => [
            'saving' => 'સાચવી રહ્યું છે...',
            'saved' => 'ફેરફાર સાચવ્યો.',
            'failure' => 'સાચવી શકાયું નથી. ફરી પ્રયાસ કરો.',
            'unavailable' => 'આ આઇટમ હવે સંપાદિત કરી શકાતી નથી.',
        ],

        'icon' => [

            'boolean' => [
                'true' => 'હા',
                'false' => 'ના',
            ],

        ],

        'select' => [

            'loading_message' => 'લોડ થઈ રહ્યું છે...',

            'no_options_message' => 'કોઈ વિકલ્પ ઉપલબ્ધ નથી.',

            'no_search_results_message' => 'તમારી શોધ સાથે કોઈ વિકલ્પ મળ્યો નથી.',

            'placeholder' => 'વિકલ્પ પસંદ કરો',

            'searching_message' => 'શોધી રહ્યું છે...',

            'search_prompt' => 'શોધવા માટે ટાઇપ કરો',

        ],

        'text' => [

            'actions' => [
                'collapse_list' => ':count ઓછા બતાવો',
                'expand_list' => ':count વધુ બતાવો',
            ],

            'more_list_items' => 'અને :count વધુ',

        ],

    ],

    'fields' => [

        'bulk_select_page' => [
            'label' => 'બલ્ક ક્રિયાઓ માટે બધી આઇટમ પસંદ/નાપસંદ કરો.',
        ],

        'bulk_select_record' => [
            'label' => 'બલ્ક ક્રિયાઓ માટે આઇટમ :key પસંદ/નાપસંદ કરો.',
        ],

        'bulk_select_group' => [
            'label' => 'જૂથ :title પસંદ/નાપસંદ કરો.',
        ],

        'search' => [
            'label' => 'શોધો',
            'placeholder' => 'શોધો',
            'indicator' => 'શોધ',
        ],

    ],

    'summary' => [

        'heading' => 'સારાંશ',

        'subheadings' => [
            'all' => 'બધા :label',
            'group' => ':group સારાંશ',
            'page' => 'આ પેજ',
        ],

        'summarizers' => [

            'average' => [
                'label' => 'સરેરાશ',
            ],

            'count' => [
                'label' => 'ગણતરી',
            ],

            'sum' => [
                'label' => 'કુલ',
            ],

        ],

    ],

    'actions' => [

        'disable_reordering' => [
            'label' => 'ક્રમ બદલવાનું પૂર્ણ કરો',
        ],

        'enable_reordering' => [
            'label' => 'રેકોર્ડ્સનો ક્રમ બદલો',
        ],

        'reorder_record' => [
            'label' => 'આઇટમ :key નો ક્રમ બદલો',
        ],

        'move_record_up' => [
            'label' => ':label ઉપર ખસેડો',
        ],

        'move_record_down' => [
            'label' => ':label નીચે ખસેડો',
        ],

        'filter' => [
            'label' => 'ફિલ્ટર',
        ],

        'group' => [
            'label' => 'જૂથ',
        ],

        'open_bulk_actions' => [
            'label' => 'બલ્ક ક્રિયાઓ',
        ],

        'column_manager' => [
            'label' => 'કૉલમ મેનેજર',
        ],

        'toggle_record_content' => [
            'label' => 'વિગત બતાવો/છુપાવો',
        ],

    ],

    'empty' => [

        'heading' => 'કોઈ :model નથી',

        'description' => 'શરૂ કરવા માટે :model ઉમેરો.',

    ],

    'filters' => [

        'actions' => [

            'apply' => [
                'label' => 'ફિલ્ટર લાગુ કરો',
            ],

            'remove' => [
                'label' => 'ફિલ્ટર દૂર કરો',
            ],

            'remove_all' => [
                'label' => 'બધા ફિલ્ટર દૂર કરો',
                'tooltip' => 'બધા ફિલ્ટર દૂર કરો',
            ],

            'reset' => [
                'label' => 'રીસેટ કરો',
            ],

        ],

        'heading' => 'ફિલ્ટર્સ',

        'indicator' => 'સક્રિય ફિલ્ટર્સ',

        'multi_select' => [
            'placeholder' => 'બધા',
        ],

        'select' => [

            'placeholder' => 'બધા',

            'relationship' => [
                'empty_option_label' => 'કોઈ નહીં',
            ],

        ],

        'trashed' => [

            'label' => 'કાઢી નાખેલા રેકોર્ડ્સ',

            'only_trashed' => 'માત્ર કાઢી નાખેલા રેકોર્ડ્સ',

            'with_trashed' => 'કાઢી નાખેલા રેકોર્ડ્સ સાથે',

            'without_trashed' => 'કાઢી નાખેલા રેકોર્ડ્સ વગર',

        ],

    ],

    'grouping' => [

        'fields' => [

            'group' => [
                'label' => 'જૂથ પ્રમાણે',
            ],

            'direction' => [

                'label' => 'ક્રમ',

                'options' => [
                    'asc' => 'ચઢતો ક્રમ',
                    'desc' => 'ઉતરતો ક્રમ',
                ],

            ],

        ],

    ],

    'loading' => 'લોડ થઈ રહ્યું છે...',

    'reorder_indicator' => 'ક્રમ બદલવા રેકોર્ડ્સને ડ્રેગ અને ડ્રોપ કરો.',

    'reordering' => [
        'position' => ':label, સ્થાન :position / :count.',
        'moved' => ':label ને સ્થાન :position / :count પર ખસેડ્યું.',
    ],

    'result_count' => '{0} કોઈ પરિણામ નહીં|{1} :count પરિણામ|[2,*] :count પરિણામો',

    'selection_indicator' => [

        'selected_count' => '1 રેકોર્ડ પસંદ કર્યો|:count રેકોર્ડ્સ પસંદ કર્યા',

        'actions' => [

            'select_all' => [
                'label' => 'બધા :count પસંદ કરો',
            ],

            'deselect_all' => [
                'label' => 'બધા નાપસંદ કરો',
            ],

        ],

    ],

    'sorting' => [

        'fields' => [

            'column' => [
                'label' => 'આના આધારે ક્રમમાં ગોઠવો',
            ],

            'direction' => [

                'label' => 'ક્રમ દિશા',

                'options' => [
                    'asc' => 'ચઢતો ક્રમ',
                    'desc' => 'ઉતરતો ક્રમ',
                ],

            ],

        ],

    ],

    'default_model_label' => 'રેકોર્ડ',

];
