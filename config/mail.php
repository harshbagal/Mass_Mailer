<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | This option controls the default mailer that is used to send any email
    | messages sent by your application. Alternative mailers may be setup
    | and used as needed; however, this mailer will be used by default.
    |
    */

    'default' => env('MAIL_MAILER', 'smtp'),

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure all of the mailers used by your application plus
    | their respective settings. Several examples have been configured for
    | you and you are free to add your own as your application requires.
    |
    | Laravel supports a variety of mail "transport" drivers to be used while
    | sending an e-mail. You will specify which one you are using for your
    | mailers below. You are free to add additional mailers as required.
    |
    | Supported: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |            "postmark", "log", "array", "failover"
    |
    */

    'mailers' => [
        '1' => [
            'transport' => 'smtp',
            'host' => 'smtp.office365.com',
            'port' => '587',
            'encryption' => 'tls',
            'username' => 'marvelblinds@outlook.com',
            'password' => 'Marvel@1995',
            'auth_mode' => null,
            'verify_peer' => false,
        ],
        '2' => [
            'transport' => 'smtp',
            'host' => 'smtp.office365.com',
            'port' => '587',
            'encryption' => 'tls',
            'username' => 'marvelblinds1@outlook.com',
            'password' => 'Marvel@1995',
            'auth_mode' => null,
            'verify_peer' => false,
        ],
        '3' => [
            'transport' => 'smtp',
            'host' => 'smtp.office365.com',
            'port' => '587',
            'encryption' => 'tls',
            'username' => 'marvelblinds2@outlook.com',
            'password' => 'Marvel@1995',
            'auth_mode' => null,
            'verify_peer' => false,
        ],
        '4' => [
            'transport' => 'smtp',
            'host' => 'smtp.office365.com',
            'port' => '587',
            'encryption' => 'tls',
            'username' => 'marvelblinds3@outlook.com',
            'password' => 'Marvel@1995',
            'auth_mode' => null,
            'verify_peer' => false,
        ],
        '5' => [
            'transport' => 'smtp',
            'host' => 'smtp.office365.com',
            'port' => '587',
            'encryption' => 'tls',
            'username' => 'marvelblinds4@outlook.com',
            'password' => 'Marvel@1995',
            'auth_mode' => null,
            'verify_peer' => false,
        ],
        '6' => [
            'transport' => 'smtp',
            'host' => 'smtp.office365.com',
            'port' => '587',
            'encryption' => 'tls',
            'username' => 'marvelblinds5@outlook.com',
            'password' => 'Marvel@1995',
            'auth_mode' => null,
            'verify_peer' => false,
        ],
        '7' => [
            'transport' => 'smtp',
            'host' => 'smtp.office365.com',
            'port' => '587',
            'encryption' => 'tls',
            'username' => 'marvelblinds6@outlook.com',
            'password' => 'Marvel@1995',
            'auth_mode' => null,
            'verify_peer' => false,
        ],
        '8' => [
            'transport' => 'smtp',
            'host' => 'smtp.office365.com',
            'port' => '587',
            'encryption' => 'tls',
            'username' => 'marvelblinds8@outlook.com',
            'password' => 'Marvel@1995',
            'auth_mode' => null,
            'verify_peer' => false,
        ],
        '9' => [
            'transport' => 'smtp',
            'host' => 'smtp.office365.com',
            'port' => '587',
            'encryption' => 'tls',
            'username' => 'marvelblinds9@outlook.com',
            'password' => 'Marvel@1995',
            'auth_mode' => null,
            'verify_peer' => false,
        ],
        '10' => [
            'transport' => 'smtp',
            'host' => 'smtp.office365.com',
            'port' => '587',
            'encryption' => 'tls',
            'username' => 'marvelblinds10@outlook.com',
            'password' => 'Marvel@1995',
            'auth_mode' => null,
            'verify_peer' => false,
        ],
        // 'smtp' => [
        //     'transport' => 'smtp',
        //     'host' => env('MAIL_HOST', 'smtp.gmail.com'),
        //     'port' => env('MAIL_PORT', 587),
        //     'encryption' => env('MAIL_ENCRYPTION', 'tls'),
        //     'username' => env('MAIL_USERNAME'),
        //     'password' => env('MAIL_PASSWORD'),
        //     'timeout' => null,
        //     'auth_mode' => null,
        // ],
        // 'smtp2' => [
        //     'transport' => 'smtp',
        //     'host' => env('MAIL2_HOST', 'smtp.gmail.com'),
        //     'port' => env('MAIL2_PORT', 587),
        //     'encryption' => env('MAIL2_ENCRYPTION', 'tls'),
        //     'username' => env('MAIL2_USERNAME'),
        //     'password' => env('MAIL2_PASSWORD'),
        //     'timeout' => null,
        //     'auth_mode' => null,
        // ],

        'ses' => [
            'transport' => 'ses',
        ],

        'mailgun' => [
            'transport' => 'mailgun',
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'postmark' => [
            'transport' => 'postmark',
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | You may wish for all e-mails sent by your application to be sent from
    | the same address. Here, you may specify a name and address that is
    | used globally for all e-mails that are sent by your application.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Markdown Mail Settings
    |--------------------------------------------------------------------------
    |
    | If you are using Markdown based email rendering, you may configure your
    | theme and component paths here, allowing you to customize the design
    | of the emails. Or, you may simply stick with the Laravel defaults!
    |
    */

    'markdown' => [
        'theme' => 'default',

        'paths' => [
            resource_path('views/vendor/mail'),
        ],
    ],

];
