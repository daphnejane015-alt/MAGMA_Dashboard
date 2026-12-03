@extends('layouts.admin')

@section('title', 'Trainee Management - MAGMA Digital Workspace')
@section('header_title', 'Trainee Management')

@section('breadcrumbs')
    <div class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>
    <div class="breadcrumb-item">
        <a href="#">Management</a>
    </div>
    <div class="breadcrumb-item">
        <a href="{{ route('admin.registrations.index') }}">Trainee Management</a>
    </div>
    @if(request('filter_by'))
        <div class="breadcrumb-item">
            @if(request('filter_by') == 'trainee_name') Trainee Name
            @elseif(request('filter_by') == 'center') Institution Center
            @elseif(request('filter_by') == 'program') Selected Program
            @elseif(request('filter_by') == 'pa_name') PA Name
            @elseif(request('filter_by') == 'manager_name') Manager Name
            @endif
        </div>
    @endif
    @if(request('filter_val'))
        <div class="breadcrumb-item active">{{ request('filter_val') }}</div>
    @endif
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
    @elseif(isset($errors) && $errors->any())
        <div id="actionToast" class="toast-notification toast-delete" role="alert">
            <div class="toast-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </div>
            <div class="toast-content">
                <div class="toast-title">Validation Error</div>
                <div class="toast-msg">{{ $errors->first() }}</div>
            </div>
            <button type="button" class="toast-close" onclick="dismissToast()">&times;</button>
            <div class="toast-progress"></div>
        </div>
    @endif

    <!-- Quick Overview KPI Cards -->
    <div class="kpi-stats-grid">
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
                <div class="kpi-stat-value">{{ number_format($totalTrainees ?? 0) }}</div>
                <div class="kpi-stat-label">Total Trainee</div>
            </div>
        </div>

        <div class="kpi-stat-card kpi-card-success">
            <div class="kpi-stat-icon icon-success">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                    <line x1="2" y1="10" x2="22" y2="10"/>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div class="kpi-stat-value" style="color: #059669;">RM {{ number_format($totalPreRegisterAmount ?? 0, 2) }}</div>
                <div class="kpi-stat-label">Pre Register Collected</div>
            </div>
        </div>

        <div class="kpi-stat-card kpi-card-brown">
            <div class="kpi-stat-icon icon-brown">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div class="kpi-stat-value">{{ number_format($totalProgramAdvisors ?? 0) }}</div>
                <div class="kpi-stat-label">Total Program Advisor</div>
            </div>
        </div>

        <div class="kpi-stat-card kpi-card-warning">
            <div class="kpi-stat-icon icon-warning">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                    <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div class="kpi-stat-value" style="color: #b45309;">{{ number_format($totalManagers ?? 0) }}</div>
                <div class="kpi-stat-label">Total Manager</div>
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
    <div class="filter-panel-card">
        <div class="filter-panel-top">
            <!-- Search Input -->
            <div class="search-box filter-panel-search">
                <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="searchInput" placeholder="Search trainee, institution, program advisor, or manager..." value="{{ request('search') }}">
            </div>

            <div class="filter-panel-selectors">
                <!-- Sort Arrangement (Up and Down SVG Arrow) -->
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

        <!-- Pill Filter Buttons Row (Below Search Bar, opens Group Cards first) -->
        <div class="billing-pill-filters-row">
            @php
                $activeBy = request('filter_by');
            @endphp

            <!-- 1. All Institution Button -->
            <a href="{{ route('admin.registrations.index', ['filter_by' => 'center']) }}"
               class="pill-filter-btn {{ $activeBy == 'center' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm0 13.73L5 12.91V17c0 2.21 3.13 4 7 4s7-1.79 7-4v-4.09l-7 3.82z"/>
                </svg>
                All Institution
            </a>

            <!-- 2. All State Button -->
            <a href="{{ route('admin.registrations.index', ['filter_by' => 'state']) }}"
               class="pill-filter-btn {{ $activeBy == 'state' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1112 6.5a2.5 2.5 0 010 5z"/>
                </svg>
                All State
            </a>

            <!-- 3. All Program Button -->
            <a href="{{ route('admin.registrations.index', ['filter_by' => 'program']) }}"
               class="pill-filter-btn {{ $activeBy == 'program' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                </svg>
                All Program
            </a>

            <!-- 4. All Program Advisor Button -->
            <a href="{{ route('admin.registrations.index', ['filter_by' => 'pa_name']) }}"
               class="pill-filter-btn {{ $activeBy == 'pa_name' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                All Program Advisor
            </a>

            <!-- 5. All Manager Button -->
            <a href="{{ route('admin.registrations.index', ['filter_by' => 'manager_name']) }}"
               class="pill-filter-btn {{ $activeBy == 'manager_name' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                    <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>
                </svg>
                All Manager
            </a>

            <!-- Reset Button with Circular Arrow Icon -->
            <a href="{{ route('admin.registrations.index') }}" class="btn-pill-reset" title="Reset all filters">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                    <path d="M3 3v5h5"/>
                </svg>
                Reset
            </a>
        </div>

        {{-- When showing group cards, hide the bottom "Showing result..." metadata line --}}
        @if(!request('filter_by') || request('filter_val'))
        <div class="filter-panel-meta">
            <span class="filter-meta-left">
                Showing <strong>{{ $registrations->count() }}</strong> of <strong>{{ $registrations->total() }}</strong> records
            </span>
            <span class="filter-meta-right">Filter or search any column to update student records</span>
        </div>
        @endif
    </div>

    <!-- Action Buttons Row -->
    <div class="table-actions-row" style="display: flex; justify-content: {{ !request('filter_by') ? 'space-between' : 'flex-end' }}; align-items: center; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 1.25rem;">
        {{-- Bill Management & Import (excel) buttons only exist on the default student management view (hidden when filtering) --}}
        @if(!request('filter_by'))
        <!-- Left Corner: Bill Management & Import (excel) Buttons -->
        <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
            <a href="{{ route('admin.billing.index') }}" class="btn-bill-management" style="display: inline-flex; align-items: center; gap: 8px; padding: 0.65rem 1.15rem; background: var(--potting-soil); color: #ffffff; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 0.875rem; box-shadow: 0 2px 6px rgba(74, 46, 39, 0.2); transition: all 0.2s ease;">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <line x1="2" y1="10" x2="22" y2="10"/>
                    <line x1="6" y1="15" x2="10" y2="15"/>
                    <line x1="14" y1="15" x2="18" y2="15"/>
                </svg>
                Bill Management
            </a>

            <button type="button" id="openImportExcelBtn" class="btn-import-excel" onclick="openImportModal()">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="17 8 12 3 7 8"/>
                    <line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
                Import (excel)
            </button>
        </div>
        @endif

        <!-- Right Corner: Register New Button -->
        <a href="{{ route('admin.form') }}" class="btn-register-trainee">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Register New
        </a>
    </div>

    <!-- Overview Cards Grid (Shown when filtering by column before selecting an individual item) -->
    @if(isset($categoryCards) && $categoryCards && count($categoryCards) > 0)
    <div class="category-cards-container">
        <div class="category-cards-header">
            <div class="category-cards-title">
                <span class="category-badge">
                    @if(request('filter_by') == 'trainee_name') Trainee Name
                    @elseif(request('filter_by') == 'center') Institution Center
                    @elseif(request('filter_by') == 'state') State
                    @elseif(request('filter_by') == 'program') Selected Program
                    @elseif(request('filter_by') == 'pa_name') Program Advisor Name
                    @elseif(request('filter_by') == 'manager_name') Manager Name
                    @endif
                </span>
                <span>Select a group below to view its registered trainee details</span>
            </div>
            <span class="category-cards-count">{{ count($categoryCards) }} Group(s) Found</span>
        </div>

        <div class="faceted-cards-grid">
            @foreach($categoryCards as $card)
            @php
                $item = $card['first_item'];
                $filterBy = $card['filter_by'];
                $filterVal = $card['filter_val'];
                $count = $card['count'];

                // Contextual label and subtitle based on category
                $roleSubtitle = 'Registered Record';
                if ($filterBy == 'trainee_name') {
                    $roleSubtitle = 'Trainee Name';
                } elseif ($filterBy == 'center') {
                    $roleSubtitle = 'Institution';
                } elseif ($filterBy == 'state') {
                    $roleSubtitle = 'State Location';
                } elseif ($filterBy == 'program') {
                    $roleSubtitle = 'TVET Program';
                } elseif ($filterBy == 'pa_name') {
                    $roleSubtitle = 'Program Advisor';
                } elseif ($filterBy == 'manager_name') {
                    $roleSubtitle = 'Manager';
                }
            @endphp
            <div class="faceted-summary-card">
                <!-- Top Row: Title + Count Badge -->
                <div class="faceted-card-top">
                    <div class="faceted-card-header-info">
                        <h5 class="faceted-card-title" title="{{ $card['title'] }}">{{ $card['title'] }}</h5>
                        <p class="faceted-card-subtitle">{{ $roleSubtitle }}</p>
                    </div>
                    <span class="faceted-count-badge">
                        {{ $count }} {{ $count == 1 ? 'Record' : 'Records' }}
                    </span>
                </div>

                {{-- Middle Details Row: ONLY shown for Trainee Name card (phone number only) --}}
                @if($filterBy == 'trainee_name')
                <div class="faceted-card-body">
                    <div class="faceted-detail-item">
                        <svg class="faceted-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                        </svg>
                        <span class="faceted-detail-text">{{ $item->no_telefon_pelatih ?? '-' }}</span>
                    </div>
                </div>
                @endif

                <!-- Footer Action Button -->
                <div class="faceted-card-footer" style="{{ $filterBy != 'trainee_name' ? 'margin-top: 1.25rem;' : '' }}">
                    <a href="{{ request()->fullUrlWithQuery(['filter_by' => $filterBy, 'filter_val' => $filterVal, 'page' => 1]) }}" class="btn-faceted-view">
                        View All Details ({{ $count }})
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    {{-- Only show table when NOT browsing category summary cards --}}
    <div class="records-table-card">
        <div class="records-table-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h4 style="font-weight: 700; color: var(--potting-soil); font-size: 1rem;">
                @if(request('filter_val'))
                    Filtered Records: <span style="color: var(--sceptre-red);">{{ request('filter_val') }}</span>
                    <a href="{{ request()->fullUrlWithQuery(['filter_val' => null]) }}" class="btn-back-to-grid" title="Back to cards view">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        Back to Groups
                    </a>
                @else
                    All Registered Trainee Records
                @endif
            </h4>
            <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <button type="button" id="bulkDeleteTriggerBtn" class="btn-bulk-delete" onclick="openBulkDeleteModal()">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                    Delete Selected (<span id="bulkSelectedCount">0</span>)
                </button>
                <a href="{{ route('admin.registrations.export', request()->query()) }}" class="btn-primary-custom" style="text-decoration: none;">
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
                        <th class="col-address">Mailing Address</th>
                        <th class="col-center">State</th>
                        <th class="col-fee">Pre-Reg. Amount</th>
                        <th class="col-officer-pa">Program Advisor Name</th>
                        <th class="col-officer-mgr">Manager Name</th>
                        <th class="col-notes" style="min-width: 180px;">Notes</th>
                        <th class="col-date">Created Date</th>
                        <th class="col-actions" style="text-align: center; min-width: 110px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $index => $item)
                    <tr>
                        <td class="col-checkbox">
                            <input type="checkbox" class="table-row-checkbox row-select-checkbox" value="{{ $item->id }}" aria-label="Select {{ $item->nama_pelatih }}">
                        </td>
                        <td class="col-num">{{ $registrations->firstItem() ? ($registrations->firstItem() + $index) : ($index + 1) }}</td>
                        <td class="col-trainee-name"><strong>{{ $item->nama_pelatih }}</strong></td>
                        <td class="col-phone">{{ $item->no_telefon_pelatih }}</td>
                        <td class="col-phone">{{ $item->no_telefon_bapa ?? '-' }}</td>
                        <td class="col-phone">{{ $item->no_telefon_ibu ?? '-' }}</td>
                        <td class="col-center">{{ $item->nama_pusat_bertauliah }}</td>
                        <td class="col-program"><span class="badge-program">{{ $item->program_pilihan }}</span></td>
                        <td class="col-date">{{ $item->tarikh_pendaftaran->format('d/m/Y') }}</td>
                        <td class="col-address">
                            <div class="address-popover-wrapper {{ $index < 2 ? 'popover-down' : '' }}" tabindex="0">
                                <span class="address-preview" title="Click or hover to view full address">{{ Str::limit($item->alamat_surat_menyurat, 22, '...') }}</span>
                                <div class="address-popover">
                                    <div class="address-popover-title">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                                            <circle cx="12" cy="10" r="3"/>
                                        </svg>
                                        Full Residential Address
                                    </div>
                                    <div>{{ $item->alamat_surat_menyurat }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="col-center">
                            @if($item->negeri)
                                <span class="badge-state" style="background: rgba(188, 62, 33, 0.08); color: var(--sceptre-red); font-size: 0.75rem; font-weight: 600; padding: 0.2rem 0.55rem; border-radius: 4px; display: inline-block;">
                                    {{ $item->negeri }}
                                </span>
                            @else
                                <span style="color: var(--gray-400);">-</span>
                            @endif
                        </td>
                        <td class="col-fee amount-tag">RM {{ number_format($item->jumlah_pra_pendaftaran, 2) }}</td>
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
                        <td class="col-actions" style="text-align: center; white-space: nowrap;">
                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                <!-- View Details Action -->
                                <button type="button" class="action-btn action-btn-view" onclick="openViewModal({{ json_encode($item) }})" title="View Complete Details">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                                <!-- Edit Action -->
                                <button type="button" class="action-btn action-btn-edit" onclick="openEditModal({{ json_encode($item) }})" title="Edit Trainee Details">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                </button>
                                <!-- Delete Action -->
                                <button type="button" class="action-btn action-btn-delete" onclick="openDeleteModal({{ $item->id }}, '{{ addslashes($item->nama_pelatih) }}')" title="Delete Record">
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
                        <td colspan="17" style="text-align: center; padding: 2rem;">
                            No registered trainees found yet. Click "Register New" to begin.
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
                    'entries' => request('entries', 10),
                    'search' => request('search'),
                    'sort' => request('sort'),
                    'filter_by' => request('filter_by'),
                    'filter_val' => request('filter_val')
                ])->links('pagination.default') }}
                @endif
            </div>
            <div class="table-actions">
                <div class="entries-selector">
                    <label for="entriesPerPage">Show per Page :</label>
                    <div class="select-wrapper">
                        <select id="entriesPerPage" name="entries">
                            <option value="10" {{ request('entries', 10) == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('entries', 10) == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('entries', 10) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('entries', 10) == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <svg class="select-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const sortOrder = document.getElementById('sortOrder');
    const entriesPerPage = document.getElementById('entriesPerPage');

    const activeCategory = '{{ request('filter_by') }}';
    const activeVal = '{{ request('filter_val') }}';

    if (sortOrder) {
        sortOrder.addEventListener('change', function() {
            applyFilters();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                applyFilters();
            }
        });
    }

    if (entriesPerPage) {
        entriesPerPage.addEventListener('change', function() {
            applyFilters();
        });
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

    function applyFilters() {
        const url = new URL(window.location.href);

        // Search
        const searchVal = searchInput ? searchInput.value.trim() : '';
        if (searchVal) {
            url.searchParams.set('search', searchVal);
        } else {
            url.searchParams.delete('search');
        }

        // Sort
        const sortVal = sortOrder ? sortOrder.value : 'latest';
        if (sortVal && sortVal !== 'latest') {
            url.searchParams.set('sort', sortVal);
        } else {
            url.searchParams.delete('sort');
        }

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

        // Column Filter (Group Cards or Specific Group)
        if (activeCategory) {
            url.searchParams.set('filter_by', activeCategory);
            if (activeVal) {
                url.searchParams.set('filter_val', activeVal);
            } else {
                url.searchParams.delete('filter_val');
            }
        } else {
            url.searchParams.delete('filter_by');
            url.searchParams.delete('filter_val');
        }

        // Entries
        const entriesVal = entriesPerPage ? entriesPerPage.value : '10';
        url.searchParams.set('entries', entriesVal);
        url.searchParams.set('page', '1'); // Reset to page 1

        window.location.href = url.toString();
    }

    // Smart positioning and click toggle for popover
    document.querySelectorAll('.address-popover-wrapper').forEach(wrapper => {
        function checkPosition() {
            const rect = wrapper.getBoundingClientRect();
            // If less than 180px above viewport, show downwards
            if (rect.top < 180) {
                wrapper.classList.add('popover-down');
            }
        }

        wrapper.addEventListener('mouseenter', checkPosition);

        wrapper.addEventListener('click', function(e) {
            e.stopPropagation();
            checkPosition();
            const isActive = this.classList.contains('active');
            document.querySelectorAll('.address-popover-wrapper.active').forEach(w => w.classList.remove('active'));
            if (!isActive) {
                this.classList.add('active');
            }
        });
    });

    document.addEventListener('click', function() {
        document.querySelectorAll('.address-popover-wrapper.active').forEach(w => w.classList.remove('active'));
    });

    // 5-second Toast Message Controller
    const toast = document.getElementById('actionToast');
    if (toast) {
        // Slide in smoothly
        setTimeout(() => {
            toast.classList.add('toast-visible');
        }, 100);

        // Auto dismiss after exactly 5 seconds (5000ms)
        const toastTimer = setTimeout(() => {
            dismissToast();
        }, 5000);

        window.dismissToast = function() {
            clearTimeout(toastTimer);
            toast.classList.remove('toast-visible');
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 400);
        };
    }
});

// Modal Logic for View, Edit, and Delete
let currentViewItem = null;

function openViewModal(item) {
    if (!item) return;
    currentViewItem = item;
    document.getElementById('view_nama_pelatih').textContent = item.nama_pelatih || '-';
    document.getElementById('view_no_telefon_pelatih').textContent = item.no_telefon_pelatih || '-';
    document.getElementById('view_no_telefon_bapa').textContent = item.no_telefon_bapa || '-';
    document.getElementById('view_no_telefon_ibu').textContent = item.no_telefon_ibu || '-';
    document.getElementById('view_nama_pusat_bertauliah').textContent = item.nama_pusat_bertauliah || '-';
    document.getElementById('view_program_pilihan').textContent = item.program_pilihan || '-';
    
    // Format date
    let regDate = item.tarikh_pendaftaran;
    if (regDate && regDate.includes('T')) {
        regDate = regDate.split('T')[0];
    }
    document.getElementById('view_tarikh_pendaftaran').textContent = regDate || '-';
    
    document.getElementById('view_alamat_surat_menyurat').textContent = item.alamat_surat_menyurat || '-';
    document.getElementById('view_negeri').textContent = item.negeri || '-';
    document.getElementById('view_jumlah_pra_pendaftaran').textContent = 'RM ' + parseFloat(item.jumlah_pra_pendaftaran || 0).toFixed(2);
    document.getElementById('view_nama_pa').textContent = item.nama_pa || '-';
    document.getElementById('view_nama_pengurus').textContent = item.nama_pengurus || '-';
    document.getElementById('view_notes').textContent = item.notes || '-';
    
    document.getElementById('viewDetailsModal').style.display = 'flex';
}

function closeViewModal() {
    document.getElementById('viewDetailsModal').style.display = 'none';
}

function switchToEditModal() {
    closeViewModal();
    if (currentViewItem) {
        openEditModal(currentViewItem);
    }
}

function openEditModal(item) {
    if (!item) return;
    const form = document.getElementById('editTraineeForm');
    form.action = '{{ url("admin/registrations") }}/' + item.id;
    
    document.getElementById('edit_nama_pelatih').value = item.nama_pelatih || '';
    document.getElementById('edit_no_telefon_pelatih').value = item.no_telefon_pelatih || '';
    document.getElementById('edit_no_telefon_bapa').value = item.no_telefon_bapa || '';
    document.getElementById('edit_no_telefon_ibu').value = item.no_telefon_ibu || '';
    const centerSelect = document.getElementById('edit_nama_pusat_bertauliah');
    const centerVal = item.nama_pusat_bertauliah || '';
    if (centerVal && !Array.from(centerSelect.options).some(opt => opt.value === centerVal)) {
        const extraOpt = document.createElement('option');
        extraOpt.value = centerVal;
        extraOpt.textContent = centerVal;
        centerSelect.appendChild(extraOpt);
    }
    centerSelect.value = centerVal;

    const programSelect = document.getElementById('edit_program_pilihan');
    const programVal = item.program_pilihan || '';
    if (programVal && !Array.from(programSelect.options).some(opt => opt.value === programVal)) {
        const extraOpt = document.createElement('option');
        extraOpt.value = programVal;
        extraOpt.textContent = programVal;
        programSelect.appendChild(extraOpt);
    }
    programSelect.value = programVal;
    
    let regDate = item.tarikh_pendaftaran;
    if (regDate && regDate.includes('T')) {
        regDate = regDate.split('T')[0];
    }
    document.getElementById('edit_tarikh_pendaftaran').value = regDate || '';
    
    document.getElementById('edit_alamat_surat_menyurat').value = item.alamat_surat_menyurat || '';
    document.getElementById('edit_negeri').value = item.negeri || '';
    document.getElementById('edit_jumlah_pra_pendaftaran').value = parseFloat(item.jumlah_pra_pendaftaran || 0).toFixed(2);
    document.getElementById('edit_nama_pa').value = item.nama_pa || '';
    document.getElementById('edit_nama_pengurus').value = item.nama_pengurus || '';
    document.getElementById('edit_notes').value = item.notes || '';
    
    document.getElementById('editDetailsModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editDetailsModal').style.display = 'none';
}

function openDeleteModal(id, name) {
    const form = document.getElementById('deleteTraineeForm');
    form.action = '{{ url("admin/registrations") }}/' + id;
    document.getElementById('delete_trainee_name').textContent = name;
    document.getElementById('deleteRecordModal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteRecordModal').style.display = 'none';
}

function openImportModal() {
    const modal = document.getElementById('importExcelModal');
    const form = document.getElementById('importExcelForm');
    const filePill = document.getElementById('importFilePill');
    const submitBtn = document.getElementById('importSubmitBtn');
    if (form) form.reset();
    if (filePill) filePill.style.display = 'none';
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Import Data';
    }
    if (modal) modal.style.display = 'flex';
}

function closeImportModal() {
    const modal = document.getElementById('importExcelModal');
    if (modal) modal.style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('importExcelFile');
    const dropzone = document.getElementById('importDropzone');
    const filePill = document.getElementById('importFilePill');
    const fileNameEl = document.getElementById('importFileName');
    const importForm = document.getElementById('importExcelForm');
    const submitBtn = document.getElementById('importSubmitBtn');

    function updateSelectedFile(files) {
        if (files && files.length > 0 && filePill && fileNameEl) {
            fileNameEl.textContent = files[0].name;
            filePill.style.display = 'inline-flex';
        }
    }

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            updateSelectedFile(this.files);
        });
    }

    if (dropzone && fileInput) {
        dropzone.addEventListener('dragover', function(e) {
            e.preventDefault();
            dropzone.classList.add('is-dragover');
        });
        dropzone.addEventListener('dragleave', function() {
            dropzone.classList.remove('is-dragover');
        });
        dropzone.addEventListener('drop', function(e) {
            e.preventDefault();
            dropzone.classList.remove('is-dragover');
            if (e.dataTransfer && e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                updateSelectedFile(e.dataTransfer.files);
            }
        });
    }

    if (importForm && submitBtn) {
        importForm.addEventListener('submit', function(e) {
            const errorBox = document.getElementById('importClientError');
            if (errorBox) {
                errorBox.style.display = 'none';
                errorBox.textContent = '';
            }
            if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                e.preventDefault();
                if (errorBox) {
                    errorBox.textContent = 'Please select an Excel or CSV file before importing.';
                    errorBox.style.display = 'block';
                }
                return;
            }
            submitBtn.disabled = true;
            submitBtn.textContent = 'Importing...';
        });
    }
});

// Close modals when clicking backdrop
window.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-backdrop') || e.target.classList.contains('system-modal-backdrop')) {
        e.target.style.display = 'none';
    }
});
</script>

<!-- 1. VIEW DETAILS MODAL -->
<div id="viewDetailsModal" class="modal-backdrop" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.55); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: white; border-radius: 12px; width: 90%; max-width: 680px; max-height: 90vh; overflow-y: auto; box-shadow: 0 12px 30px rgba(0,0,0,0.25); border: 1px solid var(--gray-200);">
        <!-- Modal Header -->
        <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--gray-200); display: flex; justify-content: space-between; align-items: center; background: var(--transparent-yellow); border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(77, 14, 18, 0.08); color: var(--sceptre-red); display: flex; align-items: center; justify-content: center;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 1.15rem; font-weight: 700; color: var(--potting-soil);">Trainee Complete Details</h3>
                    <p style="margin: 0; font-size: 0.75rem; color: var(--gray-500);">Verified official registration record</p>
                </div>
            </div>
            <button type="button" onclick="closeViewModal()" style="background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer; color: var(--gray-500); padding: 0.2rem 0.5rem;">&times;</button>
        </div>

        <!-- Modal Body Content -->
        <div style="padding: 1.5rem;">
            <!-- Section 1 -->
            <div style="margin-bottom: 1.25rem;">
                <h4 style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--sceptre-red); font-weight: 700; border-bottom: 1px dashed var(--gray-300); padding-bottom: 0.4rem; margin-bottom: 0.85rem;">
                    Personal & Contact Information
                </h4>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.85rem; font-size: 0.85rem;">
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Trainee Full Name</span>
                        <strong id="view_nama_pelatih" style="color: var(--java-brown); font-size: 0.95rem;">-</strong>
                    </div>
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Trainee Phone</span>
                        <span id="view_no_telefon_pelatih" style="color: var(--java-brown); font-weight: 600;">-</span>
                    </div>
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Father's Phone</span>
                        <span id="view_no_telefon_bapa" style="color: var(--java-brown);">-</span>
                    </div>
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Mother's Phone</span>
                        <span id="view_no_telefon_ibu" style="color: var(--java-brown);">-</span>
                    </div>
                    <div style="grid-column: span 2;">
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Full Residential Address</span>
                        <div id="view_alamat_surat_menyurat" style="background: var(--gray-50); padding: 0.6rem 0.75rem; border-radius: 6px; border: 1px solid var(--gray-200); color: var(--java-brown); font-size: 0.85rem; margin-top: 0.25rem;">-</div>
                    </div>
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">State</span>
                        <span id="view_negeri" style="background: rgba(77, 14, 18, 0.08); color: var(--sceptre-red); font-weight: 600; padding: 0.2rem 0.55rem; border-radius: 4px; display: inline-block; margin-top: 0.25rem;">-</span>
                    </div>
                </div>
            </div>

            <!-- Section 2 -->
            <div style="margin-bottom: 1.25rem;">
                <h4 style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--sceptre-red); font-weight: 700; border-bottom: 1px dashed var(--gray-300); padding-bottom: 0.4rem; margin-bottom: 0.85rem;">
                    Institutional & Program Enrollment
                </h4>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.85rem; font-size: 0.85rem;">
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Institution Center</span>
                        <strong id="view_nama_pusat_bertauliah" style="color: var(--potting-soil);">-</strong>
                    </div>
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Enrolled Program</span>
                        <span id="view_program_pilihan" class="badge-program" style="display: inline-block; margin-top: 0.25rem;">-</span>
                    </div>
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Registration Date</span>
                        <span id="view_tarikh_pendaftaran" style="color: var(--java-brown); font-weight: 600;">-</span>
                    </div>
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Pre-Registration Fee</span>
                        <strong id="view_jumlah_pra_pendaftaran" style="color: #059669; font-size: 1rem;">-</strong>
                    </div>
                </div>
            </div>

            <!-- Section 3 -->
            <div>
                <h4 style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--sceptre-red); font-weight: 700; border-bottom: 1px dashed var(--gray-300); padding-bottom: 0.4rem; margin-bottom: 0.85rem;">
                    Officers In-Charge
                </h4>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.85rem; font-size: 0.85rem;">
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Program Advisor Name</span>
                        <strong id="view_nama_pa" style="color: var(--java-brown);">-</strong>
                    </div>
                    <div>
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Event / Center Manager</span>
                        <strong id="view_nama_pengurus" style="color: var(--java-brown);">-</strong>
                    </div>
                    <div style="grid-column: span 2;">
                        <span style="color: var(--gray-500); display: block; font-size: 0.75rem;">Admin / Staff Notes</span>
                        <div id="view_notes" style="background: var(--gray-50); padding: 0.6rem 0.75rem; border-radius: 6px; border: 1px solid var(--gray-200); color: var(--java-brown); font-size: 0.85rem; margin-top: 0.25rem;">-</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--gray-200); display: flex; justify-content: flex-end; background: var(--gray-50); border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
            <button type="button" onclick="switchToEditModal()" class="btn-primary-custom" style="padding: 0.55rem 1.35rem; display: inline-flex; align-items: center; gap: 8px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                <span>Edit</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>
        </div>
    </div>
</div>

<!-- 2. EDIT DETAILS MODAL -->
<div id="editDetailsModal" class="modal-backdrop" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.55); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
    <div style="background: white; border-radius: 12px; width: 92%; max-width: 720px; max-height: 90vh; overflow-y: auto; box-shadow: 0 12px 30px rgba(0,0,0,0.25); border: 1px solid var(--gray-200);">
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
                    <h3 style="margin: 0; font-size: 1.15rem; font-weight: 700; color: var(--potting-soil);">Edit Trainee Details</h3>
                    <p style="margin: 0; font-size: 0.75rem; color: var(--gray-500);">Modify and save trainee registration changes</p>
                </div>
            </div>
            <button type="button" onclick="closeEditModal()" style="background: none; border: none; font-size: 1.5rem; line-height: 1; cursor: pointer; color: var(--gray-500); padding: 0.2rem 0.5rem;">&times;</button>
        </div>

        <form id="editTraineeForm" method="POST">
            @csrf
            @method('PUT')
            <div style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1.25rem;">
                <!-- Row 1 -->
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Trainee Name <span class="req">*</span></label>
                        <input type="text" id="edit_nama_pelatih" name="nama_pelatih" class="form-input" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Trainee Phone <span class="req">*</span></label>
                        <input type="text" id="edit_no_telefon_pelatih" name="no_telefon_pelatih" class="form-input" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;">
                    </div>
                </div>

                <!-- Row 2 -->
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Father's Phone</label>
                        <input type="text" id="edit_no_telefon_bapa" name="no_telefon_bapa" class="form-input" style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Mother's Phone</label>
                        <input type="text" id="edit_no_telefon_ibu" name="no_telefon_ibu" class="form-input" style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;">
                    </div>
                </div>

                <!-- Row 3: Address & State -->
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Mailing Address <span class="req">*</span></label>
                        <textarea id="edit_alamat_surat_menyurat" name="alamat_surat_menyurat" rows="2" class="form-textarea" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;"></textarea>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">State <span class="req">*</span></label>
                        <select id="edit_negeri" name="negeri" class="form-select" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;">
                            <option value="Johor">Johor</option>
                            <option value="Kedah">Kedah</option>
                            <option value="Kelantan">Kelantan</option>
                            <option value="Melaka">Melaka</option>
                            <option value="Negeri Sembilan">Negeri Sembilan</option>
                            <option value="Pahang">Pahang</option>
                            <option value="Perak">Perak</option>
                            <option value="Perlis">Perlis</option>
                            <option value="Pulau Pinang">Pulau Pinang</option>
                            <option value="Sabah">Sabah</option>
                            <option value="Sarawak">Sarawak</option>
                            <option value="Selangor">Selangor</option>
                            <option value="Terengganu">Terengganu</option>
                            <option value="W.P. Kuala Lumpur">W.P. Kuala Lumpur</option>
                            <option value="W.P. Labuan">W.P. Labuan</option>
                            <option value="W.P. Putrajaya">W.P. Putrajaya</option>
                        </select>
                    </div>
                </div>

                <!-- Row 4: Center & Program -->
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Institution Center <span class="req">*</span></label>
                        <select id="edit_nama_pusat_bertauliah" name="nama_pusat_bertauliah" class="form-select" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;">
                            @foreach ($institutionCenters as $center)
                                <option value="{{ $center->name }}">{{ $center->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Selected Program <span class="req">*</span></label>
                        <select id="edit_program_pilihan" name="program_pilihan" class="form-select" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;">
                            @foreach ($selectedPrograms as $program)
                                <option value="{{ $program->name }}">{{ $program->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Row 5: Date & Fee & Officers -->
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Reg. Date <span class="req">*</span></label>
                        <input type="date" id="edit_tarikh_pendaftaran" name="tarikh_pendaftaran" class="form-input" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Program Advisor Name <span class="req">*</span></label>
                        <input type="text" id="edit_nama_pa" name="nama_pa" class="form-input" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Manager Name <span class="req">*</span></label>
                        <input type="text" id="edit_nama_pengurus" name="nama_pengurus" class="form-input" required style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;">
                    </div>
                </div>

                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Pre-Registration Fee (RM) <span class="req">*</span></label>
                    <input type="number" step="0.01" min="0" id="edit_jumlah_pra_pendaftaran" name="jumlah_pra_pendaftaran" class="form-input" required style="width: 100%; max-width: 200px; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;">
                </div>

                <div>
                    <label for="edit_notes" style="display: block; font-size: 0.8125rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem;">Notes</label>
                    <textarea id="edit_notes" name="notes" rows="2" class="form-textarea" placeholder="Add admin or staff notes (optional)..." style="width: 100%; padding: 0.55rem 0.75rem; border: 1.5px solid var(--gray-300); border-radius: 6px;"></textarea>
                </div>
            </div>

            <!-- Modal Footer -->
            <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--gray-200); display: flex; justify-content: flex-end; gap: 0.75rem; background: var(--gray-50); border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                <button type="button" onclick="closeEditModal()" class="btn-secondary-custom">Cancel</button>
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

<!-- 3. DELETE CONFIRMATION MODAL -->
<div id="deleteRecordModal" class="modal-backdrop" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.55); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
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
            Are you sure you want to delete <strong id="delete_trainee_name" style="color: var(--java-brown);"></strong>? This action cannot be undone.
        </p>
        <form id="deleteTraineeForm" method="POST">
            @csrf
            @method('DELETE')
            <div style="display: flex; justify-content: center; gap: 0.75rem;">
                <button type="button" onclick="closeDeleteModal()" class="btn-secondary-custom">Cancel</button>
                <button type="submit" style="background: #dc2626; color: white; border: none; padding: 0.6rem 1.25rem; border-radius: 6px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; font-size: 0.875rem;">
                    Delete
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. IMPORT EXCEL MODAL -->
<div id="importExcelModal" class="system-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="importExcelTitle">
    <div class="system-modal-box">
        <div class="system-modal-header">
            <div class="system-modal-header-left">
                <div class="system-modal-icon" style="background: rgba(5, 150, 105, 0.12); color: #059669;">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                </div>
                <div>
                    <h3 class="system-modal-title" id="importExcelTitle">Import (excel)</h3>
                    <p class="system-modal-subtitle">Upload an Excel or CSV file to register trainees in bulk</p>
                </div>
            </div>
            <button type="button" class="system-modal-close" onclick="closeImportModal()" aria-label="Close modal">&times;</button>
        </div>

        <form id="importExcelForm" action="{{ route('admin.registrations.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="system-modal-body">
                <label for="importExcelFile" id="importDropzone" class="import-dropzone">
                    <span class="import-dropzone-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="12" y1="18" x2="12" y2="12"/>
                            <polyline points="9 15 12 12 15 15"/>
                        </svg>
                    </span>
                    <span class="import-dropzone-title">Click to choose or drag &amp; drop Excel file</span>
                    <span class="import-dropzone-sub">Supported formats: .xlsx, .xls, .csv (Max 5 MB)</span>
                </label>
                <input type="file" id="importExcelFile" name="excel_file" accept=".xlsx,.xls,.csv" style="display: none;">

                <div id="importClientError" class="option-manager-error" style="display: none;"></div>

                <div id="importFilePill" class="import-file-pill">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                    <span id="importFileName"></span>
                </div>

                <div class="import-info-box">
                    Imported trainees are added directly to <strong>Trainee Management</strong> and automatically synced with <strong>Bill Management</strong> (default Total Register: <strong>RM 1,900.00</strong>; duplicate Trainee Names are skipped).
                </div>
            </div>

            <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--gray-200); display: flex; justify-content: flex-end; gap: 0.75rem; background: var(--gray-50); border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                <button type="button" onclick="closeImportModal()" class="btn-secondary-custom">Cancel</button>
                <button type="submit" id="importSubmitBtn" class="btn-import-excel" style="padding: 0.55rem 1.15rem;">
                    Import Data
                </button>
            </div>
        </form>
    </div>
</div>

@include('admin.partials.bulk-delete-modal')
@endsection
