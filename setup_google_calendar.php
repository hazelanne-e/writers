<?php

/**
 * Google Calendar Setup Helper Script
 * 
 * This script helps you set up Google Calendar integration by:
 * 1. Checking if Google API client is installed
 * 2. Verifying configuration
 * 3. Testing the connection
 */

require_once 'vendor/autoload.php';

echo "🔧 Google Calendar Integration Setup\n";
echo "=====================================\n\n";

// Check if Google API client is installed
echo "1. Checking Google API Client Library...\n";
if (class_exists('Google\Client')) {
    echo "   ✅ Google API Client Library is installed\n";
} else {
    echo "   ❌ Google API Client Library is NOT installed\n";
    echo "   Run: composer require google/apiclient\n\n";
    exit(1);
}

// Check environment configuration
echo "\n2. Checking Environment Configuration...\n";

// Load Laravel environment
$envFile = '.env';
if (!file_exists($envFile)) {
    echo "   ❌ .env file not found\n";
    echo "   Please create a .env file with the following variables:\n";
    echo "   GOOGLE_CLIENT_ID=your_google_client_id_here\n";
    echo "   GOOGLE_CLIENT_SECRET=your_google_client_secret_here\n";
    echo "   GOOGLE_REDIRECT_URI=http://localhost:8000/google-calendar/callback\n";
    echo "   GOOGLE_CALENDAR_ID=primary\n";
    echo "   GOOGLE_ENABLE_MEET=true\n";
    echo "   GOOGLE_MEETING_DURATION=60\n\n";
    exit(1);
}

// Parse .env file
$envVars = [];
$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($lines as $line) {
    if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
        list($key, $value) = explode('=', $line, 2);
        $envVars[trim($key)] = trim($value);
    }
}

// Check required variables
$requiredVars = [
    'GOOGLE_CLIENT_ID',
    'GOOGLE_CLIENT_SECRET',
    'GOOGLE_REDIRECT_URI'
];

$allConfigured = true;
foreach ($requiredVars as $var) {
    if (empty($envVars[$var])) {
        echo "   ❌ $var is not set\n";
        $allConfigured = false;
    } else {
        echo "   ✅ $var is configured\n";
    }
}

if (!$allConfigured) {
    echo "\n   Please configure the missing variables in your .env file\n\n";
    exit(1);
}

// Check optional variables
echo "\n3. Checking Optional Configuration...\n";
$optionalVars = [
    'GOOGLE_CALENDAR_ID' => 'primary',
    'GOOGLE_ENABLE_MEET' => 'true',
    'GOOGLE_MEETING_DURATION' => '60'
];

foreach ($optionalVars as $var => $default) {
    if (isset($envVars[$var]) && !empty($envVars[$var])) {
        echo "   ✅ $var = {$envVars[$var]}\n";
    } else {
        echo "   ⚠️  $var not set (using default: $default)\n";
    }
}

echo "\n4. Testing Google Calendar Service...\n";

try {
    // Bootstrap Laravel
    $app = require_once 'bootstrap/app.php';
    $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
    
    // Test Google Calendar service
    $service = new \App\Services\GoogleCalendarService();
    
    // Try to get auth URL (this will test the configuration)
    $authUrl = $service->getAuthUrl();
    echo "   ✅ Google Calendar service is working\n";
    echo "   ✅ Auth URL generated successfully\n";
    
    echo "\n🎉 Google Calendar Integration Setup Complete!\n";
    echo "=============================================\n\n";
    
    echo "Next Steps:\n";
    echo "1. Visit: http://localhost:8000/google-calendar/test\n";
    echo "2. Click 'Connect Google Calendar'\n";
    echo "3. Authorize the application in Google\n";
    echo "4. You'll be redirected back with a success message\n\n";
    
    echo "Test URL: http://localhost:8000/google-calendar/test\n";
    
} catch (Exception $e) {
    echo "   ❌ Error testing Google Calendar service: " . $e->getMessage() . "\n";
    echo "\n   Common issues:\n";
    echo "   - Invalid GOOGLE_CLIENT_ID or GOOGLE_CLIENT_SECRET\n";
    echo "   - Google Calendar API not enabled in Google Cloud Console\n";
    echo "   - Incorrect redirect URI\n\n";
    exit(1);
}

echo "\n📚 For detailed setup instructions, see: GOOGLE_CALENDAR_SETUP.md\n";
