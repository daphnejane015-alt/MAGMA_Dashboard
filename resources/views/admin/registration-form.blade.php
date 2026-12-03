@extends('layouts.admin')

@section('title', 'Registration Form - MAGMA Digital Workspace')
@section('header_title', 'Registration Form')

@section('breadcrumbs')
    <div class="breadcrumb-item">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>
    <div class="breadcrumb-item active">Registration Form</div>
@endsection

@section('content')
<div class="content-container">

    <!-- Flash messages -->
    @if (session('success'))
        <div id="actionToast" class="toast-notification" role="alert">
            <div class="toast-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 11-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <div class="toast-content">
                <div class="toast-title">Registration Successful</div>
                <div class="toast-msg">{{ session('success') }}</div>
            </div>
            <button type="button" class="toast-close" onclick="dismissToast()">&times;</button>
            <div class="toast-progress"></div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-box alert-danger">
            <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div>
                <strong>Please fix the following errors:</strong>
                <ul style="margin: 0.25rem 0 0 1.25rem; font-size: 0.875rem;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Streamlined Professional Form Card -->
    <div class="form-card registration-form-card">
        <div class="form-card-header">
            <h3>Trainee Registration Form</h3>
            <p>Admin or Leader please enter all the required registration details below carefully.</p>
        </div>

        <form action="{{ route('admin.form.store') }}" method="POST" class="form-card-body" id="studentRegisterForm">
            @csrf

            <!-- Section 1: Details & Contact Numbers -->
            <fieldset class="form-fieldset">
                <div class="fieldset-header">
                    <span class="fieldset-number">1</span>
                    <h4 class="fieldset-title">Personal Details & Contact Numbers</h4>
                </div>

                <div class="form-grid-3">
                    <!-- 1. Trainee Name -->
                    <div class="form-control-wrap">
                        <label for="nama_pelatih">
                            1. Trainee Name <span class="req">*</span>
                        </label>
                        <div class="input-with-icon">
                            <svg class="input-icon-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <input type="text" id="nama_pelatih" name="nama_pelatih"
                                   class="form-input"
                                   value="{{ old('nama_pelatih') }}"
                                   placeholder="Enter full name as per IC / Passport"
                                   required>
                        </div>
                        @error('nama_pelatih')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- 2. Trainee Phone Number -->
                    <div class="form-control-wrap">
                        <label for="no_telefon_pelatih">
                            2. Trainee Phone Number <span class="req">*</span>
                        </label>
                        <div class="input-with-icon">
                            <svg class="input-icon-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                            </svg>
                            <input type="tel" id="no_telefon_pelatih" name="no_telefon_pelatih"
                                   class="form-input"
                                   value="{{ old('no_telefon_pelatih') }}"
                                   placeholder="e.g. 012-3456789"
                                   required>
                        </div>
                        @error('no_telefon_pelatih')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- 3. Father's Phone Number -->
                    <div class="form-control-wrap">
                        <label for="no_telefon_bapa">
                            3. Father's Phone Number<span class="req">*</span>
                        </label>
                        <div class="input-with-icon">
                            <svg class="input-icon-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                            </svg>
                            <input type="tel" id="no_telefon_bapa" name="no_telefon_bapa"
                                   class="form-input"
                                   value="{{ old('no_telefon_bapa') }}"
                                   required>
                        </div>
                        @error('no_telefon_bapa')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- 4. Mother's Phone Number -->
                    <div class="form-control-wrap">
                        <label for="no_telefon_ibu">
                            4. Mother's Phone Number<span class="req">*</span>
                        </label>
                        <div class="input-with-icon">
                            <svg class="input-icon-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                            </svg>
                            <input type="tel" id="no_telefon_ibu" name="no_telefon_ibu"
                                   class="form-input"
                                   value="{{ old('no_telefon_ibu') }}"
                                   required>
                        </div>
                        @error('no_telefon_ibu')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- 5. Mailing Address (Street & Area) -->
                    <div class="form-control-wrap">
                        <label for="alamat_surat_menyurat">
                            5. Mailing Address <span class="req">*</span>
                        </label>
                        <div class="input-with-icon" style="align-items: flex-start;">
                            <svg class="input-icon-left" style="top: 0.85rem;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <textarea id="alamat_surat_menyurat" name="alamat_surat_menyurat"
                                      class="form-textarea" rows="1"
                                      placeholder="Enter complete street address, residential unit, and postcode"
                                      required>{{ old('alamat_surat_menyurat') }}</textarea>
                        </div>
                        @error('alamat_surat_menyurat')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- 6. State -->
                    <div class="form-control-wrap">
                        <label for="negeri">
                            6. State <span class="req">*</span>
                        </label>
                        <div class="input-with-icon">
                            <svg class="input-icon-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/>
                                <line x1="8" y1="2" x2="8" y2="18"/>
                                <line x1="16" y1="6" x2="16" y2="22"/>
                            </svg>
                            <select id="negeri" name="negeri" class="form-select" required>
                                <option value="" disabled {{ old('negeri') ? '' : 'selected' }}>-- Select State --</option>
                                <option value="Johor" {{ old('negeri') == 'Johor' ? 'selected' : '' }}>Johor</option>
                                <option value="Kedah" {{ old('negeri') == 'Kedah' ? 'selected' : '' }}>Kedah</option>
                                <option value="Kelantan" {{ old('negeri') == 'Kelantan' ? 'selected' : '' }}>Kelantan</option>
                                <option value="Melaka" {{ old('negeri') == 'Melaka' ? 'selected' : '' }}>Melaka</option>
                                <option value="Negeri Sembilan" {{ old('negeri') == 'Negeri Sembilan' ? 'selected' : '' }}>Negeri Sembilan</option>
                                <option value="Pahang" {{ old('negeri') == 'Pahang' ? 'selected' : '' }}>Pahang</option>
                                <option value="Perak" {{ old('negeri') == 'Perak' ? 'selected' : '' }}>Perak</option>
                                <option value="Perlis" {{ old('negeri') == 'Perlis' ? 'selected' : '' }}>Perlis</option>
                                <option value="Pulau Pinang" {{ old('negeri') == 'Pulau Pinang' ? 'selected' : '' }}>Pulau Pinang</option>
                                <option value="Sabah" {{ old('negeri') == 'Sabah' ? 'selected' : '' }}>Sabah</option>
                                <option value="Sarawak" {{ old('negeri') == 'Sarawak' ? 'selected' : '' }}>Sarawak</option>
                                <option value="Selangor" {{ old('negeri') == 'Selangor' ? 'selected' : '' }}>Selangor</option>
                                <option value="Terengganu" {{ old('negeri') == 'Terengganu' ? 'selected' : '' }}>Terengganu</option>
                                <option value="W.P. Kuala Lumpur" {{ old('negeri') == 'W.P. Kuala Lumpur' ? 'selected' : '' }}>W.P. Kuala Lumpur</option>
                                <option value="W.P. Labuan" {{ old('negeri') == 'W.P. Labuan' ? 'selected' : '' }}>W.P. Labuan</option>
                                <option value="W.P. Putrajaya" {{ old('negeri') == 'W.P. Putrajaya' ? 'selected' : '' }}>W.P. Putrajaya</option>
                            </select>
                        </div>
                        @error('negeri')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Section 2: Center, Program & Date -->
            <fieldset class="form-fieldset">
                <div class="fieldset-header">
                    <span class="fieldset-number">2</span>
                    <h4 class="fieldset-title">Institution Center & Program Selection</h4>
                </div>

                <div class="form-grid-3">
                    <!-- 7. Institution Center Name (Dropdown) -->
                    <div class="form-control-wrap">
                        <div class="field-label-row">
                            <label for="nama_pusat_bertauliah">
                                7. Institution Center Name <span class="req">*</span>
                            </label>
                            <button type="button" class="btn-field-edit" onclick="openOptionManager('center')" title="Edit Institution Centers" aria-label="Edit Institution Centers">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="input-with-icon">
                            <svg class="input-icon-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 21h18M3 7v14M21 7v14M6 7V3h12v4M9 11h2v2H9zm4 0h2v2h-2zm-4 4h2v2H9zm4 0h2v2h-2z"/>
                            </svg>
                            <select id="nama_pusat_bertauliah" name="nama_pusat_bertauliah" class="form-select" required>
                                <option value="" disabled {{ old('nama_pusat_bertauliah') ? '' : 'selected' }}>-- Select Center Name --</option>
                                @foreach ($institutionCenters as $center)
                                    <option value="{{ $center->name }}" {{ old('nama_pusat_bertauliah') == $center->name ? 'selected' : '' }}>{{ $center->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('nama_pusat_bertauliah')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- 8. Selected Program (Dropdown) -->
                    <div class="form-control-wrap">
                        <div class="field-label-row">
                            <label for="program_pilihan">
                                8. Selected Program <span class="req">*</span>
                            </label>
                            <button type="button" class="btn-field-edit" onclick="openOptionManager('program')" title="Edit Selected Programs" aria-label="Edit Selected Programs">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="input-with-icon">
                            <svg class="input-icon-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 19.5A2.5 2.5 0 016.5 17H20"/>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                            </svg>
                            <select id="program_pilihan" name="program_pilihan" class="form-select" required>
                                <option value="" disabled {{ old('program_pilihan') ? '' : 'selected' }}>-- Select Program --</option>
                                @foreach ($selectedPrograms as $program)
                                    <option value="{{ $program->name }}" {{ old('program_pilihan') == $program->name ? 'selected' : '' }}>{{ $program->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @error('program_pilihan')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- 9. Registration Date -->
                    <div class="form-control-wrap">
                        <label for="tarikh_pendaftaran">
                            9. Registration Date <span class="req">*</span>
                        </label>
                        <div class="input-with-icon">
                            <svg class="input-icon-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            <input type="date" id="tarikh_pendaftaran" name="tarikh_pendaftaran"
                                   class="form-input"
                                   value="{{ old('tarikh_pendaftaran', date('Y-m-d')) }}"
                                   required>
                        </div>
                        @error('tarikh_pendaftaran')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Section 3: Pre-Registration & Officers In-Charge -->
            <fieldset class="form-fieldset">
                <div class="fieldset-header">
                    <span class="fieldset-number">3</span>
                    <h4 class="fieldset-title">Payment & Officers In-Charge</h4>
                </div>

                <div class="form-grid-3">
                    <!-- 10. Pre-Registration Amount -->
                    <div class="form-control-wrap">
                        <label for="jumlah_pra_pendaftaran">
                            10. Pre-Registration Amount <span class="req">*</span>
                        </label>
                        <div class="input-with-icon">
                            <span class="form-currency-prefix">RM</span>
                            <input type="number" step="0.01" min="0"
                                   id="jumlah_pra_pendaftaran" name="jumlah_pra_pendaftaran"
                                   class="form-input currency-input"
                                   value="{{ old('jumlah_pra_pendaftaran', '300.00') }}"
                                   placeholder="0.00"
                                   required>
                        </div>
                        @error('jumlah_pra_pendaftaran')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- 11. Program Advisor Name -->
                    <div class="form-control-wrap">
                        <label for="nama_pa">
                            11. Program Advisor Name <span class="req">*</span>
                        </label>
                        <div class="input-with-icon">
                            <svg class="input-icon-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                                <circle cx="8.5" cy="7" r="4"/>
                                <line x1="20" y1="8" x2="20" y2="14"/>
                                <line x1="23" y1="11" x2="17" y2="11"/>
                            </svg>
                            <input type="text" id="nama_pa" name="nama_pa"
                                   class="form-input"
                                   value="{{ old('nama_pa') }}"
                                   required>
                        </div>
                        @error('nama_pa')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- 12. Manager Name -->
                    <div class="form-control-wrap">
                        <label for="nama_pengurus">
                            12. Manager Name <span class="req">*</span>
                        </label>
                        <div class="input-with-icon">
                            <svg class="input-icon-left" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                            </svg>
                            <input type="text" id="nama_pengurus" name="nama_pengurus"
                                   class="form-input"
                                   value="{{ old('nama_pengurus') }}"
                                   required>
                        </div>
                        @error('nama_pengurus')
                            <span class="form-field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Actions -->
            <div class="form-actions">
                <button type="reset" class="btn-secondary-custom">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 12a9 9 0 109-9 9.75 9.75 0 00-6.74 2.74L3 8"/>
                        <path d="M3 3v5h5"/>
                    </svg>
                    Reset Form
                </button>
                <button type="submit" class="btn-primary-custom" id="submitBtn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    Register Now
                </button>
            </div>
        </form>
    </div>

    <!-- Recent Registrations Table -->
    @if (isset($recentRegistrations) && $recentRegistrations->count() > 0)
    <div class="records-table-card">
        <div class="records-table-header">
            <h4 style="font-weight: 700; font-size: 1rem; margin: 0;">Recent Registrations</h4>
        </div>
        <div class="table-responsive">
            <table class="custom-table table-bordered">
                <thead>
                    <tr>
                        <th>TRAINEE NAME</th>
                        <th>INSTITUTION CENTER</th>
                        <th>STATE</th>
                        <th>PROGRAM</th>
                        <th>REGISTRATION DATE</th>
                        <th>PRE-REGISTRATION AMOUNT</th>
                        <th>CREATED</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentRegistrations as $item)
                    <tr>
                        <td><strong>{{ $item->nama_pelatih }}</strong></td>
                        <td>{{ $item->nama_pusat_bertauliah }}</td>
                        <td><span class="badge-state" style="background: rgba(188, 62, 33, 0.08); color: var(--sceptre-red); font-size: 0.75rem; font-weight: 600; padding: 0.2rem 0.55rem; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;">{{ $item->negeri ?? '-' }}</span></td>
                        <td><span class="badge-program">{{ $item->program_pilihan }}</span></td>
                        <td>{{ $item->tarikh_pendaftaran->format('d/m/Y') }}</td>
                        <td class="amount-tag">RM {{ number_format($item->jumlah_pra_pendaftaran, 2) }}</td>
                        <td>
                            <div>{{ $item->created_at->format('d/m/Y') }}</div>
                            <div style="font-size: 0.8em; color: var(--gray-500);">{{ $item->created_at->format('h:i A') }}</div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="dashboard-recent-dots-wrap">
            <a href="{{ route('admin.registrations.index') }}" class="dashboard-recent-dots" title="View all in Trainee Management" aria-label="View all registrations in Trainee Management">
                <span></span><span></span><span></span>
            </a>
        </div>
    </div>
    @endif

</div>

<!-- Manage Institution Center / Selected Program Modal -->
<div id="manageOptionsModal" class="system-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="manageOptionsTitle">
    <div class="system-modal-box">
        <div class="system-modal-header">
            <div class="system-modal-header-left">
                <div class="system-modal-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="system-modal-title" id="manageOptionsTitle">Manage Options</h3>
                    <p class="system-modal-subtitle" id="manageOptionsSubtitle">Add new items or remove existing ones</p>
                </div>
            </div>
            <button type="button" class="system-modal-close" onclick="closeOptionManager()" aria-label="Close modal">&times;</button>
        </div>

        <div class="system-modal-body">
            <form id="addOptionForm" onsubmit="handleAddOption(event)">
                <div class="option-add-row">
                    <input type="text" id="newOptionName" class="form-input" placeholder="Enter new name..." maxlength="255" autocomplete="off">
                    <button type="submit" class="btn-primary-custom" id="addOptionBtn" style="padding: 0.55rem 1rem; white-space: nowrap;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="5" y1="12" x2="19" y2="12"/>
                        </svg>
                        Add
                    </button>
                </div>
                <div id="optionManagerError" class="option-manager-error" style="display: none;"></div>
            </form>

            <div class="option-list-header">
                <span id="optionListLabel">Current Items</span>
                <span id="optionListCount">0 items</span>
            </div>
            <div class="option-list-box" id="optionsListContainer"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 5-second Toast Message Controller
    const toast = document.getElementById('actionToast');
    if (toast) {
        setTimeout(() => {
            toast.classList.add('toast-visible');
        }, 100);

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

    // Dynamic Option Manager State
    const optionStore = {
        center: @json($institutionCenters),
        program: @json($selectedPrograms)
    };
    const storeUrl = @json(route('admin.options.store'));
    const destroyBaseUrl = @json(url('/admin/registration-options'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    let activeOptionType = 'center';

    const modal = document.getElementById('manageOptionsModal');
    const titleEl = document.getElementById('manageOptionsTitle');
    const subtitleEl = document.getElementById('manageOptionsSubtitle');
    const inputEl = document.getElementById('newOptionName');
    const errorEl = document.getElementById('optionManagerError');
    const listLabelEl = document.getElementById('optionListLabel');
    const listCountEl = document.getElementById('optionListCount');
    const listContainer = document.getElementById('optionsListContainer');
    const addBtn = document.getElementById('addOptionBtn');

    function showOptionToast(title, message) {
        const existing = document.getElementById('dynamicOptionToast');
        if (existing && existing.parentNode) {
            existing.parentNode.removeChild(existing);
        }

        const el = document.createElement('div');
        el.id = 'dynamicOptionToast';
        el.className = 'toast-notification';
        el.setAttribute('role', 'alert');
        el.innerHTML = `
            <div class="toast-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 11-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <div class="toast-content">
                <div class="toast-title"></div>
                <div class="toast-msg"></div>
            </div>
            <button type="button" class="toast-close">&times;</button>
            <div class="toast-progress"></div>
        `;
        el.querySelector('.toast-title').textContent = title;
        el.querySelector('.toast-msg').textContent = message;

        const close = () => {
            el.classList.remove('toast-visible');
            setTimeout(() => {
                if (el.parentNode) el.parentNode.removeChild(el);
            }, 400);
        };
        el.querySelector('.toast-close').addEventListener('click', close);

        const container = document.querySelector('.content-container') || document.body;
        container.prepend(el);
        setTimeout(() => el.classList.add('toast-visible'), 50);
        setTimeout(close, 5000);
    }

    function syncSelectDropdown(type, preferredValue) {
        const selectId = type === 'center' ? 'nama_pusat_bertauliah' : 'program_pilihan';
        const placeholder = type === 'center' ? '-- Select Center Name --' : '-- Select Program --';
        const selectEl = document.getElementById(selectId);
        if (!selectEl) return;

        const currentValue = preferredValue !== undefined ? preferredValue : selectEl.value;
        const items = optionStore[type] || [];

        selectEl.innerHTML = '';
        const placeholderOpt = document.createElement('option');
        placeholderOpt.value = '';
        placeholderOpt.disabled = true;
        placeholderOpt.textContent = placeholder;
        selectEl.appendChild(placeholderOpt);

        let matched = false;
        items.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.name;
            opt.textContent = item.name;
            if (currentValue && currentValue === item.name) {
                opt.selected = true;
                matched = true;
            }
            selectEl.appendChild(opt);
        });

        if (!matched) {
            placeholderOpt.selected = true;
        }
    }

    function renderOptionList() {
        const items = optionStore[activeOptionType] || [];
        listCountEl.textContent = items.length + (items.length === 1 ? ' item' : ' items');
        listContainer.innerHTML = '';

        if (items.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'option-list-empty';
            empty.textContent = activeOptionType === 'center'
                ? 'No institution centers yet. Add one above.'
                : 'No programs yet. Add one above.';
            listContainer.appendChild(empty);
            return;
        }

        items.forEach(item => {
            const row = document.createElement('div');
            row.className = 'option-list-item';

            const nameSpan = document.createElement('span');
            nameSpan.className = 'option-list-item-name';
            nameSpan.textContent = item.name;

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'option-delete-btn';
            delBtn.title = 'Delete ' + item.name;
            delBtn.setAttribute('aria-label', 'Delete ' + item.name);
            delBtn.innerHTML = `
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                </svg>
            `;
            delBtn.addEventListener('click', () => handleDeleteOption(item.id, delBtn));

            row.appendChild(nameSpan);
            row.appendChild(delBtn);
            listContainer.appendChild(row);
        });
    }

    function clearError() {
        errorEl.style.display = 'none';
        errorEl.textContent = '';
    }

    function showError(msg) {
        errorEl.textContent = msg;
        errorEl.style.display = 'block';
    }

    window.openOptionManager = function(type) {
        activeOptionType = type === 'program' ? 'program' : 'center';
        clearError();
        inputEl.value = '';

        if (activeOptionType === 'center') {
            titleEl.textContent = 'Manage Institution Centers';
            subtitleEl.textContent = 'Add new institution centers or delete existing ones';
            inputEl.placeholder = 'Enter new institution center name...';
            listLabelEl.textContent = 'Institution Centers';
        } else {
            titleEl.textContent = 'Manage Selected Programs';
            subtitleEl.textContent = 'Add new programs or delete existing ones';
            inputEl.placeholder = 'Enter new program name...';
            listLabelEl.textContent = 'Selected Programs';
        }

        renderOptionList();
        modal.style.display = 'flex';
        setTimeout(() => inputEl.focus(), 50);
    };

    window.closeOptionManager = function() {
        modal.style.display = 'none';
        clearError();
    };

    window.handleAddOption = async function(event) {
        event.preventDefault();
        clearError();

        const name = inputEl.value.trim();
        if (!name) {
            showError('Please enter a name before adding.');
            inputEl.focus();
            return;
        }

        addBtn.disabled = true;
        try {
            const response = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    type: activeOptionType,
                    name: name
                })
            });

            const data = await response.json();
            if (!response.ok) {
                const msg = (data.errors && data.errors.name && data.errors.name[0])
                    || data.message
                    || 'Unable to add item.';
                showError(msg);
                return;
            }

            optionStore[activeOptionType] = data.options || [];
            syncSelectDropdown(activeOptionType, data.option ? data.option.name : undefined);
            renderOptionList();
            inputEl.value = '';
            inputEl.focus();
            showOptionToast('Option Added', data.message || 'Added successfully.');
        } catch (err) {
            showError('Network error while adding item. Please try again.');
        } finally {
            addBtn.disabled = false;
        }
    };

    async function handleDeleteOption(id, btnEl) {
        clearError();
        btnEl.disabled = true;
        try {
            const response = await fetch(destroyBaseUrl + '/' + id, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            const data = await response.json();
            if (!response.ok) {
                showError(data.message || 'Unable to delete item.');
                btnEl.disabled = false;
                return;
            }

            optionStore[activeOptionType] = data.options || [];
            syncSelectDropdown(activeOptionType);
            renderOptionList();
            showOptionToast('Option Removed', data.message || 'Removed successfully.');
        } catch (err) {
            showError('Network error while deleting item. Please try again.');
            btnEl.disabled = false;
        }
    }

    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeOptionManager();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && modal.style.display === 'flex') {
            closeOptionManager();
        }
    });
});
</script>
@endsection
