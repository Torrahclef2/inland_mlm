# Inland MLM Platform

A comprehensive Multi-Level Marketing (MLM) platform built with Laravel, featuring binary tree structure, commission management, KYC verification, and payment processing.

## 🚀 Quick Start

The easiest way to get started is with our **Built-in Installer**:

1. **Open your browser** and navigate to:
   ```
   http://localhost/inland_MLM/
   ```

2. **Follow the installation wizard** - it will:
   - ✅ Check system requirements
   - ⚙️ Configure your database
   - 📊 Run migrations automatically
   - 📦 Load initial data
   - 👤 Create admin account
   - 🚀 Finalize everything

3. **Log in** with your admin credentials and start using the platform!

See [QUICK_START.md](QUICK_START.md) for a 5-minute setup guide.

## 📋 Features

### MLM Platform
- **Binary Tree Structure**: Manage network growth with left/right positioning
- **Multi-Level Commissions**: Configurable commission levels and rules
- **Direct Referral Bonuses**: Reward direct recruits
- **Pair Commissions**: Binary matching bonuses
- **Volume Trading**: Supports personal and business volume metrics

### User Management
- **Package System**: Bronze, Silver, Gold, Platinum packages
- **Wallet System**: Commission and bonus wallet management
- **KYC Verification**: Identity verification with document upload
- **Profile Management**: User avatars, bank details, crypto wallets
- **Support Tickets**: Built-in support system

### Admin Features
- **Comprehensive Dashboard**: Key metrics and analytics
- **User Management**: View, edit, and manage all users
- **Commission Management**: Configure commission structures
- **Package Management**: Create and manage membership packages
- **Payment Processing**: Multiple payment gateways
- **Withdrawal Management**: Process and track withdrawals
- **Settings**: Customizable application settings

### Technical Features
- **Laravel 12**: Modern PHP framework
- **MySQL/SQLite**: Database support
- **Authentication**: Secure admin and user authentication
- **API Ready**: RESTful endpoints for integrations
- **Responsive Design**: Mobile-friendly interface

## 💻 System Requirements

- PHP 8.1 or higher
- MySQL 5.7+ (or SQLite)
- 256MB+ RAM
- Web server (Apache/Nginx)
- Required extensions: curl, pdo, mbstring, json, openssl

## 📦 Installation

### Automatic Installation (Recommended)
1. Navigate to `http://localhost/inland_MLM/`
2. Follow the interactive installer wizard
3. Takes just 5 minutes!

### Manual Installation
If you prefer manual setup:

```bash
# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Start server
php artisan serve
```

## 🎯 Default Packages

| Package | Price | Business Volume | Direct Bonus | Pair Commission |
|---------|-------|-----------------|--------------|-----------------|
| Bronze | $100 | 100 | $10 | $5 |
| Silver | $500 | 500 | $50 | $25 |
| Gold | $1,000 | 1,000 | $100 | $50 |
| Platinum | $5,000 | 5,000 | $500 | $250 |

## 🔧 Configuration

After installation, configure:

### Payment Gateways
- PayPal integration
- Stripe support
- Manual payment methods
- Bank transfers

### Commission Settings
- Direct referral percentages
- Pair commission rates
- Capping limits
- Volume requirements

### Currency Support
- Multi-currency support
- Exchange rates
- Currency-specific settings

See [INSTALLER_GUIDE.md](INSTALLER_GUIDE.md) for detailed configuration instructions.

## 🗂️ File Structure

```
inland_MLM/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   └── User/           # User controllers
│   │   └── Middleware/
│   ├── Models/                 # Database models
│   └── Services/               # Business logic
├── database/
│   ├── migrations/             # Database tables
│   └── seeders/                # Sample data
├── resources/
│   └── views/
│       ├── admin/              # Admin views
│       ├── frontend/           # User frontend
│       └── installer/          # Installation wizard
├── routes/                     # API and web routes
└── public/                     # Web accessible files
```

## 🛡️ Security

- Password hashing with bcrypt
- CSRF protection on all forms
- SQL injection prevention (Eloquent ORM)
- XSS protection
- HTTPS ready
- Admin middleware authentication

### Recommendations
- Enable HTTPS in production
- Set `APP_DEBUG=false` in production
- Keep Laravel and dependencies updated
- Regular database backups
- Strong admin passwords

## 📚 Documentation

- [QUICK_START.md](QUICK_START.md) - 5-minute setup guide
- [INSTALLER_GUIDE.md](INSTALLER_GUIDE.md) - Detailed installation guide
- [MULTILEVEL_COMMISSION_IMPLEMENTATION.md](MULTILEVEL_COMMISSION_IMPLEMENTATION.md) - Commission system
- [KYC_IMPLEMENTATION_SUMMARY.md](KYC_IMPLEMENTATION_SUMMARY.md) - KYC verification

## 🐛 Troubleshooting

### Installer Issues
See [INSTALLER_GUIDE.md](INSTALLER_GUIDE.md) troubleshooting section

### Common Issues

**Database Connection Error**
```bash
# Check MySQL is running and credentials are correct
mysql -h 127.0.0.1 -u root -p
```

**Permission Errors**
```bash
# Make directories writable
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

**Missing PHP Extensions**
```bash
# Ubuntu/Debian
sudo apt-get install php8.2-curl php8.2-pdo php8.2-mbstring php8.2-json php8.2-openssl
```

## 💡 Tips & Tricks

### First Time Setup
1. Change admin password after login
2. Configure payment gateway
3. Test user registration
4. Review commission settings
5. Set up withdrawal rules

### Database Backup
```bash
# MySQL
mysqldump -u root -p inlandmlm > backup.sql

# SQLite
cp storage/database.sqlite storage/database.sqlite.backup
```

### Logs
Check application logs in `storage/logs/`

## 🤝 Support

For issues or questions:
- Check documentation files
- Review Laravel docs at https://laravel.com/docs
- Check application logs

## 📄 License

This project is built with Laravel framework (MIT License).

## 🎉 Getting Started

Ready to begin? Follow these simple steps:

1. **Visit**: `http://localhost/inland_MLM/`
2. **Follow**: The installer wizard
3. **Login**: With your admin credentials
4. **Enjoy**: Your MLM platform!

---

**Version**: 1.0.0  
**Built With**: Laravel 12.x, PHP 8.2+  
**Database**: MySQL 5.7+ or SQLite
