@extends('layouts.user')

@section('title', 'Wallet')
@section('page-title', 'My Wallet')

@section('content')
<!-- Hero Section with Quick Stats -->
<div class="wallet-hero mb-5">
    <div class="hero-background"></div>
    <div class="hero-content">
        <div class="row g-4">
            <!-- Wallet Balance -->
            <div class="col-md-6 col-lg-3">
                <div class="stat-card balance-card">
                    <div class="stat-icon balance-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="stat-body">
                        <p class="stat-label">Wallet Balance</p>
                        <h2 class="stat-value">{{ currency($user->wallet_balance) }}</h2>
                        <small class="stat-hint">Available funds</small>
                    </div>
                </div>
            </div>

            <!-- Commission Balance -->
            <div class="col-md-6 col-lg-3">
                <div class="stat-card commission-card">
                    <div class="stat-icon commission-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div class="stat-body">
                        <p class="stat-label">Commission Balance</p>
                        <h2 class="stat-value">{{ currency($user->commission_balance) }}</h2>
                        <small class="stat-hint">Available for withdrawal</small>
                    </div>
                </div>
            </div>

            <!-- Total Deposited -->
            <div class="col-md-6 col-lg-3">
                <div class="stat-card deposit-card">
                    <div class="stat-icon deposit-icon">
                        <i class="bi bi-plus-circle-fill"></i>
                    </div>
                    <div class="stat-body">
                        <p class="stat-label">Total Deposited</p>
                        <h2 class="stat-value">{{ currency($totalDeposited ?? 0) }}</h2>
                        <small class="stat-hint">Lifetime deposits</small>
                    </div>
                </div>
            </div>

            <!-- Pending Approvals -->
            <div class="col-md-6 col-lg-3">
                <div class="stat-card pending-card">
                    <div class="stat-icon pending-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="stat-body">
                        <p class="stat-label">Pending Deposits</p>
                        <h2 class="stat-value">{{ $pendingCount ?? 0 }}</h2>
                        <small class="stat-hint">Awaiting verification</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="row g-4 mb-5">
    <div class="col-lg-8">
        <!-- Deposit Form -->
        <div class="card modern-card mb-4">
            <div class="card-header modern-header">
                <div class="header-flex">
                    <div class="header-icon-circle">
                        <i class="bi bi-plus-lg"></i>
                    </div>
                    <div>
                        <h5>Add Funds</h5>
                        <p class="mb-0">Deposit money to your wallet</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('user.wallet.deposit') }}" enctype="multipart/form-data" id="depositForm">
                    @csrf
                    <div class="form-group mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-currency-dollar"></i> Deposit Amount
                        </label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">{{ currencySymbol() }}</span>
                            <input type="number" name="amount" id="amountInput" class="form-control @error('amount') is-invalid @enderror" min="10" step="0.01" required placeholder="0.00" value="{{ old('amount') }}">
                        </div>
                        <div class="form-text"><i class="bi bi-info-circle"></i> Minimum: <strong>{{ currency(10) }}</strong></div>
                        @error('amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    @if(count($enabledGateways) > 0 || $manualPaymentMethods->count() > 0)
                        <div class="form-group mb-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-credit-card"></i> Payment Method
                                <span class="badge bg-primary ms-2">{{ count($enabledGateways) + $manualPaymentMethods->count() }}</span>
                            </label>
                            <div class="methods-wrapper">
                                @if(count($enabledGateways) > 0)
                                    <div class="methods-group">
                                        <div class="methods-group-header">
                                            <i class="bi bi-lightning-charge"></i>
                                            <span>Instant Methods</span>
                                        </div>
                                        <div class="methods-grid">
                                            @foreach($enabledGateways as $key => $gateway)
                                                <label class="method-card">
                                                    <input type="radio" name="payment_method" value="{{ $key }}" class="method-radio" required>
                                                    <div class="method-card-content">
                                                        <div class="method-icon" style="background: {{ $gateway['color'] }}15; color: {{ $gateway['color'] }};">
                                                            <i class="bi {{ $gateway['icon'] }}"></i>
                                                        </div>
                                                        <div class="method-info">
                                                            <h6>{{ $gateway['name'] }}</h6>
                                                            <small>{{ $gateway['description'] }}</small>
                                                        </div>
                                                        <span class="badge bg-success-subtle">Instant</span>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if($manualPaymentMethods->count() > 0)
                                    <div class="methods-group">
                                        <div class="methods-group-header">
                                            <i class="bi bi-hourglass-split"></i>
                                            <span>Manual Methods</span>
                                        </div>
                                        <div class="methods-grid">
                                            @foreach($manualPaymentMethods as $method)
                                                <label class="method-card">
                                                    <input type="radio" name="payment_method" value="manual_{{ $method->id }}" class="method-radio" data-method-id="{{ $method->id }}" onchange="togglePaymentProofField()" required>
                                                    <div class="method-card-content">
                                                        <div class="method-icon"><i class="bi bi-credit-card"></i></div>
                                                        <div class="method-info">
                                                            <h6>{{ $method->name }}</h6>
                                                            <small>Verification required</small>
                                                        </div>
                                                        <span class="badge bg-warning-subtle">Pending</span>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                            @error('payment_method')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <!-- Manual Payment Details -->
                        <div id="manual-payment-details" class="form-group mb-4" style="display: none;">
                            <div class="card manual-details-card border-0">
                                <div class="card-body p-4">
                                    <div class="details-header mb-3">
                                        <h6><i class="bi bi-info-circle-fill"></i> Payment Instructions</h6>
                                    </div>
                                    <div id="payment-instructions" class="payment-instructions"></div>
                                </div>
                            </div>
                        </div>

                        <div id="payment-proof-section" class="form-group mb-4" style="display: none;">
                            <div class="alert-custom alert-info-custom">
                                <div class="alert-icon"><i class="bi bi-info-circle-fill"></i></div>
                                <div class="alert-content">
                                    <strong>Payment Proof Required</strong>
                                    <p>Upload screenshot or receipt. Admin verifies within 24 hours.</p>
                                </div>
                            </div>
                            <label class="form-label fw-semibold"><i class="bi bi-upload"></i> Upload Proof <span class="text-danger">*</span></label>
                            <div class="upload-area" onclick="triggerFileInput()">
                                <i class="bi bi-cloud-upload"></i>
                                <p><strong>Click to upload</strong> or drag & drop</p>
                                <small>JPG, PNG, PDF  Max 5MB</small>
                                <input type="file" name="payment_proof" id="payment_proof" style="display: none;" accept=".jpg,.jpeg,.png,.pdf" onchange="handleFileSelect(this)">
                            </div>
                            <div id="proof-preview" style="display: none; margin-top: 1rem;"><div id="proof-preview-content"></div><button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="clearPaymentProof()"><i class="bi bi-trash"></i> Remove</button></div>
                            @error('payment_proof')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-arrow-right-circle"></i> Proceed to Payment
                        </button>
                    @endif
                </form>
            </div>
        </div>

        <!-- Recent Deposits -->
        <div class="card modern-card">
            <div class="card-header modern-header">
                <h5><i class="bi bi-clock-history"></i> Recent Deposits</h5>
            </div>
            <div class="card-body p-0">
                @if($recentDeposits->count() > 0)
                    <div class="transactions-list">
                        @foreach($recentDeposits as $deposit)
                            <div class="transaction-item">
                                <div class="transaction-left">
                                    <div class="transaction-icon">
                                        @if($deposit->status == 'completed')
                                            <i class="bi bi-check-circle"></i>
                                        @elseif($deposit->status == 'pending')
                                            <i class="bi bi-hourglass-split"></i>
                                        @else
                                            <i class="bi bi-x-circle"></i>
                                        @endif
                                    </div>
                                    <div><h6 class="mb-1">Transfer</h6><small>{{ $deposit->created_at->format('M d, Y') }}</small></div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-success">+{{ currency($deposit->amount) }}</div>
                                    <span class="badge @if($deposit->status == 'completed') bg-success @elseif($deposit->status == 'pending') bg-warning @else bg-secondary @endif">{{ ucfirst($deposit->status) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state py-5"><i class="bi bi-inbox"></i><p>No deposits yet</p></div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Actions -->
        <div class="card modern-card mb-4">
            <div class="card-header modern-header"><h5 class="mb-0"><i class="bi bi-lightning-fill"></i> Quick Actions</h5></div>
            <div class="card-body">
                <a href="#" class="action-btn mb-3">
                    <div class="action-icon"><i class="bi bi-plus-circle"></i></div>
                    <div><h6>New Deposit</h6><small>Add funds</small></div>
                </a>
                <a href="#" class="action-btn mb-3">
                    <div class="action-icon"><i class="bi bi-arrow-up-circle"></i></div>
                    <div><h6>Withdraw</h6><small>Withdraw earnings</small></div>
                </a>
                <a href="#" class="action-btn">
                    <div class="action-icon"><i class="bi bi-file-earmark-text"></i></div>
                    <div><h6>History</h6><small>Full history</small></div>
                </a>
            </div>
        </div>

        <!-- Tips -->
        <div class="card modern-card tips-card mb-4">
            <div class="card-header modern-header"><h5 class="mb-0"><i class="bi bi-shield-check"></i> Security</h5></div>
            <div class="card-body">
                <div class="tip"><div class="tip-num">1</div><div><strong>SSL Encrypted</strong><p>All payments are secured</p></div></div>
                <div class="tip"><div class="tip-num">2</div><div><strong>Instant Approval</strong><p>Gateway deposits instant</p></div></div>
                <div class="tip"><div class="tip-num">3</div><div><strong>24h Verification</strong><p>Manual deposits verified</p></div></div>
            </div>
        </div>

        <!-- Info -->
        <div class="card modern-card">
            <div class="card-header modern-header"><h5 class="mb-0"><i class="bi bi-info-circle"></i> Payment Methods</h5></div>
            <div class="card-body">
                <div class="info-item"><h6><i class="bi bi-lightning-charge"></i> Instant</h6><p>Auto-approved within seconds</p></div>
                <div class="info-item"><h6><i class="bi bi-hourglass-split"></i> Manual</h6><p>Admin verification required</p></div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
:root { --primary: var(--primary-color, #667EEA); --primary-dark: var(--secondary-color, #764BA2); --success: var(--success-color, #10B981); --success-dark: #059669; --warning: var(--accent-color, #F59E0B); --danger: #DC2626; --info: #3B82F6; --light-bg: #F9FAFB; --border: #E5E7EB; --text: #1F2937; --text-secondary: #6B7280; --text-light: #9CA3AF; }

.wallet-hero { margin: -2rem -2rem 3rem -2rem; padding: 3rem 2rem; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); position: relative; }
.wallet-hero::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100"><defs><pattern id="g" width="20" height="20"><path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(255,255,255,.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23g)"/></svg>'); opacity: .5; }
.hero-content { position: relative; z-index: 1; }

.stat-card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(0,0,0,.08); transition: all .3s; display: flex; gap: 1.25rem; align-items: center; }
.stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12); }
.stat-icon { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; flex-shrink: 0; }
.balance-icon { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; }
.commission-icon { background: linear-gradient(135deg, var(--success) 0%, var(--success-dark) 100%); color: white; }
.deposit-icon { background: linear-gradient(135deg, var(--info) 0%, #1E40AF 100%); color: white; }
.pending-icon { background: linear-gradient(135deg, var(--warning) 0%, #D97706 100%); color: white; }

.stat-body { flex: 1; }
.stat-label { font-size: 0.85rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 0.5rem; font-weight: 600; }
.stat-value { font-size: 1.75rem; font-weight: 700; color: var(--text); margin-bottom: 0.25rem; }
.stat-hint { color: var(--text-light); font-size: 0.8rem; }

.modern-card { border: none; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,.06); transition: all .3s; }
.modern-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,.1); }

.modern-header { background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); border: none; padding: 1.5rem; border-bottom: 1px solid var(--border); }
.header-flex { display: flex; align-items: center; gap: 1rem; }
.header-icon-circle { width: 50px; height: 50px; border-radius: 12px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; }
.modern-header h5, .modern-header h6 { color: var(--text); font-weight: 700; margin-bottom: 0.25rem; }
.modern-header p { font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0; }

.form-group { margin-bottom: 1.5rem; }
.form-label { color: var(--text); margin-bottom: 0.75rem; font-weight: 600; display: flex; align-items: center; gap: 0.5rem; }
.form-label i { color: var(--primary); }
.form-control { border-color: var(--border); padding: 0.75rem 1rem; transition: all .3s; }
.form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1); }
.form-text { color: var(--text-secondary); margin-top: 0.5rem; display: flex; align-items: center; gap: 0.5rem; }

.methods-wrapper { background: var(--light-bg); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; }
.methods-group { margin-bottom: 2rem; }
.methods-group:last-child { margin-bottom: 0; }
.methods-group-header { display: flex; align-items: center; gap: 0.75rem; font-size: 0.9rem; font-weight: 600; color: var(--text-secondary); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border); }
.methods-group-header i { color: var(--primary); font-size: 1.1rem; }
.methods-grid { display: grid; gap: 1rem; }

.method-card { position: relative; cursor: pointer; margin: 0; }
.method-radio { position: absolute; opacity: 0; }
.method-card-content { display: flex; align-items: center; gap: 1rem; padding: 1.25rem; background: white; border: 2px solid var(--border); border-radius: 12px; transition: all .3s; }
.method-radio:checked + .method-card-content { border-color: var(--primary); background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%); box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15); transform: translateX(4px); }
.method-card-content:hover { border-color: var(--primary); background: var(--light-bg); }

.method-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; }
.method-info { flex: 1; }
.method-info h6 { color: var(--text); font-weight: 600; margin-bottom: 0.25rem; font-size: 0.95rem; }
.method-info small { color: var(--text-secondary); font-size: 0.8rem; }

.bg-success-subtle { background: #D1FAE5 !important; color: var(--success-dark) !important; }
.bg-warning-subtle { background: #FEF3C7 !important; color: #D97706 !important; }

.upload-area { border: 2px dashed var(--border); border-radius: 12px; padding: 2rem; text-align: center; cursor: pointer; transition: all .3s; background: var(--light-bg); display: flex; flex-direction: column; align-items: center; gap: 0.75rem; }
.upload-area:hover { border-color: var(--primary); background: rgba(102, 126, 234, 0.03); }
.upload-area i { font-size: 2.5rem; color: var(--text-light); }
.upload-area p { margin: 0; color: var(--text); font-weight: 600; }
.upload-area small { color: var(--text-secondary); font-size: 0.85rem; }

.alert-custom { border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem; display: flex; gap: 1rem; }
.alert-info-custom { background: #EFF6FF; border: 1px solid #BFDBFE; color: #1E40AF; }
.alert-icon { flex-shrink: 0; font-size: 1.25rem; }
.alert-content strong { display: block; margin-bottom: 0.25rem; }
.alert-content p { margin: 0; font-size: 0.9rem; }

.transactions-list { }
.transaction-item { display: flex; justify-content: space-between; align-items: center; padding: 1.25rem; border-bottom: 1px solid var(--border); transition: all .3s; }
.transaction-item:last-child { border-bottom: none; }
.transaction-item:hover { background: var(--light-bg); }
.transaction-left { display: flex; align-items: center; gap: 1rem; flex: 1; }
.transaction-icon { width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0; }
.transaction-item .bi-check-circle { background: #D1FAE5; color: var(--success-dark); }
.transaction-item .bi-hourglass-split { background: #FEF3C7; color: #D97706; }
.transaction-item .bi-x-circle { background: #FEE2E2; color: var(--danger); }

.empty-state { display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; color: var(--text-secondary); }
.empty-state i { font-size: 3rem; color: var(--text-light); margin-bottom: 1rem; opacity: 0.5; }
.empty-state p { font-weight: 600; color: var(--text); margin-bottom: 0.25rem; }

.action-btn { display: flex; align-items: center; gap: 1rem; padding: 1.25rem; background: var(--light-bg); border-radius: 12px; text-decoration: none; color: inherit; transition: all .3s; border: 1px solid var(--border); }
.action-btn:hover { background: white; border-color: var(--primary); transform: translateX(4px); }
.action-icon { width: 45px; height: 45px; border-radius: 10px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0; }
.action-btn h6 { color: var(--text); font-weight: 600; margin-bottom: 0.25rem; font-size: 0.95rem; }
.action-btn small { color: var(--text-secondary); font-size: 0.8rem; }

.tips-card { background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 100%); border: 1px solid #BFDBFE; }
.tip { display: flex; gap: 1rem; padding-bottom: 1.5rem; margin-bottom: 1.5rem; border-bottom: 1px rgba(191, 219, 254, 0.5) solid; }
.tip:last-child { border-bottom: none; padding-bottom: 0; margin-bottom: 0; }
.tip-num { width: 35px; height: 35px; border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; }
.tip strong { color: var(--text); display: block; margin-bottom: 0.25rem; }
.tip p { color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 0; }

.info-item { padding-bottom: 1.5rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border); }
.info-item:last-child { border-bottom: none; padding-bottom: 0; margin-bottom: 0; }
.info-item h6 { color: var(--text); font-weight: 600; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem; }
.info-item h6 i { color: var(--primary); }
.info-item p { color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 0; }

/* Manual Payment Details Styles */
.manual-details-card { background: linear-gradient(135deg, #FEF3C7 0%, #FEE2E2 100%); border-radius: 12px; margin-bottom: 1.5rem; }
.details-header { display: flex; align-items: center; gap: 0.5rem; color: #D97706; font-weight: 600; }
.details-header i { font-size: 1.25rem; }

.payment-instructions { }
.instruction-item { margin-bottom: 1.75rem; padding: 1.25rem; background: white; border-radius: 10px; border-left: 4px solid #F59E0B; }
.instruction-item:last-child { margin-bottom: 0; }
.instruction-label { display: flex; align-items: center; gap: 0.5rem; font-weight: 600; color: var(--text); margin-bottom: 0.75rem; font-size: 0.95rem; }
.instruction-label i { color: #F59E0B; font-size: 1.1rem; }
.instruction-content { color: var(--text-secondary); line-height: 1.6; white-space: pre-line; }

.details-box { background: #FFFBEB; border: 1px solid #FEE2E2; border-radius: 8px; padding: 1rem; font-family: 'Courier New', monospace; color: #654321; line-height: 1.6; white-space: pre-line; }

.btn { border-radius: 10px; font-weight: 600; transition: all .3s; border: none; }
.btn-primary { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); }
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3); }
.btn-outline-danger { color: var(--danger); border: 1px solid #FCA5A5; }
.btn-outline-danger:hover { background: #FEE2E2; border-color: var(--danger); }

.badge { padding: 0.4rem 0.75rem; font-size: 0.75rem; font-weight: 600; border-radius: 6px; }
.badge.bg-success { background: #D1FAE5 !important; color: var(--success-dark) !important; }
.badge.bg-warning { background: #FEF3C7 !important; color: #D97706 !important; }

@media (max-width: 768px) {
    .wallet-hero { margin: -2rem -1rem 2rem -1rem; padding: 2rem 1rem; }
    .stat-card { flex-direction: column; text-align: center; }
    .stat-value { font-size: 1.5rem; }
    .methods-grid { grid-template-columns: 1fr; }
    .transaction-item { flex-direction: column; align-items: flex-start; }
}
</style>
@endpush

@push('scripts')
<script>
// Manual payment methods data
const manualPaymentMethods = {
    @foreach($manualPaymentMethods as $method)
    '{{ $method->id }}': {
        name: '{{ $method->name }}',
        type: '{{ $method->type }}',
        description: '{{ addslashes($method->description ?? '') }}',
        instructions: '{{ addslashes($method->instructions ?? '') }}',
        // Bank details
        account_holder: '{{ addslashes($method->account_holder ?? '') }}',
        account_number: '{{ addslashes($method->account_number ?? '') }}',
        bank_name: '{{ addslashes($method->bank_name ?? '') }}',
        bank_code: '{{ addslashes($method->bank_code ?? '') }}',
        ifsc_code: '{{ addslashes($method->ifsc_code ?? '') }}',
        swift_code: '{{ addslashes($method->swift_code ?? '') }}',
        routing_number: '{{ addslashes($method->routing_number ?? '') }}',
        // Crypto details
        crypto_currency: '{{ addslashes($method->crypto_currency ?? '') }}',
        crypto_address: '{{ addslashes($method->crypto_address ?? '') }}',
        // Mobile money details
        momo_provider: '{{ addslashes($method->momo_provider ?? '') }}',
        momo_number: '{{ addslashes($method->momo_number ?? '') }}',
    },
    @endforeach
};

function formatAccountDetails(method) {
    let details = '';
    
    if (method.type === 'bank') {
        if (method.bank_name) details += `Bank: ${method.bank_name}\n`;
        if (method.account_holder) details += `Account Holder: ${method.account_holder}\n`;
        if (method.account_number) details += `Account Number: ${method.account_number}\n`;
        if (method.bank_code) details += `Bank Code: ${method.bank_code}\n`;
        if (method.routing_number) details += `Routing Number: ${method.routing_number}\n`;
        if (method.ifsc_code) details += `IFSC Code: ${method.ifsc_code}\n`;
        if (method.swift_code) details += `SWIFT Code: ${method.swift_code}\n`;
    } else if (method.type === 'crypto') {
        if (method.crypto_currency) details += `Cryptocurrency: ${method.crypto_currency}\n`;
        if (method.crypto_address) details += `Wallet Address:\n${method.crypto_address}`;
    } else if (method.type === 'momo') {
        if (method.momo_provider) details += `Provider: ${method.momo_provider}\n`;
        if (method.momo_number) details += `Phone Number: ${method.momo_number}`;
    }
    
    return details.trim();
}

function togglePaymentProofField() {
    const selected = document.querySelector('input[name="payment_method"]:checked')?.value;
    const proofSection = document.getElementById('payment-proof-section');
    const detailsSection = document.getElementById('manual-payment-details');
    
    if (selected && selected.startsWith('manual_')) {
        const methodId = selected.replace('manual_', '');
        const method = manualPaymentMethods[methodId];
        
        // Show details
        if (method) {
            const accountDetails = formatAccountDetails(method);
            let detailsHtml = `
                <div class="instruction-item">
                    <div class="instruction-label"><i class="bi bi-list-check"></i> Instructions</div>
                    <div class="instruction-content">${method.instructions || 'No instructions provided'}</div>
                </div>
            `;
            
            if (accountDetails) {
                detailsHtml += `
                <div class="instruction-item">
                    <div class="instruction-label"><i class="bi bi-bank"></i> Payment Details</div>
                    <div class="instruction-content">
                        <div class="details-box">
                            ${accountDetails.split('\n').join('<br>')}
                        </div>
                    </div>
                </div>
                `;
            }
            
            document.getElementById('payment-instructions').innerHTML = detailsHtml;
            detailsSection.style.display = 'block';
        }
        
        proofSection.style.display = 'block';
        detailsSection.scrollIntoView({ behavior: 'smooth' });
    } else {
        proofSection.style.display = 'none';
        detailsSection.style.display = 'none';
        clearPaymentProof();
    }
}

function triggerFileInput() {
    document.getElementById('payment_proof').click();
}

function handleFileSelect(input) {
    const preview = document.getElementById('proof-preview');
    const content = document.getElementById('proof-preview-content');
    if (input.files?.[0]) {
        const file = input.files[0];
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => {
                content.innerHTML = '<img src="' + e.target.result + '" style="max-height: 250px; border-radius: 8px;">';
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else if (file.type === 'application/pdf') {
            content.innerHTML = '<div style="text-align: center;"><i class="bi bi-file-pdf" style="font-size: 2.5rem; color: #ef4444; display: block; margin-bottom: 0.5rem;"></i><strong>' + file.name + '</strong></div>';
            preview.style.display = 'block';
        }
    }
}

function clearPaymentProof() {
    document.getElementById('payment_proof').value = '';
    document.getElementById('proof-preview').style.display = 'none';
}

document.getElementById('depositForm')?.addEventListener('submit', function(e) {
    const amount = parseFloat(document.getElementById('amountInput').value);
    if (isNaN(amount) || amount < 10) {
        e.preventDefault();
        return;
    }
    const method = document.querySelector('input[name="payment_method"]:checked');
    if (method?.value.startsWith('manual_')) {
        if (!document.getElementById('payment_proof').files.length) {
            e.preventDefault();
        }
    }
});

const uploadArea = document.querySelector('.upload-area');
if (uploadArea) {
    uploadArea.addEventListener('dragover', e => e.preventDefault());
    uploadArea.addEventListener('drop', e => {
        e.preventDefault();
        document.getElementById('payment_proof').files = e.dataTransfer.files;
        document.getElementById('payment_proof').dispatchEvent(new Event('change', { bubbles: true }));
    });
}
</script>
@endpush

@endsection
