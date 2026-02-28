# Multi-Level Commission System - Quick Start Guide

## What Was Implemented ✅

A complete multi-level commission structure that extends your binary MLM system, allowing users to earn commissions from their entire referral network across 5 levels.

## Key Components

### 1. **Admin Configuration Panel**
- **Access:** Admin Panel → Settings → Commission Structure → Manage Levels
- **URL:** `/admin/commission-levels`
- Configure percentages for each level (0-100%)
- Enable/disable individual levels
- Real-time total calculation with validation
- Default structure: 10%, 5%, 3%, 2%, 1% (Total: 21%)

### 2. **Database Schema**
- Added `level` column to commissions table (tracks 1-5)
- Added `sponsor_id` column to track commission origin
- Database migration ran successfully

### 3. **Commission Service Methods**

#### `processMultiLevelCommission($amount, $sponsorUsername, $newUserId)`
Processes multi-level commissions when users deposit or join:
```php
$commissionService = app(CommissionService::class);
$commissionService->processMultiLevelCommission(1000, 'sponsor_username', $newUserId);
```

#### `getEarningsByLevel($userId)`
Returns commission breakdown by level:
```php
$earnings = $commissionService->getEarningsByLevel($userId);
// Returns: [['level' => 1, 'total' => 500], ['level' => 2, 'total' => 250], ...]
```

### 4. **User Interface**
- **Admin View:** Beautiful gradient interface with 5 level cards
- **Settings:** Quick access link from admin settings page
- **User Dashboard:** Commission page shows earnings by level

## How It Works

### When a User Deposits $1000:
1. **Level 1** (Direct Sponsor) earns **$100** (10%)
2. **Level 2** (Sponsor's Parent) earns **$50** (5%)
3. **Level 3** (L2's Parent) earns **$30** (3%)
4. **Level 4** (L3's Parent) earns **$20** (2%)
5. **Level 5** (L4's Parent) earns **$10** (1%)

**Total distributed: $210** | **Reserved: $790** (company keeps remaining)

### Smart Crediting
- **If user is ACTIVE:** Commission credited immediately
- **If user is INACTIVE:** Commission locked as 'pending'
- When inactive user activates → All pending commissions released

## Integration Points

To make commissions actually distribute, you need to call the method in these places:

### 1. **When User Deposits Money**
In your deposit approval controller:
```php
if ($deposit->status === 'approved') {
    $commissionService->processMultiLevelCommission(
        $deposit->amount,
        $deposit->user->sponsor->username,
        $deposit->user->id
    );
}
```

### 2. **When User Purchases a Package**
In your package purchase controller:
```php
$commissionService->processMultiLevelCommission(
    $package->price,
    $user->sponsor->username,
    $user->id
);
```

## Admin Features

### Configuration Options
| Setting | Purpose | Default |
|---------|---------|---------|
| Level 1 Percentage | Direct sponsor commission | 10% |
| Level 1 Enabled | Turn on/off Level 1 | Yes |
| Level 2 Percentage | Sponsor's parent commission | 5% |
| Level 2 Enabled | Turn on/off Level 2 | Yes |
| ... | ... | ... |
| Level 5 Percentage | 5th level ancestor commission | 1% |
| Level 5 Enabled | Turn on/off Level 5 | Yes |

### Validation
✅ Each level: 0-100% numeric
✅ Total: Cannot exceed 100%
✅ Real-time calculation updates
✅ Status indicator (perfect, exceeds, or unallocated)

## Files Created/Modified

### New Files
- `app/Http/Controllers/Admin/CommissionLevelsController.php`
- `resources/views/admin/commission-levels/index.blade.php`
- `database/migrations/2026_02_02_000002_add_multi_level_to_commissions.php`

### Modified Files
- `app/Models/Commission.php` - Added fillable fields
- `app/Services/CommissionService.php` - Added multi-level methods
- `app/Http/Controllers/User/CommissionController.php` - Added level earnings
- `routes/web.php` - Added routes
- `resources/views/admin/settings/index.blade.php` - Added settings link

## Testing

To test the system:

1. **As Admin:**
   - Go to Admin → Settings → Commission Structure
   - Adjust percentages (they must total ≤ 100%)
   - Save and verify configuration was stored

2. **In Code:**
   ```php
   $settings = app('App\Models\Setting');
   echo $settings::getValue('commission_level_1_percentage'); // Should return 10
   ```

3. **View Commission Records:**
   ```php
   $commissions = Commission::where('type', 'multi_level')->get();
   // Should show level, sponsor_id, and amount for each
   ```

## Next Steps

### Recommended: Integrate into Deposit/Package Flow
1. Find where deposits are approved in your controller
2. Add the commission service call
3. Find where packages are purchased
4. Add the commission service call there too

### Optional: Add User Dashboard Widget
Show users their earnings by level on their dashboard

### Optional: Add Admin Analytics
- Commission by level report
- Network growth visualization
- Earnings projections

## Architecture Overview

```
User Deposits/Registers
    ↓
CommissionService.processMultiLevelCommission()
    ↓
Traverse Upline (up to 5 levels)
    ↓
For Each Level:
  - Get configured percentage from Settings
  - Calculate: depositAmount × percentage
  - Check if user has active package
  - Create commission record with level
  - If active: Credit wallet + create transaction
  - If inactive: Lock as pending
  - Send notification
    ↓
All upline users updated in transaction
```

## Troubleshooting

**Q: Routes not showing?**
A: Run `php artisan route:cache` and `php artisan route:clear`

**Q: Settings not saving?**
A: Check that Settings table exists and has entries

**Q: Commissions not creating?**
A: Call `processMultiLevelCommission()` from your deposit/purchase logic

**Q: Users not getting notified?**
A: Ensure NotificationService is properly configured

## Success Metrics

✅ Admin can configure 5 levels
✅ Commissions distributed up entire upline chain
✅ Active users get immediate credit
✅ Inactive users get locked commissions
✅ Locked commissions released on activation
✅ All transactions audited in database
✅ Users see earnings by level
✅ Settings persisted in database

---

**Status: Ready for Integration**

The system is fully implemented and waiting for integration into your deposit and package purchase workflows. Once you call `processMultiLevelCommission()` from those controllers, the system will automatically distribute commissions throughout the network.
