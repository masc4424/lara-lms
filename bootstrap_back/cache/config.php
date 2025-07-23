<?php return array (
  'aamarpay' => 
  array (
    'store_id' => '',
    'signature_key' => '',
    'sandbox' => '',
    'redirect_url' => 
    array (
      'success' => 
      array (
        'url' => 'payment/success',
      ),
      'cancel' => 
      array (
        'url' => 'payment/cancel',
      ),
      'failed' => 
      array (
        'url' => 'payment/failed',
      ),
    ),
  ),
  'activitylog' => 
  array (
    'enabled' => true,
    'delete_records_older_than_days' => 365,
    'default_log_name' => 'default',
    'default_auth_driver' => NULL,
    'subject_returns_soft_deleted_models' => false,
    'activity_model' => 'Spatie\\Activitylog\\Models\\Activity',
    'table_name' => 'activity_log',
    'database_connection' => NULL,
  ),
  'app' => 
  array (
    'name' => 'eClass-LearningManagementSystem',
    'signature' => 'LMS',
    'env' => 'local',
    'version' => '3.3.0',
    'demolock' => '0',
    'debug' => true,
    'url' => 'http://localhost/lms1/',
    'asset_url' => NULL,
    'timezone' => 'Asia/Kolkata',
    'locale' => 'en',
    'fallback_locale' => 'en',
    'faker_locale' => 'en_US',
    'key' => 'base64:CnR6dzhvoMKgcO+JCtcpIxshQIJ9kZLNGv4uPSrroRI=',
    'cipher' => 'AES-256-CBC',
    'providers' => 
    array (
      0 => 'Illuminate\\Auth\\AuthServiceProvider',
      1 => 'Illuminate\\Broadcasting\\BroadcastServiceProvider',
      2 => 'Illuminate\\Bus\\BusServiceProvider',
      3 => 'Illuminate\\Cache\\CacheServiceProvider',
      4 => 'Illuminate\\Foundation\\Providers\\ConsoleSupportServiceProvider',
      5 => 'Illuminate\\Cookie\\CookieServiceProvider',
      6 => 'Illuminate\\Database\\DatabaseServiceProvider',
      7 => 'Illuminate\\Encryption\\EncryptionServiceProvider',
      8 => 'Illuminate\\Filesystem\\FilesystemServiceProvider',
      9 => 'Illuminate\\Foundation\\Providers\\FoundationServiceProvider',
      10 => 'Illuminate\\Hashing\\HashServiceProvider',
      11 => 'Illuminate\\Mail\\MailServiceProvider',
      12 => 'Illuminate\\Notifications\\NotificationServiceProvider',
      13 => 'Illuminate\\Pagination\\PaginationServiceProvider',
      14 => 'Illuminate\\Pipeline\\PipelineServiceProvider',
      15 => 'Illuminate\\Queue\\QueueServiceProvider',
      16 => 'Illuminate\\Redis\\RedisServiceProvider',
      17 => 'Illuminate\\Auth\\Passwords\\PasswordResetServiceProvider',
      18 => 'Illuminate\\Session\\SessionServiceProvider',
      19 => 'Illuminate\\Translation\\TranslationServiceProvider',
      20 => 'Illuminate\\Validation\\ValidationServiceProvider',
      21 => 'Illuminate\\View\\ViewServiceProvider',
      22 => 'Intervention\\Image\\ImageServiceProvider',
      23 => 'DevMarketer\\EasyNav\\EasyNavServiceProvider',
      24 => 'Laravel\\Socialite\\SocialiteServiceProvider',
      25 => 'Unicodeveloper\\Paystack\\PaystackServiceProvider',
      26 => 'Anand\\LaravelPaytmWallet\\PaytmWalletServiceProvider',
      27 => 'Laravolt\\Avatar\\ServiceProvider',
      28 => 'Revolution\\Socialite\\Amazon\\AmazonServiceProvider',
      29 => 'Anhskohbo\\NoCaptcha\\NoCaptchaServiceProvider',
      30 => 'SmoDav\\Mpesa\\Laravel\\ServiceProvider',
      31 => 'Jorenvh\\Share\\Providers\\ShareServiceProvider',
      32 => 'RealRashid\\SweetAlert\\SweetAlertServiceProvider',
      33 => 'Artesaos\\SEOTools\\Providers\\SEOToolsServiceProvider',
      34 => 'Vimeo\\Laravel\\VimeoServiceProvider',
      35 => 'Alaouy\\Youtube\\YoutubeServiceProvider',
      36 => 'niklasravnsborg\\LaravelPdf\\PdfServiceProvider',
      37 => 'NotificationChannels\\OneSignal\\OneSignalServiceProvider',
      38 => 'Jackiedo\\DotenvEditor\\DotenvEditorServiceProvider',
      39 => 'PragmaRX\\Google2FALaravel\\ServiceProvider',
      40 => 'Spatie\\Permission\\PermissionServiceProvider',
      41 => 'App\\Providers\\AppServiceProvider',
      42 => 'App\\Providers\\AuthServiceProvider',
      43 => 'App\\Providers\\EventServiceProvider',
      44 => 'App\\Providers\\RouteServiceProvider',
    ),
    'aliases' => 
    array (
      'App' => 'Illuminate\\Support\\Facades\\App',
      'Artisan' => 'Illuminate\\Support\\Facades\\Artisan',
      'Auth' => 'Illuminate\\Support\\Facades\\Auth',
      'Blade' => 'Illuminate\\Support\\Facades\\Blade',
      'Broadcast' => 'Illuminate\\Support\\Facades\\Broadcast',
      'Bus' => 'Illuminate\\Support\\Facades\\Bus',
      'Cache' => 'Illuminate\\Support\\Facades\\Cache',
      'Config' => 'Illuminate\\Support\\Facades\\Config',
      'Cookie' => 'Illuminate\\Support\\Facades\\Cookie',
      'Crypt' => 'Illuminate\\Support\\Facades\\Crypt',
      'DB' => 'Illuminate\\Support\\Facades\\DB',
      'Eloquent' => 'Illuminate\\Database\\Eloquent\\Model',
      'Event' => 'Illuminate\\Support\\Facades\\Event',
      'File' => 'Illuminate\\Support\\Facades\\File',
      'Gate' => 'Illuminate\\Support\\Facades\\Gate',
      'Hash' => 'Illuminate\\Support\\Facades\\Hash',
      'Lang' => 'Illuminate\\Support\\Facades\\Lang',
      'Log' => 'Illuminate\\Support\\Facades\\Log',
      'Mail' => 'Illuminate\\Support\\Facades\\Mail',
      'Notification' => 'Illuminate\\Support\\Facades\\Notification',
      'Password' => 'Illuminate\\Support\\Facades\\Password',
      'Queue' => 'Illuminate\\Support\\Facades\\Queue',
      'Redirect' => 'Illuminate\\Support\\Facades\\Redirect',
      'Redis' => 'Illuminate\\Support\\Facades\\Redis',
      'Request' => 'Illuminate\\Support\\Facades\\Request',
      'Response' => 'Illuminate\\Support\\Facades\\Response',
      'Route' => 'Illuminate\\Support\\Facades\\Route',
      'Schema' => 'Illuminate\\Support\\Facades\\Schema',
      'Session' => 'Illuminate\\Support\\Facades\\Session',
      'Storage' => 'Illuminate\\Support\\Facades\\Storage',
      'URL' => 'Illuminate\\Support\\Facades\\URL',
      'Validator' => 'Illuminate\\Support\\Facades\\Validator',
      'View' => 'Illuminate\\Support\\Facades\\View',
      'Image' => 'Intervention\\Image\\Facades\\Image',
      'Nav' => 'DevMarketer\\EasyNav\\EasyNavFacade',
      'Socialite' => 'Laravel\\Socialite\\Facades\\Socialite',
      'Stripe' => 'Cartalyst\\Stripe\\Laravel\\Facades\\Stripe',
      'Paystack' => 'Unicodeveloper\\Paystack\\Facades\\Paystack',
      'PaytmWallet' => 'Anand\\LaravelPaytmWallet\\Facades\\PaytmWallet',
      'Avatar' => 'Laravolt\\Avatar\\Facade',
      'NoCaptcha' => 'Anhskohbo\\NoCaptcha\\Facades\\NoCaptcha',
      'STK' => 'SmoDav\\Mpesa\\Laravel\\Facades\\STK',
      'Simulate' => 'SmoDav\\Mpesa\\Laravel\\Facades\\Simulate',
      'Registrar' => 'SmoDav\\Mpesa\\Laravel\\Facades\\Registrar',
      'Identity' => 'SmoDav\\Mpesa\\Laravel\\Facades\\Identity',
      'Share' => 'Jorenvh\\Share\\ShareFacade',
      'Alert' => 'RealRashid\\SweetAlert\\Facades\\Alert',
      'Rave' => 'KingFlamez\\Rave\\Facades\\Rave',
      'SEO' => 'Artesaos\\SEOTools\\Facades\\SEOTools',
      'GetPermissionLabeHelperl' => 'App\\Helpers\\GetPermissionLabeHelperl',
      'SeoHelper' => 'App\\Helpers\\SeoHelper',
      'GenderHelper' => 'App\\Helpers\\GenderHelper',
      'Tracker' => 'App\\Helpers\\Tracker',
      'Vimeo' => 'Vimeo\\Laravel\\Facades\\Vimeo',
      'Youtube' => 'Alaouy\\Youtube\\Facades\\Youtube',
      'PDF' => 'niklasravnsborg\\LaravelPdf\\Facades\\Pdf',
      'DotenvEditor' => 'Jackiedo\\DotenvEditor\\Facades\\DotenvEditor',
      'Google2FA' => 'PragmaRX\\Google2FALaravel\\Facade',
    ),
    'debug_hide' => 
    array (
      '_ENV' => 
      array (
        0 => 'APP_KEY',
        1 => 'DB_USERNAME',
        2 => 'DB_DATABASE',
        3 => 'DB_PASSWORD',
        4 => 'MAIL_FROM_NAME',
        5 => 'MAIL_FROM_ADDRESS',
        6 => 'MAIL_DRIVER',
        7 => 'MAIL_HOST',
        8 => 'MAIL_PORT',
        9 => 'MAIL_USERNAME',
        10 => 'MAIL_PASSWORD',
        11 => 'MAIL_ENCRYPTION',
        12 => 'FACEBOOK_CLIENT_ID',
        13 => 'FACEBOOK_CLIENT_SECRET',
        14 => 'FACEBOOK_CALLBACK_URL',
        15 => 'GOOGLE_CLIENT_ID',
        16 => 'GOOGLE_CLIENT_SECRET',
        17 => 'GOOGLE_CALLBACK_URL',
        18 => 'GITLAB_CLIENT_ID',
        19 => 'GITLAB_CLIENT_SECRET',
        20 => 'GITLAB_CALLBACK_URL',
        21 => 'PAYPAL_CLIENT_ID',
        22 => 'PAYPAL_SECRET',
        23 => 'STRIPE_KEY',
        24 => 'STRIPE_SECRET',
        25 => 'IM_API_KEY',
        26 => 'IM_AUTH_TOKEN',
        27 => 'RAZORPAY_KEY',
        28 => 'RAZORPAY_KEY',
        29 => 'PAYSTACK_PUBLIC_KEY',
        30 => 'PAYSTACK_SECRET_KEY',
        31 => 'PAYSTACK_PAYMENT_URL',
        32 => 'PAYSTACK_MERCHANT_EMAIL',
        33 => 'PAYTM_ENVIRONMENT',
        34 => 'PAYTM_MERCHANT_ID',
        35 => 'PAYTM_MERCHANT_KEY',
        36 => 'PAYTM_MERCHANT_WEBSITE',
        37 => 'PAYTM_CHANNEL',
        38 => 'NOCAPTCHA_SITEKEY',
        39 => 'NOCAPTCHA_SECRET',
        40 => 'AMAZON_LOGIN_ID',
        41 => 'AMAZON_LOGIN_SECRET',
        42 => 'AMAZON_LOGIN_REDIRECT',
        43 => 'BBB_SECURITY_SALT',
        44 => 'BBB_SERVER_BASE_URL',
        45 => 'LINKEDIN_CLIENT_ID',
        46 => 'LINKEDIN_CLIENT_SECRET',
        47 => 'LINKEDIN_CALLBACK_URL',
        48 => 'TWITTER_CLIENT_ID',
        49 => 'TWITTER_CLIENT_SECRET',
        50 => 'TWITTER_CALLBACK_URL',
        51 => 'AWS_ACCESS_KEY_ID',
        52 => 'AWS_SECRET_ACCESS_KEY',
        53 => 'AWS_DEFAULT_REGION',
        54 => 'AWS_BUCKET',
        55 => 'AWS_URL',
        56 => 'PAYU_METHOD',
        57 => 'PAYU_DEFAULT',
        58 => 'PAYU_MERCHANT_KEY',
        59 => 'PAYU_MERCHANT_SALT',
        60 => 'PAYU_MONEY_TRUE',
        61 => 'PAYU_AUTH_HEADER',
        62 => 'MOLLIE_KEY',
        63 => 'CASHFREE_APP_ID',
        64 => 'CASHFREE_SECRET_KEY',
        65 => 'CASHFREE_END_POINT',
        66 => 'SKRILL_MERCHANT_EMAIL',
        67 => 'SKRILL_API_PASSWORD',
        68 => 'SKRILL_LOGO_URL',
        69 => 'RAVE_PUBLIC_KEY',
        70 => 'RAVE_LOGO',
        71 => 'RAVE_PREFIX',
        72 => 'RAVE_COUNTRY',
        73 => 'OMISE_PUBLIC_KEY',
        74 => 'OMISE_SECRET_KEY',
        75 => 'OMISE_API_VERSION',
        76 => 'PAYHERE_MERCHANT_ID',
        77 => 'PAYHERE_BUISNESS_APP_CODE',
        78 => 'PAYHERE_APP_SECRET',
        79 => 'PAYHERE_MODE',
        80 => 'IYZIPAY_BASE_URL',
        81 => 'IYZIPAY_API_KEY',
        82 => 'IYZIPAY_SECRET_KEY',
        83 => 'STORE_ID',
        84 => 'STORE_PASSWORD',
        85 => 'YOUTUBE_API_KEY',
        86 => 'VIMEO_CLIENT',
        87 => 'VIMEO_SECRET',
        88 => 'VIMEO_ACCESS',
        89 => 'ONESIGNAL_APP_ID',
        90 => 'ONESIGNAL_REST_API_KEY',
        91 => 'TWILIO_SID',
        92 => 'TWILIO_AUTH_TOKEN',
        93 => 'TWILIO_NUMBER',
        94 => 'AAMARPAY_STORE_ID',
        95 => 'AAMARPAY_KEY',
        96 => 'AAMARPAY_SANDBOX',
        97 => 'BRAINTREE_ENV',
        98 => 'BRAINTREE_MERCHANT_ID',
        99 => 'BRAINTREE_PUBLIC_KEY',
        100 => 'BRAINTREE_PRIVATE_KEY',
        101 => 'GOOGLE_TAG_MANAGER_ID',
        102 => 'GOOGLE_TAG_MANAGER_ENABLED',
      ),
      '_SERVER' => 
      array (
        0 => 'APP_KEY',
        1 => 'DB_USERNAME',
        2 => 'DB_DATABASE',
        3 => 'DB_PASSWORD',
        4 => 'MAIL_FROM_NAME',
        5 => 'MAIL_FROM_ADDRESS',
        6 => 'MAIL_DRIVER',
        7 => 'MAIL_HOST',
        8 => 'MAIL_PORT',
        9 => 'MAIL_USERNAME',
        10 => 'MAIL_PASSWORD',
        11 => 'MAIL_ENCRYPTION',
        12 => 'FACEBOOK_CLIENT_ID',
        13 => 'FACEBOOK_CLIENT_SECRET',
        14 => 'FACEBOOK_CALLBACK_URL',
        15 => 'GOOGLE_CLIENT_ID',
        16 => 'GOOGLE_CLIENT_SECRET',
        17 => 'GOOGLE_CALLBACK_URL',
        18 => 'GITLAB_CLIENT_ID',
        19 => 'GITLAB_CLIENT_SECRET',
        20 => 'GITLAB_CALLBACK_URL',
        21 => 'PAYPAL_CLIENT_ID',
        22 => 'PAYPAL_SECRET',
        23 => 'STRIPE_KEY',
        24 => 'STRIPE_SECRET',
        25 => 'IM_API_KEY',
        26 => 'IM_AUTH_TOKEN',
        27 => 'RAZORPAY_KEY',
        28 => 'RAZORPAY_KEY',
        29 => 'PAYSTACK_PUBLIC_KEY',
        30 => 'PAYSTACK_SECRET_KEY',
        31 => 'PAYSTACK_PAYMENT_URL',
        32 => 'PAYSTACK_MERCHANT_EMAIL',
        33 => 'PAYTM_ENVIRONMENT',
        34 => 'PAYTM_MERCHANT_ID',
        35 => 'PAYTM_MERCHANT_KEY',
        36 => 'PAYTM_MERCHANT_WEBSITE',
        37 => 'PAYTM_CHANNEL',
        38 => 'NOCAPTCHA_SITEKEY',
        39 => 'NOCAPTCHA_SECRET',
        40 => 'AMAZON_LOGIN_ID',
        41 => 'AMAZON_LOGIN_SECRET',
        42 => 'AMAZON_LOGIN_REDIRECT',
        43 => 'BBB_SECURITY_SALT',
        44 => 'BBB_SERVER_BASE_URL',
        45 => 'LINKEDIN_CLIENT_ID',
        46 => 'LINKEDIN_CLIENT_SECRET',
        47 => 'LINKEDIN_CALLBACK_URL',
        48 => 'TWITTER_CLIENT_ID',
        49 => 'TWITTER_CLIENT_SECRET',
        50 => 'TWITTER_CALLBACK_URL',
        51 => 'AWS_ACCESS_KEY_ID',
        52 => 'AWS_SECRET_ACCESS_KEY',
        53 => 'AWS_DEFAULT_REGION',
        54 => 'AWS_BUCKET',
        55 => 'AWS_URL',
        56 => 'PAYU_METHOD',
        57 => 'PAYU_DEFAULT',
        58 => 'PAYU_MERCHANT_KEY',
        59 => 'PAYU_MERCHANT_SALT',
        60 => 'PAYU_MONEY_TRUE',
        61 => 'PAYU_AUTH_HEADER',
        62 => 'MOLLIE_KEY',
        63 => 'CASHFREE_APP_ID',
        64 => 'CASHFREE_SECRET_KEY',
        65 => 'CASHFREE_END_POINT',
        66 => 'SKRILL_MERCHANT_EMAIL',
        67 => 'SKRILL_API_PASSWORD',
        68 => 'SKRILL_LOGO_URL',
        69 => 'RAVE_PUBLIC_KEY',
        70 => 'RAVE_LOGO',
        71 => 'RAVE_PREFIX',
        72 => 'RAVE_COUNTRY',
        73 => 'OMISE_PUBLIC_KEY',
        74 => 'OMISE_SECRET_KEY',
        75 => 'OMISE_API_VERSION',
        76 => 'PAYHERE_MERCHANT_ID',
        77 => 'PAYHERE_BUISNESS_APP_CODE',
        78 => 'PAYHERE_APP_SECRET',
        79 => 'PAYHERE_MODE',
        80 => 'IYZIPAY_BASE_URL',
        81 => 'IYZIPAY_API_KEY',
        82 => 'IYZIPAY_SECRET_KEY',
        83 => 'STORE_ID',
        84 => 'STORE_PASSWORD',
        85 => 'YOUTUBE_API_KEY',
        86 => 'VIMEO_CLIENT',
        87 => 'VIMEO_SECRET',
        88 => 'VIMEO_ACCESS',
        89 => 'ONESIGNAL_APP_ID',
        90 => 'ONESIGNAL_REST_API_KEY',
        91 => 'TWILIO_SID',
        92 => 'TWILIO_AUTH_TOKEN',
        93 => 'TWILIO_NUMBER',
        94 => 'AAMARPAY_STORE_ID',
        95 => 'AAMARPAY_KEY',
        96 => 'AAMARPAY_SANDBOX',
        97 => 'BRAINTREE_ENV',
        98 => 'BRAINTREE_MERCHANT_ID',
        99 => 'BRAINTREE_PUBLIC_KEY',
        100 => 'BRAINTREE_PRIVATE_KEY',
        101 => 'GOOGLE_TAG_MANAGER_ID',
        102 => 'GOOGLE_TAG_MANAGER_ENABLED',
      ),
      '_POST' => 
      array (
        0 => 'password',
      ),
    ),
  ),
  'auth' => 
  array (
    'defaults' => 
    array (
      'guard' => 'web',
      'passwords' => 'users',
    ),
    'guards' => 
    array (
      'web' => 
      array (
        'driver' => 'session',
        'provider' => 'users',
      ),
      'api' => 
      array (
        'driver' => 'passport',
        'provider' => 'users',
      ),
    ),
    'providers' => 
    array (
      'users' => 
      array (
        'driver' => 'eloquent',
        'model' => 'App\\User',
      ),
    ),
    'passwords' => 
    array (
      'users' => 
      array (
        'provider' => 'users',
        'table' => 'password_resets',
        'expire' => 60,
      ),
    ),
  ),
  'backup' => 
  array (
    'backup' => 
    array (
      'name' => 'eClass-LearningManagementSystem',
      'source' => 
      array (
        'files' => 
        array (
          'include' => 
          array (
            0 => 'D:\\xampp_lms_new\\htdocs\\arivoo',
          ),
          'exclude' => 
          array (
            0 => 'D:\\xampp_lms_new\\htdocs\\arivoo\\vendor',
            1 => 'D:\\xampp_lms_new\\htdocs\\arivoo\\node_modules',
          ),
          'follow_links' => false,
          'ignore_unreadable_directories' => false,
        ),
        'databases' => 
        array (
          0 => 'mysql',
        ),
      ),
      'database_dump_compressor' => NULL,
      'destination' => 
      array (
        'filename_prefix' => '',
        'disks' => 
        array (
          0 => 'local',
        ),
      ),
      'temporary_directory' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage\\app/backup-temp',
    ),
    'notifications' => 
    array (
      'notifications' => 
      array (
        'Spatie\\Backup\\Notifications\\Notifications\\BackupHasFailed' => 
        array (
          0 => 'mail',
        ),
        'Spatie\\Backup\\Notifications\\Notifications\\UnhealthyBackupWasFound' => 
        array (
          0 => 'mail',
        ),
        'Spatie\\Backup\\Notifications\\Notifications\\CleanupHasFailed' => 
        array (
          0 => 'mail',
        ),
        'Spatie\\Backup\\Notifications\\Notifications\\BackupWasSuccessful' => 
        array (
          0 => 'mail',
        ),
        'Spatie\\Backup\\Notifications\\Notifications\\HealthyBackupWasFound' => 
        array (
          0 => 'mail',
        ),
        'Spatie\\Backup\\Notifications\\Notifications\\CleanupWasSuccessful' => 
        array (
          0 => 'mail',
        ),
      ),
      'notifiable' => 'Spatie\\Backup\\Notifications\\Notifiable',
      'mail' => 
      array (
        'to' => 'your@example.com',
        'from' => 
        array (
          'address' => 'donotreply.support@riceindia.org',
          'name' => 'LMS',
        ),
      ),
      'slack' => 
      array (
        'webhook_url' => '',
        'channel' => NULL,
        'username' => NULL,
        'icon' => NULL,
      ),
    ),
    'monitor_backups' => 
    array (
      0 => 
      array (
        'name' => 'eClass-LearningManagementSystem',
        'disks' => 
        array (
          0 => 'local',
        ),
        'health_checks' => 
        array (
          'Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumAgeInDays' => 1,
          'Spatie\\Backup\\Tasks\\Monitor\\HealthChecks\\MaximumStorageInMegabytes' => 5000,
        ),
      ),
    ),
    'cleanup' => 
    array (
      'strategy' => 'Spatie\\Backup\\Tasks\\Cleanup\\Strategies\\DefaultStrategy',
      'default_strategy' => 
      array (
        'keep_all_backups_for_days' => 7,
        'keep_daily_backups_for_days' => 16,
        'keep_weekly_backups_for_weeks' => 8,
        'keep_monthly_backups_for_months' => 4,
        'keep_yearly_backups_for_years' => 2,
        'delete_oldest_backups_when_using_more_megabytes_than' => 5000,
      ),
    ),
  ),
  'broadcasting' => 
  array (
    'default' => 'log',
    'connections' => 
    array (
      'pusher' => 
      array (
        'driver' => 'pusher',
        'key' => '',
        'secret' => '',
        'app_id' => '',
        'options' => 
        array (
          'cluster' => '',
          'encrypted' => true,
        ),
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
      ),
      'log' => 
      array (
        'driver' => 'log',
      ),
      'null' => 
      array (
        'driver' => 'null',
      ),
    ),
  ),
  'cache' => 
  array (
    'default' => 'file',
    'stores' => 
    array (
      'apc' => 
      array (
        'driver' => 'apc',
      ),
      'array' => 
      array (
        'driver' => 'array',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'cache',
        'connection' => NULL,
      ),
      'file' => 
      array (
        'driver' => 'file',
        'path' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage\\framework/cache/data',
      ),
      'memcached' => 
      array (
        'driver' => 'memcached',
        'persistent_id' => NULL,
        'sasl' => 
        array (
          0 => NULL,
          1 => NULL,
        ),
        'options' => 
        array (
        ),
        'servers' => 
        array (
          0 => 
          array (
            'host' => '127.0.0.1',
            'port' => 11211,
            'weight' => 100,
          ),
        ),
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'cache',
      ),
    ),
    'prefix' => 'eclass_learningmanagementsystem_cache',
  ),
  'charts' => 
  array (
    'default_library' => 'Chartjs',
  ),
  'constants' => 1,
  'cookie-consent' => 
  array (
    'enabled' => true,
    'cookie_name' => 'laravel_cookie_consent',
    'cookie_lifetime' => 7300,
  ),
  'cors' => 
  array (
    'paths' => 
    array (
    ),
    'allowed_methods' => 
    array (
      0 => '*',
    ),
    'allowed_origins' => 
    array (
      0 => '*',
    ),
    'allowed_origins_patterns' => 
    array (
    ),
    'allowed_headers' => 
    array (
      0 => '*',
    ),
    'exposed_headers' => 
    array (
    ),
    'max_age' => 0,
    'supports_credentials' => false,
  ),
  'database' => 
  array (
    'default' => 'mysql',
    'connections' => 
    array (
      'sqlite' => 
      array (
        'driver' => 'sqlite',
        'database' => 'arivoo_bug',
        'prefix' => '',
        'foreign_key_constraints' => true,
      ),
      'mysql' => 
      array (
        'driver' => 'mysql',
        'host' => 'localhost',
        'port' => '3306',
        'database' => 'arivoo_bug',
        'username' => 'root',
        'password' => '',
        'unix_socket' => '',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'prefix_indexes' => true,
        'strict' => false,
        'engine' => NULL,
        'options' => 
        array (
          20 => true,
        ),
        'dump' => 
        array (
          'dump_binary_path' => '',
          0 => 'use_single_transaction',
          'timeout' => 300,
        ),
      ),
      'pgsql' => 
      array (
        'driver' => 'pgsql',
        'host' => 'localhost',
        'port' => '3306',
        'database' => 'arivoo_bug',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
        'schema' => 'public',
        'sslmode' => 'prefer',
      ),
      'sqlsrv' => 
      array (
        'driver' => 'sqlsrv',
        'host' => 'localhost',
        'port' => '3306',
        'database' => 'arivoo_bug',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8',
        'prefix' => '',
        'prefix_indexes' => true,
      ),
    ),
    'migrations' => 'migrations',
    'redis' => 
    array (
      'client' => 'predis',
      'default' => 
      array (
        'host' => '127.0.0.1',
        'password' => NULL,
        'port' => '6379',
        'database' => 0,
      ),
      'cache' => 
      array (
        'host' => '127.0.0.1',
        'password' => NULL,
        'port' => '6379',
        'database' => 1,
      ),
    ),
  ),
  'debugbar' => 
  array (
    'enabled' => false,
    'except' => 
    array (
      0 => 'telescope*',
      1 => 'horizon*',
    ),
    'storage' => 
    array (
      'enabled' => true,
      'driver' => 'file',
      'path' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage\\debugbar',
      'connection' => NULL,
      'provider' => '',
      'hostname' => '127.0.0.1',
      'port' => 2304,
    ),
    'editor' => 'phpstorm',
    'remote_sites_path' => '',
    'local_sites_path' => '',
    'include_vendors' => true,
    'capture_ajax' => true,
    'add_ajax_timing' => false,
    'error_handler' => false,
    'clockwork' => false,
    'collectors' => 
    array (
      'phpinfo' => true,
      'messages' => true,
      'time' => true,
      'memory' => true,
      'exceptions' => true,
      'log' => true,
      'db' => true,
      'views' => true,
      'route' => true,
      'auth' => false,
      'gate' => true,
      'session' => true,
      'symfony_request' => true,
      'mail' => true,
      'laravel' => false,
      'events' => false,
      'default_request' => false,
      'logs' => false,
      'files' => false,
      'config' => false,
      'cache' => false,
      'models' => true,
      'livewire' => true,
    ),
    'options' => 
    array (
      'auth' => 
      array (
        'show_name' => true,
      ),
      'db' => 
      array (
        'with_params' => true,
        'backtrace' => true,
        'backtrace_exclude_paths' => 
        array (
        ),
        'timeline' => false,
        'explain' => 
        array (
          'enabled' => false,
          'types' => 
          array (
            0 => 'SELECT',
          ),
        ),
        'hints' => false,
        'show_copy' => false,
      ),
      'mail' => 
      array (
        'full_log' => false,
      ),
      'views' => 
      array (
        'data' => false,
      ),
      'route' => 
      array (
        'label' => true,
      ),
      'logs' => 
      array (
        'file' => NULL,
      ),
      'cache' => 
      array (
        'values' => true,
      ),
    ),
    'inject' => true,
    'route_prefix' => '_debugbar',
    'route_domain' => NULL,
    'theme' => 'auto',
    'debug_backtrace_limit' => 50,
  ),
  'dotenv-editor' => 
  array (
    'autoBackup' => true,
    'backupPath' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage/dotenv-editor/backups/',
    'alwaysCreateBackupFolder' => false,
  ),
  'easynav' => 
  array (
    'default_class' => 'active',
  ),
  'filesystems' => 
  array (
    'default' => 'local',
    'cloud' => 's3',
    'disks' => 
    array (
      'local' => 
      array (
        'driver' => 'local',
        'root' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage\\app',
      ),
      'public' => 
      array (
        'driver' => 'local',
        'root' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage\\app/public',
        'url' => 'http://localhost/lms1//storage',
        'visibility' => 'public',
      ),
      's3' => 
      array (
        'driver' => 's3',
        'key' => '',
        'secret' => '',
        'region' => '',
        'bucket' => '',
        'url' => '',
      ),
    ),
  ),
  'google2fa' => 
  array (
    'enabled' => true,
    'lifetime' => 0,
    'keep_alive' => true,
    'auth' => 'auth',
    'guard' => '',
    'session_var' => 'google2fa',
    'otp_input' => 'one_time_password',
    'window' => 1,
    'forbid_old_passwords' => false,
    'otp_secret_column' => 'google2fa_secret',
    'view' => 'google2fa.index',
    'error_messages' => 
    array (
      'wrong_otp' => 'The \'One Time Password\' typed was wrong.',
      'cannot_be_empty' => 'One Time Password cannot be empty.',
      'unknown' => 'An unknown error has occurred. Please try again.',
    ),
    'throw_exceptions' => true,
    'qrcode_image_backend' => 'imagemagick',
  ),
  'googletagmanager' => 
  array (
    'id' => '',
    'enabled' => true,
    'macroPath' => '',
    'sessionKey' => '_googleTagManager',
  ),
  'hashing' => 
  array (
    'driver' => 'bcrypt',
    'bcrypt' => 
    array (
      'rounds' => 10,
    ),
    'argon' => 
    array (
      'memory' => 1024,
      'threads' => 2,
      'time' => 2,
    ),
  ),
  'image-optimizer' => 
  array (
    'optimizers' => 
    array (
      'Spatie\\ImageOptimizer\\Optimizers\\Jpegoptim' => 
      array (
        0 => '-m85',
        1 => '--strip-all',
        2 => '--all-progressive',
      ),
      'Spatie\\ImageOptimizer\\Optimizers\\Pngquant' => 
      array (
        0 => '--force',
      ),
      'Spatie\\ImageOptimizer\\Optimizers\\Optipng' => 
      array (
        0 => '-i0',
        1 => '-o2',
        2 => '-quiet',
      ),
      'Spatie\\ImageOptimizer\\Optimizers\\Svgo' => 
      array (
        0 => '--disable=cleanupIDs',
      ),
      'Spatie\\ImageOptimizer\\Optimizers\\Gifsicle' => 
      array (
        0 => '-b',
        1 => '-O3',
      ),
      'Spatie\\ImageOptimizer\\Optimizers\\Cwebp' => 
      array (
        0 => '-m 6',
        1 => '-pass 10',
        2 => '-mt',
        3 => '-q 90',
      ),
    ),
    'binary_path' => '',
    'timeout' => 60,
    'log_optimizer_activity' => false,
  ),
  'larafirebase' => 
  array (
    'authentication_key' => NULL,
  ),
  'laraskrill' => 
  array (
    'merchant_email' => '',
    'api_password' => '',
    'return_url' => 'http://localhost/lms1//payviaskrill/success',
    'cancel_url' => '/',
    'status_url' => '',
    'status_url2' => '',
    'refund_status_url' => '',
    'logo_url' => '',
  ),
  'laravel-share' => 
  array (
    'services' => 
    array (
      'facebook' => 
      array (
        'uri' => 'https://www.facebook.com/sharer/sharer.php?u=',
      ),
      'twitter' => 
      array (
        'uri' => 'https://twitter.com/intent/tweet',
        'text' => 'Default share text',
      ),
      'linkedin' => 
      array (
        'uri' => 'http://www.linkedin.com/shareArticle',
        'extra' => 
        array (
          'mini' => 'true',
        ),
      ),
      'whatsapp' => 
      array (
        'uri' => 'https://wa.me/?text=',
        'extra' => 
        array (
          'mini' => 'true',
        ),
      ),
      'pinterest' => 
      array (
        'uri' => 'http://pinterest.com/pin/create/button/?url=',
      ),
      'reddit' => 
      array (
        'uri' => 'https://www.reddit.com/submit',
        'text' => 'Default share text',
      ),
      'telegram' => 
      array (
        'uri' => 'https://telegram.me/share/url',
        'text' => 'Default share text',
      ),
    ),
    'fontAwesomeVersion' => 4,
  ),
  'laravelpwa' => 
  array (
    'name' => 'LaravelPWA',
    'manifest' => 
    array (
      'name' => 'eClass-LearningManagementSystem',
      'short_name' => 'eClass-LearningManagementSystem',
      'start_url' => 'http://localhost/lms1/',
      'background_color' => '',
      'theme_color' => '',
      'display' => 'standalone',
      'orientation' => 'any',
      'status_bar' => 'black',
      'icons' => 
      array (
        '72x72' => 
        array (
          'path' => 'http://localhost/lms1//images/icons/icon-72x72.png',
          'purpose' => 'any',
        ),
        '96x96' => 
        array (
          'path' => 'http://localhost/lms1//images/icons/icon-96x96.png',
          'purpose' => 'any',
        ),
        '128x128' => 
        array (
          'path' => 'http://localhost/lms1//images/icons/icon-128x128.png',
          'purpose' => 'any',
        ),
        '144x144' => 
        array (
          'path' => 'http://localhost/lms1//images/icons/icon-144x144.png',
          'purpose' => 'any',
        ),
        '152x152' => 
        array (
          'path' => 'http://localhost/lms1//images/icons/icon-152x152.png',
          'purpose' => 'any',
        ),
        '192x192' => 
        array (
          'path' => 'http://localhost/lms1//images/icons/icon-192x192.png',
          'purpose' => 'any',
        ),
        '384x384' => 
        array (
          'path' => 'http://localhost/lms1//images/icons/icon-384x384.png',
          'purpose' => 'any',
        ),
        '512x512' => 
        array (
          'path' => 'http://localhost/lms1//images/icons/icon-512x512.png',
          'purpose' => 'any',
        ),
      ),
      'splash' => 
      array (
        '640x1136' => 'http://localhost/lms1//images/icons/splash-640x1136.png',
        '750x1334' => 'http://localhost/lms1//images/icons/splash-750x1334.png',
        '828x1792' => 'http://localhost/lms1//images/icons/splash-828x1792.png',
        '1125x2436' => 'http://localhost/lms1//images/icons/splash-1125x2436.png',
        '1242x2208' => 'http://localhost/lms1//images/icons/splash-1242x2208.png',
        '1242x2688' => 'http://localhost/lms1//images/icons/splash-1242x2688.png',
        '1536x2048' => 'http://localhost/lms1//images/icons/splash-1536x2048.png',
        '1668x2224' => 'http://localhost/lms1//images/icons/splash-1668x2224.png',
        '1668x2388' => 'http://localhost/lms1//images/icons/splash-1668x2388.png',
        '2048x2732' => 'http://localhost/lms1//images/icons/splash-2048x2732.png',
      ),
      'custom' => 
      array (
      ),
    ),
  ),
  'laravolt' => 
  array (
    'avatar' => 
    array (
      'driver' => 'gd',
      'generator' => 'Laravolt\\Avatar\\Generator\\DefaultGenerator',
      'ascii' => false,
      'shape' => 'square',
      'width' => 100,
      'height' => 70,
      'chars' => 1,
      'fontSize' => 48,
      'uppercase' => true,
      'rtl' => false,
      'fonts' => 
      array (
        0 => 'D:\\xampp_lms_new\\htdocs\\arivoo\\config\\laravolt/../fonts/OpenSans-Bold.ttf',
        1 => 'D:\\xampp_lms_new\\htdocs\\arivoo\\config\\laravolt/../fonts/rockwell.ttf',
      ),
      'foregrounds' => 
      array (
        0 => '#FFFFFF',
      ),
      'backgrounds' => 
      array (
        0 => '#f44336',
        1 => '#E91E63',
        2 => '#9C27B0',
        3 => '#673AB7',
        4 => '#3F51B5',
        5 => '#2196F3',
        6 => '#03A9F4',
        7 => '#00BCD4',
        8 => '#009688',
        9 => '#4CAF50',
        10 => '#8BC34A',
        11 => '#CDDC39',
        12 => '#FFC107',
        13 => '#FF9800',
        14 => '#FF5722',
      ),
      'border' => 
      array (
        'size' => 0,
        'color' => 'background',
      ),
      'theme' => 
      array (
        0 => '*',
      ),
      'themes' => 
      array (
        'grayscale-light' => 
        array (
          'backgrounds' => 
          array (
            0 => '#edf2f7',
            1 => '#e2e8f0',
            2 => '#cbd5e0',
          ),
          'foregrounds' => 
          array (
            0 => '#a0aec0',
          ),
        ),
        'grayscale-dark' => 
        array (
          'backgrounds' => 
          array (
            0 => '#2d3748',
            1 => '#4a5568',
            2 => '#718096',
          ),
          'foregrounds' => 
          array (
            0 => '#e2e8f0',
          ),
        ),
        'colorful' => 
        array (
          'backgrounds' => 
          array (
            0 => '#f44336',
            1 => '#E91E63',
            2 => '#9C27B0',
            3 => '#673AB7',
            4 => '#3F51B5',
            5 => '#2196F3',
            6 => '#03A9F4',
            7 => '#00BCD4',
            8 => '#009688',
            9 => '#4CAF50',
            10 => '#8BC34A',
            11 => '#CDDC39',
            12 => '#FFC107',
            13 => '#FF9800',
            14 => '#FF5722',
          ),
          'foregrounds' => 
          array (
            0 => '#FFFFFF',
          ),
        ),
      ),
      'decorator' => 'Laravolt\\Avatar\\Theme\\Decorator',
    ),
  ),
  'logging' => 
  array (
    'default' => 'stack',
    'channels' => 
    array (
      'stack' => 
      array (
        'driver' => 'stack',
        'channels' => 
        array (
          0 => 'daily',
        ),
        'ignore_exceptions' => false,
      ),
      'single' => 
      array (
        'driver' => 'single',
        'path' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage\\logs/laravel.log',
        'level' => 'debug',
      ),
      'daily' => 
      array (
        'driver' => 'daily',
        'path' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage\\logs/laravel.log',
        'level' => 'debug',
        'days' => 14,
      ),
      'slack' => 
      array (
        'driver' => 'slack',
        'url' => NULL,
        'username' => 'Laravel Log',
        'emoji' => ':boom:',
        'level' => 'critical',
      ),
      'papertrail' => 
      array (
        'driver' => 'monolog',
        'level' => 'debug',
        'handler' => 'Monolog\\Handler\\SyslogUdpHandler',
        'handler_with' => 
        array (
          'host' => NULL,
          'port' => NULL,
        ),
      ),
      'stderr' => 
      array (
        'driver' => 'monolog',
        'handler' => 'Monolog\\Handler\\StreamHandler',
        'formatter' => NULL,
        'with' => 
        array (
          'stream' => 'php://stderr',
        ),
      ),
      'syslog' => 
      array (
        'driver' => 'syslog',
        'level' => 'debug',
      ),
      'errorlog' => 
      array (
        'driver' => 'errorlog',
        'level' => 'debug',
      ),
    ),
  ),
  'mail' => 
  array (
    'driver' => 'smtp',
    'host' => 'smtp.office365.com',
    'port' => '465',
    'from' => 
    array (
      'address' => 'donotreply.support@riceindia.org',
      'name' => 'LMS',
    ),
    'encryption' => 'tls',
    'username' => 'donotreply.support@riceindia.org',
    'password' => 'Welc0me',
    'sendmail' => '/usr/sbin/sendmail -bs',
    'markdown' => 
    array (
      'theme' => 'default',
      'paths' => 
      array (
        0 => 'D:\\xampp_lms_new\\htdocs\\arivoo\\resources\\views/vendor/mail',
      ),
    ),
    'log_channel' => NULL,
  ),
  'maileclipse' => 
  array (
    'path' => 'maileclipse',
    'mailables_dir' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\app\\Mail/',
    'factory' => true,
    'display_as_subject' => true,
    'relations' => 
    array (
      'relation_depth' => 2,
      'model' => 'Illuminate\\Foundation\\Auth\\User',
    ),
    'allowed_environments' => 
    array (
      0 => 'local',
      1 => 'staging',
      2 => 'testing',
    ),
    'middlewares' => 
    array (
      0 => 'web',
    ),
    'components' => 
    array (
      0 => 'extends',
      1 => 'yield',
      2 => 'parent',
      3 => 'component',
      4 => 'endcomponent',
      5 => 'section',
      6 => 'endsection',
      7 => 'slot',
      8 => 'endslot',
    ),
    'test_mail' => 'your-test@email.com',
    'skeletons' => 
    array (
      'html' => 
      array (
        'airmail' => 
        array (
          0 => 'confirm',
          1 => 'invite',
          2 => 'invoice',
          3 => 'ping',
          4 => 'progress',
          5 => 'reignite',
          6 => 'survey',
          7 => 'upsell',
          8 => 'welcome',
        ),
        'cerberus' => 
        array (
          0 => 'fluid',
          1 => 'hybrid',
          2 => 'responsive',
        ),
        'cleave' => 
        array (
          0 => 'confirm',
          1 => 'invite',
          2 => 'invoice',
          3 => 'ping',
          4 => 'progress',
          5 => 'reignite',
          6 => 'survey',
          7 => 'upsell',
          8 => 'welcome',
        ),
        'go' => 
        array (
          0 => 'confirm',
          1 => 'invite',
          2 => 'invoice',
          3 => 'ping',
          4 => 'progress',
          5 => 'reignite',
          6 => 'survey',
          7 => 'upsell',
          8 => 'welcome',
        ),
        'goldstar' => 
        array (
          0 => 'birthday',
          1 => 'confirm',
          2 => 'invite',
          3 => 'invoice',
          4 => 'progress',
          5 => 'reignite',
          6 => 'survey',
          7 => 'update',
          8 => 'welcome',
        ),
        'mantra' => 
        array (
          0 => 'activation',
          1 => 'birthday',
          2 => 'coupon',
          3 => 'progress',
          4 => 'rating',
          5 => 'receipt',
          6 => 'shipped',
          7 => 'update',
          8 => 'welcome',
        ),
        'meow' => 
        array (
          0 => 'confirmation',
          1 => 'coupon',
          2 => 'digest-left',
          3 => 'digest-right',
          4 => 'progress',
          5 => 'receipt',
          6 => 'survey',
          7 => 'two-column',
          8 => 'welcome',
        ),
        'narrative' => 
        array (
          0 => 'confirm',
          1 => 'invite',
          2 => 'invoice',
          3 => 'ping',
          4 => 'progress',
          5 => 'reignite',
          6 => 'survey',
          7 => 'upsell',
          8 => 'welcome',
        ),
        'neopolitan' => 
        array (
          0 => 'confirm',
          1 => 'invite',
          2 => 'invoice',
          3 => 'ping',
          4 => 'progress',
          5 => 'reignite',
          6 => 'survey',
          7 => 'upsell',
          8 => 'welcome',
        ),
        'oxygen' => 
        array (
          0 => 'confirm',
          1 => 'invite',
          2 => 'invoice',
          3 => 'ping',
          4 => 'progress',
          5 => 'reignite',
          6 => 'survey',
          7 => 'upsell',
          8 => 'welcome',
        ),
        'plain' => 
        array (
          0 => 'plain',
        ),
        'skyline' => 
        array (
          0 => 'confirm',
          1 => 'invite',
          2 => 'invoice',
          3 => 'ping',
          4 => 'progress',
          5 => 'reignite',
          6 => 'survey',
          7 => 'upsell',
          8 => 'welcome',
        ),
        'sunday' => 
        array (
          0 => 'confirm',
          1 => 'invite',
          2 => 'invoice',
          3 => 'ping',
          4 => 'progress',
          5 => 'reignite',
          6 => 'survey',
          7 => 'upsell',
          8 => 'welcome',
        ),
        'zenflat' => 
        array (
          0 => 'confirm',
          1 => 'invite',
          2 => 'invoice',
          3 => 'ping',
          4 => 'progress',
          5 => 'reignite',
          6 => 'survey',
          7 => 'upsell',
          8 => 'welcome',
        ),
      ),
      'markdown' => 
      array (
        'postmark' => 
        array (
          0 => 'blank',
          1 => 'comment-notification',
          2 => 'invoice',
          3 => 'receipt',
          4 => 'reset-password',
          5 => 'reset-password-help',
          6 => 'trial-expired',
          7 => 'trial-expiring',
          8 => 'user-invitation',
          9 => 'welcome',
        ),
      ),
    ),
  ),
  'modules' => 
  array (
    'namespace' => 'Modules',
    'stubs' => 
    array (
      'enabled' => false,
      'path' => 'D:\\xampp_lms_new\\htdocs\\arivoo/vendor/nwidart/laravel-modules/src/Commands/stubs',
      'files' => 
      array (
        'routes/web' => 'Routes/web.php',
        'routes/api' => 'Routes/api.php',
        'views/index' => 'Resources/views/index.blade.php',
        'views/master' => 'Resources/views/layouts/master.blade.php',
        'scaffold/config' => 'Config/config.php',
        'composer' => 'composer.json',
        'assets/js/app' => 'Resources/assets/js/app.js',
        'assets/sass/app' => 'Resources/assets/sass/app.scss',
        'webpack' => 'webpack.mix.js',
        'package' => 'package.json',
      ),
      'replacements' => 
      array (
        'routes/web' => 
        array (
          0 => 'LOWER_NAME',
          1 => 'STUDLY_NAME',
        ),
        'routes/api' => 
        array (
          0 => 'LOWER_NAME',
        ),
        'webpack' => 
        array (
          0 => 'LOWER_NAME',
        ),
        'json' => 
        array (
          0 => 'LOWER_NAME',
          1 => 'STUDLY_NAME',
          2 => 'MODULE_NAMESPACE',
          3 => 'PROVIDER_NAMESPACE',
        ),
        'views/index' => 
        array (
          0 => 'LOWER_NAME',
        ),
        'views/master' => 
        array (
          0 => 'LOWER_NAME',
          1 => 'STUDLY_NAME',
        ),
        'scaffold/config' => 
        array (
          0 => 'STUDLY_NAME',
        ),
        'composer' => 
        array (
          0 => 'LOWER_NAME',
          1 => 'STUDLY_NAME',
          2 => 'VENDOR',
          3 => 'AUTHOR_NAME',
          4 => 'AUTHOR_EMAIL',
          5 => 'MODULE_NAMESPACE',
          6 => 'PROVIDER_NAMESPACE',
        ),
      ),
      'gitkeep' => true,
    ),
    'paths' => 
    array (
      'modules' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\Modules',
      'assets' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\public\\modules',
      'migration' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\database/migrations',
      'generator' => 
      array (
        'config' => 
        array (
          'path' => 'Config',
          'generate' => true,
        ),
        'command' => 
        array (
          'path' => 'Console',
          'generate' => false,
        ),
        'migration' => 
        array (
          'path' => 'Database/Migrations',
          'generate' => true,
        ),
        'seeder' => 
        array (
          'path' => 'Database/Seeders',
          'generate' => false,
        ),
        'factory' => 
        array (
          'path' => 'Database/factories',
          'generate' => false,
        ),
        'model' => 
        array (
          'path' => 'Models',
          'generate' => true,
        ),
        'routes' => 
        array (
          'path' => 'Routes',
          'generate' => true,
        ),
        'controller' => 
        array (
          'path' => 'Http/Controllers',
          'generate' => true,
        ),
        'filter' => 
        array (
          'path' => 'Http/Middleware',
          'generate' => false,
        ),
        'request' => 
        array (
          'path' => 'Http/Requests',
          'generate' => false,
        ),
        'provider' => 
        array (
          'path' => 'Providers',
          'generate' => true,
        ),
        'assets' => 
        array (
          'path' => 'Resources/assets',
          'generate' => false,
        ),
        'lang' => 
        array (
          'path' => 'Resources/lang',
          'generate' => true,
        ),
        'views' => 
        array (
          'path' => 'Resources/views',
          'generate' => true,
        ),
        'test' => 
        array (
          'path' => 'Tests/Unit',
          'generate' => false,
        ),
        'test-feature' => 
        array (
          'path' => 'Tests/Feature',
          'generate' => false,
        ),
        'repository' => 
        array (
          'path' => 'Repositories',
          'generate' => false,
        ),
        'event' => 
        array (
          'path' => 'Events',
          'generate' => false,
        ),
        'listener' => 
        array (
          'path' => 'Listeners',
          'generate' => false,
        ),
        'policies' => 
        array (
          'path' => 'Policies',
          'generate' => false,
        ),
        'rules' => 
        array (
          'path' => 'Rules',
          'generate' => false,
        ),
        'jobs' => 
        array (
          'path' => 'Jobs',
          'generate' => false,
        ),
        'emails' => 
        array (
          'path' => 'Emails',
          'generate' => false,
        ),
        'notifications' => 
        array (
          'path' => 'Notifications',
          'generate' => false,
        ),
        'resource' => 
        array (
          'path' => 'Transformers',
          'generate' => false,
        ),
        'component-view' => 
        array (
          'path' => 'Resources/views/components',
          'generate' => false,
        ),
        'component-class' => 
        array (
          'path' => 'View/Component',
          'generate' => false,
        ),
      ),
    ),
    'commands' => 
    array (
      0 => 'CommandMakeCommand',
      1 => 'ControllerMakeCommand',
      2 => 'DisableCommand',
      3 => 'DumpCommand',
      4 => 'EnableCommand',
      5 => 'EventMakeCommand',
      6 => 'JobMakeCommand',
      7 => 'ListenerMakeCommand',
      8 => 'MailMakeCommand',
      9 => 'MiddlewareMakeCommand',
      10 => 'NotificationMakeCommand',
      11 => 'ProviderMakeCommand',
      12 => 'RouteProviderMakeCommand',
      13 => 'InstallCommand',
      14 => 'ListCommand',
      15 => 'ModuleDeleteCommand',
      16 => 'ModuleMakeCommand',
      17 => 'FactoryMakeCommand',
      18 => 'PolicyMakeCommand',
      19 => 'RequestMakeCommand',
      20 => 'RuleMakeCommand',
      21 => 'MigrateCommand',
      22 => 'MigrateRefreshCommand',
      23 => 'MigrateResetCommand',
      24 => 'MigrateRollbackCommand',
      25 => 'MigrateStatusCommand',
      26 => 'MigrationMakeCommand',
      27 => 'ModelMakeCommand',
      28 => 'PublishCommand',
      29 => 'PublishConfigurationCommand',
      30 => 'PublishMigrationCommand',
      31 => 'PublishTranslationCommand',
      32 => 'SeedCommand',
      33 => 'SeedMakeCommand',
      34 => 'SetupCommand',
      35 => 'UnUseCommand',
      36 => 'UpdateCommand',
      37 => 'UseCommand',
      38 => 'ResourceMakeCommand',
      39 => 'TestMakeCommand',
      40 => 'LaravelModulesV6Migrator',
    ),
    'scan' => 
    array (
      'enabled' => false,
      'paths' => 
      array (
        0 => 'D:\\xampp_lms_new\\htdocs\\arivoo\\vendor/*/*',
      ),
    ),
    'composer' => 
    array (
      'vendor' => 'nwidart',
      'author' => 
      array (
        'name' => 'Nicolas Widart',
        'email' => 'n.widart@gmail.com',
      ),
    ),
    'composer-output' => false,
    'cache' => 
    array (
      'enabled' => false,
      'key' => 'laravel-modules',
      'lifetime' => 60,
    ),
    'register' => 
    array (
      'translations' => true,
      'files' => 'register',
    ),
    'activators' => 
    array (
      'file' => 
      array (
        'class' => 'Nwidart\\Modules\\Activators\\FileActivator',
        'statuses-file' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\modules_statuses.json',
        'cache-key' => 'activator.installed',
        'cache-lifetime' => 604800,
      ),
    ),
    'activator' => 'file',
  ),
  'payflexi' => 
  array (
    'publicKey' => NULL,
    'secretKey' => NULL,
    'gateway' => 'stripe',
    'env' => 'test',
    'webhookUrl' => false,
  ),
  'paypal' => 
  array (
    'client_id' => '',
    'secret' => '',
    'settings' => 
    array (
      'mode' => '',
      'http.ConnectionTimeOut' => 30,
      'log.LogEnabled' => true,
      'log.FileName' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage/logs/paypal.log',
      'log.LogLevel' => 'ERROR',
    ),
  ),
  'paystack' => 
  array (
    'publicKey' => '',
    'secretKey' => '',
    'paymentUrl' => '',
    'merchantEmail' => false,
  ),
  'payu' => 
  array (
    'default' => '',
    'gateways' => 
    array (
      'money' => 
      Tzsk\Payu\Gateway\PayuMoney::__set_state(array(
         'key' => '',
         'salt' => '',
         'auth' => '',
         'base' => 'payu.in',
         'serviceProvider' => 'payu_paisa',
         'processUrls' => 
        array (
          'test' => 'https://sandboxsecure.%s/_payment',
          'live' => 'https://secure.%s/_payment',
        ),
         'mode' => '',
      )),
      'biz' => 
      Tzsk\Payu\Gateway\PayuBiz::__set_state(array(
         'key' => '',
         'salt' => '',
         'base' => 'payu.in',
         'processUrls' => 
        array (
          'test' => 'https://test.%s/_payment',
          'live' => 'https://secure.%s/_payment',
        ),
         'mode' => '',
      )),
    ),
    'verify' => 
    array (
      0 => 'pending',
    ),
  ),
  'pdf' => 
  array (
    'mode' => '',
    'format' => 'A4',
    'author' => '',
    'subject' => '',
    'keywords' => '',
    'creator' => 'Laravel Pdf',
    'display_mode' => 'fullpage',
    'tempDir' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\../temp/',
    'pdf_a' => false,
    'pdf_a_auto' => false,
    'icc_profile_path' => '',
    'default_font_size' => '12',
    'default_font' => 'sans-serif',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 10,
    'margin_bottom' => 10,
    'margin_header' => 0,
    'margin_footer' => 0,
    'orientation' => 'P',
    'title' => 'Laravel mPDF',
    'watermark' => '',
    'show_watermark' => false,
    'watermark_font' => 'sans-serif',
    'watermark_text_alpha' => 0.1,
    'custom_font_path' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\/resources/fonts/',
    'custom_font_data' => 
    array (
      'XM-Yekan' => 
      array (
        'R' => 'XM Yekan.ttf',
        'I' => 'XMYekanBd.ttf',
        'useOTL' => 255,
        'useKashida' => 75,
      ),
      'XM Yagut' => 
      array (
        'R' => 'XB Yagut.ttf',
        'I' => 'XB YagutBd.ttf',
        'useOTL' => 255,
        'useKashida' => 75,
      ),
    ),
  ),
  'permission' => 
  array (
    'models' => 
    array (
      'permission' => 'Spatie\\Permission\\Models\\Permission',
      'role' => 'Spatie\\Permission\\Models\\Role',
    ),
    'table_names' => 
    array (
      'roles' => 'roles',
      'permissions' => 'permissions',
      'model_has_permissions' => 'model_has_permissions',
      'model_has_roles' => 'model_has_roles',
      'role_has_permissions' => 'role_has_permissions',
    ),
    'column_names' => 
    array (
      'role_pivot_key' => NULL,
      'permission_pivot_key' => NULL,
      'model_morph_key' => 'model_id',
      'team_foreign_key' => 'team_id',
    ),
    'register_permission_check_method' => true,
    'teams' => false,
    'display_permission_in_exception' => false,
    'display_role_in_exception' => false,
    'enable_wildcard_permission' => false,
    'cache' => 
    array (
      'expiration_time' => 
      DateInterval::__set_state(array(
         'y' => 0,
         'm' => 0,
         'd' => 0,
         'h' => 24,
         'i' => 0,
         's' => 0,
         'f' => 0.0,
         'weekday' => 0,
         'weekday_behavior' => 0,
         'first_last_day_of' => 0,
         'invert' => 0,
         'days' => false,
         'special_type' => 0,
         'special_amount' => 0,
         'have_weekday_relative' => 0,
         'have_special_relative' => 0,
      )),
      'key' => 'spatie.permission.cache',
      'store' => 'default',
    ),
  ),
  'query-builder' => 
  array (
    'parameters' => 
    array (
      'include' => 'include',
      'filter' => 'filter',
      'sort' => 'sort',
      'fields' => 'fields',
      'append' => 'append',
    ),
    'count_suffix' => 'Count',
    'disable_invalid_filter_query_exception' => false,
    'request_data_source' => 'query_string',
  ),
  'queue' => 
  array (
    'default' => 'sync',
    'connections' => 
    array (
      'sync' => 
      array (
        'driver' => 'sync',
      ),
      'database' => 
      array (
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
      ),
      'beanstalkd' => 
      array (
        'driver' => 'beanstalkd',
        'host' => 'localhost',
        'queue' => 'default',
        'retry_after' => 90,
      ),
      'sqs' => 
      array (
        'driver' => 'sqs',
        'key' => 'your-public-key',
        'secret' => 'your-secret-key',
        'prefix' => 'https://sqs.us-east-1.amazonaws.com/your-account-id',
        'queue' => 'your-queue-name',
        'region' => 'us-east-1',
      ),
      'redis' => 
      array (
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => NULL,
      ),
    ),
    'failed' => 
    array (
      'database' => 'mysql',
      'table' => 'failed_jobs',
    ),
  ),
  'rave' => 
  array (
    'publicKey' => '',
    'secretKey' => '',
    'title' => 'Rave Payment Gateway',
    'env' => '',
    'logo' => '',
    'prefix' => '',
  ),
  'seotools' => 
  array (
    'meta' => 
    array (
      'defaults' => 
      array (
        'title' => false,
        'titleBefore' => false,
        'description' => false,
        'separator' => ' - ',
        'keywords' => 
        array (
        ),
        'canonical' => false,
        'robots' => 'all',
      ),
      'webmaster_tags' => 
      array (
        'google' => NULL,
        'bing' => NULL,
        'alexa' => NULL,
        'pinterest' => NULL,
        'yandex' => NULL,
        'norton' => NULL,
      ),
      'add_notranslate_class' => false,
    ),
    'opengraph' => 
    array (
      'defaults' => 
      array (
        'title' => false,
        'description' => false,
        'url' => false,
        'type' => false,
        'site_name' => false,
        'images' => 
        array (
        ),
      ),
    ),
    'twitter' => 
    array (
      'defaults' => 
      array (
      ),
    ),
    'json-ld' => 
    array (
      'defaults' => 
      array (
        'title' => false,
        'description' => false,
        'url' => false,
        'type' => 'WebPage',
        'images' => 
        array (
        ),
      ),
    ),
  ),
  'services' => 
  array (
    'mailgun' => 
    array (
      'domain' => NULL,
      'secret' => NULL,
      'endpoint' => 'api.mailgun.net',
    ),
    'ses' => 
    array (
      'key' => NULL,
      'secret' => NULL,
      'region' => 'us-east-1',
    ),
    'sparkpost' => 
    array (
      'secret' => NULL,
    ),
    'stripe' => 
    array (
      'model' => 'App\\User',
      'key' => '',
      'secret' => '',
      'webhook' => 
      array (
        'secret' => NULL,
        'tolerance' => 300,
      ),
    ),
    'facebook' => 
    array (
      'client_id' => '',
      'client_secret' => '',
      'redirect' => '',
    ),
    'google' => 
    array (
      'client_id' => '',
      'client_secret' => '',
      'redirect' => '',
    ),
    'gitlab' => 
    array (
      'client_id' => '',
      'client_secret' => '',
      'redirect' => '',
    ),
    'instamojo' => 
    array (
      'api_key' => '',
      'auth_token' => '',
      'url' => 'https:',
    ),
    'paytm-wallet' => 
    array (
      'env' => '',
      'merchant_id' => '',
      'merchant_key' => '',
      'merchant_website' => '',
      'channel' => '',
      'industry_type' => '',
    ),
    'amazon' => 
    array (
      'client_id' => '',
      'client_secret' => '',
      'redirect' => '',
    ),
    'linkedin' => 
    array (
      'client_id' => '',
      'client_secret' => '',
      'redirect' => '',
    ),
    'twitter' => 
    array (
      'client_id' => '',
      'client_secret' => '',
      'redirect' => '',
    ),
    'onesignal' => 
    array (
      'app_id' => '',
      'rest_api_key' => '',
    ),
    'msg91' => 
    array (
      'key' => NULL,
    ),
  ),
  'session' => 
  array (
    'driver' => 'file',
    'lifetime' => 100800,
    'expire_on_close' => false,
    'encrypt' => false,
    'files' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage\\framework/sessions',
    'connection' => NULL,
    'table' => 'sessions',
    'store' => NULL,
    'lottery' => 
    array (
      0 => 2,
      1 => 100,
    ),
    'cookie' => 'eclass_learningmanagementsystem_session',
    'path' => '/',
    'domain' => '',
    'secure' => NULL,
    'http_only' => true,
    'same_site' => NULL,
  ),
  'sitemap' => 
  array (
    'guzzle_options' => 
    array (
      'cookies' => true,
      'connect_timeout' => 10,
      'timeout' => 10,
      'allow_redirects' => false,
    ),
    'execute_javascript' => false,
    'chrome_binary_path' => NULL,
    'crawl_profile' => 'Spatie\\Sitemap\\Crawler\\Profile',
  ),
  'sslcommerz' => 
  array (
    'projectPath' => NULL,
    'apiDomain' => '',
    'apiCredentials' => 
    array (
      'store_id' => '',
      'store_password' => '',
    ),
    'apiUrl' => 
    array (
      'make_payment' => '/gwprocess/v4/api.php',
      'transaction_status' => '/validator/api/merchantTransIDvalidationAPI.php',
      'order_validate' => '/validator/api/validationserverAPI.php',
      'refund_payment' => '/validator/api/merchantTransIDvalidationAPI.php',
      'refund_status' => '/validator/api/merchantTransIDvalidationAPI.php',
    ),
    'connect_from_localhost' => true,
    'success_url' => '/payvia/sslcommerze/success',
    'failed_url' => '/payvia/sslcommerze/fail',
    'cancel_url' => '/payvias/sslcommerze/cancel',
    'ipn_url' => '/payvia/sslcommerze/ipn',
  ),
  'sweetalert' => 
  array (
    'cdn' => NULL,
    'alwaysLoadJS' => false,
    'neverLoadJS' => false,
    'timer' => 5000,
    'width' => '32rem',
    'height_auto' => true,
    'padding' => '1.25rem',
    'animation' => 
    array (
      'enable' => false,
    ),
    'animatecss' => 'https://cdn.jsdelivr.net/npm/animate.css',
    'show_confirm_button' => true,
    'show_close_button' => false,
    'toast_position' => 'top-end',
    'middleware' => 
    array (
      'autoClose' => false,
      'toast_position' => 'top-end',
      'toast_close_button' => true,
      'timer' => 6000,
      'auto_display_error_messages' => false,
    ),
    'customClass' => 
    array (
      'container' => NULL,
      'popup' => NULL,
      'header' => NULL,
      'title' => NULL,
      'closeButton' => NULL,
      'icon' => NULL,
      'image' => NULL,
      'content' => NULL,
      'input' => NULL,
      'actions' => NULL,
      'confirmButton' => NULL,
      'cancelButton' => NULL,
      'footer' => NULL,
    ),
  ),
  'translatable' => 
  array (
    'fallback_locale' => 'en',
  ),
  'view' => 
  array (
    'paths' => 
    array (
      0 => 'D:\\xampp_lms_new\\htdocs\\arivoo\\resources\\views',
    ),
    'compiled' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage\\framework\\views',
  ),
  'vimeo' => 
  array (
    'default' => 'main',
    'connections' => 
    array (
      'main' => 
      array (
        'client_id' => '',
        'client_secret' => '',
        'access_token' => '',
      ),
      'alternative' => 
      array (
        'client_id' => 'your-alt-client-id',
        'client_secret' => 'your-alt-client-secret',
        'access_token' => NULL,
      ),
    ),
  ),
  'youtube' => 
  array (
    'key' => '',
  ),
  'debug-server' => 
  array (
    'host' => 'tcp://127.0.0.1:9912',
  ),
  'cartalyst' => 
  array (
    'sentinel' => 
    array (
      'session' => 'cartalyst_sentinel',
      'cookie' => 'cartalyst_sentinel',
      'users' => 
      array (
        'model' => 'Cartalyst\\Sentinel\\Users\\EloquentUser',
      ),
      'roles' => 
      array (
        'model' => 'Cartalyst\\Sentinel\\Roles\\EloquentRole',
      ),
      'permissions' => 
      array (
        'class' => 'Cartalyst\\Sentinel\\Permissions\\StandardPermissions',
      ),
      'persistences' => 
      array (
        'model' => 'Cartalyst\\Sentinel\\Persistences\\EloquentPersistence',
        'single' => false,
      ),
      'checkpoints' => 
      array (
        0 => 'throttle',
        1 => 'activation',
      ),
      'activations' => 
      array (
        'model' => 'Cartalyst\\Sentinel\\Activations\\EloquentActivation',
        'expires' => 259200,
        'lottery' => 
        array (
          0 => 2,
          1 => 100,
        ),
      ),
      'reminders' => 
      array (
        'model' => 'Cartalyst\\Sentinel\\Reminders\\EloquentReminder',
        'expires' => 14400,
        'lottery' => 
        array (
          0 => 2,
          1 => 100,
        ),
      ),
      'throttling' => 
      array (
        'model' => 'Cartalyst\\Sentinel\\Throttling\\EloquentThrottle',
        'global' => 
        array (
          'interval' => 900,
          'thresholds' => 
          array (
            10 => 1,
            20 => 2,
            30 => 4,
            40 => 8,
            50 => 16,
            60 => 32,
          ),
        ),
        'ip' => 
        array (
          'interval' => 900,
          'thresholds' => 5,
        ),
        'user' => 
        array (
          'interval' => 900,
          'thresholds' => 5,
        ),
      ),
    ),
  ),
  'image' => 
  array (
    'driver' => 'gd',
  ),
  'passport' => 
  array (
    'private_key' => NULL,
    'public_key' => NULL,
    'client_uuids' => false,
    'personal_access_client' => 
    array (
      'id' => NULL,
      'secret' => NULL,
    ),
    'storage' => 
    array (
      'database' => 
      array (
        'connection' => 'mysql',
      ),
    ),
  ),
  'excel' => 
  array (
    'exports' => 
    array (
      'chunk_size' => 1000,
      'pre_calculate_formulas' => false,
      'strict_null_comparison' => false,
      'csv' => 
      array (
        'delimiter' => ',',
        'enclosure' => '"',
        'line_ending' => '
',
        'use_bom' => false,
        'include_separator_line' => false,
        'excel_compatibility' => false,
        'output_encoding' => '',
      ),
      'properties' => 
      array (
        'creator' => '',
        'lastModifiedBy' => '',
        'title' => '',
        'description' => '',
        'subject' => '',
        'keywords' => '',
        'category' => '',
        'manager' => '',
        'company' => '',
      ),
    ),
    'imports' => 
    array (
      'read_only' => true,
      'ignore_empty' => false,
      'heading_row' => 
      array (
        'formatter' => 'slug',
      ),
      'csv' => 
      array (
        'delimiter' => NULL,
        'enclosure' => '"',
        'escape_character' => '\\',
        'contiguous' => false,
        'input_encoding' => 'UTF-8',
      ),
      'properties' => 
      array (
        'creator' => '',
        'lastModifiedBy' => '',
        'title' => '',
        'description' => '',
        'subject' => '',
        'keywords' => '',
        'category' => '',
        'manager' => '',
        'company' => '',
      ),
    ),
    'extension_detector' => 
    array (
      'xlsx' => 'Xlsx',
      'xlsm' => 'Xlsx',
      'xltx' => 'Xlsx',
      'xltm' => 'Xlsx',
      'xls' => 'Xls',
      'xlt' => 'Xls',
      'ods' => 'Ods',
      'ots' => 'Ods',
      'slk' => 'Slk',
      'xml' => 'Xml',
      'gnumeric' => 'Gnumeric',
      'htm' => 'Html',
      'html' => 'Html',
      'csv' => 'Csv',
      'tsv' => 'Csv',
      'pdf' => 'Dompdf',
    ),
    'value_binder' => 
    array (
      'default' => 'Maatwebsite\\Excel\\DefaultValueBinder',
    ),
    'cache' => 
    array (
      'driver' => 'memory',
      'batch' => 
      array (
        'memory_limit' => 60000,
      ),
      'illuminate' => 
      array (
        'store' => NULL,
      ),
    ),
    'transactions' => 
    array (
      'handler' => 'db',
      'db' => 
      array (
        'connection' => NULL,
      ),
    ),
    'temporary_files' => 
    array (
      'local_path' => 'D:\\xampp_lms_new\\htdocs\\arivoo\\storage\\framework/cache/laravel-excel',
      'remote_disk' => NULL,
      'remote_prefix' => NULL,
      'force_resync_remote' => NULL,
    ),
  ),
  'zoom' => 
  array (
    'account_id' => NULL,
    'client_id' => NULL,
    'client_secret' => NULL,
    'cache_token' => true,
    'base_url' => 'https://api.zoom.us/v2/',
    'authentication_method' => 'Oauth',
    'max_api_calls_per_request' => '5',
  ),
  'datatables' => 
  array (
    'search' => 
    array (
      'smart' => true,
      'multi_term' => true,
      'case_insensitive' => true,
      'use_wildcards' => false,
      'starts_with' => false,
    ),
    'index_column' => 'DT_RowIndex',
    'engines' => 
    array (
      'eloquent' => 'Yajra\\DataTables\\EloquentDataTable',
      'query' => 'Yajra\\DataTables\\QueryDataTable',
      'collection' => 'Yajra\\DataTables\\CollectionDataTable',
      'resource' => 'Yajra\\DataTables\\ApiResourceDataTable',
    ),
    'builders' => 
    array (
    ),
    'nulls_last_sql' => ':column :direction NULLS LAST',
    'error' => NULL,
    'columns' => 
    array (
      'excess' => 
      array (
        0 => 'rn',
        1 => 'row_num',
      ),
      'escape' => '*',
      'raw' => 
      array (
        0 => 'action',
      ),
      'blacklist' => 
      array (
        0 => 'password',
        1 => 'remember_token',
      ),
      'whitelist' => '*',
    ),
    'json' => 
    array (
      'header' => 
      array (
      ),
      'options' => 0,
    ),
  ),
  'captcha' => 
  array (
    'secret' => '',
    'sitekey' => '',
    'options' => 
    array (
      'timeout' => 30,
    ),
  ),
  'onesignal' => 
  array (
    'app_id' => '',
    'rest_api_key' => '',
    'user_auth_key' => NULL,
    'guzzle_client_timeout' => 0,
  ),
  'trustedproxy' => 
  array (
    'proxies' => NULL,
    'headers' => 30,
  ),
  'mollie' => 
  array (
    'key' => '',
  ),
  'tinker' => 
  array (
    'commands' => 
    array (
    ),
    'alias' => 
    array (
    ),
    'dont_alias' => 
    array (
      0 => 'App\\Nova',
    ),
  ),
);
