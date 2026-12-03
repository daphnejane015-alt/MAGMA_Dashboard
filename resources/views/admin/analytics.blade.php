@extends('layouts.admin')

@section('title', 'Reports - MAGMA Digital Workspace')
@section('header_title', 'Reports')

@section('breadcrumbs')
    <div class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>
    <div class="breadcrumb-item">Management</div>
    <div class="breadcrumb-item active">Reports</div>
@endsection

@section('content')
<div class="content-container">

    <!-- 1. Report Period Filter Card (Same as Bill Management) -->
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

    <!-- 2. Filter Card Box (All Bill Management Filters) -->
    <div class="filter-panel-card" style="margin-bottom: 1.5rem;">
        <div class="filter-panel-top">
            <div class="search-box filter-panel-search">
                <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="searchInput" placeholder="Search trainee, institution, program advisor, or manager..." value="{{ request('search') }}">
            </div>

            <div class="filter-panel-selectors">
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

        <div class="billing-pill-filters-row">
            <!-- Institution Center -->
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

            <!-- State -->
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

            <!-- Program -->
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

            <!-- Program Advisor -->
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

            <!-- Manager -->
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

            <!-- Status -->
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

            <!-- Reset -->
            <a href="{{ route('admin.analytics') }}" class="btn-pill-reset" title="Reset all filters">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                    <path d="M3 3v5h5"/>
                </svg>
                Reset
            </a>
        </div>

        <div class="filter-panel-meta">
            <span class="filter-meta-left">
                Analyzing <strong>{{ number_format($totalFilteredRecords) }}</strong> trainee record(s)
            </span>
            <span class="filter-meta-right">Status breakdown, outstanding balances, and registration trend</span>
        </div>
    </div>

    <!-- 3. 2x2 Financial & Balance Analytics Grid (from Reference Image) -->
    <div class="reports-grid-2">

        <!-- Top-Left: Horizontal Bar Chart (Top 5 Institutions) -->
        <div class="records-table-card report-panel-card">
            <div class="records-table-header report-panel-header">
                <h4>{{ $reportPanelMeta['hbar_title'] }}</h4>
            </div>
            <div class="report-panel-body">
                @if(count($topCentersChart) > 0)
                    <div id="hbarChart" class="report-hbar-wrap"></div>
                @else
                    <div class="report-empty-state">{{ $reportPanelMeta['hbar_empty'] }}</div>
                @endif
            </div>
        </div>

        <!-- Top-Right: Donut Chart with Slice Percentages & Right Legend -->
        <div class="records-table-card report-panel-card">
            <div class="records-table-header report-panel-header">
                <h4>{{ $reportPanelMeta['donut_title'] }}</h4>
                <span class="report-panel-sub">RM {{ number_format($totalAllCenterBalance, 2) }} total</span>
            </div>
            <div class="report-panel-body">
                @if(count($balanceDonutData) > 0)
                    <div class="report-donut-layout">
                        <div class="report-donut-wrap">
                            <svg id="reportDonutSvg" viewBox="0 0 240 240" class="report-donut-svg" role="img" aria-label="{{ $reportPanelMeta['donut_title'] }}"></svg>
                        </div>
                        <ul class="report-donut-legend">
                            @foreach($balanceDonutData as $slice)
                                <li>
                                    <span class="report-legend-dot" style="background-color: {{ $slice['color'] }};"></span>
                                    <span class="report-legend-label" title="{{ $slice['label'] }}">{{ $slice['label'] }}</span>
                                    <span class="report-legend-pct">{{ $slice['percent'] }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="report-empty-state">{{ $reportPanelMeta['donut_empty'] }}</div>
                @endif
            </div>
        </div>

        <!-- Bottom-Left: Status Summary Table -->
        <div class="records-table-card report-panel-card">
            <div class="records-table-header report-panel-header">
                <h4>Status Summary</h4>
                <!--<span class="report-panel-sub">Enrollment &amp; fee breakdown by status</span>-->
            </div>
            <div class="table-responsive report-table-scroll">
                <table class="custom-table table-bordered report-compact-table">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Trainees</th>
                            <th>Share</th>
                            <th>Total Fee (RM)</th>
                            <th>Pre-Reg (RM)</th>
                            <th>Balance Due</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($statusRows as $row)
                            <tr>
                                <td style="text-align: center;">
                                    <span class="dashboard-status-badge {{ $row['badge'] }}">{{ $row['status'] }}</span>
                                </td>
                                <td class="report-cell-num" style="text-align: center; font-weight: 700;">{{ number_format($row['count']) }}</td>
                                <td class="report-cell-num" style="text-align: center; color: var(--gray-500); font-weight: 600;">{{ $row['percent'] }}%</td>
                                <td class="report-cell-num">{{ number_format($row['total_fee'], 2) }}</td>
                                <td class="report-cell-num" style="color: #059669; font-weight: 600;">{{ number_format($row['pre_reg'], 2) }}</td>
                                <td class="report-cell-num report-cell-total {{ $row['balance'] > 0 ? 'tint-coral' : '' }}">{{ number_format($row['balance'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 1.5rem; color: var(--gray-500);">No records found for the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="report-grand-total-row">
                            <td style="text-align: center;">Grand Total</td>
                            <td class="report-cell-num" style="text-align: center;">{{ number_format($statusTotals['count']) }}</td>
                            <td class="report-cell-num" style="text-align: center;">{{ $statusTotals['count'] > 0 ? '100%' : '0%' }}</td>
                            <td class="report-cell-num">{{ number_format($statusTotals['total_fee'], 2) }}</td>
                            <td class="report-cell-num">{{ number_format($statusTotals['pre_reg'], 2) }}</td>
                            <td class="report-cell-num">RM {{ number_format($statusTotals['balance'], 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Bottom-Right: Pending Balance / Filtered Status Trainees Table -->
        <div class="records-table-card report-panel-card">
            <div class="records-table-header report-panel-header">
                <h4>{{ $reportPanelMeta['table_title'] }}</h4>
                <span class="report-panel-sub">{{ $reportPanelMeta['table_sub'] }}</span>
            </div>
            <div class="table-responsive report-table-scroll">
                <table class="custom-table table-bordered report-compact-table">
                    <thead>
                        <tr>
                            <th>Trainee</th>
                            <th>Institution</th>
                            <th>Reg. Date</th>
                            <th>{{ $reportPanelMeta['table_col4'] }}</th>
                            <th>{{ $reportPanelMeta['table_col5'] }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($unpaidTrainees as $item)
                            <tr>
                                <td class="report-cell-name" title="{{ $item['name'] }}">{{ $item['name'] }}</td>
                                <td class="report-cell-name" title="{{ $item['center'] }}">{{ $item['center'] }}</td>
                                <td style="text-align: center; white-space: nowrap;">{{ $item['reg_date'] }}</td>
                                <td class="report-cell-num">{{ number_format($item['col4_val'] ?? $item['pre_reg'], 2) }}</td>
                                <td class="report-cell-num report-cell-total {{ $reportPanelMeta['table_col5_tint'] }}">{{ number_format($item['col5_val'] ?? $item['balance'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 1.5rem; color: var(--gray-500);">{{ $reportPanelMeta['table_empty'] }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if(count($unpaidTrainees) > 0)
                        <tfoot>
                            <tr class="report-grand-total-row">
                                <td colspan="4" style="text-align: right;">Grand Total</td>
                                <td class="report-cell-num">RM {{ number_format($unpaidGrandTotal, 2) }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- 4. Registration Overview Bar Chart (Dynamic by active filter, without period switcher) -->
    <div class="records-table-card dashboard-bar-card">
        <div class="records-table-header">
            <div>
                <h4 style="font-weight: 700; font-size: 1rem; margin: 0;">Registration Overview</h4>
                <span style="font-size: 0.8rem; color: var(--gray-500);">{{ $barChart['subtitle'] }}</span>
            </div>
        </div>

        <div class="dashboard-bar-body">
            <div class="dashboard-bar-chart" id="reportBarChart">
                <div class="bar-y-axis" id="reportBarYAxis"></div>
                <div class="bar-plot-area">
                    <div class="bar-gridlines" id="reportBarGridlines"></div>
                    <div class="bar-columns" id="reportBarColumns"></div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Bill Management Filter Synchronization
    var baseUrl = @json(route('admin.analytics'));
    var periodButtons = document.querySelectorAll('.period-pill');
    var dateInput = document.getElementById('reportDate');
    var searchInput = document.getElementById('searchInput');
    var sortSelect = document.getElementById('sortOrder');
    var filterIds = ['centerFilter', 'stateFilter', 'programFilter', 'paFilter', 'managerFilter', 'statusFilter'];
    var activePeriod = @json($period);

    function applyFilters() {
        var params = new URLSearchParams();
        if (activePeriod && activePeriod !== 'all') {
            params.set('period', activePeriod);
            if (dateInput && dateInput.value) {
                params.set('date', dateInput.value);
            }
        }
        if (searchInput && searchInput.value.trim() !== '') {
            params.set('search', searchInput.value.trim());
        }
        if (sortSelect && sortSelect.value && sortSelect.value !== 'latest') {
            params.set('sort', sortSelect.value);
        }
        filterIds.forEach(function (id) {
            var el = document.getElementById(id);
            if (el && el.value) {
                params.set(el.name, el.value);
            }
        });
        var qs = params.toString();
        window.location.href = qs ? (baseUrl + '?' + qs) : baseUrl;
    }

    periodButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            activePeriod = this.getAttribute('data-period') || 'all';
            if (dateInput) {
                dateInput.disabled = activePeriod === 'all';
            }
            applyFilters();
        });
    });

    if (dateInput) {
        dateInput.addEventListener('change', function () {
            if (activePeriod !== 'all') applyFilters();
        });
    }

    var searchTimer = null;
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(applyFilters, 450);
        });
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(searchTimer);
                applyFilters();
            }
        });
    }

    if (sortSelect) sortSelect.addEventListener('change', applyFilters);
    filterIds.forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('change', applyFilters);
    });

    // 2. Top-Left Horizontal Bar Chart
    var topCenters = @json($topCentersChart ?? []);
    var hbarWrap = document.getElementById('hbarChart');
    if (hbarWrap && topCenters.length > 0) {
        var maxAmt = Math.max.apply(null, topCenters.map(function (c) { return c.amount; }).concat([1]));
        var axisMax = Math.ceil(maxAmt / 1000) * 1000;
        if (axisMax < 1000) axisMax = maxAmt;

        var rowsHtml = '<div class="report-hbar-rows">';
        topCenters.forEach(function (item) {
            var widthPct = axisMax > 0 ? Math.max(8, (item.amount / axisMax) * 100) : 0;
            rowsHtml += '<div class="report-hbar-row">'
                + '<div class="report-hbar-label" title="' + item.label + '">' + item.label + '</div>'
                + '<div class="report-hbar-track">'
                + '<div class="report-hbar-fill" style="width:' + widthPct.toFixed(1) + '%; background-color:' + item.color + ';">'
                + '<span>RM ' + item.amount.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 0 }) + '</span>'
                + '</div>'
                + '</div>'
                + '</div>';
        });
        rowsHtml += '</div>';

        rowsHtml += '<div class="report-hbar-axis">';
        for (var s = 0; s <= 4; s++) {
            var val = Math.round((axisMax / 4) * s);
            rowsHtml += '<span>' + (val >= 1000 ? (val / 1000).toFixed(val % 1000 === 0 ? 0 : 1) + 'K' : val) + '</span>';
        }
        rowsHtml += '</div>';
        hbarWrap.innerHTML = rowsHtml;
    }

    // 3. Top-Right Donut Chart with Percentage Labels
    var donutData = @json($balanceDonutData ?? []);
    var donutSvg = document.getElementById('reportDonutSvg');
    if (donutSvg && donutData.length > 0) {
        var totalAmt = donutData.reduce(function (acc, s) { return acc + s.amount; }, 0);
        if (totalAmt > 0) {
            var cx = 120, cy = 120, rOut = 98, rIn = 52;
            var startA = -Math.PI / 2;

            function pt(r, a) {
                return { x: cx + r * Math.cos(a), y: cy + r * Math.sin(a) };
            }

            donutData.forEach(function (slice) {
                var span = donutData.length === 1 ? Math.PI * 1.9999 : (slice.amount / totalAmt) * Math.PI * 2;
                var endA = startA + span;
                var p1 = pt(rOut, startA), p2 = pt(rOut, endA);
                var p3 = pt(rIn, endA), p4 = pt(rIn, startA);
                var large = span > Math.PI ? 1 : 0;

                var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                path.setAttribute('d', [
                    'M', p1.x.toFixed(2), p1.y.toFixed(2),
                    'A', rOut, rOut, 0, large, 1, p2.x.toFixed(2), p2.y.toFixed(2),
                    'L', p3.x.toFixed(2), p3.y.toFixed(2),
                    'A', rIn, rIn, 0, large, 0, p4.x.toFixed(2), p4.y.toFixed(2),
                    'Z'
                ].join(' '));
                path.setAttribute('fill', slice.color);
                path.setAttribute('stroke', '#ffffff');
                path.setAttribute('stroke-width', '2');

                var title = document.createElementNS('http://www.w3.org/2000/svg', 'title');
                title.textContent = slice.label + ': RM ' + slice.amount.toLocaleString(undefined, { minimumFractionDigits: 2 }) + ' (' + slice.percent + '%)';
                path.appendChild(title);
                donutSvg.appendChild(path);

                if (slice.percent >= 7) {
                    var midA = startA + span / 2;
                    var lp = pt((rOut + rIn) / 2, midA);
                    var txt = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                    txt.setAttribute('x', lp.x.toFixed(1));
                    txt.setAttribute('y', (lp.y + 4).toFixed(1));
                    txt.setAttribute('text-anchor', 'middle');
                    txt.setAttribute('fill', '#ffffff');
                    txt.setAttribute('font-size', '10.5');
                    txt.setAttribute('font-weight', '700');
                    txt.textContent = slice.percent + '%';
                    donutSvg.appendChild(txt);
                }

                startA = endA;
            });
        }
    }

    // 4. Dynamic Registration Overview Bar Chart (Same as Dashboard, without period switcher)
    var monthlyData = @json($barChart ?? ['labels' => [], 'counts' => []]);
    var barYAxis = document.getElementById('reportBarYAxis');
    var barGridlines = document.getElementById('reportBarGridlines');
    var barColumns = document.getElementById('reportBarColumns');

    if (barYAxis && barGridlines && barColumns && monthlyData.labels) {
        var maxRaw = Math.max.apply(null, monthlyData.counts.concat([0]));
        var step = Math.max(1, Math.ceil(maxRaw / 4));
        var yMax = step * 4;

        for (var t = 4; t >= 0; t--) {
            var tick = document.createElement('span');
            tick.textContent = t * step;
            barYAxis.appendChild(tick);

            var line = document.createElement('div');
            line.className = 'bar-gridline';
            barGridlines.appendChild(line);
        }

        monthlyData.labels.forEach(function (label, idx) {
            var count = monthlyData.counts[idx] || 0;
            var pct = yMax > 0 ? (count / yMax) * 100 : 0;

            var col = document.createElement('div');
            col.className = 'bar-col';

            var track = document.createElement('div');
            track.className = 'bar-track';

            var fill = document.createElement('div');
            fill.className = 'bar-fill';
            fill.style.height = (count > 0 ? Math.max(pct, 4) : 0) + '%';

            var tooltip = document.createElement('div');
            tooltip.className = 'bar-tooltip';
            tooltip.innerHTML = '<div class="bar-tooltip-title">' + label + '</div><div class="bar-tooltip-val"><span class="bar-tooltip-dot"></span>Registrations <strong>' + count + '</strong></div>';

            fill.appendChild(tooltip);
            track.appendChild(fill);

            var xLabel = document.createElement('div');
            xLabel.className = 'bar-x-label';
            xLabel.textContent = label;
            xLabel.title = label;

            col.appendChild(track);
            col.appendChild(xLabel);
            barColumns.appendChild(col);
        });
    }
});
</script>
@endpush
