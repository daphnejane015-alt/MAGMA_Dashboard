@extends('layouts.admin')

@section('title', 'Bill Management - MAGMA Digital Workspace')
@section('header_title', 'Bill Management')

@section('breadcrumbs')
    <div class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>
    <div class="breadcrumb-item">
        <a href="{{ route('admin.registrations.index') }}">Trainee Management</a>
    </div>
    <div class="breadcrumb-item active">Bill Management</div>
@endsection

@section('content')
<div class="content-container">
    {{-- Pop-up Toast Message for 5 Seconds --}}
    @if(session('success'))
        @php
            $isDelete = Str::contains(session('success'), ['deleted', 'delete', 'Delete']);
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

    <!-- Dynamic AJAX Status Toast -->
    <div id="ajaxToast" class="toast-notification" style="display: none;" role="alert">
        <div class="toast-icon" id="ajaxToastIcon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 11-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
        </div>
        <div class="toast-content">
            <div class="toast-title" id="ajaxToastTitle">Status Updated</div>
            <div class="toast-msg" id="ajaxToastMsg">Trainee status updated successfully!</div>
        </div>
        <button type="button" class="toast-close" onclick="dismissAjaxToast()">&times;</button>
        <div class="toast-progress"></div>
    </div>

    <!-- Header Card Box 
    <div class="billing-header-card" style="background: white; border-radius: 12px; padding: 1.25rem 1.5rem; border: 1px solid var(--gray-200); box-shadow: 0 2px 8px rgba(0,0,0,0.03); margin-bottom: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(77, 14, 18, 0.08); color: var(--sceptre-red); display: flex; align-items: center; justify-content: center;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <line x1="2" y1="10" x2="22" y2="10"/>
                        <line x1="6" y1="15" x2="10" y2="15"/>
                        <line x1="14" y1="15" x2="18" y2="15"/>
                    </svg>
                </div>
                <div>
                    <h2 style="font-size: 1.35rem; font-weight: 700; color: var(--potting-soil); margin: 0;">Bill Management</h2>
                    <p style="color: var(--gray-500); font-size: 0.85rem; margin: 0;">
                        Manage and audit TVET tuition fee balances, pre-registration payments, and enrollment approval statuses.
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.registrations.index') }}" class="btn-secondary-custom" style="display: inline-flex; align-items: center; gap: 6px; padding: 0.55rem 1.15rem; text-decoration: none; font-size: 0.875rem; font-weight: 600;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Back
            </a>
        </div>
    </div>-->

    <!-- Billing & Status KPI Cards (Balanced 3x2 Grid) -->
    <div class="kpi-stats-grid-3">
        <!-- Row 1: Financial Totals -->
        <div class="kpi-stat-card">
            <div class="kpi-stat-icon icon-primary">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <line x1="2" y1="10" x2="22" y2="10"/>
                    <line x1="6" y1="15" x2="10" y2="15"/>
                    <line x1="14" y1="15" x2="18" y2="15"/>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div class="kpi-stat-value">RM {{ number_format($totalRegisterCollected ?? 0, 2) }}</div>
                <div class="kpi-stat-label">Total Registeration Amount</div>
            </div>
        </div>

        <div class="kpi-stat-card kpi-card-brown">
            <div class="kpi-stat-icon icon-brown">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 1v22M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div class="kpi-stat-value" style="color: var(--potting-soil);">RM {{ number_format($totalPreRegSum ?? 0, 2) }}</div>
                <div class="kpi-stat-label">Pre Register Collected</div>
            </div>
        </div>

        <div class="kpi-stat-card kpi-card-warning">
            <div class="kpi-stat-icon icon-warning">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M12 8v4l3 3"></path>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div class="kpi-stat-value" style="color: #b45309;">RM {{ number_format($totalBalanceNeedToPay ?? 0, 2) }}</div>
                <div class="kpi-stat-label">Total Balance Need To Pay</div>
            </div>
        </div>

        <!-- Row 2: Status Counts -->
        <div class="kpi-stat-card kpi-card-success">
            <div class="kpi-stat-icon icon-success">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div id="kpiApprovedCount" class="kpi-stat-value" style="color: #059669;">{{ $approvedCount }}</div>
                <div class="kpi-stat-label">Approved (Full Fee)</div>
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
                <div id="kpiPendingCount" class="kpi-stat-value" style="color: #d97706;">{{ $pendingCount }}</div>
                <div class="kpi-stat-label">Pending Balance (Bill)</div>
            </div>
        </div>

        <div class="kpi-stat-card kpi-card-danger">
            <div class="kpi-stat-icon icon-danger">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div id="kpiRejectedCount" class="kpi-stat-value" style="color: #dc2626;">{{ $rejectedCount }}</div>
                <div class="kpi-stat-label">Rejected Status</div>
            </div>
        </div>
    </div>

    <!-- Report Period Filter Card (based on Registration Date) -->
    <div class="filter-panel-card report-period-card">
        <div class="filter-panel-top">
            <div class="report-period-title">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <div>
                    <div class="report-period-heading">Report Period</div>
                    <div class="report-period-sub">Filter registrations date</div>
                </div>
            </div>

            <div class="report-period-controls">
                <div class="billing-pill-filters-row" style="margin-top: 0; padding-top: 0; border-top: none; gap: 0.5rem;">
                    <button type="button" class="pill-filter-btn period-pill {{ $period === 'all' ? 'is-active' : '' }}" data-period="all">
                        All Periods
                    </button>
                    <button type="button" class="pill-filter-btn period-pill {{ $period === 'daily' ? 'is-active' : '' }}" data-period="daily">
                        Daily
                    </button>
                    <button type="button" class="pill-filter-btn period-pill {{ $period === 'weekly' ? 'is-active' : '' }}" data-period="weekly">
                        Weekly
                    </button>
                    <button type="button" class="pill-filter-btn period-pill {{ $period === 'monthly' ? 'is-active' : '' }}" data-period="monthly">
                        Monthly
                    </button>
                    <button type="button" class="pill-filter-btn period-pill {{ $period === 'yearly' ? 'is-active' : '' }}" data-period="yearly">
                        Yearly
                    </button>
                </div>

                <div class="pill-filter-wrap" id="periodDateWrap" title="Reference date used for the selected period">
                    <svg class="pill-filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <input type="date" id="reportDate" class="report-date-input"
                           value="{{ request('date', now()->format('Y-m-d')) }}"
                           {{ $period === 'all' ? 'disabled' : '' }}>
                </div>
            </div>
        </div>

        <div class="filter-panel-meta">
            <span class="filter-meta-left">
                @if($periodInfo)
                    Active period: <strong>{{ $periodInfo }}</strong>
                @else
                    Showing records across <strong>all periods</strong>
                @endif
            </span>
        </div>
    </div>

    <!-- Filter Card Box (Search + Sort on top, Pill Filters + Reset below) -->
    <div class="filter-panel-card" style="margin-bottom: 1.5rem;">
        <div class="filter-panel-top">
            <!-- Search input -->
            <div class="search-box filter-panel-search">
                <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="searchInput" placeholder="Search trainee, institution, program advisor, or manager..." value="{{ request('search') }}">
            </div>

            <div class="filter-panel-selectors">
                <!-- Sort with Up and Down SVG arrow icon (exactly like main student management page) -->
                <div class="filter-control-wrap filter-sort-icon-wrap" title="Sort arrangement (Latest / Oldest / A-Z)">
                    <div class="select-wrapper icon-select-wrapper">
                        <svg class="sort-icon-display" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 15l5 5 5-5"/>
                            <path d="M7 9l5-5 5 5"/>
                        </svg>
                        <select id="sortOrder" name="sort" aria-label="Sort records">
                            <option value="latest" {{ request('sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest &rarr; Oldest</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest &rarr; Latest</option>
                            <option value="a-z" {{ request('sort') == 'a-z' ? 'selected' : '' }}>Name (A &rarr; Z)</option>
                        </select>
                        <svg class="select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pill Filters Row (Below Search Bar, Image 2 Design in MAGMA Theme) -->
        <div class="billing-pill-filters-row">
            <!-- 1. Institution Center Filter -->
            <div class="pill-filter-wrap">
                <svg class="pill-filter-icon" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm0 13.73L5 12.91V17c0 2.21 3.13 4 7 4s7-1.79 7-4v-4.09l-7 3.82z"/>
                </svg>
                <select id="centerFilter" name="center" class="pill-filter-select {{ request('center') ? 'is-active' : '' }}" aria-label="Filter by Institution">
                    <option value="">All Institution</option>
                    @foreach($filterOptions['center'] ?? [] as $opt)
                        <option value="{{ $opt }}" {{ request('center') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
                <svg class="pill-filter-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </div>

            <!-- 2. State Filter -->
            <div class="pill-filter-wrap">
                <svg class="pill-filter-icon" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1112 6.5a2.5 2.5 0 010 5z"/>
                </svg>
                <select id="stateFilter" name="state" class="pill-filter-select {{ request('state') ? 'is-active' : '' }}" aria-label="Filter by State">
                    <option value="">All State</option>
                    @foreach($filterOptions['state'] ?? [] as $opt)
                        <option value="{{ $opt }}" {{ request('state') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
                <svg class="pill-filter-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </div>

            <!-- 3. Selected Program Filter -->
            <div class="pill-filter-wrap">
                <svg class="pill-filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                </svg>
                <select id="programFilter" name="program" class="pill-filter-select {{ request('program') ? 'is-active' : '' }}" aria-label="Filter by Program">
                    <option value="">All Program</option>
                    @foreach($filterOptions['program'] ?? [] as $opt)
                        <option value="{{ $opt }}" {{ request('program') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
                <svg class="pill-filter-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </div>

            <!-- 4. Program Advisor Filter -->
            <div class="pill-filter-wrap">
                <svg class="pill-filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                <select id="paFilter" name="pa_name" class="pill-filter-select {{ request('pa_name') ? 'is-active' : '' }}" aria-label="Filter by Program Advisor">
                    <option value="">All Program Advisor</option>
                    @foreach($filterOptions['pa_name'] ?? [] as $opt)
                        <option value="{{ $opt }}" {{ request('pa_name') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
                <svg class="pill-filter-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </div>

            <!-- 5. Manager Filter -->
            <div class="pill-filter-wrap">
                <svg class="pill-filter-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                    <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>
                </svg>
                <select id="managerFilter" name="manager_name" class="pill-filter-select {{ request('manager_name') ? 'is-active' : '' }}" aria-label="Filter by Manager">
                    <option value="">All Manager</option>
                    @foreach($filterOptions['manager_name'] ?? [] as $opt)
                        <option value="{{ $opt }}" {{ request('manager_name') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
                <svg class="pill-filter-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </div>

            <!-- 6. Status Filter (Placed last before Reset) -->
            <div class="pill-filter-wrap">
                <svg class="pill-filter-icon" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 4a1 1 0 011-1h16a1 1 0 01.8 1.6l-5.8 7.73V19a1 1 0 01-1.45.89l-3-1.5A1 1 0 0110 17.5v-5.17L4.2 4.6A1 1 0 013 4z"/>
                </svg>
                <select id="statusFilter" name="status" class="pill-filter-select {{ request('status') ? 'is-active' : '' }}" aria-label="Filter by Status">
                    <option value="">All Status</option>
                    <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <svg class="pill-filter-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </div>

            <!-- Reset Button with Circular Arrow Icon -->
            <a href="{{ route('admin.billing.index') }}" class="btn-pill-reset" title="Reset all filters">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                    <path d="M3 3v5h5"/>
                </svg>
                Reset
            </a>
        </div>

        <div class="filter-panel-meta">
            <span class="filter-meta-left">
                Showing <strong>{{ $registrations->count() }}</strong> of <strong>{{ $registrations->total() }}</strong> records
            </span>
            <span class="filter-meta-right">Audit fee balances and update trainee status</span>
        </div>
    </div>

    <!-- Bill Management Records Table -->
    <div class="records-table-card">
        <div class="records-table-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h4 style="font-weight: 700; color: var(--potting-soil); font-size: 1rem;">
                Bill & Fee Ledger
            </h4>
            <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <button type="button" id="bulkDeleteTriggerBtn" class="btn-bulk-delete" onclick="openBulkDeleteModal()">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                    Delete Selected (<span id="bulkSelectedCount">0</span>)
                </button>
                <a href="{{ route('admin.billing.export', request()->query()) }}" class="btn-primary-custom" style="text-decoration: none;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="7 10 12 15 17 10"/>
                        <line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    Export Excel
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="custom-table table-bordered">
                <thead>
                    <tr>
                        <th class="col-checkbox">
                            <input type="checkbox" id="selectAllRows" class="table-row-checkbox" title="Select all rows" aria-label="Select all rows">
                        </th>
                        <th class="col-num">No</th>
                        <th class="col-trainee-name">Trainee Name</th>
                        <th class="col-phone">Trainee Phone</th>
                        <th class="col-phone">Father's Phone</th>
                        <th class="col-phone">Mother's Phone</th>
                        <th class="col-center">Institution Center</th>
                        <th class="col-program">Selected Program</th>
                        <th class="col-date">Reg. Date</th>
                        <th class="col-center">State</th>
                        <!-- Total Register on the left of Pre Reg Amount -->
                        <th class="col-fee" style="background: linear-gradient(135deg, #4D0E12 0%, #30080b 100%);">Total Register</th>
                        <th class="col-fee">Pre-Reg. Amount</th>
                        <th class="col-fee" style="background: linear-gradient(135deg, #4D0E12 0%, #30080b 100%);">Balance Register</th>
                        <th class="col-status" style="text-align: center; min-width: 130px; background: linear-gradient(135deg, #4D0E12 0%, #30080b 100%);">Status</th>
                        <th class="col-officer-pa">Program Advisor Name</th>
                        <th class="col-officer-mgr">Manager Name</th>
                        <th class="col-notes" style="min-width: 180px;">Notes</th>
                        <th class="col-date">Created Date</th>
                        <th class="col-actions" style="text-align: center; min-width: 85px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $index => $item)
                    @php
                        $preReg = (float) $item->jumlah_pra_pendaftaran;
                        $totalReg = (float) ($item->jumlah_yuran_pendaftaran ?? 1900.00);
                        $balance = max(0, $totalReg - $preReg);

                        // Status rule: if pre-reg equals total register, auto Approved; else current or Pending
                        $currentStatus = $item->status ?: ($preReg >= $totalReg && $totalReg > 0 ? 'Approved' : 'Pending');
                    @endphp
                    <tr id="row-{{ $item->id }}">
                        <td class="col-checkbox">
                            <input type="checkbox" class="table-row-checkbox row-select-checkbox" value="{{ $item->id }}" aria-label="Select {{ $item->nama_pelatih }}">
                        </td>
                        <td class="col-num" style="text-align: center;">{{ $registrations->firstItem() ? ($registrations->firstItem() + $index) : ($index + 1) }}</td>
                        <td class="col-trainee-name"><strong>{{ $item->nama_pelatih }}</strong></td>
                        <td class="col-phone">{{ $item->no_telefon_pelatih }}</td>
                        <td class="col-phone">{{ $item->no_telefon_bapa ?? '-' }}</td>
                        <td class="col-phone">{{ $item->no_telefon_ibu ?? '-' }}</td>
                        <td class="col-center">{{ $item->nama_pusat_bertauliah }}</td>
                        <td class="col-program"><span class="badge-program">{{ $item->program_pilihan }}</span></td>
                        <td class="col-date" style="text-align: center;">{{ $item->tarikh_pendaftaran->format('d/m/Y') }}</td>
                        <td class="col-center" style="text-align: center;">
                            @if($item->negeri)
                                <span class="badge-state" style="background: rgba(188, 62, 33, 0.08); color: var(--sceptre-red); font-size: 0.75rem; font-weight: 600; padding: 0.2rem 0.55rem; border-radius: 4px; display: inline-block;">
                                    {{ $item->negeri }}
                                </span>
                            @else
                                <span style="color: var(--gray-400);">-</span>
                            @endif
                        </td>
                        <!-- Total Register Column (individual per trainee) -->
                        <td class="col-fee amount-tag" style="text-align: right; color: var(--potting-soil); font-weight: 700;">
                            RM {{ number_format($totalReg, 2) }}
                        </td>
                        <!-- Pre Reg Amount -->
                        <td class="col-fee amount-tag" style="text-align: right;">
                            RM {{ number_format($preReg, 2) }}
                        </td>
                        <!-- Balance Register -->
                        @php
                            $isRejected = ($currentStatus === 'Rejected');
                            $balanceColor = $isRejected ? '#dc2626' : ($balance == 0 ? '#059669' : '#b45309');
                        @endphp
                        <td id="balance-cell-{{ $item->id }}"
                            data-balance="{{ number_format($balance, 2) }}"
                            data-is-paid="{{ $balance == 0 ? '1' : '0' }}"
                            class="col-fee"
                            style="text-align: right; font-weight: 700; color: {{ $balanceColor }};">
                            RM {{ number_format($balance, 2) }}
                            @if($isRejected)
                                <span class="balance-sub-label" style="display: block; font-size: 0.68rem; color: #dc2626; font-weight: 700;">Rejected</span>
                            @elseif($balance == 0)
                                <span class="balance-sub-label" style="display: block; font-size: 0.68rem; color: #059669; font-weight: 600;">Fully Paid</span>
                            @else
                                <span class="balance-sub-label" style="display: block; font-size: 0.68rem; color: #b45309; font-weight: 500;">Due Balance</span>
                            @endif
                        </td>
                        <!-- Direct Editable Status Dropdown -->
                        <td class="col-status" style="text-align: center;">
                            <div class="status-select-wrapper" style="position: relative; display: inline-block;">
                                <select onchange="updateRecordStatus({{ $item->id }}, this.value, '{{ addslashes($item->nama_pelatih) }}')"
                                        class="status-dropdown status-{{ strtolower($currentStatus) }}"
                                        data-id="{{ $item->id }}"
                                        style="font-size: 0.775rem; font-weight: 700; padding: 0.3rem 1.6rem 0.3rem 0.65rem; border-radius: 6px; border: 1.5px solid; cursor: pointer; outline: none; transition: all 0.2s ease;">
                                    <option value="Approved" {{ $currentStatus == 'Approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="Pending" {{ $currentStatus == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Rejected" {{ $currentStatus == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                        </td>
                        <td class="col-officer-pa" title="{{ $item->nama_pa }}">{{ $item->nama_pa }}</td>
                        <td class="col-officer-mgr" title="{{ $item->nama_pengurus }}">{{ $item->nama_pengurus }}</td>
                        <td class="col-notes" style="max-width: 220px; font-size: 0.8rem; color: var(--java-brown);" title="{{ $item->notes }}">
                            @if(filled($item->notes))
                                <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->notes }}</div>
                            @else
                                <span style="color: var(--gray-400);">-</span>
                            @endif
                        </td>
                        <td class="col-date">
                            <div>{{ $item->created_at->format('d/m/Y') }}</div>
                            <div style="font-size: 0.75em; color: var(--gray-500);">{{ $item->created_at->format('h:i A') }}</div>
                        </td>
                        <!-- Action buttons: Edit and Delete only -->
                        <td class="col-actions" style="text-align: center; white-space: nowrap;">
                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                <!-- Edit Button -->
                                <button type="button" class="action-btn action-btn-edit"
                                        onclick="openBillingEditModal({{ json_encode($item) }})"
                                        title="Edit Billing Details">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <!-- Delete Button -->
                                <button type="button" class="action-btn action-btn-delete"
                                        onclick="openBillingDeleteModal({{ $item->id }}, '{{ addslashes($item->nama_pelatih) }}')"
                                        title="Delete Record">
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
                        <td colspan="19" style="text-align: center; padding: 2.5rem; color: var(--gray-500);">
                            No trainee billing records match the filter criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div class="table-info">
                @if ($registrations->total() > 0)
                    <span>Showing <strong>{{ $registrations->firstItem() }}</strong> to <strong>{{ $registrations->lastItem() }}</strong> of <strong>{{ $registrations->total() }}</strong> records</span>
                @else
                    <span>Showing <strong>0</strong> records</span>
                @endif
            </div>
            <div class="table-pagination">
                @if ($registrations->hasPages())
                {{ $registrations->appends([
                    'entries'      => request('entries', 10),
                    'search'       => request('search'),
                    'sort'         => request('sort'),
                    'status'       => request('status'),
                    'center'       => request('center'),
                    'state'        => request('state'),
                    'program'      => request('program'),
                    'pa_name'      => request('pa_name'),
                    'manager_name' => request('manager_name'),
                ])->links('pagination.default') }}
                @endif
            </div>
            <div class="table-actions">
                <div class="entries-selector">
                    <label for="entriesPerPage">Show per Page :</label>
                    <div class="select-wrapper">
                        <select id="entriesPerPage" onchange="changeEntries(this.value)">
                            <option value="10" {{ request('entries', 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('entries') == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('entries') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('entries') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <svg class="select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 1. BILL MANAGEMENT EDIT MODAL (With Total Registration & Live Balance Calculation) -->
<div id="billingEditModal" class="modal-backdrop" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.55); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: white; border-radius: 12px; width: 92%; max-width: 580px; max-height: 90vh; overflow-y: auto; box-shadow: 0 12px 30px rgba(0,0,0,0.25); border: 1px solid var(--gray-200);">
        <!-- Modal Header -->
        <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--gray-200); display: flex; justify-content: space-between; align-items: center; background: var(--transparent-yellow); border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(77, 14, 18, 0.08); color: var(--sceptre-red); display: flex; align-items: center; justify-content: center;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 1.15rem; font-weight: 700; color: var(--potting-soil);">Edit Billing & Fee Details</h3>
                    <p style="margin: 0; font-size: 0.75rem; color: var(--gray-500);">Modify individual registration fees</p>
                </div>
            </div>
            <button type="button" onclick="closeBillingEditModal()" style="background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer; color: var(--gray-500); padding: 0.2rem 0.5rem;">&times;</button>
        </div>

        <form id="billingEditForm" method="POST">
            @csrf
            @method('PUT')
            <div style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1.2rem;">
                <!-- Trainee Info Banner -->
                <div style="background: var(--gray-50); padding: 0.85rem 1rem; border-radius: 8px; border: 1px solid var(--gray-200); display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <span style="font-size: 0.75rem; color: var(--gray-500); display: block;">Trainee Name</span>
                        <strong id="edit_modal_trainee_name" style="font-size: 0.95rem; color: var(--java-brown);">-</strong>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 0.75rem; color: var(--gray-500); display: block;">Program</span>
                        <strong id="edit_modal_program_display" style="font-size: 0.85rem; color: var(--potting-soil);">-</strong>
                    </div>
                </div>

                <!-- Box 1: Total Registration : RM -->
                <div>
                    <label for="edit_modal_total_register" style="display: block; font-size: 0.825rem; font-weight: 700; color: var(--potting-soil); margin-bottom: 0.4rem;">
                        Total Registration : RM <span class="req" style="color: #dc2626;">*</span>
                    </label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <span style="position: absolute; left: 12px; font-weight: 700; color: var(--gray-500); font-size: 0.9rem;">RM</span>
                        <input type="number" step="0.01" min="0"
                               id="edit_modal_total_register" name="jumlah_yuran_pendaftaran"
                               class="form-input"
                               oninput="calculateLiveBalance()"
                               required
                               style="width: 100%; padding: 0.65rem 0.85rem 0.65rem 2.4rem; border: 1.5px solid var(--gray-300); border-radius: 6px; font-size: 1rem; font-weight: 700; color: var(--potting-soil);">
                    </div>
                   
                </div>

                <!-- Box 2: Pre-Register Amount : RM (Editable) -->
                <div>
                    <label for="edit_modal_prereg_amount" style="display: block; font-size: 0.825rem; font-weight: 700; color: var(--potting-soil); margin-bottom: 0.4rem;">
                        Pre-Register Amount : RM <span class="req" style="color: #dc2626;">*</span>
                    </label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <span style="position: absolute; left: 12px; font-weight: 700; color: var(--gray-500); font-size: 0.9rem;">RM</span>
                        <input type="number" step="0.01" min="0"
                               id="edit_modal_prereg_amount" name="jumlah_pra_pendaftaran"
                               class="form-input"
                               oninput="calculateLiveBalance()"
                               required
                               style="width: 100%; padding: 0.65rem 0.85rem 0.65rem 2.4rem; border: 1.5px solid var(--gray-300); border-radius: 6px; font-size: 1rem; font-weight: 700; color: var(--potting-soil);">
                    </div>
                </div>

                <!-- Box 3: Balance Register : RM (Direct live preview before saving) -->
                <div>
                    <label style="display: block; font-size: 0.825rem; font-weight: 700; color: var(--potting-soil); margin-bottom: 0.4rem;">
                        Balance Register : RM
                    </label>
                    <div style="position: relative; display: flex; align-items: center;">
                        <span style="position: absolute; left: 12px; font-weight: 700; color: var(--gray-500); font-size: 0.9rem;">RM</span>
                        <input type="text" id="edit_modal_balance_register" readonly
                               style="width: 100%; padding: 0.65rem 0.85rem 0.65rem 2.4rem; border: 1.5px solid var(--gray-300); border-radius: 6px; font-size: 1rem; font-weight: 700; background: var(--gray-100); cursor: not-allowed;">
                    </div>
                    <div id="edit_modal_balance_note" style="margin-top: 0.35rem; font-size: 0.75rem; font-weight: 600;"></div>
                </div>

                <!-- Status Selector -->
                <div>
                    <label for="edit_modal_status" style="display: block; font-size: 0.825rem; font-weight: 700; color: var(--potting-soil); margin-bottom: 0.4rem;">
                        Status
                    </label>
                    <select id="edit_modal_status" name="status" class="form-select" style="width: 100%; padding: 0.6rem 0.85rem; border: 1.5px solid var(--gray-300); border-radius: 6px; font-weight: 600;">
                        <option value="Approved">Approved (Full Fee Covered)</option>
                        <option value="Pending">Pending (Outstanding Balance)</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>

                <!-- Notes -->
                <div>
                    <label for="edit_modal_notes" style="display: block; font-size: 0.825rem; font-weight: 700; color: var(--potting-soil); margin-bottom: 0.4rem;">
                        Notes
                    </label>
                    <textarea id="edit_modal_notes" name="notes" rows="2" class="form-textarea"
                              placeholder="Add admin or staff notes (optional)..."
                              style="width: 100%; padding: 0.6rem 0.85rem; border: 1.5px solid var(--gray-300); border-radius: 6px; font-size: 0.875rem; color: var(--java-brown);"></textarea>
                </div>
            </div>

            <!-- Modal Footer -->
            <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--gray-200); display: flex; justify-content: flex-end; gap: 0.75rem; background: var(--gray-50); border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                <button type="button" onclick="closeBillingEditModal()" class="btn-secondary-custom">Cancel</button>
                <button type="submit" class="btn-primary-custom" style="display: inline-flex; align-items: center; gap: 6px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 2. BILL MANAGEMENT DELETE CONFIRMATION MODAL -->
<div id="billingDeleteModal" class="modal-backdrop" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.55); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: white; border-radius: 12px; width: 90%; max-width: 440px; box-shadow: 0 12px 30px rgba(0,0,0,0.25); border: 1px solid var(--gray-200); padding: 1.75rem; text-align: center;">
        <div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(239, 68, 68, 0.12); color: #dc2626; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <h3 style="font-size: 1.15rem; font-weight: 700; color: var(--potting-soil); margin-bottom: 0.5rem;">Delete Trainee Record?</h3>
        <p style="font-size: 0.85rem; color: var(--gray-500); margin-bottom: 1.5rem; line-height: 1.5;">
            Are you sure you want to delete <strong id="delete_modal_trainee_name" style="color: var(--java-brown);"></strong>? This will remove the trainee and their fee ledger.
        </p>
        <form id="billingDeleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div style="display: flex; justify-content: center; gap: 0.75rem;">
                <button type="button" onclick="closeBillingDeleteModal()" class="btn-secondary-custom">Cancel</button>
                <button type="submit" style="background: #dc2626; color: white; border: none; padding: 0.6rem 1.25rem; border-radius: 6px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; font-size: 0.875rem;">
                    Delete
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 5-second Flash Toast Controller
    const toast = document.getElementById('actionToast');
    if (toast) {
        setTimeout(() => toast.classList.add('toast-visible'), 100);
        const timer = setTimeout(() => dismissToast(), 5000);
        window.dismissToast = function() {
            clearTimeout(timer);
            toast.classList.remove('toast-visible');
            setTimeout(() => { if (toast.parentNode) toast.parentNode.removeChild(toast); }, 400);
        };
    }

    // Report period pills
    var periodPills = document.querySelectorAll('.period-pill');
    var reportDate = document.getElementById('reportDate');
    var activePeriod = '{{ $period }}';

    function syncPeriodUI() {
        periodPills.forEach(function(btn) {
            btn.classList.toggle('is-active', btn.getAttribute('data-period') === activePeriod);
        });
        if (reportDate) {
            reportDate.disabled = (activePeriod === 'all');
        }
    }
    syncPeriodUI();

    periodPills.forEach(function(btn) {
        btn.addEventListener('click', function() {
            activePeriod = this.getAttribute('data-period');
            syncPeriodUI();
            applyFilters();
        });
    });

    if (reportDate) {
        reportDate.addEventListener('change', applyFilters);
    }

    // Filter controls: instant submission on dropdown change or enter key on search
    const searchInput = document.getElementById('searchInput');
    const sortOrder = document.getElementById('sortOrder');
    const pillFilters = [
        { el: document.getElementById('statusFilter'), param: 'status' },
        { el: document.getElementById('centerFilter'), param: 'center' },
        { el: document.getElementById('stateFilter'), param: 'state' },
        { el: document.getElementById('programFilter'), param: 'program' },
        { el: document.getElementById('paFilter'), param: 'pa_name' },
        { el: document.getElementById('managerFilter'), param: 'manager_name' },
    ];

    if (searchInput) {
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyFilters();
            }
        });
    }

    if (sortOrder) {
        sortOrder.addEventListener('change', applyFilters);
    }

    pillFilters.forEach(f => {
        if (f.el) {
            f.el.addEventListener('change', applyFilters);
        }
    });

    function applyFilters() {
        const url = new URL(window.location.href);

        const sVal = searchInput ? searchInput.value.trim() : '';
        if (sVal) url.searchParams.set('search', sVal);
        else url.searchParams.delete('search');

        const sortVal = sortOrder ? sortOrder.value : 'latest';
        if (sortVal && sortVal !== 'latest') url.searchParams.set('sort', sortVal);
        else url.searchParams.delete('sort');

        // Period filter
        if (activePeriod && activePeriod !== 'all') {
            url.searchParams.set('period', activePeriod);
            if (reportDate && reportDate.value) {
                url.searchParams.set('date', reportDate.value);
            } else {
                url.searchParams.delete('date');
            }
        } else {
            url.searchParams.delete('period');
            url.searchParams.delete('date');
        }

        pillFilters.forEach(f => {
            const val = f.el ? f.el.value : '';
            if (val) url.searchParams.set(f.param, val);
            else url.searchParams.delete(f.param);
        });

        url.searchParams.set('page', '1');
        window.location.href = url.toString();
    }
});

// Edit Modal Opening & Pre-filling
function openBillingEditModal(item) {
    if (!item) return;
    const form = document.getElementById('billingEditForm');
    form.action = '{{ url("admin/billing") }}/' + item.id;

    document.getElementById('edit_modal_trainee_name').textContent = item.nama_pelatih || '-';
    document.getElementById('edit_modal_program_display').textContent = item.program_pilihan || '-';
    
    const preReg = parseFloat(item.jumlah_pra_pendaftaran || 0);
    const totalReg = parseFloat(item.jumlah_yuran_pendaftaran || 1900.00);

    document.getElementById('edit_modal_prereg_amount').value = preReg.toFixed(2);
    document.getElementById('edit_modal_total_register').value = totalReg.toFixed(2);

    document.getElementById('edit_modal_status').value = item.status || (preReg >= totalReg ? 'Approved' : 'Pending');
    document.getElementById('edit_modal_notes').value = item.notes || '';

    calculateLiveBalance();
    document.getElementById('billingEditModal').style.display = 'flex';
}

function closeBillingEditModal() {
    document.getElementById('billingEditModal').style.display = 'none';
}

// Live calculation inside Edit Modal
function calculateLiveBalance() {
    const preRegInput = document.getElementById('edit_modal_prereg_amount');
    const preReg = parseFloat(preRegInput ? preRegInput.value : 0) || 0;
    const totalRegInput = document.getElementById('edit_modal_total_register');
    const totalReg = parseFloat(totalRegInput ? totalRegInput.value : 0) || 0;

    const balance = Math.max(0, totalReg - preReg);
    const balanceInput = document.getElementById('edit_modal_balance_register');
    const note = document.getElementById('edit_modal_balance_note');
    const statusSelect = document.getElementById('edit_modal_status');

    balanceInput.value = balance.toFixed(2);

    if (totalReg > 0 && preReg >= totalReg) {
        balanceInput.style.color = '#059669';
        note.textContent = '✓ Pre-Registration covers the total fee. Status will automatically be Approved.';
        note.style.color = '#059669';
        statusSelect.value = 'Approved';
    } else {
        balanceInput.style.color = '#b45309';
        note.textContent = `Due Balance: RM ${balance.toFixed(2)} remaining. Status will default to Pending.`;
        note.style.color = '#b45309';
        if (statusSelect.value === 'Approved') {
            statusSelect.value = 'Pending';
        }
    }
}

// Delete Modal Opening
function openBillingDeleteModal(id, name) {
    const form = document.getElementById('billingDeleteForm');
    form.action = '{{ url("admin/registrations") }}/' + id;
    document.getElementById('delete_modal_trainee_name').textContent = name;
    document.getElementById('billingDeleteModal').style.display = 'flex';
}

function closeBillingDeleteModal() {
    document.getElementById('billingDeleteModal').style.display = 'none';
}

// Inline Status Update via AJAX
function updateRecordStatus(id, newStatus, traineeName) {
    const selectElem = document.querySelector(`select[data-id="${id}"]`);
    selectElem.className = `status-dropdown status-${newStatus.toLowerCase()}`;

    // Update Balance Register cell color & sub-label immediately
    const balanceCell = document.getElementById(`balance-cell-${id}`);
    if (balanceCell) {
        const subLabel = balanceCell.querySelector('.balance-sub-label');
        const isPaid = balanceCell.dataset.isPaid === '1';
        if (newStatus === 'Rejected') {
            balanceCell.style.color = '#dc2626';
            if (subLabel) {
                subLabel.textContent = 'Rejected';
                subLabel.style.color = '#dc2626';
                subLabel.style.fontWeight = '700';
            }
        } else if (isPaid) {
            balanceCell.style.color = '#059669';
            if (subLabel) {
                subLabel.textContent = 'Fully Paid';
                subLabel.style.color = '#059669';
                subLabel.style.fontWeight = '600';
            }
        } else {
            balanceCell.style.color = '#b45309';
            if (subLabel) {
                subLabel.textContent = 'Due Balance';
                subLabel.style.color = '#b45309';
                subLabel.style.fontWeight = '500';
            }
        }
    }

    fetch(`{{ url('admin/registrations') }}/${id}/status${window.location.search}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (data.counts) {
                const approvedEl = document.getElementById('kpiApprovedCount');
                const pendingEl = document.getElementById('kpiPendingCount');
                const rejectedEl = document.getElementById('kpiRejectedCount');
                if (approvedEl) approvedEl.textContent = data.counts.approved;
                if (pendingEl) pendingEl.textContent = data.counts.pending;
                if (rejectedEl) rejectedEl.textContent = data.counts.rejected;
            }
            showAjaxToast(`Status Updated`, `Trainee ${traineeName} status changed to ${newStatus}.`, newStatus);
        } else {
            alert('Failed to update status. Please try again.');
        }
    })
    .catch(err => {
        console.error('Status update error:', err);
        alert('Server error while updating status.');
    });
}

// 5-Second AJAX Toast Display
let ajaxToastTimer = null;
function showAjaxToast(title, message, status) {
    const toast = document.getElementById('ajaxToast');
    const toastTitle = document.getElementById('ajaxToastTitle');
    const toastMsg = document.getElementById('ajaxToastMsg');
    
    if (!toast) return;

    toastTitle.textContent = title;
    toastMsg.textContent = message;

    toast.classList.remove('toast-delete');
    if (status === 'Rejected') {
        toast.classList.add('toast-delete');
    }

    toast.style.display = 'flex';
    setTimeout(() => toast.classList.add('toast-visible'), 50);

    if (ajaxToastTimer) clearTimeout(ajaxToastTimer);
    ajaxToastTimer = setTimeout(() => {
        dismissAjaxToast();
    }, 5000);
}

function dismissAjaxToast() {
    const toast = document.getElementById('ajaxToast');
    if (toast) {
        toast.classList.remove('toast-visible');
        setTimeout(() => toast.style.display = 'none', 400);
    }
}

function changeEntries(val) {
    const url = new URL(window.location.href);
    url.searchParams.set('entries', val);
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
}

// Close modals when clicking backdrop
window.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-backdrop')) {
        e.target.style.display = 'none';
    }
});
</script>

<style>
/* Status Dropdown Colors in Table */
.status-dropdown.status-approved {
    background-color: rgba(16, 185, 129, 0.1);
    color: #065f46;
    border-color: rgba(16, 185, 129, 0.4);
}

.status-dropdown.status-pending {
    background-color: rgba(245, 158, 11, 0.1);
    color: #92400e;
    border-color: rgba(245, 158, 11, 0.4);
}

.status-dropdown.status-rejected {
    background-color: rgba(239, 68, 68, 0.1);
    color: #991b1b;
    border-color: rgba(239, 68, 68, 0.4);
}
</style>
@include('admin.partials.bulk-delete-modal')
@endsection
