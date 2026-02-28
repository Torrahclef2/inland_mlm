# Installer Guide - Inland MLM

This guide explains how to use the automated installation wizard for the Inland MLM platform.

## Overview

The installer is an automated setup wizard that guides you through the complete installation process of the Inland MLM application. It will:

1. ✅ Check system requirements
2. ⚙️ Configure your database and application settings
3. 📊 Create database tables and run migrations
4. 📦 Load initial data (packages, settings, etc.)
5. 👤 Create your administrator account
6. 🚀 Finalize the installation

## How to Use

### Starting the Installation

1. Open your project in a web browser:
   ```
   http://localhost/inland_MLM/
   ```

2. If the application is not installed, you'll automatically be redirected to the installer welcome page.

3. Alternatively, you can directly navigate to:
   ```
   http://localhost/inland_MLM/install
   ```

### Installation Steps

#### Step 1: System Requirements Check
- Review PHP version (8.1+)
- Check required extensions (curl, pdo, mbstring, json, openssl)
- Verify directory permissions (storage/, bootstrap/cache/)
- All requirements must be met before proceeding

**If requirements fail:**
- Update PHP version if necessary
- Enable missing extensions in your PHP configuration
- Check directory permissions: `chmod -R 755 storage/ bootstrap/cache/`

#### Step 2: Configuration
Configure your application:

**Application Settings:**
- `Application Name`: Enter your site name (e.g., "Inland MLM")
- `Application URL`: Full URL where the app runs (e.g., http://localhost/inland_MLM)
- `Debug Mode`: Enable only for development

**Database Settings:**
- `Database Type`: Choose MySQL or SQLite
  - **SQLite**: Simple, file-based database (good for testing)
  - **MySQL**: Production-ready relational database
- For MySQL, provide:
  - Database Host (usually 127.0.0.1)
  - Port (usually 3306)
  - Username and Password
  - Database Name (will be created if it doesn't exist)

#### Step 3: Database Setup
- Click "Run Database Migrations"
- Wait for migrations to complete
- All necessary tables will be created

#### Step 4: Initial Data
- Click "Load Initial Data"
- Loads packages: Bronze, Silver, Gold, Platinum
- Creates root user and system settings
- Initializes homepage sections

#### Step 5: Administrator Account
Create your admin account:
- **Admin Name**: Your display name
- **Admin Email**: Email for login
- **Password**: Strong password (min 8 characters)
- Confirm the password

#### Step 6: Finalization
- Click "Finalize Installation"
- Generates app key
- Clears caches
- You'll be redirected to the homepage

## After Installation

### First Login
1. Navigate to: `http://localhost/inland_MLM/`
2. Click "Admin Login" or go to `http://localhost/inland_MLM/admin/login`
3. Use your administrator credentials
4. You'll be redirected to the admin dashboard

### Initial Setup Checklist
After installation, you should:

- [ ] Log in as administrator
- [ ] Configure payment gateways (if needed)
- [ ] Set up email configuration
- [ ] Verify commission settings
- [ ] Configure withdrawal rules
- [ ] Add currency support (if needed)
- [ ] Create additional admin users (if needed)
- [ ] Test user registration

## Troubleshooting

### "Unknown column 'first_name' in 'where clause'" Error
This is fixed! The system now properly uses the `name` column instead of non-existent `first_name`/`last_name` fields.

### Database Connection Failed
- Verify database server is running
- Check database credentials in configuration step
- For MySQL: `mysql -h 127.0.0.1 -u username -p`
- For SQLite: Ensure storage/ directory is writable

### Directory Permission Errors
Request the following directories to be writable (755 or 775):
```
storage/
bootstrap/cache/
```

On Linux/Mac:
```bash
chmod -R 755 storage/ bootstrap/cache/
```

### PHP Extensions Missing
Install required extensions:

**Ubuntu/Debian:**
```bash
sudo apt-get install php8.2-curl php8.2-pdo php8.2-mbstring php8.2-json php8.2-openssl
```

**Windows:**
Edit `php.ini` and uncomment:
- `extension=curl`
- `extension=pdo`
- `extension=mbstring`
- `extension=json`
- `extension=openssl`

### Migrations or Seeding Failed
1. Check error message for details
2. Ensure database exists and is accessible
3. Try running manually:
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=DatabaseSeeder --force
   ```

## Configuration Files

After installation, the `.env` file contains:
```dotenv
APP_NAME=Inland MLM
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=http://localhost/inland_MLM

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inlandmlm
DB_USERNAME=root
DB_PASSWORD=
```

**Never commit `.env` to version control!**

## Security Notes

- Change default admin password immediately after installation
- Disable debug mode in production (`APP_DEBUG=false`)
- Configure proper database backups
- Set strong database passwords
- Use HTTPS in production
- Keep Laravel and dependencies updated

## Database Backup

To backup your database:

**MySQL:**
```bash
mysqldump -u username -p database_name > backup.sql
```

**SQLite:**
```bash
cp storage/database.sqlite storage/database.sqlite.backup
```

## Reinstalling

To reinstall the application:

1. Delete or rename `.env` file
2. Return to `/install/`
3. Go through the wizard again

**Warning**: This will overwrite your database!

## Support

For issues or questions:
- Check the troubleshooting section above
- Review Laravel documentation: https://laravel.com/docs
- Check application logs: `storage/logs/`

---

**Installation Date Generated**: Auto-generated by installer
**Application Version**: Laravel 12.x
