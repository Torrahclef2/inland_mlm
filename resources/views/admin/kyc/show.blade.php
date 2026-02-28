@extends('layouts.admin')

@section('title', 'KYC Request - ' . $user->name)
@section('content')
<div class="page-header">
    <a href="{{ route('admin.kyc.index') }}" style="text-decoration: none; color: var(--primary-color); margin-bottom: 1rem; display: inline-block;">
        <i class="bi bi-arrow-left"></i> Back to KYC Management
    </a>
    <h1>KYC Request Review</h1>
</div>

<div class="page-content">
    <!-- Header with User Info -->
    <div class="kyc-header">
        <div class="kyc-header-info">
            <div class="kyc-user-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $user->name)[1] ?? '', 0, 1)) }}
            </div>
            <div class="kyc-user-details">
                <h2>{{ $user->name }}</h2>
                <div class="kyc-user-email">{{ $user->email }}</div>
                <span class="kyc-status-badge {{ strtolower($user->kyc_status ?? 'pending') }}">
                    {{ ucfirst($user->kyc_status ?? 'pending') }}
                </span>
                @if($user->kyc_submitted_at)
                <div class="submitted-date">
                    Submitted: {{ $user->kyc_submitted_at->format('M d, Y h:i A') }}
                </div>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="kyc-actions">
            @if($user->kyc_status !== 'verified')
            <form method="POST" action="{{ route('admin.kyc.approve', $user->id) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-large btn-success" onclick="return confirm('Approve this KYC request?')">
                    <i class="bi bi-check-circle"></i> Approve
                </button>
            </form>
            @endif
            @if($user->kyc_status !== 'rejected')
            <button type="button" class="btn-large btn-danger" onclick="openRejectModal()">
                <i class="bi bi-x-circle"></i> Reject
            </button>
            @endif
            <a href="{{ route('admin.kyc.index') }}" class="btn-large btn-secondary">
                <i class="bi bi-x"></i> Close
            </a>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Left: KYC Information -->
        <div>
            <!-- Personal Information -->
            <div class="kyc-info-section">
                <div class="kyc-section-title">Personal Information</div>

                <div class="kyc-field">
                    <label class="kyc-label">Full Name</label>
                    <div class="kyc-value">{{ $user->name }}</div>
                </div>

                <div class="kyc-field">
                    <label class="kyc-label">Email</label>
                    <div class="kyc-value">{{ $user->email }}</div>
                </div>

                <div class="kyc-field">
                    <label class="kyc-label">Date of Birth</label>
                    <div class="kyc-value">
                        @if($user->date_of_birth)
                            {{ \Carbon\Carbon::parse($user->date_of_birth)->format('M d, Y') }}
                        @else
                            Not provided
                        @endif
                    </div>
                </div>

                <div class="kyc-field">
                    <label class="kyc-label">Phone Number</label>
                    <div class="kyc-value">{{ $user->phone ?? 'Not provided' }}</div>
                </div>
            </div>

            <!-- Address Information -->
            <div class="kyc-info-section" style="margin-top: 1.5rem;">
                <div class="kyc-section-title">Address Information</div>

                <div class="kyc-field">
                    <label class="kyc-label">Country</label>
                    <div class="kyc-value">{{ $user->country ?? 'Not provided' }}</div>
                </div>

                <div class="kyc-field">
                    <label class="kyc-label">State/Province</label>
                    <div class="kyc-value">{{ $user->state ?? 'Not provided' }}</div>
                </div>

                <div class="kyc-field">
                    <label class="kyc-label">City</label>
                    <div class="kyc-value">{{ $user->city ?? 'Not provided' }}</div>
                </div>

                <div class="kyc-field">
                    <label class="kyc-label">Postal Code</label>
                    <div class="kyc-value">{{ $user->postal_code ?? 'Not provided' }}</div>
                </div>
            </div>

            <!-- Identification -->
            <div class="kyc-info-section" style="margin-top: 1.5rem;">
                <div class="kyc-section-title">Identification</div>

                <div class="kyc-field">
                    <label class="kyc-label">ID Type</label>
                    <div class="kyc-value">{{ $user->id_type ?? 'Not provided' }}</div>
                </div>

                <div class="kyc-field">
                    <label class="kyc-label">ID Number</label>
                    <div class="kyc-value">{{ $user->id_number ?? 'Not provided' }}</div>
                </div>

                @if($user->id_front_image)
                <div class="kyc-image-container">
                    <label class="kyc-label">ID Image</label>
                    <img src="{{ asset('public/' . $user->id_front_image) }}" alt="ID Front" class="kyc-image">
                </div>
                @endif

                {{-- @if($user->id_back_image)
                <div class="kyc-image-container">
                    <label class="kyc-label">ID Back Image</label>
                    <img src="{{ asset('storage/' . $user->id_back_image) }}" alt="ID Back" class="kyc-image">
                </div>
                @endif --}}

                {{-- @if($user->selfie_image)
                <div class="kyc-image-container">
                    <label class="kyc-label">Selfie with ID</label>
                    <img src="{{ asset('storage/' . $user->selfie_image) }}" alt="Selfie" class="kyc-image">
                </div>
                @endif --}}
            </div>
        </div>

        <!-- Right: Actions & Timeline -->
        <div>
            <!-- Request Additional Info -->
            @if($user->kyc_status === 'pending')
            <div class="kyc-info-section">
                <div class="kyc-section-title">Request Information</div>
                <form method="POST" action="{{ route('admin.kyc.request-info', $user->id) }}" class="request-info-form">
                    @csrf
                    <textarea name="message" placeholder="What information do you need from this user?" rows="4" required></textarea>
                    <button type="submit">Send Request</button>
                </form>
                <div class="notes-section">
                    <h4>💡 Note</h4>
                    <p>The user will receive a notification requesting additional information. This status will remain pending until they respond.</p>
                </div>
            </div>
            @endif

            <!-- Information Requests History -->
            @if($user->kycInfoRequests->count() > 0)
            <div class="kyc-info-section" style="margin-top: 1.5rem;">
                <div class="kyc-section-title">
                    <i class="bi bi-clock-history"></i> Information Requests History
                </div>
                <div class="requests-history">
                    @foreach($user->kycInfoRequests()->latest()->get() as $infoRequest)
                    <div class="request-item {{ $infoRequest->status }}">
                        <div class="request-header">
                            <div class="request-status">
                                <span class="status-badge {{ $infoRequest->status }}">
                                    {{ ucfirst($infoRequest->status) }}
                                </span>
                            </div>
                            <div class="request-date">
                                {{ $infoRequest->created_at->format('M d, Y h:i A') }}
                            </div>
                        </div>
                        <div class="request-message">
                            <strong>Admin Request:</strong>
                            <p>{{ $infoRequest->message }}</p>
                        </div>
                        @if($infoRequest->user_response)
                        <div class="request-response">
                            <strong>User Response:</strong>
                            <p>{{ $infoRequest->user_response }}</p>
                            <small>Responded: {{ $infoRequest->responded_at->format('M d, Y h:i A') }}</small>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Status Timeline -->
            <div class="kyc-info-section" style="margin-top: 1.5rem;">
                <div class="kyc-section-title">Status Timeline</div>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-date">{{ $user->created_at->format('M d, Y h:i A') }}</div>
                        <div class="timeline-text"><strong>Account Created</strong></div>
                    </div>

                    @if($user->kyc_submitted_at)
                    <div class="timeline-item">
                        <div class="timeline-date">{{ $user->kyc_submitted_at->format('M d, Y h:i A') }}</div>
                        <div class="timeline-text"><strong>KYC Submitted</strong></div>
                    </div>
                    @endif

                    @if($user->kyc_verified_at)
                    <div class="timeline-item">
                        <div class="timeline-date">{{ $user->kyc_verified_at->format('M d, Y h:i A') }}</div>
                        <div class="timeline-text"><strong>KYC Verified</strong> ✓</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="kyc-info-section" style="margin-top: 1.5rem;">
                <div class="kyc-section-title">Account Stats</div>
                <div class="kyc-field">
                    <label class="kyc-label">Member Since</label>
                    <div class="kyc-value">{{ $user->created_at->format('M d, Y') }}</div>
                </div>
                <div class="kyc-field">
                    <label class="kyc-label">Last Login</label>
                    <div class="kyc-value">
                        @if($user->last_login_at)
                            {{ $user->last_login_at->diffForHumans() }}
                        @else
                            Never
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="reject-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 1000;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 2rem; border-radius: 8px; width: 90%; max-width: 500px;">
        <h3 style="margin-top: 0;">Reject KYC Request</h3>
        <form method="POST" action="{{ route('admin.kyc.reject', $user->id) }}">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label for="reject-reason" style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Reason for Rejection</label>
                <textarea name="reason" id="reject-reason" rows="5" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 4px; font-family: inherit; box-sizing: border-box;" placeholder="Please provide a detailed reason for rejection. The user will see this message." required></textarea>
            </div>
            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                <button type="button" onclick="closeRejectModal()" style="padding: 0.75rem 1.5rem; border: 1px solid var(--border-color); background: white; border-radius: 4px; cursor: pointer; font-weight: 600;">Cancel</button>
                <button type="submit" style="padding: 0.75rem 1.5rem; background: var(--danger-color); color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">Reject</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal() {
        document.getElementById('reject-modal').style.display = 'block';
    }

    function closeRejectModal() {
        document.getElementById('reject-modal').style.display = 'none';
        document.getElementById('reject-reason').value = '';
    }

    // Close modal when clicking outside
    document.getElementById('reject-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectModal();
        }
    });
</script>

@endsection