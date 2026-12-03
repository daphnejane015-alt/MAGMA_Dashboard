@extends('layouts.admin')

@section('title', 'MAGMA - Admin Dashboard')
@section('header_title', 'Dashboard')

@section('breadcrumbs')
    <div class="breadcrumb-item active">Dashboard</div>
@endsection

@section('content')
<div class="content-container">
    <!-- Welcome Message -->
    <div class="welcome-section">
        <h2 style="margin-bottom: 0;">Welcome, {{ auth()->check() ? auth()->user()->name : 'Admin' }}!</h2>
    </div>

    <!-- Top KPI Statistic Cards (Same as Student Management) -->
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

        <!-- Bill Management KPI Cards -->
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

        <div class="kpi-stat-card kpi-card-success">
            <div class="kpi-stat-icon icon-success">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <div class="kpi-stat-body">
                <div class="kpi-stat-value" style="color: #059669;">{{ number_format($approvedCount ?? 0) }}</div>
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
                <div class="kpi-stat-value" style="color: #d97706;">{{ number_format($pendingCount ?? 0) }}</div>
                <div class="kpi-stat-label">Pending Balance (Bill)</div>
            </div>
        </div>
    </div>

    <!-- Category Filters (Aligned with Student Management) -->
    <div class="filter-panel-card" style="margin-bottom: 1.5rem;">
        <div class="billing-pill-filters-row" style="margin-top: 0; padding-top: 0; border-top: none;">
            <a href="{{ route('admin.dashboard', ['filter_by' => 'center']) }}"
               class="pill-filter-btn {{ ($activeBy ?? '') === 'center' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm0 13.73L5 12.91V17c0 2.21 3.13 4 7 4s7-1.79 7-4v-4.09l-7 3.82z"/>
                </svg>
                All Institution
            </a>

            <a href="{{ route('admin.dashboard', ['filter_by' => 'state']) }}"
               class="pill-filter-btn {{ ($activeBy ?? '') === 'state' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1112 6.5a2.5 2.5 0 010 5z"/>
                </svg>
                All State
            </a>

            <a href="{{ route('admin.dashboard', ['filter_by' => 'program']) }}"
               class="pill-filter-btn {{ ($activeBy ?? '') === 'program' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                </svg>
                All Program
            </a>

            <a href="{{ route('admin.dashboard', ['filter_by' => 'pa_name']) }}"
               class="pill-filter-btn {{ ($activeBy ?? '') === 'pa_name' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                All Program Advisor
            </a>

            <a href="{{ route('admin.dashboard', ['filter_by' => 'manager_name']) }}"
               class="pill-filter-btn {{ ($activeBy ?? '') === 'manager_name' ? 'is-active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/>
                    <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>
                </svg>
                All Manager
            </a>
        </div>
    </div>

    <!-- Pie Chart Section (Always shown, defaulting to first filter) -->
    @if(!empty($activeBy) && !empty($chartLabel))
        <div class="records-table-card dashboard-chart-card">
            <div class="records-table-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                <h4 style="font-weight: 700; font-size: 1rem; margin: 0;">{{ $chartLabel }} Breakdown</h4>
                <span class="category-badge">{{ count($chartData) }} {{ count($chartData) === 1 ? 'Group' : 'Groups' }}</span>
            </div>

            @if(count($chartData) > 0)
                <div class="dashboard-pie-layout">
                    <!-- Interactive SVG Pie/Donut Chart -->
                    <div class="dashboard-pie-visual">
                        <div class="dashboard-pie-wrap">
                            <svg id="dashboardPieSvg" viewBox="0 0 260 260" class="dashboard-pie-svg" role="img" aria-label="{{ $chartLabel }} Pie Chart"></svg>
                            <div class="dashboard-pie-center">
                                <div class="dashboard-pie-center-value" id="pieCenterValue">{{ number_format($chartTotalCount) }}</div>
                                <div class="dashboard-pie-center-label" id="pieCenterLabel">Total Trainees</div>
                            </div>
                        </div>
                        <div class="dashboard-pie-total-fee">
                            Total Pre-Reg: <strong>RM {{ number_format($chartTotalAmount, 2) }}</strong>
                        </div>
                    </div>

                    <!-- Detailed Legend & Breakdown Table -->
                    <div class="dashboard-pie-legend">
                        <table class="custom-table table-bordered dashboard-legend-table">
                            <thead>
                                <tr>
                                    <th>{{ $chartLabel }}</th>
                                    <th>Trainees</th>
                                    <th>Share</th>
                                    <th>Pre-Reg (RM)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($chartData as $index => $slice)
                                    <tr class="pie-legend-row" data-slice-index="{{ $index }}">
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 0.55rem;">
                                                <span class="pie-color-dot" style="background-color: {{ $slice['color'] }};"></span>
                                                <span style="font-weight: 600;">{{ $slice['label'] }}</span>
                                            </div>
                                        </td>
                                        <td style="text-align: right; font-weight: 700;">{{ number_format($slice['count']) }}</td>
                                        <td style="text-align: right; color: var(--gray-500); font-weight: 600;">{{ $slice['percent'] }}%</td>
                                        <td style="text-align: right; font-weight: 600; color: #059669;">RM {{ number_format($slice['amount'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="dashboard-chart-empty">
                    No records found for {{ $chartLabel }}.
                </div>
            @endif
        </div>
    @else
        <div class="records-table-card dashboard-chart-empty">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" style="color: var(--sceptre-red); margin-bottom: 0.6rem;">
                <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
                <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
            </svg>
            <div style="font-weight: 700; font-size: 0.95rem; margin-bottom: 0.25rem;">Select a Filter to View Pie Chart</div>
            <p style="font-size: 0.825rem; color: var(--gray-500); margin: 0;">Click any category above (Institution, State, Program, Program Advisor, or Manager) to display its pie chart breakdown.</p>
        </div>
    @endif

    <!-- Registration Overview Bar Chart (Daily / Weekly / Monthly) -->
    <div class="records-table-card dashboard-bar-card">
        <div class="records-table-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div>
                <h4 style="font-weight: 700; font-size: 1rem; margin: 0;">Registration Overview</h4>
                <span id="barChartSubtitle" style="font-size: 0.8rem; color: var(--gray-500);">Last 6 months registration</span>
            </div>
            <div class="bar-period-switcher" role="group" aria-label="Registration Overview Period">
                <button type="button" class="bar-period-btn" data-period="daily">Daily</button>
                <button type="button" class="bar-period-btn" data-period="weekly">Weekly</button>
                <button type="button" class="bar-period-btn active" data-period="monthly">Monthly</button>
            </div>
        </div>

        <div class="dashboard-bar-body">
            <div class="dashboard-bar-chart" id="dashboardBarChart">
                <div class="bar-y-axis" id="barYAxis"></div>
                <div class="bar-plot-area">
                    <div class="bar-gridlines" id="barGridlines"></div>
                    <div class="bar-columns" id="barColumns"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Registrations (5 Most Recent + Dots Link to Reports) -->
    <div class="records-table-card dashboard-recent-card">
        <div class="records-table-header">
            <h4 style="font-weight: 700; font-size: 1rem; margin: 0;">Recent Registrations</h4>
        </div>
        <div class="table-responsive">
            <table class="custom-table table-bordered dashboard-recent-table">
                <thead>
                    <tr>
                        <th>Trainee</th>
                        <th>Registration Date</th>
                        <th>Created Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentRegistrations ?? [] as $item)
                        @php
                            $totalReg = (float) ($item->jumlah_yuran_pendaftaran ?? 1900.00);
                            $preReg = (float) ($item->jumlah_pra_pendaftaran ?? 0);
                            $effectiveStatus = $item->status ?: ($preReg >= $totalReg && $totalReg > 0 ? 'Approved' : 'Pending');
                            $statusClass = $effectiveStatus === 'Approved' ? 'status-approved' : ($effectiveStatus === 'Rejected' ? 'status-rejected' : 'status-pending');
                        @endphp
                        <tr>
                            <td style="font-weight: 600;">{{ $item->nama_pelatih }}</td>
                            <td>{{ $item->tarikh_pendaftaran ? $item->tarikh_pendaftaran->format('d/m/Y') : '-' }}</td>
                            <td>
                                <span>{{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}</span>
                                <span style="font-size: 0.75rem; color: var(--gray-500); margin-left: 4px;">{{ $item->created_at ? $item->created_at->format('h:i A') : '' }}</span>
                            </td>
                            <td style="text-align: center;">
                                <span class="dashboard-status-badge {{ $statusClass }}">{{ $effectiveStatus }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 1.5rem; color: var(--gray-500);">
                                No recent registrations found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="dashboard-recent-dots-wrap">
            <a href="{{ route('admin.billing.index') }}" class="dashboard-recent-dots" title="View all in Bill Management" aria-label="View all registrations in Bill Management">
                <span></span><span></span><span></span>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Pie Chart
        var slices = @json($chartData ?? []);
        var totalCount = {{ (int) ($chartTotalCount ?? 0) }};
        var svg = document.getElementById('dashboardPieSvg');
        var centerValue = document.getElementById('pieCenterValue');
        var centerLabel = document.getElementById('pieCenterLabel');

        if (svg && slices.length && totalCount > 0) {
            var cx = 130, cy = 130, rOuter = 112, rInner = 64;
            var startAngle = -Math.PI / 2;

            function polarToCartesian(cx, cy, r, angle) {
                return { x: cx + r * Math.cos(angle), y: cy + r * Math.sin(angle) };
            }

            function createDonutPath(cx, cy, rOut, rIn, a1, a2) {
                var p1 = polarToCartesian(cx, cy, rOut, a1);
                var p2 = polarToCartesian(cx, cy, rOut, a2);
                var p3 = polarToCartesian(cx, cy, rIn, a2);
                var p4 = polarToCartesian(cx, cy, rIn, a1);
                var largeArc = (a2 - a1) > Math.PI ? 1 : 0;
                return [
                    'M', p1.x.toFixed(2), p1.y.toFixed(2),
                    'A', rOut, rOut, 0, largeArc, 1, p2.x.toFixed(2), p2.y.toFixed(2),
                    'L', p3.x.toFixed(2), p3.y.toFixed(2),
                    'A', rIn, rIn, 0, largeArc, 0, p4.x.toFixed(2), p4.y.toFixed(2),
                    'Z'
                ].join(' ');
            }

            var pathElements = [];
            var legendRows = document.querySelectorAll('.pie-legend-row');

            slices.forEach(function (slice, idx) {
                var ratio = slice.count / totalCount;
                var angleSpan = slices.length === 1 ? Math.PI * 1.9999 : ratio * Math.PI * 2;
                var endAngle = startAngle + angleSpan;

                var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                path.setAttribute('d', createDonutPath(cx, cy, rOuter, rInner, startAngle, endAngle));
                path.setAttribute('fill', slice.color);
                path.setAttribute('stroke', 'var(--white)');
                path.setAttribute('stroke-width', '2');
                path.style.cursor = 'pointer';
                path.style.transition = 'transform 0.2s ease, opacity 0.2s ease';
                path.style.transformOrigin = cx + 'px ' + cy + 'px';

                var title = document.createElementNS('http://www.w3.org/2000/svg', 'title');
                title.textContent = slice.label + ': ' + slice.count + ' (' + slice.percent + '%)';
                path.appendChild(title);

                function highlightSlice() {
                    pathElements.forEach(function (el, i) {
                        el.style.opacity = (i === idx) ? '1' : '0.45';
                        el.style.transform = (i === idx) ? 'scale(1.03)' : 'scale(1)';
                    });
                    legendRows.forEach(function (row, i) {
                        row.classList.toggle('is-highlighted', i === idx);
                    });
                    centerValue.textContent = slice.count + ' (' + slice.percent + '%)';
                    centerLabel.textContent = slice.label;
                }

                function resetHighlight() {
                    pathElements.forEach(function (el) {
                        el.style.opacity = '1';
                        el.style.transform = 'scale(1)';
                    });
                    legendRows.forEach(function (row) {
                        row.classList.remove('is-highlighted');
                    });
                    centerValue.textContent = totalCount.toLocaleString();
                    centerLabel.textContent = 'Total Trainees';
                }

                path.addEventListener('mouseenter', highlightSlice);
                path.addEventListener('mouseleave', resetHighlight);
                if (legendRows[idx]) {
                    legendRows[idx].addEventListener('mouseenter', highlightSlice);
                    legendRows[idx].addEventListener('mouseleave', resetHighlight);
                }

                svg.appendChild(path);
                pathElements.push(path);
                startAngle = endAngle;
            });
        }

        // 2. Registration Overview Bar Chart (Daily / Weekly / Monthly)
        var barDatasets = @json($barChartDatasets ?? []);
        var barYAxis = document.getElementById('barYAxis');
        var barGridlines = document.getElementById('barGridlines');
        var barColumns = document.getElementById('barColumns');
        var barSubtitle = document.getElementById('barChartSubtitle');
        var periodBtns = document.querySelectorAll('.bar-period-btn');

        function renderBarChart(period) {
            var ds = barDatasets[period];
            if (!ds || !barYAxis || !barGridlines || !barColumns) return;

            barSubtitle.textContent = ds.subtitle;

            var maxRaw = Math.max.apply(null, ds.counts.concat([0]));
            var step = Math.max(1, Math.ceil(maxRaw / 4));
            var yMax = step * 4;

            barYAxis.innerHTML = '';
            barGridlines.innerHTML = '';
            for (var t = 4; t >= 0; t--) {
                var tick = document.createElement('span');
                tick.textContent = t * step;
                barYAxis.appendChild(tick);

                var line = document.createElement('div');
                line.className = 'bar-gridline';
                barGridlines.appendChild(line);
            }

            barColumns.innerHTML = '';
            ds.labels.forEach(function (label, idx) {
                var count = ds.counts[idx] || 0;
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

        periodBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                periodBtns.forEach(function (b) { b.classList.remove('active'); });
                this.classList.add('active');
                renderBarChart(this.getAttribute('data-period'));
            });
        });

        renderBarChart('monthly');
    });
</script>
@endpush
