<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Notify Theme
    |--------------------------------------------------------------------------
    |
    | You can change the theme of notifications by specifying the desired theme.
    | By default the theme light is activated, but you can change it by
    | specifying the dark mode. To change theme, update the global variable to `dark`
    |
    */

    'theme' => env('NOTIFY_THEME', 'dark'),
    'themes' => [
        'bootstrap-success' => [
            'name' => 'bootstrap-success',
            'class' => 'alert alert-success',
            'icon' => 'fa fa-check',
        ],
        'bootstrap-error' => [
            'name' => 'bootstrap-error',
            'class' => 'alert alert-danger',
            'icon' => 'fa fa-times',
        ],
        'bootstrap-info' => [
            'name' => 'bootstrap-info',
            'class' => 'alert alert-info',
            'icon' => 'fa fa-info-circle',
        ],
        'bootstrap-warning' => [
            'name' => 'bootstrap-warning',
            'class' => 'alert alert-warning',
            'icon' => 'fa fa-exclamation-triangle',
        ],
        'dark' => [
            'name' => 'dark',
            'class' => 'notify notify-dark ',
            'icon' => 'fa fa-info-circle',
        ],
        'light' => [
            'name' => 'light',
            'class' => 'notify notify-light',
            'icon' => 'fa fa-info-circle',
        ],
        'pastel' => [
            'name' => 'pastel',
            'class' => 'notify notify-pastel',
            'icon' => 'fa fa-info-circle',
        ],
        'relax' => [
            'name' => 'relax',
            'class' => 'notify notify-relax',
            'icon' => 'fa fa-info-circle',
        ],
        'vibrant' => [
            'name' => 'vibrant',
            'class' => 'notify notify-vibrant',
            'icon' => 'fa fa-info-circle',
        ],
        // Ajoutez d'autres thèmes si nécessaire
    ],
    /*
    |--------------------------------------------------------------------------
    | Notification timeout
    |--------------------------------------------------------------------------
    |
    | Defines the number of seconds during which the notification will be visible.
    |
    */

    'timeout' => 5000,

    /*
    |--------------------------------------------------------------------------
    | Preset Messages
    |--------------------------------------------------------------------------
    |
    | Define any preset messages here that can be reused.
    | Available model: connect, drake, emotify, smiley, toast
    |
    */

    'preset-messages' => [
        // An example preset 'user updated' Connectify notification.
        'user-updated' => [
            'message' => 'The user has been updated successfully.',
            'type' => 'success',
            'model' => 'connect',
            'title' => 'User Updated',
        ],
    ],

];
