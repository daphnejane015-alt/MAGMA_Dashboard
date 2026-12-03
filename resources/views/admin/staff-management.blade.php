@extends('layouts.admin')

@section('title', 'Staff Management - MAGMA Digital Workspace')
@section('header_title', 'Staff Management')

@section('breadcrumbs')
    <div class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>
    <div class="breadcrumb-item">Management</div>
    <div class="breadcrumb-item active">Staff Management</div>
@endsection

@section('content')
<div class="content-container">
    {{-- Pop-up Toast Message for 5 Seconds (Aligned with system pages) --}}
    @if(session('success'))
        @php
            $isDelete = \Illuminate\Support\Str::contains(session('success'), ['deleted', 'delete', 'Delete']);
        @endphp
        <div id="actionToast" class="toast-notification {{ $isDelete ? 'toast-delete' : '' }}" role="alert">
            <div class="toast-icon">
                @if($isDelete)
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                @else
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                @endif
            </div>
            <div class="toast-content">
                <div class="toast-title">{{ $isDelete ? 'Record Deleted' : 'Update Successful' }}</div>
                <div class="toast-msg">{{ session('success') }}</div>
            </div>
            <button type="button" class="toast-close" onclick="dismissToast()">&times;</button>
            <div class="toast-progress"></div>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div id="actionToast" class="toast-notification toast-delete" role="alert">
            <div class="toast-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
            </div>
            <div class="toast-content">
                <div class="toast-title">Action Warning</div>
                <div class="toast-msg">
                    {{ session('error') ?? $errors->first() }}
                </div>
            </div>
            <button type="button" class="toast-close" onclick="dismissToast()">&times;</button>
            <div class="toast-progress"></div>
        </div>
    @endif

    <!-- Quick Overview KPI Cards (Aligned with Student & Bill Management) -->
    <div class="kpi-stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
        <div class="kpi-stat-card">
            <div class="kpi-stat-icon icon-primary">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87"/>
                    <path d="M16 3.13a4 4 0 010 7.75"/>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div class="kpi-stat-value">{{ number_format($staffMembers->total()) }}</div>
                <div class="kpi-stat-label">Active Staff Accounts</div>
            </div>
        </div>

        <div class="kpi-stat-card kpi-card-brown">
            <div class="kpi-stat-icon icon-brown">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div class="kpi-stat-value">Admin</div>
                <div class="kpi-stat-label">Primary Access Role</div>
            </div>
        </div>

        <div class="kpi-stat-card kpi-card-warning">
            <div class="kpi-stat-icon icon-warning">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 14 14"></polyline>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div class="kpi-stat-value" style="color: #d97706;">{{ number_format($pendingBillCount ?? 0) }}</div>
                <div class="kpi-stat-label">Pending Balance (Bill)</div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Card (Aligned with system search bar) -->
    <div class="filter-panel-card">
        <form method="GET" action="{{ route('admin.staff') }}" class="filter-panel-top">
            <div class="search-box filter-panel-search">
                <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search staff by name, email, or role..." class="staff-search-input">
            </div>

            <div class="filter-panel-selectors">
                <select name="role" onchange="this.form.submit()" class="staff-role-filter-select" aria-label="Filter by staff role">
                    <option value="">All Staff Roles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="leader" {{ request('role') == 'leader' ? 'selected' : '' }}>Leader</option>
                </select>

                @if(request('search') || request('role'))
                    <a href="{{ route('admin.staff') }}" class="btn-pill-reset" title="Reset filters">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                            <path d="M3 3v5h5"/>
                        </svg>
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Action Button Row (Below Search Bar) -->
    <div class="table-actions-row" style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: 1.25rem;">
        <button type="button" class="btn-primary-custom" onclick="document.getElementById('addStaffModal').style.display='flex';" style="display: inline-flex; align-items: center; gap: 8px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Add New Staff
        </button>
    </div>

    <!-- Staff Members Table -->
    <div class="records-table-card">
        <div class="records-table-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h4 style="font-weight: 700; font-size: 1rem;">Staff Directory</h4>
            <span style="font-size: 0.8125rem; color: var(--gray-500);">Showing {{ $staffMembers->count() }} of {{ $staffMembers->total() }} member(s)</span>
        </div>
        <div class="table-responsive">
            <table class="custom-table table-bordered">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Staff Name</th>
                        <th>Email Address</th>
                        <th>Role / Permission</th>
                        <th>Account Status</th>
                        <th>Member Since</th>
                        <th style="text-align: center; width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staffMembers as $index => $staff)
                    @php
                        $staffPayload = [
                            'id' => $staff->id,
                            'name' => $staff->name,
                            'email' => $staff->email,
                            'phone_number' => $staff->phone_number ?? '-',
                            'role' => strtolower($staff->role ?? 'leader'),
                            'created_at' => $staff->created_at ? $staff->created_at->format('d/m/Y h:i A') : '-',
                        ];
                    @endphp
                    <tr>
                        <td>{{ $staffMembers->firstItem() ? ($staffMembers->firstItem() + $index) : ($index + 1) }}</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 34px; height: 34px; border-radius: 50%; background: var(--sceptre-red); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem; flex-shrink: 0;">
                                    {{ strtoupper(substr($staff->name, 0, 1)) }}
                                </div>
                                <div>
                                    <strong>{{ $staff->name }}</strong>
                                    @if(auth()->id() == $staff->id)
                                        <span style="font-size: 0.7rem; background: rgba(77, 14, 18, 0.12); color: var(--sceptre-red); padding: 1px 6px; border-radius: 4px; margin-left: 4px; font-weight: 600;">You</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $staff->email }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.staff.role', $staff->id) }}" style="margin: 0;">
                                @csrf
                                @method('PATCH')
                                <select name="role" onchange="this.form.submit()" class="staff-inline-role-select {{ ($staff->role ?? 'leader') === 'admin' ? 'is-admin' : 'is-leader' }}" aria-label="Change role for {{ $staff->name }}">
                                    <option value="admin" {{ ($staff->role ?? 'leader') === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="leader" {{ ($staff->role ?? 'leader') === 'leader' ? 'selected' : '' }}>Leader</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <span style="background: rgba(16, 185, 129, 0.1); color: #059669; font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.65rem; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;">
                                <span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981;"></span>
                                Active
                            </span>
                        </td>
                        <td>
                            <div>{{ $staff->created_at ? $staff->created_at->format('d/m/Y') : '-' }}</div>
                            <div style="font-size: 0.75rem; color: var(--gray-500);">{{ $staff->created_at ? $staff->created_at->format('h:i A') : '' }}</div>
                        </td>
                        <td class="col-actions" style="text-align: center; white-space: nowrap;">
                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                <!-- View Details -->
                                <button type="button" class="action-btn action-btn-view" onclick='openViewStaffModal(@json($staffPayload))' title="View Staff Details">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                                <!-- Edit Staff -->
                                <button type="button" class="action-btn action-btn-edit" onclick='openEditStaffModal(@json($staffPayload))' title="Edit Staff Details">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <!-- Delete Staff -->
                                <button type="button" class="action-btn action-btn-delete" onclick="openDeleteStaffModal({{ $staff->id }}, '{{ addslashes($staff->name) }}')" title="Delete Staff">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        <line x1="10" y1="11" x2="10" y2="17"></line>
                                        <line x1="14" y1="11" x2="14" y2="17"></line>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2.5rem; color: var(--gray-500);">
                            No staff members match the selected filter criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer" style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.25rem;">
            <div style="font-size: 0.8125rem; color: var(--gray-500);">
                Showing <strong>{{ $staffMembers->firstItem() ?? 0 }}</strong> to <strong>{{ $staffMembers->lastItem() ?? 0 }}</strong> of <strong>{{ $staffMembers->total() }}</strong> staff records
            </div>
            <div>
                {{ $staffMembers->links('pagination.default') }}
            </div>
        </div>
    </div>
</div>

<!-- Add Staff Modal (New staff always register as Leader) -->
<div id="addStaffModal" class="system-modal-backdrop" onclick="if(event.target === this) this.style.display='none';">
    <div class="system-modal-box">
        <div class="system-modal-header">
            <div class="system-modal-header-left">
                <div class="system-modal-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                </div>
                <div>
                    <h3 class="system-modal-title">Add New Staff</h3>
                    <p class="system-modal-subtitle">Create a new Leader account</p>
                </div>
            </div>
            <button type="button" class="system-modal-close" onclick="document.getElementById('addStaffModal').style.display='none';">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.staff.store') }}">
            @csrf
            <div class="system-modal-body" style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 600; margin-bottom: 0.35rem;">Staff Full Name <span style="color: #dc2626;">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Ahmad Firdaus" required style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 600; margin-bottom: 0.35rem;">Email Address <span style="color: #dc2626;">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="e.g. ahmad@magma.edu.my" required style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px;">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.85rem;">
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; margin-bottom: 0.35rem;">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" placeholder="e.g. 012-3456789" style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; margin-bottom: 0.35rem;">Assigned Role</label>
                        <input type="text" class="form-control" value="Leader" readonly style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px; opacity: 0.85; cursor: not-allowed;">
                    </div>
                </div>
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 600; margin-bottom: 0.35rem;">Initial Password (Min. 8 characters) <span style="color: #dc2626;">*</span></label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <input type="password" id="add_staff_password" name="password" class="form-control" placeholder="••••••••" required minlength="8" style="width: 100%; padding: 0.65rem 2.75rem 0.65rem 0.85rem; border-radius: 6px;">
                        <button type="button" class="password-toggle" data-target="add_staff_password" aria-label="Show password" aria-pressed="false">
                            <svg class="icon-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg class="icon-eye-closed" style="display: none;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="system-modal-footer">
                <button type="button" onclick="document.getElementById('addStaffModal').style.display='none';" class="btn-secondary-custom">Cancel</button>
                <button type="submit" class="btn-primary-custom">Save Staff</button>
            </div>
        </form>
    </div>
</div>

<!-- View Staff Details Modal -->
<div id="viewStaffModal" class="system-modal-backdrop" onclick="if(event.target === this) this.style.display='none';">
    <div class="system-modal-box">
        <div class="system-modal-header">
            <div class="system-modal-header-left">
                <div class="system-modal-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </div>
                <div>
                    <h3 class="system-modal-title">Staff Complete Details</h3>
                    <p class="system-modal-subtitle">Verified staff account information</p>
                </div>
            </div>
            <button type="button" class="system-modal-close" onclick="document.getElementById('viewStaffModal').style.display='none';">&times;</button>
        </div>

        <div class="system-modal-body">
            <div style="margin-bottom: 1.25rem;">
                <h4 class="system-modal-section-title">Personal & Contact Information</h4>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.85rem; font-size: 0.85rem;">
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Staff Full Name</span>
                        <strong id="view_staff_name" style="font-size: 0.95rem;">-</strong>
                    </div>
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Phone Number</span>
                        <span id="view_staff_phone" style="font-weight: 600;">-</span>
                    </div>
                    <div style="grid-column: span 2;">
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Email Address</span>
                        <span id="view_staff_email" style="font-weight: 500;">-</span>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="system-modal-section-title">Account & Role Details</h4>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.85rem; font-size: 0.85rem;">
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Role Permission</span>
                        <span id="view_staff_role" class="badge-program" style="display: inline-block; margin-top: 0.25rem;">-</span>
                    </div>
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Account Status</span>
                        <span style="background: rgba(16, 185, 129, 0.12); color: #059669; font-size: 0.75rem; font-weight: 600; padding: 0.2rem 0.55rem; border-radius: 4px; display: inline-block; margin-top: 0.25rem;">Active</span>
                    </div>
                    <div style="grid-column: span 2;">
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Member Since</span>
                        <span id="view_staff_created" style="font-weight: 600;">-</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="system-modal-footer">
            <button type="button" onclick="document.getElementById('viewStaffModal').style.display='none';" class="btn-secondary-custom">Close</button>
        </div>
    </div>
</div>

<!-- Edit Staff Modal -->
<div id="editStaffModal" class="system-modal-backdrop" onclick="if(event.target === this) this.style.display='none';">
    <div class="system-modal-box">
        <div class="system-modal-header">
            <div class="system-modal-header-left">
                <div class="system-modal-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="system-modal-title">Edit Staff Details</h3>
                    <p class="system-modal-subtitle">Update profile information or assign Admin/Leader role</p>
                </div>
            </div>
            <button type="button" class="system-modal-close" onclick="document.getElementById('editStaffModal').style.display='none';">&times;</button>
        </div>

        <form id="editStaffForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="system-modal-body" style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 600; margin-bottom: 0.35rem;">Staff Full Name <span style="color: #dc2626;">*</span></label>
                    <input type="text" id="edit_staff_name" name="name" class="form-control" required style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 600; margin-bottom: 0.35rem;">Email Address <span style="color: #dc2626;">*</span></label>
                    <input type="email" id="edit_staff_email" name="email" class="form-control" required style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px;">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.85rem;">
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; margin-bottom: 0.35rem;">Phone Number</label>
                        <input type="text" id="edit_staff_phone" name="phone_number" class="form-control" style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; margin-bottom: 0.35rem;">Role <span style="color: #dc2626;">*</span></label>
                        <select id="edit_staff_role" name="role" class="form-control" required style="width: 100%; padding: 0.65rem 0.85rem; border-radius: 6px;">
                            <option value="admin">Admin</option>
                            <option value="leader">Leader</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 600; margin-bottom: 0.35rem;">New Password (Optional)</label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <input type="password" id="edit_staff_password" name="password" class="form-control" placeholder="Leave blank to keep current password" minlength="8" style="width: 100%; padding: 0.65rem 2.75rem 0.65rem 0.85rem; border-radius: 6px;">
                        <button type="button" class="password-toggle" data-target="edit_staff_password" aria-label="Show password" aria-pressed="false">
                            <svg class="icon-eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg class="icon-eye-closed" style="display: none;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="system-modal-footer">
                <button type="button" onclick="document.getElementById('editStaffModal').style.display='none';" class="btn-secondary-custom">Cancel</button>
                <button type="submit" class="btn-primary-custom">Update Staff</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Staff Modal -->
<div id="deleteStaffModal" class="system-modal-backdrop" onclick="if(event.target === this) this.style.display='none';">
    <div class="system-modal-box is-compact" style="padding: 1.75rem; text-align: center;">
        <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(239, 68, 68, 0.12); color: #dc2626; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
        </div>
        <h3 style="font-size: 1.15rem; font-weight: 700; margin: 0 0 0.5rem;">Confirm Deletion</h3>
        <p style="font-size: 0.875rem; color: var(--gray-500); margin: 0 0 1.5rem;">
            Are you sure you want to delete <strong id="delete_staff_name"></strong>? This action cannot be undone.
        </p>
        <form id="deleteStaffForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div style="display: flex; justify-content: center; gap: 0.75rem;">
                <button type="button" onclick="document.getElementById('deleteStaffModal').style.display='none';" class="btn-secondary-custom">Cancel</button>
                <button type="submit" style="background: #dc2626; color: #ffffff; border: none; padding: 0.6rem 1.25rem; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 0.875rem;">Delete</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openViewStaffModal(staff) {
        document.getElementById('view_staff_name').textContent = staff.name || '-';
        document.getElementById('view_staff_email').textContent = staff.email || '-';
        document.getElementById('view_staff_phone').textContent = staff.phone_number && staff.phone_number !== '' ? staff.phone_number : '-';
        document.getElementById('view_staff_role').textContent = staff.role === 'admin' ? 'Admin' : 'Leader';
        document.getElementById('view_staff_created').textContent = staff.created_at || '-';
        document.getElementById('viewStaffModal').style.display = 'flex';
    }

    function openEditStaffModal(staff) {
        document.getElementById('editStaffForm').action = '/admin/staff/' + staff.id;
        document.getElementById('edit_staff_name').value = staff.name || '';
        document.getElementById('edit_staff_email').value = staff.email || '';
        document.getElementById('edit_staff_phone').value = staff.phone_number && staff.phone_number !== '-' ? staff.phone_number : '';
        document.getElementById('edit_staff_role').value = staff.role === 'admin' ? 'admin' : 'leader';
        var editPassInput = document.getElementById('edit_staff_password');
        if (editPassInput) {
            editPassInput.value = '';
            editPassInput.type = 'password';
            var toggleBtn = editPassInput.parentElement.querySelector('.password-toggle');
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-label', 'Show password');
                toggleBtn.setAttribute('aria-pressed', 'false');
                var eyeOpen = toggleBtn.querySelector('.icon-eye-open');
                var eyeClosed = toggleBtn.querySelector('.icon-eye-closed');
                if (eyeOpen && eyeClosed) {
                    eyeOpen.style.display = 'block';
                    eyeClosed.style.display = 'none';
                }
            }
        }
        document.getElementById('editStaffModal').style.display = 'flex';
    }

    function openDeleteStaffModal(id, name) {
        document.getElementById('deleteStaffForm').action = '/admin/staff/' + id;
        document.getElementById('delete_staff_name').textContent = name;
        document.getElementById('deleteStaffModal').style.display = 'flex';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            ['addStaffModal', 'viewStaffModal', 'editStaffModal', 'deleteStaffModal'].forEach(function(id) {
                var el = document.getElementById(id);
                if (el) el.style.display = 'none';
            });
        }
    });

    function dismissToast() {
        var toast = document.getElementById('actionToast');
        if (toast) {
            toast.classList.remove('toast-visible');
            setTimeout(function() { toast.remove(); }, 350);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var toast = document.getElementById('actionToast');
        if (toast) {
            setTimeout(function() {
                toast.classList.add('toast-visible');
            }, 50);
            setTimeout(function() {
                dismissToast();
            }, 5000);
        }
    });
</script>
@endpush
