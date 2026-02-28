<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;
use App\Http\Controllers\Admin\WithdrawalRulesController as AdminWithdrawalRulesController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\HomepageSectionController as AdminHomepageSectionController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\DepositController as AdminDepositController;
use App\Http\Controllers\Admin\PaymentGatewayController as AdminPaymentGatewayController;
use App\Http\Controllers\Admin\ManualPaymentMethodController as AdminManualPaymentMethodController;
use App\Http\Controllers\Admin\CommissionLevelsController as AdminCommissionLevelsController;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\GenealogyController;
use App\Http\Controllers\User\CommissionController;
use App\Http\Controllers\User\WithdrawalController as UserWithdrawalController;
use App\Http\Controllers\User\RegisterController;
use App\Http\Controllers\User\PackageController;
use App\Http\Controllers\User\WalletController;
use App\Http\Controllers\User\TransactionController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\SupportController;
use App\Http\Controllers\HomeController;

// Landing pages
Route::get('/', [HomeController::class, 'page'])->name('home');
Route::get('/{slug}', [HomeController::class, 'page'])->name('page')->where('slug', '^(?!admin|user|login|register).*$');

// Default login route (fallback for Laravel auth)
Route::get('/login', function () {
    return redirect()->route('user.login');
})->name('login');

// User Registration Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register')->middleware('guest:web');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post')->middleware('guest:web');

// Test route - remove after testing
Route::get('/test-login', function () {
    $user = \App\Models\User::where('email', 'admin@mlm.com')->first();
    if ($user && \Hash::check('password', $user->password)) {
        \Auth::login($user);
        return redirect()->route('admin.dashboard');
    }
    return 'Login failed';
});

// Debug route
Route::get('/debug/deposit/{id}', function ($id) {
    $deposit = \App\Models\Transaction::with('user')->find($id);
    return json_encode([
        'id' => $deposit->id ?? null,
        'amount' => $deposit->amount ?? null,
        'status' => $deposit->status ?? null,
        'user_id' => $deposit->user_id ?? null,
        'user_name' => $deposit->user ? $deposit->user->name : null,
        'deposit_exists' => $deposit ? true : false
    ]);
});

// Admin Login Routes
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
})->name('admin.login.post');

Route::post('/admin/logout', function (Request $request) {
    Auth::guard('admin')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('admin.login');
})->name('admin.logout');

// User Login Routes
Route::get('/user/login', function () {
    return view('user.login');
})->name('user.login');

Route::post('/user/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::guard('web')->attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();
        return redirect()->route('user.dashboard');
    }

    return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
})->name('user.login.post');

Route::post('/user/logout', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('user.login');
})->name('user.logout');

// Admin Root Redirect
Route::get('/admin', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.login');
});

// User Root Redirect
Route::get('/user', function () {
    if (Auth::guard('web')->check()) {
        return redirect()->route('user.dashboard');
    }
    return redirect()->route('user.login');
});

// Admin Routes (Protected)
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    // Admin Profile
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [\App\Http\Controllers\Admin\ProfileController::class, 'showChangePassword'])->name('profile.change-password');
    Route::post('/profile/change-password', [\App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.update-password');
    
    // Admin Notifications
    Route::get('/notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/count', [\App\Http\Controllers\Admin\NotificationController::class, 'count'])->name('notifications.count');
    Route::get('/notifications/recent', [\App\Http\Controllers\Admin\NotificationController::class, 'recent'])->name('notifications.recent');
    Route::match(['get', 'post'], '/notifications/mark-as-read/{id}', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/mark-all-as-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read');
    Route::delete('/notifications/{id}', [\App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/clear-all', [\App\Http\Controllers\Admin\NotificationController::class, 'clearAll'])->name('notifications.clear-all');
    
    Route::resource('users', AdminUserController::class);
    Route::resource('packages', AdminPackageController::class);
    Route::resource('withdrawals', AdminWithdrawalController::class);
    
    // Withdrawal Rules
    Route::get('/withdrawal-rules', [AdminWithdrawalRulesController::class, 'index'])->name('withdrawal-rules.index');
    Route::put('/withdrawal-rules', [AdminWithdrawalRulesController::class, 'update'])->name('withdrawal-rules.update');
    
    // Commission Levels
    Route::get('/commission-levels', [AdminCommissionLevelsController::class, 'index'])->name('commission-levels.index');
    Route::put('/commission-levels', [AdminCommissionLevelsController::class, 'update'])->name('commission-levels.update');
    
    Route::resource('pages', AdminPageController::class);
    Route::resource('transactions', AdminTransactionController::class, ['only' => ['index', 'show']]);
    
    // Deposits
    Route::get('/deposits/requests', [AdminDepositController::class, 'requests'])->name('deposits.requests');
    Route::get('/deposits/list', [AdminDepositController::class, 'list'])->name('deposits.list');
    Route::get('/deposits/methods', [AdminDepositController::class, 'methods'])->name('deposits.methods');
    Route::get('/deposits/{transaction}', [AdminDepositController::class, 'show'])->name('deposits.show');
    Route::post('/deposits/{transaction}/approve', [AdminDepositController::class, 'approve'])->name('deposits.approve');
    Route::post('/deposits/{transaction}/reject', [AdminDepositController::class, 'reject'])->name('deposits.reject');
    Route::post('/deposits/{method}/update', [AdminDepositController::class, 'updateMethod'])->name('deposits.update-method');
    Route::post('/deposits/configure', [AdminDepositController::class, 'configureMethods'])->name('deposits.configure-methods');
    
    // Payment Gateways
    Route::get('/payment-gateways', [AdminPaymentGatewayController::class, 'index'])->name('payment-gateways.index');
    Route::get('/payment-gateways/paypal', [AdminPaymentGatewayController::class, 'paypal'])->name('payment-gateways.paypal');
    Route::post('/payment-gateways/paypal', [AdminPaymentGatewayController::class, 'updatePaypal'])->name('payment-gateways.update-paypal');
    Route::get('/payment-gateways/stripe', [AdminPaymentGatewayController::class, 'stripe'])->name('payment-gateways.stripe');
    Route::post('/payment-gateways/stripe', [AdminPaymentGatewayController::class, 'updateStripe'])->name('payment-gateways.update-stripe');
    Route::get('/payment-gateways/paystack', [AdminPaymentGatewayController::class, 'paystack'])->name('payment-gateways.paystack');
    Route::post('/payment-gateways/paystack', [AdminPaymentGatewayController::class, 'updatePaystack'])->name('payment-gateways.update-paystack');
    Route::get('/payment-gateways/flutterwave', [AdminPaymentGatewayController::class, 'flutterwave'])->name('payment-gateways.flutterwave');
    Route::post('/payment-gateways/flutterwave', [AdminPaymentGatewayController::class, 'updateFlutterwave'])->name('payment-gateways.update-flutterwave');
    Route::get('/payment-gateways/payu', [AdminPaymentGatewayController::class, 'payu'])->name('payment-gateways.payu');
    Route::post('/payment-gateways/payu', [AdminPaymentGatewayController::class, 'updatePayu'])->name('payment-gateways.update-payu');
    Route::get('/payment-gateways/blockchain', [AdminPaymentGatewayController::class, 'blockchain'])->name('payment-gateways.blockchain');
    Route::post('/payment-gateways/blockchain', [AdminPaymentGatewayController::class, 'updateBlockchain'])->name('payment-gateways.update-blockchain');
    Route::get('/payment-gateways/mpesa', [AdminPaymentGatewayController::class, 'mpesa'])->name('payment-gateways.mpesa');
    Route::post('/payment-gateways/mpesa', [AdminPaymentGatewayController::class, 'updateMpesa'])->name('payment-gateways.update-mpesa');
    Route::get('/payment-gateways/binance', [AdminPaymentGatewayController::class, 'binance'])->name('payment-gateways.binance');
    Route::post('/payment-gateways/binance', [AdminPaymentGatewayController::class, 'updateBinance'])->name('payment-gateways.update-binance');
    
    // Manual Payment Methods
    Route::resource('manual-payment-methods', AdminManualPaymentMethodController::class);
    Route::patch('/manual-payment-methods/{manualPaymentMethod}/toggle', [AdminManualPaymentMethodController::class, 'toggleStatus'])->name('manual-payment-methods.toggle');
    
    // Homepage Sections
    Route::get('/homepage-sections', [AdminHomepageSectionController::class, 'index'])->name('homepage-sections.index');
    Route::get('/homepage-sections/{homepageSection}/edit', [AdminHomepageSectionController::class, 'edit'])->name('homepage-sections.edit');
    Route::put('/homepage-sections/{homepageSection}', [AdminHomepageSectionController::class, 'update'])->name('homepage-sections.update');
    Route::post('/homepage-sections/seed', [AdminHomepageSectionController::class, 'seed'])->name('homepage-sections.seed');
    
    // Support Tickets
    Route::get('/support', [App\Http\Controllers\Admin\SupportTicketController::class, 'index'])->name('support.index');
    Route::get('/support/{ticket}', [App\Http\Controllers\Admin\SupportTicketController::class, 'show'])->name('support.show');
    Route::post('/support/{ticket}/reply', [App\Http\Controllers\Admin\SupportTicketController::class, 'reply'])->name('support.reply');
    Route::patch('/support/{ticket}/status', [App\Http\Controllers\Admin\SupportTicketController::class, 'updateStatus'])->name('support.update-status');
    Route::patch('/support/{ticket}/priority', [App\Http\Controllers\Admin\SupportTicketController::class, 'updatePriority'])->name('support.update-priority');
    Route::patch('/support/{ticket}/assign', [App\Http\Controllers\Admin\SupportTicketController::class, 'assign'])->name('support.assign');
    Route::post('/support/bulk-action', [App\Http\Controllers\Admin\SupportTicketController::class, 'bulkAction'])->name('support.bulk-action');
    Route::delete('/support/{ticket}', [App\Http\Controllers\Admin\SupportTicketController::class, 'destroy'])->name('support.destroy');
    
    // KYC Management
    Route::get('/kyc', [App\Http\Controllers\Admin\KYCController::class, 'index'])->name('kyc.index');
    Route::get('/kyc/{user}', [App\Http\Controllers\Admin\KYCController::class, 'show'])->name('kyc.show');
    Route::post('/kyc/{user}/approve', [App\Http\Controllers\Admin\KYCController::class, 'approve'])->name('kyc.approve');
    Route::post('/kyc/{user}/reject', [App\Http\Controllers\Admin\KYCController::class, 'reject'])->name('kyc.reject');
    Route::post('/kyc/{user}/request-info', [App\Http\Controllers\Admin\KYCController::class, 'requestInfo'])->name('kyc.request-info');
    Route::post('/kyc/bulk-action', [App\Http\Controllers\Admin\KYCController::class, 'bulkAction'])->name('kyc.bulk-action');
    
    // Settings
    Route::get('/settings', [AdminSettingController::class, 'settingsOverview'])->name('settings.index');
    Route::get('/settings/system', [AdminSettingController::class, 'index'])->name('settings.system');
    Route::post('/settings/system', [AdminSettingController::class, 'update'])->name('settings.update');
    
    // Website Settings
    Route::get('/settings/website', [AdminSettingController::class, 'websiteSettings'])->name('settings.website');
    Route::post('/settings/website', [AdminSettingController::class, 'updateWebsite'])->name('settings.website.update');
    
    // Currency Settings
    Route::get('/settings/currencies', [AdminSettingController::class, 'currencySettings'])->name('settings.currencies');
    Route::post('/settings/currencies', [AdminSettingController::class, 'storeCurrency'])->name('settings.currencies.store');
    Route::post('/settings/currencies/default', [AdminSettingController::class, 'updateDefaultCurrency'])->name('settings.currencies.update-default');
    
    // Landing Page Settings
    Route::get('/settings/landing-page', [AdminSettingController::class, 'landingPageSettings'])->name('settings.landing-page');
    Route::post('/settings/landing-page/hero', [AdminSettingController::class, 'updateHero'])->name('settings.landing-page.update-hero');
    Route::post('/settings/landing-page/features', [AdminSettingController::class, 'updateFeatures'])->name('settings.landing-page.update-features');
    Route::post('/settings/landing-page/howitworks', [AdminSettingController::class, 'updateHowItWorks'])->name('settings.landing-page.update-howitworks');
    Route::post('/settings/landing-page/cta', [AdminSettingController::class, 'updateCTA'])->name('settings.landing-page.update-cta');
    Route::post('/settings/landing-page/testimonials', [AdminSettingController::class, 'updateTestimonials'])->name('settings.landing-page.update-testimonials');
});

// User Routes (Protected)
Route::middleware(['auth:web'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboard::class, 'index'])->name('dashboard');
    Route::get('/genealogy', [GenealogyController::class, 'index'])->name('genealogy');
    Route::get('/commissions', [CommissionController::class, 'index'])->name('commissions');
    
    // Packages
    Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
    Route::post('/packages/{package}/subscribe', [PackageController::class, 'subscribe'])->name('packages.subscribe');
    
    // Wallet/Deposit
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/deposit', [WalletController::class, 'deposit'])->name('wallet.deposit');
    Route::post('/wallet/confirm', [WalletController::class, 'confirmDeposit'])->name('wallet.confirm');
    Route::get('/wallet/payment/success', [WalletController::class, 'paymentSuccess'])->name('wallet.payment-success');
    Route::get('/wallet/payment/cancel', [WalletController::class, 'paymentCancel'])->name('wallet.payment-cancel');
    
    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');
    Route::post('/profile/kyc', [ProfileController::class, 'updateKYC'])->name('profile.kyc');
    Route::post('/profile/bank', [ProfileController::class, 'updateBankDetails'])->name('profile.bank');
    Route::post('/profile/crypto', [ProfileController::class, 'updateCryptoDetails'])->name('profile.crypto');
    
    // Support
    Route::get('/support', [SupportController::class, 'index'])->name('support.index');
    Route::get('/support/{ticket}', [SupportController::class, 'show'])->name('support.show');
    Route::post('/support/ticket', [SupportController::class, 'submitTicket'])->name('support.ticket');
    Route::post('/support/{ticket}/reply', [SupportController::class, 'reply'])->name('support.reply');
    
    // Withdrawals
    Route::resource('withdrawals', UserWithdrawalController::class);
});

// Installer routes
require __DIR__.'/../routes/installer.php';

// Remove default Auth routes since we have custom ones
// Auth::routes(['login' => false, 'logout' => false]);
