<?php

require_once 'vendor/autoload.php';

echo "Testing Laravel Firewall Package\n";
echo "=================================\n\n";

// Test 1: Check if classes can be loaded
echo "1. Testing class loading...\n";

try {
    $serviceProvider = new Fill84\LaravelFirewall\FirewallServiceProvider(null);
    echo "✓ FirewallServiceProvider loads successfully\n";
} catch (Exception $e) {
    echo "✗ FirewallServiceProvider failed: " . $e->getMessage() . "\n";
}

try {
    $middleware = new Fill84\LaravelFirewall\Http\Middleware\Firewall();
    echo "✓ Firewall middleware loads successfully\n";
} catch (Exception $e) {
    echo "✗ Firewall middleware failed: " . $e->getMessage() . "\n";
}

try {
    $controller = new Fill84\LaravelFirewall\Http\Controllers\FirewallController();
    echo "✓ FirewallController loads successfully\n";
} catch (Exception $e) {
    echo "✗ FirewallController failed: " . $e->getMessage() . "\n";
}

// Test 2: Check if config file exists
echo "\n2. Testing configuration...\n";
if (file_exists('config/firewall.php')) {
    echo "✓ Configuration file exists\n";

    $config = include 'config/firewall.php';
    if (is_array($config)) {
        echo "✓ Configuration file is valid array\n";
        echo "  - Max attempts: " . ($config['max_attempts'] ?? 'not set') . "\n";
        echo "  - Suspicious paths: " . count($config['suspicious_paths'] ?? []) . " items\n";
    } else {
        echo "✗ Configuration file is not valid\n";
    }
} else {
    echo "✗ Configuration file missing\n";
}

// Test 3: Check if migrations exist
echo "\n3. Testing migrations...\n";
$migrations = glob('database/migrations/*.php');
echo "Found " . count($migrations) . " migration files:\n";
foreach ($migrations as $migration) {
    echo "  - " . basename($migration) . "\n";
}

// Test 4: Check if views exist
echo "\n4. Testing views...\n";
$views = glob('resources/views/*.blade.php');
echo "Found " . count($views) . " view files:\n";
foreach ($views as $view) {
    echo "  - " . basename($view) . "\n";
}

echo "\n=================================\n";
echo "Package structure test completed!\n";
