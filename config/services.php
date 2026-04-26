<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'facebook' => [
        'client_id' => '209201484717774', //Facebook API
        'client_secret' => '82dabfd8a3d2b7979fcef8c450057a92', //Facebook Secret 82dabfd8a3d2b7979fcef8c450057a92
        'redirect' => 'https://www.sohibd.com/login/facebook/callback',
     ],

     'google' => [    
        'client_id' =>'507251418600-0qe4qr2keqf114njgq88dtlbgas6ijm8.apps.googleusercontent.com',  
        'client_secret' => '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',  
        'redirect' => 'https://www.sohibd.com/login/google/callback',
      ],
      'developer_link' => [
        'client_id' => '73abb06060d5e89dbd7a',
        'client_secret' => '81c015ad1d02e9043984bc13b703fe1c66a567f1',
        'redirect' => 'https://www.sohibd.com/login/developer_link/callback',
    ],
 
 'twitter' => [
        'client_id' => 'X1MIuVv4jycU5Gm0NIiATdsiR',
        'client_secret' => '0mhHzQsitJx8Qw1ly1GJ58FraKEyltsCCRzsvmIE2uSL9WF2kn',
        'redirect' => 'https://www.sohibd.com/login/twitter/callback',
    ],
 
 'x' => [
        'client_id' => 'X1MIuVv4jycU5Gm0NIiATdsiR',
        'client_secret' => '0mhHzQsitJx8Qw1ly1GJ58FraKEyltsCCRzsvmIE2uSL9WF2kn',
        'redirect' => 'https://www.sohibd.com/login/x/callback',
    ],



];
