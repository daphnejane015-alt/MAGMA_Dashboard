<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StudentRegistration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin')->only(['staff', 'storeStaff', 'updateStaff', 'updateStaffRole', 'destroyStaff']);
        $this->middleware('role:leader')->only(['dashboard', 'analytics', 'exportAnalytics', 'settings', 'updateSettings']);
    }

    /**
     * Display Main Dashboard with Student Management KPIs and filter-driven Pie Chart
     */
    public function dashboard(Request $request)
    {
        // Exact same KPI queries as Student Management
        $totalTrainees = StudentRegistration::count();
        $totalPreRegisterAmount = (float) StudentRegistration::sum('jumlah_pra_pendaftaran');
        $totalProgramAdvisors = StudentRegistration::whereNotNull('nama_pa')
            ->whereNotIn('nama_pa', ['', '-'])
            ->distinct()
            ->count('nama_pa');
        $totalManagers = StudentRegistration::whereNotNull('nama_pengurus')
            ->whereNotIn('nama_pengurus', ['', '-'])
            ->distinct()
            ->count('nama_pengurus');

        // Exact same Bill Management KPI calculations
        $billingRecords = StudentRegistration::select('jumlah_yuran_pendaftaran', 'jumlah_pra_pendaftaran', 'status')->get();
        $totalRegisterCollected = 0.0;
        $totalBalanceNeedToPay = 0.0;
        $approvedCount = 0;
        $pendingCount = 0;

        foreach ($billingRecords as $rec) {
            $totalReg = (float) ($rec->jumlah_yuran_pendaftaran ?? 1900.00);
            $preReg = (float) ($rec->jumlah_pra_pendaftaran ?? 0);
            $totalRegisterCollected += $totalReg;
            $totalBalanceNeedToPay += max(0, $totalReg - $preReg);

            $effectiveStatus = $rec->status ?: ($preReg >= $totalReg && $totalReg > 0 ? 'Approved' : 'Pending');
            if ($effectiveStatus === 'Approved') {
                $approvedCount++;
            } elseif ($effectiveStatus === 'Pending') {
                $pendingCount++;
            }
        }

        $fieldMapping = [
            'center'       => ['col' => 'nama_pusat_bertauliah', 'label' => 'Institution Center'],
            'state'        => ['col' => 'negeri', 'label' => 'State'],
            'program'      => ['col' => 'program_pilihan', 'label' => 'Selected Program'],
            'pa_name'      => ['col' => 'nama_pa', 'label' => 'Program Advisor'],
            'manager_name' => ['col' => 'nama_pengurus', 'label' => 'Manager'],
        ];

        $activeBy = $request->get('filter_by', 'center');
        if (!isset($fieldMapping[$activeBy])) {
            $activeBy = 'center';
        }

        $chartData = [];
        $chartLabel = null;
        $chartTotalCount = 0;
        $chartTotalAmount = 0.0;

        if ($activeBy && isset($fieldMapping[$activeBy])) {
            $col = $fieldMapping[$activeBy]['col'];
            $chartLabel = $fieldMapping[$activeBy]['label'];

            $rows = StudentRegistration::select(
                    $col . ' as label',
                    DB::raw('count(*) as count'),
                    DB::raw('COALESCE(SUM(jumlah_pra_pendaftaran), 0) as total_amount')
                )
                ->whereNotNull($col)
                ->whereNotIn($col, ['', '-'])
                ->groupBy($col)
                ->orderBy('count', 'desc')
                ->get();

            $palette = [
                '#4D0E12', '#2563eb', '#059669', '#d97706', '#7c3aed',
                '#0891b2', '#be185d', '#4A2E27', '#65a30d', '#ea580c',
                '#4f46e5', '#0d9488',
            ];

            $chartTotalCount = (int) $rows->sum('count');
            $chartTotalAmount = (float) $rows->sum('total_amount');

            foreach ($rows as $idx => $row) {
                $count = (int) $row->count;
                $chartData[] = [
                    'label'   => $row->label,
                    'count'   => $count,
                    'amount'  => (float) $row->total_amount,
                    'percent' => $chartTotalCount > 0 ? round(($count / $chartTotalCount) * 100, 1) : 0,
                    'color'   => $palette[$idx % count($palette)],
                ];
            }
        }

        // Registration Overview Bar Chart datasets (Daily, Weekly, Monthly)
        $now = now();

        $dailyLabels = [];
        $dailyCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $dailyLabels[] = $day->format('d M');
            $dailyCounts[] = StudentRegistration::whereDate('tarikh_pendaftaran', $day->toDateString())->count();
        }

        $weeklyLabels = [];
        $weeklyCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = $now->copy()->subWeeks($i)->startOfWeek();
            $end = $now->copy()->subWeeks($i)->endOfWeek();
            $weeklyLabels[] = $start->format('d M') . ' - ' . $end->format('d M');
            $weeklyCounts[] = StudentRegistration::whereBetween('tarikh_pendaftaran', [$start->toDateString(), $end->toDateString()])->count();
        }

        $monthlyLabels = [];
        $monthlyCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = $now->copy()->subMonthsNoOverflow($i);
            $monthlyLabels[] = $month->format('M Y');
            $monthlyCounts[] = StudentRegistration::whereYear('tarikh_pendaftaran', $month->year)
                ->whereMonth('tarikh_pendaftaran', $month->month)
                ->count();
        }

        $barChartDatasets = [
            'daily'   => ['subtitle' => 'Last 7 days registration', 'labels' => $dailyLabels, 'counts' => $dailyCounts],
            'weekly'  => ['subtitle' => 'Last 6 weeks registration', 'labels' => $weeklyLabels, 'counts' => $weeklyCounts],
            'monthly' => ['subtitle' => 'Last 6 months registration', 'labels' => $monthlyLabels, 'counts' => $monthlyCounts],
        ];

        // 5 Most Recent Registrations
        $recentRegistrations = StudentRegistration::latest('id')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalTrainees',
            'totalPreRegisterAmount',
            'totalProgramAdvisors',
            'totalManagers',
            'totalRegisterCollected',
            'totalBalanceNeedToPay',
            'approvedCount',
            'pendingCount',
            'activeBy',
            'chartLabel',
            'chartData',
            'chartTotalCount',
            'chartTotalAmount',
            'barChartDatasets',
            'recentRegistrations'
        ));
    }

    /**
     * Display Staff Management View
     */
    public function staff(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        $staffMembers = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();

        // Pending status count aligned with Bill Management
        $pendingBillCount = 0;
        foreach (StudentRegistration::select('jumlah_yuran_pendaftaran', 'jumlah_pra_pendaftaran', 'status')->get() as $rec) {
            $totalReg = (float) ($rec->jumlah_yuran_pendaftaran ?? 1900.00);
            $preReg = (float) ($rec->jumlah_pra_pendaftaran ?? 0);
            $effectiveStatus = $rec->status ?: ($preReg >= $totalReg && $totalReg > 0 ? 'Approved' : 'Pending');
            if ($effectiveStatus !== 'Approved' && $effectiveStatus !== 'Rejected') {
                $pendingBillCount++;
            }
        }

        return view('admin.staff-management', compact('staffMembers', 'pendingBillCount'));
    }

    /**
     * Store new Staff Member (always starts with Leader role)
     */
    public function storeStaff(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'role' => 'leader',
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.staff')->with('success', 'New staff member added with Leader role!');
    }

    /**
     * Update a Staff Member's details and role
     */
    public function updateStaff(Request $request, $id)
    {
        $staff = User::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $staff->id],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'string', 'in:admin,leader'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if ($staff->role === 'admin' && $request->role !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()->route('admin.staff')->with('error', 'Cannot change role: the system must have at least one Admin.');
        }

        $staff->name = $request->name;
        $staff->email = $request->email;
        $staff->phone_number = $request->phone_number;
        $staff->role = $request->role;

        if ($request->filled('password')) {
            $staff->password = Hash::make($request->password);
        }

        $staff->save();

        return redirect()->route('admin.staff')->with('success', 'Staff details updated successfully!');
    }

    /**
     * Update a Staff Member's role directly from the table dropdown
     */
    public function updateStaffRole(Request $request, $id)
    {
        $staff = User::findOrFail($id);

        $request->validate([
            'role' => ['required', 'string', 'in:admin,leader'],
        ]);

        if ($staff->role === 'admin' && $request->role !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()->route('admin.staff')->with('error', 'Cannot change role: the system must have at least one Admin.');
        }

        $staff->role = $request->role;
        $staff->save();

        return redirect()->route('admin.staff')->with('success', "{$staff->name}'s role updated to " . ucfirst($staff->role) . '.');
    }

    /**
     * Delete a Staff Member
     */
    public function destroyStaff($id)
    {
        $staff = User::findOrFail($id);

        if (auth()->id() === $staff->id) {
            return redirect()->route('admin.staff')->with('error', 'You cannot delete your own active account.');
        }

        if ($staff->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()->route('admin.staff')->with('error', 'Cannot delete the only Admin account.');
        }

        $staff->delete();

        return redirect()->route('admin.staff')->with('success', 'Staff member deleted successfully!');
    }

    /**
     * Display Reports View with Bill Management filters, 2x2 Balance & Status Analytics, and Dynamic Bar Chart
     */
    public function analytics(Request $request)
    {
        $data = $this->computeAnalyticsData($request);
        return view('admin.analytics', $data);
    }

    /**
     * Export Reports charts, summaries, and filtered records to Excel (.xlsx)
     */
    public function exportAnalytics(Request $request)
    {
        $data = $this->computeAnalyticsData($request);
        $filename = 'reports-analytics-' . now()->format('Ymd-His') . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ReportsWorkbookExport($data),
            $filename
        );
    }

    /**
     * Shared dataset builder for both the Reports page and the multi-sheet Excel export.
     */
    private function computeAnalyticsData(Request $request): array
    {
        $period = $request->get('period', 'all');
        $date = $request->get('date');
        $sort = $request->get('sort', 'latest');
        $periodInfo = $this->resolvePeriodLabel($request);

        // Non-period base query (shared so the bar chart can show the full period trend)
        $baseQuery = StudentRegistration::query();
        if ($search = $request->get('search')) {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('nama_pelatih', 'like', '%' . $search . '%')
                  ->orWhere('nama_pusat_bertauliah', 'like', '%' . $search . '%')
                  ->orWhere('program_pilihan', 'like', '%' . $search . '%')
                  ->orWhere('nama_pa', 'like', '%' . $search . '%')
                  ->orWhere('nama_pengurus', 'like', '%' . $search . '%')
                  ->orWhere('negeri', 'like', '%' . $search . '%');
            });
        }
        if ($center = $request->get('center')) {
            $baseQuery->where('nama_pusat_bertauliah', $center);
        }
        if ($state = $request->get('state')) {
            $baseQuery->where('negeri', $state);
        }
        if ($program = $request->get('program')) {
            $baseQuery->where('program_pilihan', $program);
        }
        if ($paName = $request->get('pa_name')) {
            $baseQuery->where('nama_pa', $paName);
        }
        if ($managerName = $request->get('manager_name')) {
            $baseQuery->where('nama_pengurus', $managerName);
        }

        // Apply period filter to main report query
        $query = clone $baseQuery;
        $refDate = now();
        if ($period && $period !== 'all' && $date) {
            try {
                $refDate = \Carbon\Carbon::parse($date);
                switch ($period) {
                    case 'daily':
                        $query->whereDate('tarikh_pendaftaran', $refDate->toDateString());
                        break;
                    case 'weekly':
                        $query->whereDate('tarikh_pendaftaran', '>=', $refDate->copy()->startOfWeek()->toDateString())
                              ->whereDate('tarikh_pendaftaran', '<=', $refDate->copy()->endOfWeek()->toDateString());
                        break;
                    case 'monthly':
                        $query->whereYear('tarikh_pendaftaran', $refDate->year)
                              ->whereMonth('tarikh_pendaftaran', $refDate->month);
                        break;
                    case 'yearly':
                        $query->whereYear('tarikh_pendaftaran', $refDate->year);
                        break;
                }
            } catch (\Exception $e) {
                $refDate = now();
            }
        }

        switch ($sort) {
            case 'oldest':
                $query->oldest('id');
                break;
            case 'a-z':
                $query->orderBy('nama_pelatih', 'asc');
                break;
            case 'latest':
            default:
                $query->latest('id');
                break;
        }

        $records = $query->get();
        $trendRecords = $baseQuery->get();

        $statusFilter = $request->get('status');
        if ($statusFilter) {
            $filterByStatus = function ($rec) use ($statusFilter) {
                $totalReg = (float) ($rec->jumlah_yuran_pendaftaran ?? 1900.00);
                $preReg = (float) ($rec->jumlah_pra_pendaftaran ?? 0);
                $effectiveStatus = $rec->status ?: ($preReg >= $totalReg && $totalReg > 0 ? 'Approved' : 'Pending');
                return $effectiveStatus === $statusFilter;
            };
            $records = $records->filter($filterByStatus)->values();
            $trendRecords = $trendRecords->filter($filterByStatus)->values();
        }

        $totalFilteredRecords = $records->count();

        // Status Summary (Approved / Pending / Rejected) + Balance/Collection by Institution + Trainee Breakdown
        $statusBuckets = [
            'Approved' => ['status' => 'Approved', 'count' => 0, 'total_fee' => 0.0, 'pre_reg' => 0.0, 'balance' => 0.0, 'badge' => 'status-approved'],
            'Pending'  => ['status' => 'Pending',  'count' => 0, 'total_fee' => 0.0, 'pre_reg' => 0.0, 'balance' => 0.0, 'badge' => 'status-pending'],
            'Rejected' => ['status' => 'Rejected', 'count' => 0, 'total_fee' => 0.0, 'pre_reg' => 0.0, 'balance' => 0.0, 'badge' => 'status-rejected'],
        ];
        $statusTotals = ['count' => 0, 'total_fee' => 0.0, 'pre_reg' => 0.0, 'balance' => 0.0];

        $centerBalances = [];
        $unpaidTrainees = [];
        $unpaidGrandTotal = 0.0;

        foreach ($records as $rec) {
            $totalReg = (float) ($rec->jumlah_yuran_pendaftaran ?? 1900.00);
            $preReg = (float) ($rec->jumlah_pra_pendaftaran ?? 0);
            $effectiveStatus = $rec->status ?: ($preReg >= $totalReg && $totalReg > 0 ? 'Approved' : 'Pending');
            if (!isset($statusBuckets[$effectiveStatus])) {
                $effectiveStatus = 'Pending';
            }
            $balance = max(0.0, $totalReg - $preReg);

            $statusBuckets[$effectiveStatus]['count']++;
            $statusBuckets[$effectiveStatus]['total_fee'] += $totalReg;
            $statusBuckets[$effectiveStatus]['pre_reg'] += $preReg;
            $statusBuckets[$effectiveStatus]['balance'] += $balance;

            $statusTotals['count']++;
            $statusTotals['total_fee'] += $totalReg;
            $statusTotals['pre_reg'] += $preReg;
            $statusTotals['balance'] += $balance;

            $centerName = $rec->nama_pusat_bertauliah ?: 'Unspecified Center';
            $regDateFormatted = $rec->tarikh_pendaftaran ? $rec->tarikh_pendaftaran->format('d/m/Y') : '-';

            if ($statusFilter === 'Approved') {
                if ($preReg > 0) {
                    $centerBalances[$centerName] = ($centerBalances[$centerName] ?? 0.0) + $preReg;
                }
                $unpaidTrainees[] = [
                    'name'        => $rec->nama_pelatih,
                    'center'      => $centerName,
                    'reg_date'    => $regDateFormatted,
                    'pre_reg'     => $preReg,
                    'total_fee'   => $totalReg,
                    'balance'     => $balance,
                    'col4_val'    => $totalReg,
                    'col5_val'    => $preReg,
                ];
                $unpaidGrandTotal += $preReg;
            } elseif ($statusFilter === 'Rejected') {
                if ($balance > 0) {
                    $centerBalances[$centerName] = ($centerBalances[$centerName] ?? 0.0) + $balance;
                }
                $unpaidTrainees[] = [
                    'name'        => $rec->nama_pelatih,
                    'center'      => $centerName,
                    'reg_date'    => $regDateFormatted,
                    'pre_reg'     => $preReg,
                    'total_fee'   => $totalReg,
                    'balance'     => $balance,
                    'col4_val'    => $preReg,
                    'col5_val'    => $balance,
                ];
                $unpaidGrandTotal += $balance;
            } elseif ($balance > 0 && $effectiveStatus !== 'Rejected') {
                $centerBalances[$centerName] = ($centerBalances[$centerName] ?? 0.0) + $balance;

                $unpaidTrainees[] = [
                    'name'        => $rec->nama_pelatih,
                    'center'      => $centerName,
                    'reg_date'    => $regDateFormatted,
                    'pre_reg'     => $preReg,
                    'total_fee'   => $totalReg,
                    'balance'     => $balance,
                    'col4_val'    => $preReg,
                    'col5_val'    => $balance,
                ];
                $unpaidGrandTotal += $balance;
            }
        }

        if ($statusFilter === 'Approved') {
            $reportPanelMeta = [
                'hbar_title'   => 'Collected Pre-Reg (Top 5 Institutions)',
                'hbar_empty'   => 'No collected pre registration fees found for the selected filters.',
                'donut_title'  => 'Collected Share by Institution',
                'donut_empty'  => 'No collection share data available for the selected filters.',
                'table_title'  => 'Approved Trainees',
                'table_sub'    => count($unpaidTrainees) . ' approved trainee(s)',
                'table_col4'   => 'Total Fee (RM)',
                'table_col5'   => 'Pre-Reg Paid',
                'table_col5_tint' => 'tint-green',
                'table_empty'  => 'No approved trainees found for the selected filters.',
            ];
        } elseif ($statusFilter === 'Rejected') {
            $reportPanelMeta = [
                'hbar_title'   => 'Rejected Balance (Top 5 Institutions)',
                'hbar_empty'   => 'No rejected balances found for the selected filters.',
                'donut_title'  => 'Rejected Share by Institution',
                'donut_empty'  => 'No rejected balance share data available for the selected filters.',
                'table_title'  => 'Rejected Trainees',
                'table_sub'    => count($unpaidTrainees) . ' rejected trainee(s)',
                'table_col4'   => 'Pre-Reg (RM)',
                'table_col5'   => 'Balance Due',
                'table_col5_tint' => 'tint-coral',
                'table_empty'  => 'No rejected trainees found for the selected filters.',
            ];
        } else {
            $reportPanelMeta = [
                'hbar_title'   => 'Outstanding Balance (Top 5 Institutions)',
                'hbar_empty'   => 'No outstanding balances found for the selected filters.',
                'donut_title'  => 'Balance Share by Institution',
                'donut_empty'  => 'No balance share data available for the selected filters.',
                'table_title'  => 'Pending Balance Trainees',
                'table_sub'    => count($unpaidTrainees) . ' trainee(s) with balance',
                'table_col4'   => 'Pre-Reg (RM)',
                'table_col5'   => 'Balance Due',
                'table_col5_tint' => 'tint-coral',
                'table_empty'  => 'All filtered trainees have settled their balances.',
            ];
        }

        $statusRows = [];
        foreach ($statusBuckets as $bucket) {
            $bucket['percent'] = $totalFilteredRecords > 0 ? round(($bucket['count'] / $totalFilteredRecords) * 100, 1) : 0;
            $statusRows[] = $bucket;
        }

        arsort($centerBalances);
        $top5Centers = array_slice($centerBalances, 0, 5, true);

        $barColors = ['#4D0E12', '#7A1C22', '#BC3E21', '#C87D32', '#D9A05B'];
        $topCentersChart = [];
        $idx = 0;
        foreach ($top5Centers as $label => $amt) {
            $topCentersChart[] = [
                'label'  => $label,
                'amount' => round($amt, 2),
                'color'  => $barColors[$idx % count($barColors)],
            ];
            $idx++;
        }

        $totalAllCenterBalance = array_sum($centerBalances);
        $donutPalette = ['#BC3E21', '#D96B43', '#E38D6B', '#ECB197', '#F4D3C4', '#8D7B74'];
        $balanceDonutData = [];
        $donutIdx = 0;
        $top5Sum = 0.0;
        foreach ($top5Centers as $label => $amt) {
            $top5Sum += $amt;
            $balanceDonutData[] = [
                'label'   => $label,
                'amount'  => round($amt, 2),
                'percent' => $totalAllCenterBalance > 0 ? round(($amt / $totalAllCenterBalance) * 100, 1) : 0,
                'color'   => $donutPalette[$donutIdx % count($donutPalette)],
            ];
            $donutIdx++;
        }
        $othersBalance = max(0.0, $totalAllCenterBalance - $top5Sum);
        if ($othersBalance > 0.01) {
            $balanceDonutData[] = [
                'label'   => 'Others',
                'amount'  => round($othersBalance, 2),
                'percent' => $totalAllCenterBalance > 0 ? round(($othersBalance / $totalAllCenterBalance) * 100, 1) : 0,
                'color'   => $donutPalette[5],
            ];
        }

        // Dynamic Bar Chart matching the active Report Period & Filters
        $barLabels = [];
        $barCounts = [];
        $barSubtitle = 'Last 6 months registration';

        if ($period === 'daily' && $date) {
            $barSubtitle = '7 day registration ending ' . $refDate->format('d/m/Y');
            for ($i = 6; $i >= 0; $i--) {
                $d = $refDate->copy()->subDays($i);
                $ds = $d->toDateString();
                $barLabels[] = $d->format('d M');
                $barCounts[] = $trendRecords->filter(fn($r) => $r->tarikh_pendaftaran && $r->tarikh_pendaftaran->toDateString() === $ds)->count();
            }
        } elseif ($period === 'weekly' && $date) {
            $start = $refDate->copy()->startOfWeek();
            $end = $refDate->copy()->endOfWeek();
            $barSubtitle = 'Weekly registration breakdown (' . $start->format('d/m') . ' – ' . $end->format('d/m/Y') . ')';
            for ($i = 0; $i < 7; $i++) {
                $d = $start->copy()->addDays($i);
                $ds = $d->toDateString();
                $barLabels[] = $d->format('D d');
                $barCounts[] = $trendRecords->filter(fn($r) => $r->tarikh_pendaftaran && $r->tarikh_pendaftaran->toDateString() === $ds)->count();
            }
        } elseif ($period === 'monthly' && $date) {
            $barSubtitle = 'Monthly registration breakdown (' . $refDate->format('F Y') . ')';
            $daysInMonth = $refDate->daysInMonth;
            $weeks = [
                ['label' => 'Week 1 (1–7)',   'min' => 1,  'max' => 7],
                ['label' => 'Week 2 (8–14)',  'min' => 8,  'max' => 14],
                ['label' => 'Week 3 (15–21)', 'min' => 15, 'max' => 21],
                ['label' => 'Week 4 (22–' . $daysInMonth . ')', 'min' => 22, 'max' => $daysInMonth],
            ];
            foreach ($weeks as $w) {
                $barLabels[] = $w['label'];
                $barCounts[] = $trendRecords->filter(function ($r) use ($refDate, $w) {
                    if (!$r->tarikh_pendaftaran) return false;
                    return $r->tarikh_pendaftaran->year === $refDate->year
                        && $r->tarikh_pendaftaran->month === $refDate->month
                        && $r->tarikh_pendaftaran->day >= $w['min']
                        && $r->tarikh_pendaftaran->day <= $w['max'];
                })->count();
            }
        } elseif ($period === 'yearly' && $date) {
            $barSubtitle = 'Yearly registration breakdown (' . $refDate->format('Y') . ')';
            for ($m = 1; $m <= 12; $m++) {
                $dt = \Carbon\Carbon::create($refDate->year, $m, 1);
                $barLabels[] = $dt->format('M');
                $barCounts[] = $trendRecords->filter(fn($r) => $r->tarikh_pendaftaran && $r->tarikh_pendaftaran->year === $refDate->year && $r->tarikh_pendaftaran->month === $m)->count();
            }
        } else {
            $now = now();
            for ($i = 5; $i >= 0; $i--) {
                $month = $now->copy()->subMonthsNoOverflow($i);
                $ym = $month->format('Y-m');
                $barLabels[] = $month->format('M Y');
                $barCounts[] = $trendRecords->filter(fn($r) => $r->tarikh_pendaftaran && $r->tarikh_pendaftaran->format('Y-m') === $ym)->count();
            }
        }

        $barChart = [
            'subtitle' => $barSubtitle,
            'labels'   => $barLabels,
            'counts'   => $barCounts,
        ];

        $filterOptions = [
            'center'       => StudentRegistration::select('nama_pusat_bertauliah')->distinct()->whereNotNull('nama_pusat_bertauliah')->where('nama_pusat_bertauliah', '!=', '')->orderBy('nama_pusat_bertauliah')->pluck('nama_pusat_bertauliah'),
            'state'        => StudentRegistration::select('negeri')->distinct()->whereNotNull('negeri')->whereNotIn('negeri', ['', '-'])->orderBy('negeri')->pluck('negeri'),
            'program'      => StudentRegistration::select('program_pilihan')->distinct()->whereNotNull('program_pilihan')->where('program_pilihan', '!=', '')->orderBy('program_pilihan')->pluck('program_pilihan'),
            'pa_name'      => StudentRegistration::select('nama_pa')->distinct()->whereNotNull('nama_pa')->whereNotIn('nama_pa', ['', '-'])->orderBy('nama_pa')->pluck('nama_pa'),
            'manager_name' => StudentRegistration::select('nama_pengurus')->distinct()->whereNotNull('nama_pengurus')->whereNotIn('nama_pengurus', ['', '-'])->orderBy('nama_pengurus')->pluck('nama_pengurus'),
        ];

        return compact(
            'filterOptions',
            'period',
            'periodInfo',
            'totalFilteredRecords',
            'records',
            'statusRows',
            'statusTotals',
            'topCentersChart',
            'balanceDonutData',
            'totalAllCenterBalance',
            'unpaidTrainees',
            'unpaidGrandTotal',
            'reportPanelMeta',
            'barChart'
        );
    }

    /**
     * Apply period (registration date), search and column filters shared by
     * the Reports page and the Excel export.
     */
    private function applyReportFilters($query, Request $request): void
    {
        // Period filter based on tarikh_pendaftaran (registration date)
        $period = $request->get('period');
        $date = $request->get('date');

        if ($period && $period !== 'all' && $date) {
            try {
                $ref = \Carbon\Carbon::parse($date);

                switch ($period) {
                    case 'daily':
                        $query->whereDate('tarikh_pendaftaran', $ref->toDateString());
                        break;
                    case 'weekly':
                        $query->whereDate('tarikh_pendaftaran', '>=', $ref->copy()->startOfWeek()->toDateString())
                              ->whereDate('tarikh_pendaftaran', '<=', $ref->copy()->endOfWeek()->toDateString());
                        break;
                    case 'monthly':
                        $query->whereYear('tarikh_pendaftaran', $ref->year)
                              ->whereMonth('tarikh_pendaftaran', $ref->month);
                        break;
                    case 'yearly':
                        $query->whereYear('tarikh_pendaftaran', $ref->year);
                        break;
                }
            } catch (\Exception $e) {
                // Invalid date input: ignore period filter gracefully
            }
        }

        // Multi-column search (same coverage as Bill Management)
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelatih', 'like', '%' . $search . '%')
                  ->orWhere('nama_pusat_bertauliah', 'like', '%' . $search . '%')
                  ->orWhere('program_pilihan', 'like', '%' . $search . '%')
                  ->orWhere('nama_pa', 'like', '%' . $search . '%')
                  ->orWhere('nama_pengurus', 'like', '%' . $search . '%')
                  ->orWhere('negeri', 'like', '%' . $search . '%')
                  ->orWhere('alamat_surat_menyurat', 'like', '%' . $search . '%');
            });
        }

        // Status filter uses the same effective-status rule as Bill Management
        if ($status = $request->get('status')) {
            $query->where(function ($q) use ($status) {
                if ($status === 'Rejected') {
                    $q->where('status', 'Rejected');
                    return;
                }

                $q->where('status', $status)->orWhere(function ($q2) use ($status) {
                    $q2->where(function ($q3) {
                            $q3->whereNull('status')->orWhere('status', '');
                        })
                       ->whereRaw('COALESCE(jumlah_yuran_pendaftaran, 1900) > 0')
                       ->whereRaw('COALESCE(jumlah_pra_pendaftaran, 0) ' . ($status === 'Approved' ? '>=' : '<') . ' COALESCE(jumlah_yuran_pendaftaran, 1900)');
                });
            });
        }

        // Exact-match column filters
        $columnFilters = [
            'center'       => 'nama_pusat_bertauliah',
            'state'        => 'negeri',
            'program'      => 'program_pilihan',
            'pa_name'      => 'nama_pa',
            'manager_name' => 'nama_pengurus',
        ];

        foreach ($columnFilters as $param => $column) {
            if ($value = $request->get($param)) {
                $query->where($column, $value);
            }
        }
    }

    /**
     * Human-readable label describing the active report period.
     */
    private function resolvePeriodLabel(Request $request): ?string
    {
        $period = $request->get('period');
        $date = $request->get('date');

        if (!$period || $period === 'all' || !$date) {
            return null;
        }

        try {
            $ref = \Carbon\Carbon::parse($date);
        } catch (\Exception $e) {
            return null;
        }

        switch ($period) {
            case 'daily':
                return 'Daily · ' . $ref->format('d M Y');
            case 'weekly':
                return 'Weekly · ' . $ref->copy()->startOfWeek()->format('d M') . ' – ' . $ref->copy()->endOfWeek()->format('d M Y');
            case 'monthly':
                return 'Monthly · ' . $ref->format('M Y');
            case 'yearly':
                return 'Yearly · ' . $ref->format('Y');
        }

        return null;
    }

    /**
     * Compute billing summary statistics for a given query
     */
    private function computeReportSummary($query)
    {
        $records = $query->select('jumlah_yuran_pendaftaran', 'jumlah_pra_pendaftaran', 'status')->get();

        $totalTrainees = $records->count();
        $totalRegisterCollected = 0.0;
        $totalPreRegSum = 0.0;
        $totalBalanceNeedToPay = 0.0;
        $approvedCount = 0;
        $pendingCount = 0;
        $rejectedCount = 0;

        foreach ($records as $rec) {
            $totalReg = (float) ($rec->jumlah_yuran_pendaftaran ?? 1900.00);
            $preReg = (float) ($rec->jumlah_pra_pendaftaran ?? 0);
            $totalRegisterCollected += $totalReg;
            $totalPreRegSum += $preReg;
            $totalBalanceNeedToPay += max(0, $totalReg - $preReg);

            $effectiveStatus = $rec->status ?: ($preReg >= $totalReg && $totalReg > 0 ? 'Approved' : 'Pending');
            if ($effectiveStatus === 'Approved') {
                $approvedCount++;
            } elseif ($effectiveStatus === 'Pending') {
                $pendingCount++;
            } elseif ($effectiveStatus === 'Rejected') {
                $rejectedCount++;
            }
        }

        return [
            'totalTrainees'          => $totalTrainees,
            'totalRegisterCollected' => $totalRegisterCollected,
            'totalPreRegSum'         => $totalPreRegSum,
            'totalBalanceNeedToPay'  => $totalBalanceNeedToPay,
            'approved'               => $approvedCount,
            'pending'                => $pendingCount,
            'rejected'               => $rejectedCount,
        ];
    }

}
