<?php

/**
 * Deployment Setup Script for Hostinger
 * Run this script to prepare your Laravel application for deployment
 */

echo "🚀 Setting up Laravel application for Hostinger deployment...\n\n";

// Check if .env file exists
if (!file_exists('.env')) {
    echo "❌ .env file not found. Creating from .env.example...\n";
    
    // Create .env from example if it exists
    if (file_exists('.env.example')) {
        copy('.env.example', '.env');
        echo "✅ .env file created from .env.example\n";
    } else {
        // Create basic .env file
        $envContent = "APP_NAME=Laravel\n";
        $envContent .= "APP_ENV=production\n";
        $envContent .= "APP_KEY=\n";
        $envContent .= "APP_DEBUG=false\n";
        $envContent .= "APP_URL=https://yourdomain.com\n\n";
        $envContent .= "DB_CONNECTION=mysql\n";
        $envContent .= "DB_HOST=localhost\n";
        $envContent .= "DB_PORT=3306\n";
        $envContent .= "DB_DATABASE=your_database_name\n";
        $envContent .= "DB_USERNAME=your_database_username\n";
        $envContent .= "DB_PASSWORD=your_database_password\n";
        
        file_put_contents('.env', $envContent);
        echo "✅ Basic .env file created\n";
    }
} else {
    echo "✅ .env file already exists\n";
}

// Generate application key if not set
$envContent = file_get_contents('.env');
if (strpos($envContent, 'APP_KEY=') !== false && strpos($envContent, 'APP_KEY=base64:') === false) {
    echo "🔑 Generating application key...\n";
    
    // Generate a random key
    $key = 'base64:' . base64_encode(random_bytes(32));
    $envContent = preg_replace('/APP_KEY=.*/', 'APP_KEY=' . $key, $envContent);
    file_put_contents('.env', $envContent);
    echo "✅ Application key generated\n";
} else {
    echo "✅ Application key already set\n";
}

// Check if storage directories exist and are writable
$storageDirs = [
    'storage/app',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
    'bootstrap/cache'
];

foreach ($storageDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        echo "✅ Created directory: $dir\n";
    } else {
        echo "✅ Directory exists: $dir\n";
    }
}

// Check if .htaccess exists in public directory
if (!file_exists('public/.htaccess')) {
    echo "📝 Creating .htaccess file for public directory...\n";
    $htaccessContent = '<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>';

    file_put_contents('public/.htaccess', $htaccessContent);
    echo "✅ .htaccess file created\n";
} else {
    echo "✅ .htaccess file already exists\n";
}

echo "\n🎉 Setup complete! Next steps:\n";
echo "1. Update your .env file with production settings\n";
echo "2. Run 'composer install --optimize-autoloader --no-dev'\n";
echo "3. Run 'npm install && npm run build'\n";
echo "4. Push your code to GitHub\n";
echo "5. Follow the deployment guide in deploy-to-hostinger.md\n\n";

echo "📋 Important files created/checked:\n";
echo "   - .env (environment configuration)\n";
echo "   - public/.htaccess (URL rewriting)\n";
echo "   - .gitignore (Git ignore rules)\n";
echo "   - .github/workflows/deploy.yml (GitHub Actions)\n";
echo "   - deploy-to-hostinger.md (deployment guide)\n\n";

echo "⚠️  Remember to:\n";
echo "   - Never commit your .env file to Git\n";
echo "   - Set up your database on Hostinger\n";
echo "   - Configure your domain DNS settings\n";
echo "   - Test your application after deployment\n\n";

echo "Happy deploying! 🚀\n";
