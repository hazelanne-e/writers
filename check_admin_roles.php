<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

echo "Checking admin user roles:\n";

$admin = User::where('email', 'permanent.admin@writers.com')->first();

if ($admin) {
    echo "Found user: " . $admin->name . " (" . $admin->email . ")\n";
    echo "User type: " . $admin->user_type . "\n";
    
    // Check roles
    $roles = $admin->roles;
    echo "Assigned roles (" . $roles->count() . "):\n";
    foreach ($roles as $role) {
        echo "- " . $role->name . "\n";
    }
    
    // Test role checking
    echo "\nRole checks:\n";
    echo "Has Admin role: " . ($admin->hasRole('Admin') ? 'YES' : 'NO') . "\n";
    echo "Has admin role (lowercase): " . ($admin->hasRole('admin') ? 'YES' : 'NO') . "\n";
    echo "Has any role: " . ($admin->roles->count() > 0 ? 'YES' : 'NO') . "\n";
    
    // Check available roles
    echo "\nAvailable roles in system:\n";
    $allRoles = Role::all();
    foreach ($allRoles as $role) {
        echo "- " . $role->name . "\n";
    }
    
} else {
    echo "Admin user not found!\n";
}

echo "Done!\n";
