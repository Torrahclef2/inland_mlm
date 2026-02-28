# Quick Start - Auto Installer

## 🚀 Getting Started in 5 Minutes

The Inland MLM platform now includes a fully automated installer. Just follow these simple steps:

### Prerequisites
- Apache/Nginx web server
- PHP 8.1+ 
- MySQL 5.7+ (or use SQLite)
- Composer installed

### Installation Steps

#### 1. **Start the Installer**
   Open your browser and navigate to:
   ```
   http://localhost/inland_MLM/
   ```
   
   You'll automatically be redirected to the installer.

#### 2. **Review System Requirements**
   - Page shows all requirements
   - All checks must pass (green ✓)
   - Click "Continue to Configuration" when ready

#### 3. **Configure Application**
   Fill in the form:
   - **App Name**: "Inland MLM" (or your preferred name)
   - **App URL**: Your full application URL
   - **Database Type**: MySQL (recommended) or SQLite
   - **Database Credentials**: Your database details
   - Click "Continue to Database"

#### 4. **Run Migrations**
   - Click "Run Database Migrations"
   - Wait for process to complete
   - All database tables will be created automatically

#### 5. **Load Initial Data**
   - Click "Load Initial Data"
   - Packages, settings, and default data will be loaded
   - Takes just a moment

#### 5. **Load Initial Data**
   - Customize data loading:
     - ✅ **Include Demo Data** (checked by default)
       - Sample users with realistic network structure
       - Demo transactions and commission history
       - Great for testing and exploration
     - ❌ **Skip Demo Data**
       - Clean start with just packages and settings
       - Better for production setup
   - Click "Load Initial Data"

#### 6. **Create Admin Account**
   Create your administrator account:
   - **Name**: Your name
   - **Email**: admin@example.com
   - **Password**: Strong password (8+ characters)
   - Click "Create Admin Account"

#### 7. **Finalize Installation**
   - Click "Finalize Installation"
   - Application key will be generated
   - Caches will be cleared
   - You'll be redirected to the homepage

### ✅ Installation Complete!

Your application is ready to use! 

**First Login:**
1. Click "Admin Login" on the homepage
2. Use your admin credentials
3. You're in the admin dashboard!

## 📋 Default Packages Created

The installer automatically creates these packages:

| Package | Price | Volume | Bonus |
|---------|-------|--------|-------|
| Bronze | $100 | 100 | $10 |
| Silver | $500 | 500 | $50 |
| Gold | $1,000 | 1,000 | $100 |
| Platinum | $5,000 | 5,000 | $500 |

You can modify these in Admin → Packages after login.

## 🔑 Default Credentials

After installation, use:
- **Email**: Your provided email
- **Password**: Your provided password
- **URL**: http://localhost/inland_MLM/admin/login

## 📊 Demo Data

If you chose to include demo data during installation, you have:

**8+ Sample Users with:**
- Distributed across Bronze, Silver, Gold, Platinum packages
- 3-level binary tree network structure
- Pre-verified KYC status
- Realistic user statistics

**Sample Transactions & Commissions:**
- 40+ transaction records
- Commission history across 3 levels
- Multiple payment methods
- 60-day historical data

**Demo Login Accounts:**
```
Username: john.smith@example.com
Password: password
Package: Platinum

Username: sarah.johnson@example.com
Password: password
Package: Gold
```

### Managing Demo Data
- View all demo users in Admin → Users
- Edit or delete individual records
- Or reinstall without demo data for a clean slate
- See INSTALLER_GUIDE.md for full details

## ⚙️ Configuration

After installation, configure:
1. **Payment Gateways** → Admin → Settings → Payment
2. **Email Settings** → Admin → Settings → Email
3. **Commission Rules** → Admin → Commission Levels
4. **Currencies** → Admin → Currencies
5. **Withdrawal Rules** → Admin → Withdrawal Rules

## 🆘 Troubleshooting

**Installer doesn't start?**
- Check if `.env` file exists
- If yes, delete it to restart installer
- Clear browser cache

**Database connection fails?**
- Verify database is running
- Check database name/user/password
- Ensure database exists: `CREATE DATABASE inlandmlm;`

**Permission errors?**
- Make directories writable:
  ```bash
  chmod -R 755 storage/
  chmod -R 755 bootstrap/cache/
  ```

**PHP extension missing?**
- Ubuntu: `sudo apt-get install php8.2-{curl,pdo,mbstring,json,openssl}`
- Windows: Enable in php.ini and restart server

## 🔒 Security Notes

Before going live:
- ✅ Change admin password
- ✅ Set `APP_DEBUG=false` in `.env`
- ✅ Use `APP_ENV=production` in `.env`
- ✅ Enable HTTPS
- ✅ Backup database regularly
- ✅ Keep Laravel updated

## 📚 Next Steps

After installation:
1. Explore the admin panel
2. Create additional admin users
3. Configure payment gateways
4. Customize homepage
5. Test user registration
6. Review commission structure

## 📖 Full Documentation

For detailed information, see [INSTALLER_GUIDE.md](INSTALLER_GUIDE.md)

---

**Tip**: The installer is only accessible until your first `.env` file is created. After that, only the `/admin` routes are accessible with proper authentication.
