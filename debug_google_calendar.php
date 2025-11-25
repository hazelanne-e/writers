<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Debugging Google Calendar Service Selection...\n";
echo "=============================================\n\n";

// Check configuration
$clientId = config('google-calendar.client_id');
$clientSecret = config('google-calendar.client_secret');
$redirectUri = config('google-calendar.redirect_uri');

echo "Configuration:\n";
echo "- client_id: " . ($clientId ?: 'NULL') . "\n";
echo "- client_secret: " . ($clientSecret ?: 'NULL') . "\n";
echo "- redirect_uri: " . ($redirectUri ?: 'NULL') . "\n\n";

// Test service selection logic
echo "Service Selection Logic:\n";
echo "- empty(clientId): " . (empty($clientId) ? 'true' : 'false') . "\n";
echo "- clientId === 'your_google_client_id_here': " . ($clientId === 'your_google_client_id_here' ? 'true' : 'false') . "\n";
echo "- Should use mock: " . ((empty($clientId) || $clientId === 'your_google_client_id_here') ? 'true' : 'false') . "\n\n";

// Test controller
try {
    $controller = new \App\Http\Controllers\GoogleCalendarController(
        new \App\Services\GoogleCalendarService(),
        new \App\Services\MockGoogleCalendarService()
    );
    
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('getService');
    $method->setAccessible(true);
    $service = $method->invoke($controller);
    
    echo "Controller Service Selection:\n";
    echo "- Service class: " . get_class($service) . "\n";
    echo "- Is MockGoogleCalendarService: " . ($service instanceof \App\Services\MockGoogleCalendarService ? 'true' : 'false') . "\n";
    
    if ($service instanceof \App\Services\MockGoogleCalendarService) {
        $status = $service->getServiceStatus();
        echo "- Mock service status: " . json_encode($status) . "\n";
    }
    
} catch (Exception $e) {
    echo "Error testing controller: " . $e->getMessage() . "\n";
}

echo "\nTest completed!\n";
