<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\RegistrationOption;
use App\Models\StudentRegistration;

class StudentRegistrationController extends Controller
{
    /**
     * Show the professional registration form.
     */
    public function create()
    {
        $recentRegistrations = StudentRegistration::latest()->take(5)->get();
        $totalRegistrations = StudentRegistration::count();
        $totalPraAmount = StudentRegistration::sum('jumlah_pra_pendaftaran');
        $institutionCenters = RegistrationOption::where('type', RegistrationOption::TYPE_CENTER)
            ->orderBy('name')
            ->get(['id', 'name']);
        $selectedPrograms = RegistrationOption::where('type', RegistrationOption::TYPE_PROGRAM)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.registration-form', compact(
            'recentRegistrations',
            'totalRegistrations',
            'totalPraAmount',
            'institutionCenters',
            'selectedPrograms'
        ));
    }

    /**
     * Store newly submitted registration data.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelatih'            => 'required|string|max:255|unique:student_registrations,nama_pelatih',
            'no_telefon_pelatih'      => 'required|string|max:30',
            'no_telefon_bapa'         => 'nullable|string|max:30',
            'no_telefon_ibu'          => 'nullable|string|max:30',
            'nama_pusat_bertauliah'   => 'required|string|max:255',
            'program_pilihan'         => 'required|string|max:255',
            'tarikh_pendaftaran'      => 'required|date',
            'alamat_surat_menyurat'   => 'required|string',
            'negeri'                  => 'required|string|max:100',
            'jumlah_pra_pendaftaran'  => 'required|numeric|min:0',
            'nama_pa'                 => 'required|string|max:255',
            'nama_pengurus'           => 'required|string|max:255',
        ], [
            'nama_pelatih.required'           => 'Please enter the Trainee Name.',
            'nama_pelatih.unique'             => 'This Trainee Name is already registered. Please use a unique name.',
            'no_telefon_pelatih.required'     => 'Please enter the Trainee Phone Number.',
            'nama_pusat_bertauliah.required'  => 'Please enter the Accredited Center Name.',
            'program_pilihan.required'        => 'Please select a Program.',
            'tarikh_pendaftaran.required'     => 'Please set the Registration Date.',
            'alamat_surat_menyurat.required'  => 'Please enter the Mailing Address.',
            'negeri.required'                 => 'Please select the State.',
            'jumlah_pra_pendaftaran.required' => 'Please enter the Pre-Registration Amount.',
            'nama_pa.required'                => 'Please enter the Program Advisor Name.',
            'nama_pengurus.required'          => 'Please enter the Manager Name.',
        ]);

        // Automatic status: if pre-registration amount covers the total register fee (e.g. 1900), Approved; else Pending
        $validated['status'] = ((float)$validated['jumlah_pra_pendaftaran'] >= 1900.00) ? 'Approved' : 'Pending';

        $registration = StudentRegistration::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Trainee registration saved successfully!',
                'data' => $registration,
            ]);
        }

        return redirect()->route('admin.form')
            ->with('success', 'Trainee registration saved successfully!');
    }

    /**
     * Optional list/data route for records.
     */
    public function index(Request $request)
    {
        $entries = (int) $request->get('entries', 10);
        if ($entries < 10) {
            $entries = 10;
        }
        $search = $request->get('search');
        $sort = $request->get('sort', 'latest');
        $filterCategory = $request->get('filter_by'); // trainee_name, center, program, pa_name, manager_name
        $filterValue = $request->get('filter_val');

        $query = StudentRegistration::query();

        // Period filter based on tarikh_pendaftaran (default: all)
        $period = $request->get('period', 'all');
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
                // Invalid date: ignore period filter
            }
        }

        // Multi-column search: Trainee Name, Institution Center, PA Name, Manager Name, State
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelatih', 'like', '%' . $search . '%')
                  ->orWhere('nama_pusat_bertauliah', 'like', '%' . $search . '%')
                  ->orWhere('nama_pa', 'like', '%' . $search . '%')
                  ->orWhere('nama_pengurus', 'like', '%' . $search . '%')
                  ->orWhere('negeri', 'like', '%' . $search . '%');
            });
        }

        // Field-specific dynamic filter
        if ($filterCategory && filled($filterValue)) {
            $fieldMapping = [
                'trainee_name' => 'nama_pelatih',
                'center'       => 'nama_pusat_bertauliah',
                'program'      => 'program_pilihan',
                'pa_name'      => 'nama_pa',
                'manager_name' => 'nama_pengurus',
                'state'        => 'negeri',
            ];

            if (isset($fieldMapping[$filterCategory])) {
                $query->where($fieldMapping[$filterCategory], $filterValue);
            }
        }

        // Clone filtered query for live KPI statistics (reflects selected group / search)
        $kpiQuery = clone $query;

        // Sorting
        switch ($sort) {
            case 'oldest':
                $query->oldest('id');
                break;
            case 'a-z':
                $query->orderBy('nama_pelatih', 'asc');
                break;
            case 'z-a':
                $query->orderBy('nama_pelatih', 'desc');
                break;
            case 'latest':
            default:
                $query->latest('id');
                break;
        }

        $registrations = $query->paginate($entries, ['*'], 'page', $request->get('page', 1));

        $periodInfo = $this->resolvePeriodLabel($request);

        // Dynamically fetch unique existing options from database for each filter category
        $filterOptions = [
            'trainee_name' => StudentRegistration::select('nama_pelatih')->distinct()->whereNotNull('nama_pelatih')->orderBy('nama_pelatih')->pluck('nama_pelatih'),
            'center'       => StudentRegistration::select('nama_pusat_bertauliah')->distinct()->whereNotNull('nama_pusat_bertauliah')->orderBy('nama_pusat_bertauliah')->pluck('nama_pusat_bertauliah'),
            'program'      => StudentRegistration::select('program_pilihan')->distinct()->whereNotNull('program_pilihan')->orderBy('program_pilihan')->pluck('program_pilihan'),
            'pa_name'      => StudentRegistration::select('nama_pa')->distinct()->whereNotNull('nama_pa')->orderBy('nama_pa')->pluck('nama_pa'),
            'manager_name' => StudentRegistration::select('nama_pengurus')->distinct()->whereNotNull('nama_pengurus')->orderBy('nama_pengurus')->pluck('nama_pengurus'),
            'state'        => StudentRegistration::select('negeri')->distinct()->whereNotNull('negeri')->where('negeri', '!=', '')->orderBy('negeri')->pluck('negeri'),
        ];

        // If a filter category is chosen but no specific filter value has been picked yet,
        // compute summary card items matching the reference image layout
        $categoryCards = null;
        if ($filterCategory && !filled($filterValue)) {
            $fieldMapping = [
                'trainee_name' => 'nama_pelatih',
                'center'       => 'nama_pusat_bertauliah',
                'program'      => 'program_pilihan',
                'pa_name'      => 'nama_pa',
                'manager_name' => 'nama_pengurus',
                'state'        => 'negeri',
            ];

            if (isset($fieldMapping[$filterCategory])) {
                $groupCol = $fieldMapping[$filterCategory];

                // Retrieve all registrations grouped by this column
                $allMatching = StudentRegistration::select(
                    'id',
                    'nama_pelatih',
                    'nama_pusat_bertauliah',
                    'program_pilihan',
                    'nama_pa',
                    'nama_pengurus',
                    'no_telefon_pelatih',
                    'tarikh_pendaftaran',
                    'alamat_surat_menyurat',
                    'negeri'
                )->get()->groupBy($groupCol);

                $categoryCards = $allMatching->map(function ($items, $key) use ($filterCategory) {
                    $first = $items->first();
                    $count = $items->count();

                    return [
                        'title'        => $key,
                        'count'        => $count,
                        'filter_by'    => $filterCategory,
                        'filter_val'   => $key,
                        'first_item'   => $first,
                    ];
                })->values();
            }
        }

        // Live KPI statistics for Student Management (filtered by active group/search, excluding placeholder '-' values)
        $totalTrainees = (clone $kpiQuery)->count();
        $totalPreRegisterAmount = (float) (clone $kpiQuery)->sum('jumlah_pra_pendaftaran');
        $totalProgramAdvisors = (clone $kpiQuery)->whereNotNull('nama_pa')
            ->whereNotIn('nama_pa', ['', '-'])
            ->distinct()
            ->count('nama_pa');
        $totalManagers = (clone $kpiQuery)->whereNotNull('nama_pengurus')
            ->whereNotIn('nama_pengurus', ['', '-'])
            ->distinct()
            ->count('nama_pengurus');

        $institutionCenters = RegistrationOption::where('type', RegistrationOption::TYPE_CENTER)
            ->orderBy('name')
            ->get(['id', 'name']);
        $selectedPrograms = RegistrationOption::where('type', RegistrationOption::TYPE_PROGRAM)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.registrations-list', compact(
            'registrations',
            'filterOptions',
            'categoryCards',
            'totalTrainees',
            'totalPreRegisterAmount',
            'totalProgramAdvisors',
            'totalManagers',
            'period',
            'periodInfo',
            'institutionCenters',
            'selectedPrograms'
        ));
    }

    /**
     * Export Student Management records to Excel
     */
    public function exportRegistrations(Request $request)
    {
        $query = StudentRegistration::query();

        // Apply period filter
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
                // Invalid date: ignore
            }
        }

        // Apply other filters
        $search = $request->get('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelatih', 'like', '%' . $search . '%')
                  ->orWhere('nama_pusat_bertauliah', 'like', '%' . $search . '%')
                  ->orWhere('nama_pa', 'like', '%' . $search . '%')
                  ->orWhere('nama_pengurus', 'like', '%' . $search . '%')
                  ->orWhere('negeri', 'like', '%' . $search . '%');
            });
        }

        $filterCategory = $request->get('filter_by');
        $filterValue = $request->get('filter_val');
        if ($filterCategory && filled($filterValue)) {
            $fieldMapping = [
                'trainee_name' => 'nama_pelatih',
                'center'       => 'nama_pusat_bertauliah',
                'program'      => 'program_pilihan',
                'pa_name'      => 'nama_pa',
                'manager_name' => 'nama_pengurus',
                'state'        => 'negeri',
            ];
            if (isset($fieldMapping[$filterCategory])) {
                $query->where($fieldMapping[$filterCategory], $filterValue);
            }
        }

        $rows = $query->orderBy('id')->get();
        $filename = 'student-management-' . now()->format('Ymd-His') . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\TrainingReportExport($rows),
            $filename
        );
    }

    /**
     * Download sample Excel template for importing trainees.
     */
    public function downloadImportTemplate()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\TraineeImportTemplateExport(),
            'trainee-import-template.xlsx'
        );
    }

    /**
     * Import trainee registrations from an Excel/CSV file (synced with Trainee & Bill Management).
     */
    public function importRegistrations(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'excel_file.required' => 'Please select an Excel or CSV file to import.',
            'excel_file.mimes'    => 'Invalid file format. Please upload an .xlsx, .xls, or .csv file.',
            'excel_file.max'      => 'The uploaded file must not exceed 5 MB.',
        ]);

        try {
            $import = new \App\Imports\TraineeRegistrationsImport();
            \Maatwebsite\Excel\Facades\Excel::import($import, $request->file('excel_file'));
        } catch (\Throwable $e) {
            return redirect()->route('admin.registrations.index')
                ->withErrors(['excel_file' => 'Unable to read the Excel file. Please ensure it is a valid .xlsx, .xls, or .csv document.']);
        }

        if ($import->importedCount === 0) {
            $reason = $import->skippedReasons[0] ?? 'The uploaded Excel file has no valid data rows.';
            return redirect()->route('admin.registrations.index')
                ->withErrors(['excel_file' => 'No records were imported. ' . $reason]);
        }

        $message = "{$import->importedCount} trainee record imported successfully and synced with Bill Management!";
        if ($import->skippedCount > 0) {
            $message .= " ({$import->skippedCount} row skipped.)";
        }

        return redirect()->route('admin.registrations.index')
            ->with('success', $message);
    }

    /**
     * Display the specified registration as JSON or view.
     */
    public function show($id)
    {
        $registration = StudentRegistration::findOrFail($id);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $registration,
                'formatted_reg_date' => $registration->tarikh_pendaftaran ? $registration->tarikh_pendaftaran->format('d/m/Y') : '-',
                'formatted_created' => $registration->created_at ? $registration->created_at->format('d/m/Y h:i A') : '-',
                'formatted_amount' => number_format($registration->jumlah_pra_pendaftaran, 2),
            ]);
        }

        return response()->json(['data' => $registration]);
    }

    /**
     * Update the specified registration.
     */
    public function update(Request $request, $id)
    {
        $registration = StudentRegistration::findOrFail($id);

        $validated = $request->validate([
            'nama_pelatih'            => 'required|string|max:255|unique:student_registrations,nama_pelatih,' . $id,
            'no_telefon_pelatih'      => 'required|string|max:30',
            'no_telefon_bapa'         => 'nullable|string|max:30',
            'no_telefon_ibu'          => 'nullable|string|max:30',
            'nama_pusat_bertauliah'   => 'required|string|max:255',
            'program_pilihan'         => 'required|string|max:255',
            'tarikh_pendaftaran'      => 'required|date',
            'alamat_surat_menyurat'   => 'required|string',
            'negeri'                  => 'required|string|max:100',
            'jumlah_pra_pendaftaran'  => 'required|numeric|min:0',
            'nama_pa'                 => 'required|string|max:255',
            'nama_pengurus'           => 'required|string|max:255',
            'notes'                   => 'nullable|string|max:2000',
        ]);

        $registration->fill($validated);

        // Auto update status if pre-registration amount covers the total register fee
        $totalRegister = (float) ($registration->jumlah_yuran_pendaftaran ?? 1900.00);
        $preReg = (float) $registration->jumlah_pra_pendaftaran;
        if ($preReg >= $totalRegister && $totalRegister > 0) {
            $registration->status = 'Approved';
        } elseif ($registration->status === 'Approved') {
            $registration->status = 'Pending';
        }

        $registration->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Trainee details updated successfully!',
                'data' => $registration
            ]);
        }

        return redirect()->back()->with('success', 'Trainee details updated successfully!');
    }

    /**
     * Remove the specified registration from storage.
     */
    public function destroy($id)
    {
        $registration = StudentRegistration::findOrFail($id);
        $name = $registration->nama_pelatih;
        $registration->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Trainee record for '{$name}' deleted successfully!"
            ]);
        }

        return redirect()->back()->with('success', "Trainee record for '{$name}' deleted successfully!");
    }

    /**
     * Remove multiple selected registrations from storage.
     */
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:student_registrations,id'],
        ], [
            'ids.required' => 'Please select at least one record to delete.',
            'ids.min'      => 'Please select at least one record to delete.',
        ]);

        $deletedCount = StudentRegistration::whereIn('id', $validated['ids'])->delete();

        return redirect()->back()->with('success', "{$deletedCount} trainee record deleted successfully!");
    }

    /**
     * Display the Bill Management page with Total Register calculation & Status dropdown.
     */
    public function billing(Request $request)
    {
        $entries = (int) $request->get('entries', 10);
        if ($entries < 10) {
            $entries = 10;
        }
        $sort = $request->get('sort', 'latest');

        $query = StudentRegistration::query();

        // Period filter based on tarikh_pendaftaran (default: all)
        $period = $request->get('period', 'all');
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
                // Invalid date: ignore
            }
        }

        $this->applyBillingFilters($query, $request);

        // Clone filtered query for KPI summary cards before sorting/pagination
        $kpiQuery = clone $query;

        // Sorting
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

        $registrations = $query->paginate($entries, ['*'], 'page', $request->get('page', 1));

        $summary = $this->computeBillingSummary($kpiQuery);

        $period = $request->get('period', 'all');
        $periodInfo = $this->resolvePeriodLabel($request);

        $filterOptions = [
            'center'       => StudentRegistration::select('nama_pusat_bertauliah')->distinct()->whereNotNull('nama_pusat_bertauliah')->where('nama_pusat_bertauliah', '!=', '')->orderBy('nama_pusat_bertauliah')->pluck('nama_pusat_bertauliah'),
            'state'        => StudentRegistration::select('negeri')->distinct()->whereNotNull('negeri')->whereNotIn('negeri', ['', '-'])->orderBy('negeri')->pluck('negeri'),
            'program'      => StudentRegistration::select('program_pilihan')->distinct()->whereNotNull('program_pilihan')->where('program_pilihan', '!=', '')->orderBy('program_pilihan')->pluck('program_pilihan'),
            'pa_name'      => StudentRegistration::select('nama_pa')->distinct()->whereNotNull('nama_pa')->whereNotIn('nama_pa', ['', '-'])->orderBy('nama_pa')->pluck('nama_pa'),
            'manager_name' => StudentRegistration::select('nama_pengurus')->distinct()->whereNotNull('nama_pengurus')->whereNotIn('nama_pengurus', ['', '-'])->orderBy('nama_pengurus')->pluck('nama_pengurus'),
        ];

        return view('admin.billing-management', [
            'registrations'          => $registrations,
            'filterOptions'          => $filterOptions,
            'totalRegisterCollected' => $summary['totalRegisterCollected'],
            'totalPreRegSum'         => $summary['totalPreRegSum'],
            'totalBalanceNeedToPay'  => $summary['totalBalanceNeedToPay'],
            'approvedCount'          => $summary['approved'],
            'pendingCount'           => $summary['pending'],
            'rejectedCount'          => $summary['rejected'],
            'period'                 => $request->get('period', 'all'),
            'periodInfo'             => $periodInfo,
        ]);
    }

    /**
     * Export Billing Management records to Excel
     */
    public function exportBilling(Request $request)
    {
        $query = StudentRegistration::query();

        // Period filter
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
                // Invalid date: ignore
            }
        }

        $this->applyBillingFilters($query, $request);
        $rows = $query->orderBy('id')->get();
        $filename = 'billing-report-' . now()->format('Ymd-His') . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\TrainingReportExport($rows),
            $filename
        );
    }

    /**
     * Apply search and multi-column filters for Bill Management.
     */
    private function applyBillingFilters($query, Request $request): void
    {
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelatih', 'like', '%' . $search . '%')
                  ->orWhere('nama_pusat_bertauliah', 'like', '%' . $search . '%')
                  ->orWhere('program_pilihan', 'like', '%' . $search . '%')
                  ->orWhere('nama_pa', 'like', '%' . $search . '%')
                  ->orWhere('nama_pengurus', 'like', '%' . $search . '%')
                  ->orWhere('negeri', 'like', '%' . $search . '%');
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($center = $request->get('center')) {
            $query->where('nama_pusat_bertauliah', $center);
        }

        if ($state = $request->get('state')) {
            $query->where('negeri', $state);
        }

        if ($program = $request->get('program')) {
            $query->where('program_pilihan', $program);
        }

        if ($paName = $request->get('pa_name')) {
            $query->where('nama_pa', $paName);
        }

        if ($managerName = $request->get('manager_name')) {
            $query->where('nama_pengurus', $managerName);
        }
    }

    /**
     * Compute unified billing totals and status counts matching row-level fallback rules.
     */
    private function computeBillingSummary($query = null): array
    {
        $baseQuery = $query ? (clone $query) : StudentRegistration::query();
        $records = $baseQuery->select('jumlah_yuran_pendaftaran', 'jumlah_pra_pendaftaran', 'status')->get();

        $totalRegisterCollected = 0.0;
        $totalPreRegSum = 0.0;
        $totalBalanceNeedToPay = 0.0;
        $approved = 0;
        $pending = 0;
        $rejected = 0;

        foreach ($records as $rec) {
            $totalReg = (float) ($rec->jumlah_yuran_pendaftaran ?? 1900.00);
            $preReg = (float) ($rec->jumlah_pra_pendaftaran ?? 0);
            $totalRegisterCollected += $totalReg;
            $totalPreRegSum += $preReg;
            $totalBalanceNeedToPay += max(0, $totalReg - $preReg);

            $effectiveStatus = $rec->status ?: ($preReg >= $totalReg && $totalReg > 0 ? 'Approved' : 'Pending');

            if ($effectiveStatus === 'Approved') {
                $approved++;
            } elseif ($effectiveStatus === 'Rejected') {
                $rejected++;
            } else {
                $pending++;
            }
        }

        return [
            'totalRegisterCollected' => $totalRegisterCollected,
            'totalPreRegSum'         => $totalPreRegSum,
            'totalBalanceNeedToPay'  => $totalBalanceNeedToPay,
            'approved'               => $approved,
            'pending'                => $pending,
            'rejected'               => $rejected,
        ];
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
     * Update individual trainee billing & fee information (Total Registration, Pre-Reg Amount & status).
     */
    public function updateBilling(Request $request, $id)
    {
        $registration = StudentRegistration::findOrFail($id);

        $validated = $request->validate([
            'jumlah_yuran_pendaftaran' => 'required|numeric|min:0',
            'jumlah_pra_pendaftaran'   => 'required|numeric|min:0',
            'status'                   => 'nullable|in:Approved,Pending,Rejected',
            'notes'                    => 'nullable|string|max:2000',
        ], [
            'jumlah_yuran_pendaftaran.required' => 'Please enter Total Registration amount.',
            'jumlah_pra_pendaftaran.required'   => 'Please enter Pre-Registration amount.',
        ]);

        $totalRegister = (float) $validated['jumlah_yuran_pendaftaran'];
        $preReg = (float) $validated['jumlah_pra_pendaftaran'];

        $registration->jumlah_yuran_pendaftaran = $totalRegister;
        $registration->jumlah_pra_pendaftaran = $preReg;
        $registration->notes = $validated['notes'] ?? null;

        // Status rule: if pre-reg equals or exceeds total register, automatically Approved.
        // If user submitted a status, use that unless pre-reg is already full (which is auto Approved).
        if ($preReg >= $totalRegister && $totalRegister > 0) {
            $registration->status = 'Approved';
        } elseif (!empty($validated['status'])) {
            $registration->status = $validated['status'];
        } else {
            $registration->status = 'Pending';
        }

        $registration->save();

        return redirect()->back()->with('success', "Billing details for '{$registration->nama_pelatih}' updated successfully!");
    }

    /**
     * Update status directly from the Bill Management table via AJAX or form.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Approved,Pending,Rejected',
        ]);

        $registration = StudentRegistration::findOrFail($id);
        $registration->status = $request->status;
        $registration->save();

        if ($request->wantsJson() || $request->ajax()) {
            $kpiQuery = StudentRegistration::query();
            $this->applyBillingFilters($kpiQuery, $request);
            $summary = $this->computeBillingSummary($kpiQuery);

            return response()->json([
                'success' => true,
                'message' => "Status for {$registration->nama_pelatih} updated to {$registration->status} successfully!",
                'status' => $registration->status,
                'counts' => [
                    'approved' => $summary['approved'],
                    'pending'  => $summary['pending'],
                    'rejected' => $summary['rejected'],
                ],
            ]);
        }

        return redirect()->back()->with('success', "Status for {$registration->nama_pelatih} updated to {$registration->status} successfully!");
    }

    /**
     * Store a new Institution Center or Selected Program option.
     */
    public function storeOption(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
        ]);

        $validated = $request->validate([
            'type' => ['required', Rule::in([RegistrationOption::TYPE_CENTER, RegistrationOption::TYPE_PROGRAM])],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('registration_options', 'name')->where(function ($query) use ($request) {
                    return $query->where('type', $request->input('type'));
                }),
            ],
        ], [
            'name.required' => 'Please enter a name.',
            'name.unique'   => 'This item already exists in the list.',
        ]);

        $option = RegistrationOption::create($validated);

        $options = RegistrationOption::where('type', $validated['type'])
            ->orderBy('name')
            ->get(['id', 'name']);

        $label = $validated['type'] === RegistrationOption::TYPE_CENTER
            ? 'Institution Center'
            : 'Selected Program';

        return response()->json([
            'success' => true,
            'message' => "{$label} '{$option->name}' added successfully.",
            'option'  => [
                'id'   => $option->id,
                'type' => $option->type,
                'name' => $option->name,
            ],
            'options' => $options,
        ]);
    }

    /**
     * Delete an Institution Center or Selected Program option.
     */
    public function destroyOption($id)
    {
        $option = RegistrationOption::findOrFail($id);
        $type = $option->type;
        $name = $option->name;
        $option->delete();

        $options = RegistrationOption::where('type', $type)
            ->orderBy('name')
            ->get(['id', 'name']);

        $label = $type === RegistrationOption::TYPE_CENTER
            ? 'Institution Center'
            : 'Selected Program';

        return response()->json([
            'success' => true,
            'message' => "{$label} '{$name}' removed successfully.",
            'type'    => $type,
            'options' => $options,
        ]);
    }
}
