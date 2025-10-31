<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Firewall Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the settings for the Laravel Firewall package.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Suspicious Paths
    |--------------------------------------------------------------------------
    |
    | These are paths that will be monitored for suspicious activity.
    | When a request matches any of these patterns, it will be logged
    | and potentially blocked based on the maximum attempts setting.
    |
    */
    'suspicious_paths' => [
        'wp-admin.php',
        'wp-login.php',
        'phpinfo.php',
        'phpmyadmin',
        'admin.php',
        '.env',
        'config.php',
        '*info*.php',
        'php*info*',
        '*sql*.php',
        '*backup*.php',
        '*config*.php',
    ],

    /*
    |--------------------------------------------------------------------------
    | Maximum Attempts
    |--------------------------------------------------------------------------
    |
    | The maximum number of suspicious requests allowed from a single IP
    | before that IP is automatically blocked.
    |
    */
    'max_attempts' => env('FIREWALL_MAX_ATTEMPTS', 3),

    /*
    |--------------------------------------------------------------------------
    | Block Duration
    |--------------------------------------------------------------------------
    |
    | How long (in minutes) an IP should remain blocked after being flagged.
    | Set to null for permanent blocks that require manual unblocking.
    |
    */
    'block_duration' => env('FIREWALL_BLOCK_DURATION', null),

    /*
    |--------------------------------------------------------------------------
    | Log Detailed Information
    |--------------------------------------------------------------------------
    |
    | Whether to log detailed request information including headers,
    | query parameters, and POST data. This can be useful for debugging
    | but may increase database storage requirements.
    |
    */
    'log_detailed_info' => env('FIREWALL_LOG_DETAILED', true),

    /*
    |--------------------------------------------------------------------------
    | Whitelist IPs
    |--------------------------------------------------------------------------
    |
    | IP addresses that should never be blocked, regardless of their activity.
    | This is useful for ensuring admin access is never accidentally blocked.
    |
    */
    'whitelist_ips' => [
        '127.0.0.1',
        '::1',
        // Add your admin IPs here
    ],

    /*
    |--------------------------------------------------------------------------
    | Enable Geo Location Logging
    |--------------------------------------------------------------------------
    |
    | Whether to attempt to log geographical information for blocked IPs.
    | This requires additional setup and may impact performance.
    |
    */
    'enable_geo_logging' => env('FIREWALL_GEO_LOGGING', false),

    /*
    |--------------------------------------------------------------------------
    | Database Table Names
    |--------------------------------------------------------------------------
    |
    | Customize the table names used by the firewall package.
    |
    */
    'tables' => [
        'logs' => 'firewall_logs',
        'blocks' => 'firewall_blocks',
    ],
];
