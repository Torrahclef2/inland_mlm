@extends('layouts.user')

@section('title', 'Genealogy')
@section('page-title', 'Genealogy Tree')

@section('content')
<!-- Tree Stats Overview -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);">
                <i class="bi bi-diagram-3"></i>
            </div>
            <div class="stat-details">
                <h3>{{ $referrals->count() }}</h3>
                <p>Direct Referrals</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);">
                <i class="bi bi-arrow-left-circle"></i>
            </div>
            <div class="stat-details">
                <h3>{{ auth('web')->user()->left_count ?? 0 }}</h3>
                <p>Left Leg</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%);">
                <i class="bi bi-arrow-right-circle"></i>
            </div>
            <div class="stat-details">
                <h3>{{ auth('web')->user()->right_count ?? 0 }}</h3>
                <p>Right Leg</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-details">
                <h3>{{ (auth('web')->user()->left_count ?? 0) + (auth('web')->user()->right_count ?? 0) }}</h3>
                <p>Total Network</p>
            </div>
        </div>
    </div>
</div>

<!-- Binary Tree Visualization -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-1">Binary Tree Structure</h5>
            <small class="text-muted">Interactive network visualization</small>
        </div>
        <div class="tree-controls">
            <button class="btn btn-sm btn-primary" id="expandAll">
                <i class="bi bi-arrows-expand"></i> Expand
            </button>
            <button class="btn btn-sm btn-outline-primary" id="collapseAll">
                <i class="bi bi-arrows-collapse"></i> Collapse
            </button>
            <button class="btn btn-sm btn-outline-primary" id="zoomIn">
                <i class="bi bi-zoom-in"></i>
            </button>
            <button class="btn btn-sm btn-outline-primary" id="zoomOut">
                <i class="bi bi-zoom-out"></i>
            </button>
            <button class="btn btn-sm btn-outline-secondary" id="resetZoom">
                <i class="bi bi-arrow-clockwise"></i>
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        @if($tree)
        <div class="tree-wrapper" id="treeWrapper">
            <div class="tree-viewport">
                <div class="tree-container" id="treeContainer">
                    <div class="tree-root">
                        @include('user.partials.tree-node', ['node' => $tree, 'level' => 0])
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-diagram-3"></i>
            </div>
            <h5 class="mt-3">No Network Yet</h5>
            <p class="text-muted">Start building your binary tree by inviting members</p>
            <button class="btn btn-primary mt-3">
                <i class="bi bi-share"></i> Share Referral Link
            </button>
        </div>
        @endif
    </div>
</div>

<!-- Direct Referrals -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Direct Referrals</h5>
        <span class="badge badge-primary">{{ $referrals->count() }} Members</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Package</th>
                        <th>Position</th>
                        <th>Network Size</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($referrals as $referral)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="member-avatar">
                                    {{ strtoupper(substr($referral->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $referral->name }}</div>
                                    <small class="text-muted">{{ $referral->username }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($referral->package)
                                <span class="badge badge-light">
                                    {{ $referral->package->name }}
                                </span>
                            @else
                                <span class="badge badge-secondary">
                                    No Package
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($referral->position == 'left')
                                <span class="badge badge-primary">
                                    <i class="bi bi-arrow-left"></i> Left
                                </span>
                            @elseif($referral->position == 'right')
                                <span class="badge badge-success">
                                    <i class="bi bi-arrow-right"></i> Right
                                </span>
                            @else
                                <span class="badge badge-secondary">N/A</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">
                                L: {{ $referral->left_count ?? 0 }} | R: {{ $referral->right_count ?? 0 }}
                            </small>
                        </td>
                        <td>
                            @if($referral->is_active)
                                <span class="status-badge status-success">
                                    <i class="bi bi-check-circle"></i> Active
                                </span>
                            @else
                                <span class="status-badge status-danger">
                                    <i class="bi bi-x-circle"></i> Inactive
                                </span>
                            @endif
                        </td>
                        <td>{{ $referral->created_at->format('M d, Y') }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" title="View Details" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#memberModal{{ $referral->id }}">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Member Details Modal -->
                    <div class="modal fade" id="memberModal{{ $referral->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="bi bi-person-circle me-2"></i>Member Details
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="text-center mb-4">
                                        @if($referral->avatar)
                                            <img src="{{ asset('public/'.$referral->avatar) }}" alt="{{ $referral->name }}" 
                                                 class="modal-avatar mb-3">
                                        @else
                                            <div class="modal-avatar mb-3">
                                                {{ strtoupper(substr($referral->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <h4 class="mb-1">{{ $referral->name }}</h4>
                                        <p class="text-muted">{{ '@' . $referral->username }}</p>
                                    </div>
                                    
                                    <div class="member-info-grid">
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="bi bi-envelope me-2"></i>Email
                                            </div>
                                            <div class="info-value">{{ $referral->email }}</div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="bi bi-box-seam me-2"></i>Package
                                            </div>
                                            <div class="info-value">
                                                @if($referral->package)
                                                    <span class="badge badge-light">{{ $referral->package->name }}</span>
                                                @else
                                                    <span class="badge badge-secondary">No Package</span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="bi bi-diagram-3 me-2"></i>Position
                                            </div>
                                            <div class="info-value">
                                                @if($referral->position == 'left')
                                                    <span class="badge badge-primary">
                                                        <i class="bi bi-arrow-left"></i> Left Leg
                                                    </span>
                                                @elseif($referral->position == 'right')
                                                    <span class="badge badge-success">
                                                        <i class="bi bi-arrow-right"></i> Right Leg
                                                    </span>
                                                @else
                                                    <span class="badge badge-secondary">Not Placed</span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="bi bi-calendar-event me-2"></i>Joined Date
                                            </div>
                                            <div class="info-value">{{ $referral->created_at->format('M d, Y') }}</div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="bi bi-check-circle me-2"></i>Status
                                            </div>
                                            <div class="info-value">
                                                @if($referral->is_active)
                                                    <span class="status-badge status-success">
                                                        <i class="bi bi-check-circle"></i> Active
                                                    </span>
                                                @else
                                                    <span class="status-badge status-danger">
                                                        <i class="bi bi-x-circle"></i> Inactive
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="info-item">
                                            <div class="info-label">
                                                <i class="bi bi-people me-2"></i>Network Size
                                            </div>
                                            <div class="info-value">
                                                <div class="d-flex gap-3">
                                                    <div>
                                                        <small class="text-muted">Left:</small>
                                                        <strong class="text-primary">{{ $referral->left_count ?? 0 }}</strong>
                                                    </div>
                                                    <div>
                                                        <small class="text-muted">Right:</small>
                                                        <strong class="text-success">{{ $referral->right_count ?? 0 }}</strong>
                                                    </div>
                                                    <div>
                                                        <small class="text-muted">Total:</small>
                                                        <strong>{{ ($referral->left_count ?? 0) + ($referral->right_count ?? 0) }}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 2rem; color: var(--gray-light);"></i>
                            <p class="text-muted mt-2 mb-0">No direct referrals yet</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('styles')
<style>
/* ========== Tree Wrapper & Container ========== */
.tree-wrapper {
    width: 100%;
    background: linear-gradient(135deg, #667EEA10 0%, #764BA210 100%);
    position: relative;
    overflow: hidden;
}

.tree-viewport {
    overflow: auto;
    padding: 3rem 2rem;
    min-height: 600px;
    max-height: 800px;
}

.tree-viewport::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.tree-viewport::-webkit-scrollbar-track {
    background: var(--light);
    border-radius: 10px;
}

.tree-viewport::-webkit-scrollbar-thumb {
    background: var(--gray-light);
    border-radius: 10px;
}

.tree-viewport::-webkit-scrollbar-thumb:hover {
    background: var(--gray);
}

.tree-container {
    display: table;
    margin: 0 auto;
    transform-origin: center top;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.tree-root {
    display: table-cell;
    vertical-align: top;
}

/* ========== Tree Node Structure ========== */
.tree-node {
    position: relative;
    display: inline-block;
    text-align: center;
    padding: 0;
}

.tree-node-wrapper {
    display: inline-block;
    position: relative;
    padding: 0 0.75rem;
}

.tree-node-content {
    display: inline-block;
    position: relative;
    padding: 1.25rem 1.5rem;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    border: 2px solid transparent;
    min-width: 200px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, #E0E7FF, #DBEAFE) border-box;
}

.tree-node-content:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    border-color: var(--primary-color);
}

.tree-node-active {
    background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, var(--success-color), var(--primary-color)) border-box;
    border-color: transparent;
}

.tree-node-active::after {
    content: '';
    position: absolute;
    top: -4px;
    right: -4px;
    width: 24px;
    height: 24px;
    background: linear-gradient(135deg, var(--success-color), var(--primary-color));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.tree-node-active::before {
    content: '✓';
    position: absolute;
    top: -4px;
    right: -4px;
    width: 24px;
    height: 24px;
    color: white;
    font-weight: 700;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1;
}

/* ========== Tree Lines ========== */
.tree-children {
    position: relative;
    display: table;
    margin: 2.5rem auto 0;
}

.tree-children::before {
    content: '';
    position: absolute;
    top: -2.5rem;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 2.5rem;
    background: linear-gradient(to bottom, var(--primary-color), var(--gray-light));
}

.tree-child {
    position: relative;
    display: table-cell;
    vertical-align: top;
    padding: 0 1.5rem;
}

.tree-child::before {
    content: '';
    position: absolute;
    top: -2.5rem;
    right: 50%;
    width: 50%;
    height: 2.5rem;
    border-top: 2px solid var(--gray-light);
    border-right: 2px solid var(--gray-light);
    border-radius: 0 8px 0 0;
}

.tree-child:first-child::before {
    right: auto;
    left: 50%;
    border-right: none;
    border-left: 2px solid var(--gray-light);
    border-radius: 8px 0 0 0;
}

.tree-child:only-child::before {
    display: none;
}

/* ========== Node Content Styling ========== */
.node-header {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
}

.node-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.125rem;
    box-shadow: 0 4px 6px rgba(79, 70, 229, 0.3);
}

.node-info {
    text-align: left;
}

.node-name {
    font-weight: 700;
    font-size: 0.9375rem;
    color: var(--dark);
    margin: 0;
    line-height: 1.3;
}

.node-username {
    font-size: 0.75rem;
    color: var(--gray);
    margin: 0;
}

.node-package {
    display: inline-block;
    padding: 0.375rem 0.875rem;
    background: linear-gradient(135deg, #EEF2FF, #E0E7FF);
    color: var(--primary-color);
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    margin: 0.5rem 0;
    border: 1px solid #C7D2FE;
}

.node-position {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.position-left {
    background: linear-gradient(135deg, #DBEAFE, #BFDBFE);
    color: #1E40AF;
}

.position-right {
    background: linear-gradient(135deg, #D1FAE5, #A7F3D0);
    color: #065F46;
}

.node-stats {
    display: flex;
    justify-content: space-around;
    gap: 1rem;
    margin-top: 0.875rem;
    padding-top: 0.875rem;
    border-top: 2px solid var(--light);
}

.node-stat {
    text-align: center;
    flex: 1;
}

.node-stat-value {
    font-weight: 800;
    font-size: 1.25rem;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
}

.node-stat-label {
    font-size: 0.65rem;
    color: var(--gray);
    text-transform: uppercase;
    letter-spacing: 0.8px;
    font-weight: 600;
    margin-top: 0.25rem;
}

/* ========== Empty Position ========== */
.empty-position {
    background: linear-gradient(135deg, #F8FAFC, #F1F5F9);
    border: 2px dashed var(--gray-light) !important;
    padding: 1.75rem 1.25rem;
    min-height: 140px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.empty-position:hover {
    background: linear-gradient(135deg, #EEF2FF, #E0E7FF);
    border-color: var(--primary-color) !important;
    border-style: dashed !important;
    transform: translateY(-2px);
}

.empty-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: white;
    border: 2px dashed var(--gray-light);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.5rem;
}

.empty-position i {
    font-size: 1.5rem;
    color: var(--gray-light);
}

.empty-position small {
    color: var(--gray);
    font-size: 0.75rem;
    font-weight: 600;
}

.empty-position:hover i {
    color: var(--primary-color);
}

/* ========== Member Avatar ========== */
.member-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.875rem;
    flex-shrink: 0;
}

/* ========== Data Table Styling ========== */
.data-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.data-table thead th {
    background: var(--light);
    padding: 1rem;
    font-weight: 600;
    font-size: 0.8125rem;
    color: var(--dark);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid var(--gray-light);
    white-space: nowrap;
}

.data-table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid var(--light);
    font-size: 0.875rem;
}

.data-table tbody tr:hover {
    background: var(--light);
}

.data-table tbody tr:last-child td {
    border-bottom: none;
}

/* Table Column Widths */
.data-table th:nth-child(1),
.data-table td:nth-child(1) {
    min-width: 200px;
}

.data-table th:nth-child(2),
.data-table td:nth-child(2) {
    min-width: 120px;
}

.data-table th:nth-child(3),
.data-table td:nth-child(3) {
    min-width: 100px;
    text-align: center;
}

.data-table th:nth-child(4),
.data-table td:nth-child(4) {
    min-width: 120px;
}

.data-table th:nth-child(5),
.data-table td:nth-child(5) {
    min-width: 100px;
}

.data-table th:nth-child(6),
.data-table td:nth-child(6) {
    min-width: 100px;
}

.data-table th:nth-child(7),
.data-table td:nth-child(7) {
    min-width: 80px;
    text-align: center;
}

/* ========== Tree Controls ========== */
.tree-controls {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

/* ========== Empty State ========== */
.empty-state {
    text-align: center;
    padding: 5rem 2rem;
}

.empty-state .empty-icon {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, #EEF2FF, #E0E7FF);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
}

.empty-state .empty-icon i {
    font-size: 3.5rem;
    color: var(--primary-color);
}

/* ========== Responsive Design ========== */
@media (max-width: 768px) {
    .tree-viewport {
        padding: 2rem 1rem;
    }
    
    .tree-child {
        padding: 0 0.75rem;
    }
    
    .tree-node-content {
        min-width: 160px;
        padding: 1rem 1.25rem;
    }
    
    .node-avatar {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .tree-controls {
        flex-wrap: wrap;
    }
    
    .tree-controls .btn {
        font-size: 0.75rem;
        padding: 0.375rem 0.75rem;
    }
}

/* ========== Animations ========== */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.tree-node {
    animation: fadeInUp 0.5s ease-out backwards;
}

.tree-node:nth-child(1) { animation-delay: 0.1s; }
.tree-node:nth-child(2) { animation-delay: 0.2s; }
.tree-node:nth-child(3) { animation-delay: 0.3s; }

/* ========== Member Details Modal ========== */
.modal-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 2.5rem;
    box-shadow: 0 8px 16px rgba(79, 70, 229, 0.3);
    object-fit: cover;
}

.member-info-grid {
    display: grid;
    gap: 1.25rem;
}

.info-item {
    padding: 1rem;
    background: var(--light);
    border-radius: 8px;
    border-left: 3px solid var(--primary-color);
}

.info-label {
    font-size: 0.8125rem;
    color: var(--gray);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.info-value {
    font-size: 0.9375rem;
    color: var(--dark);
    font-weight: 600;
}

.modal-header {
    background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
    border-bottom: 2px solid var(--gray-light);
}

.modal-footer {
    background: var(--light);
    border-top: 1px solid var(--gray-light);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentZoom = 1;
    const container = document.getElementById('treeContainer');
    const zoomStep = 0.15;
    const minZoom = 0.3;
    const maxZoom = 2;
    
    // Zoom In
    document.getElementById('zoomIn')?.addEventListener('click', function() {
        if (currentZoom < maxZoom) {
            currentZoom = Math.min(currentZoom + zoomStep, maxZoom);
            container.style.transform = `scale(${currentZoom})`;
        }
    });
    
    // Zoom Out
    document.getElementById('zoomOut')?.addEventListener('click', function() {
        if (currentZoom > minZoom) {
            currentZoom = Math.max(currentZoom - zoomStep, minZoom);
            container.style.transform = `scale(${currentZoom})`;
        }
    });
    
    // Reset Zoom
    document.getElementById('resetZoom')?.addEventListener('click', function() {
        currentZoom = 1;
        container.style.transform = 'scale(1)';
    });
    
    // Expand All
    document.getElementById('expandAll')?.addEventListener('click', function() {
        document.querySelectorAll('.tree-node').forEach(node => {
            node.style.display = 'inline-block';
        });
    });
    
    // Collapse All (show only first 2 levels)
    document.getElementById('collapseAll')?.addEventListener('click', function() {
        document.querySelectorAll('.tree-node').forEach((node, index) => {
            const level = parseInt(node.dataset.level || 0);
            if (level > 2) {
                node.style.display = 'none';
            }
        });
    });
    
    // Node Click to Show Details
    document.querySelectorAll('.tree-node-content:not(.empty-position)').forEach(node => {
        node.addEventListener('click', function(e) {
            e.stopPropagation();
            // Add active state
            document.querySelectorAll('.tree-node-content').forEach(n => n.classList.remove('selected'));
            this.classList.add('selected');
        });
    });
    
    // Drag to pan
    const viewport = document.querySelector('.tree-viewport');
    let isDragging = false;
    let startX, startY, scrollLeft, scrollTop;
    
    viewport?.addEventListener('mousedown', function(e) {
        if (e.target === viewport || e.target.closest('.tree-container')) {
            isDragging = true;
            startX = e.pageX - viewport.offsetLeft;
            startY = e.pageY - viewport.offsetTop;
            scrollLeft = viewport.scrollLeft;
            scrollTop = viewport.scrollTop;
            viewport.style.cursor = 'grabbing';
        }
    });
    
    viewport?.addEventListener('mouseleave', function() {
        isDragging = false;
        viewport.style.cursor = 'default';
    });
    
    viewport?.addEventListener('mouseup', function() {
        isDragging = false;
        viewport.style.cursor = 'default';
    });
    
    viewport?.addEventListener('mousemove', function(e) {
        if (!isDragging) return;
        e.preventDefault();
        const x = e.pageX - viewport.offsetLeft;
        const y = e.pageY - viewport.offsetTop;
        const walkX = (x - startX) * 1.5;
        const walkY = (y - startY) * 1.5;
        viewport.scrollLeft = scrollLeft - walkX;
        viewport.scrollTop = scrollTop - walkY;
    });
    
    // Add tooltips
    document.querySelectorAll('.tree-node-content').forEach(node => {
        node.setAttribute('data-bs-toggle', 'tooltip');
        node.setAttribute('data-bs-placement', 'top');
    });
});
</script>
@endpush
@endsection
