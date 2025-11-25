# Deploy Laravel Application to Hostinger

This guide will help you deploy your Laravel application to Hostinger using GitHub.

## Prerequisites

1. **Hostinger Account**: You need a Hostinger hosting account with PHP 8.2+ support
2. **GitHub Repository**: Your code should be in a GitHub repository
3. **Domain**: A domain name pointed to your Hostinger hosting

## Step 1: Prepare Your Application

### 1.1 Create Environment File
Create a `.env` file in your project root with the following configuration:

```env
APP_NAME=Writers
APP_ENV=production
APP_KEY=base64:your_generated_key_here
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

# Google Calendar Configuration
GOOGLE_CALENDAR_ENABLED=true
GOOGLE_CALENDAR_CLIENT_ID=your_google_client_id
GOOGLE_CALENDAR_CLIENT_SECRET=your_google_client_secret
GOOGLE_CALENDAR_REDIRECT_URI=https://yourdomain.com/auth/google/callback

VITE_APP_NAME="${APP_NAME}"
```

### 1.2 Generate Application Key
Run this command locally to generate your APP_KEY:
```bash
php artisan key:generate --show
```
Copy the generated key to your `.env` file.

### 1.3 Build Frontend Assets
```bash
npm run build
```

## Step 2: Set Up GitHub Repository

1. **Initialize Git** (if not already done):
```bash
git init
git add .
git commit -m "Initial commit"
```

2. **Create GitHub Repository**:
   - Go to GitHub.com
   - Create a new repository
   - Don't initialize with README (since you already have files)

3. **Push to GitHub**:
```bash
git remote add origin https://github.com/yourusername/your-repo-name.git
git branch -M main
git push -u origin main
```

## Step 3: Configure Hostinger

### 3.1 Access Hostinger Control Panel
1. Log into your Hostinger account
2. Go to your hosting control panel
3. Navigate to "File Manager"

### 3.2 Set Up Database
1. Go to "MySQL Databases" in your control panel
2. Create a new database
3. Create a database user
4. Assign the user to the database with full privileges
5. Note down the database credentials

### 3.3 Configure Domain
1. Point your domain to Hostinger's nameservers
2. Set up SSL certificate (usually automatic with Hostinger)

## Step 4: Deploy Using Git

### 4.1 Connect via SSH (if available)
If your Hostinger plan supports SSH:

```bash
# Clone your repository
git clone https://github.com/yourusername/your-repo-name.git

# Navigate to the project directory
cd your-repo-name

# Install dependencies
composer install --optimize-autoloader --no-dev

# Build frontend assets
npm install
npm run build

# Set up environment
cp .env.example .env
# Edit .env with your production settings

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate --force

# Clear and cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 4.2 Manual Upload (if SSH not available)
1. **Download your project** as a ZIP file from GitHub
2. **Extract** the files
3. **Upload** to your Hostinger public_html directory
4. **Install dependencies** using Hostinger's terminal or file manager
5. **Set up environment** file with production settings

## Step 5: Configure Web Server

### 5.1 Set Document Root
Ensure your web server points to the `public` directory of your Laravel application.

### 5.2 Create .htaccess File
Create a `.htaccess` file in your `public` directory:

```apache
<IfModule mod_rewrite.c>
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
</IfModule>
```

## Step 6: Final Configuration

### 6.1 Set File Permissions
Set appropriate permissions for:
- `storage/` directory: 755
- `bootstrap/cache/` directory: 755
- `.env` file: 644

### 6.2 Test Your Application
1. Visit your domain
2. Check if the application loads correctly
3. Test database connectivity
4. Verify email functionality

## Step 7: Set Up Automated Deployment (Optional)

### 7.1 GitHub Actions
Create `.github/workflows/deploy.yml`:

```yaml
name: Deploy to Hostinger

on:
  push:
    branches: [ main ]

jobs:
  deploy:
    runs-on: ubuntu-latest
    
    steps:
    - uses: actions/checkout@v2
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.2'
        
    - name: Install dependencies
      run: composer install --no-dev --optimize-autoloader
      
    - name: Build assets
      run: |
        npm install
        npm run build
        
    - name: Deploy to Hostinger
      uses: SamKirkland/FTP-Deploy-Action@4.0.0
      with:
        server: your-ftp-server
        username: your-ftp-username
        password: ${{ secrets.FTP_PASSWORD }}
        local-dir: ./
        server-dir: /public_html/
```

## Troubleshooting

### Common Issues:

1. **500 Internal Server Error**:
   - Check file permissions
   - Verify .env file exists and is configured correctly
   - Check Laravel logs in `storage/logs/`

2. **Database Connection Error**:
   - Verify database credentials in .env
   - Ensure database exists and user has proper permissions

3. **Asset Loading Issues**:
   - Run `npm run build` to generate production assets
   - Check if `public/build` directory exists

4. **Permission Denied**:
   - Set correct file permissions for storage and cache directories

### Useful Commands for Hostinger:

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Check application status
php artisan about
```

## Security Considerations

1. **Never commit .env file** to version control
2. **Use strong passwords** for database and admin accounts
3. **Enable SSL/HTTPS** for your domain
4. **Regular backups** of your database and files
5. **Keep dependencies updated** for security patches

## Support

If you encounter issues:
1. Check Hostinger's documentation
2. Review Laravel deployment guides
3. Check application logs in `storage/logs/`
4. Contact Hostinger support if needed

---

**Note**: This guide assumes you have a standard Hostinger shared hosting plan. VPS or dedicated server deployments may have different requirements.
