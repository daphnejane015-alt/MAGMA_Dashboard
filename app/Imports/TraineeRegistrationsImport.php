<?php

namespace App\Imports;

use App\Models\StudentRegistration;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class TraineeRegistrationsImport implements ToCollection
{
    public int $importedCount = 0;
    public int $skippedCount = 0;
    public array $skippedReasons = [];

    private const HEADER_KEYWORDS = [
        'trainee', 'pelatih', 'pelajar', 'student', 'name', 'nama',
        'phone', 'telefon', 'tel', 'center', 'pusat', 'institution',
        'program', 'course', 'kursus', 'date', 'tarikh', 'address',
        'alamat', 'state', 'negeri', 'amount', 'jumlah', 'fee', 'yuran',
        'status', 'advisor', 'manager', 'pengurus', 'notes', 'catatan',
    ];

    public function collection(Collection $rows): void
    {
        $rowsArray = $rows->map(fn ($r) => is_array($r) ? $r : $r->toArray())->values()->all();
        if (count($rowsArray) === 0) {
            return;
        }

        [$headerRowIndex, $headers] = $this->detectHeaderRow($rowsArray);

        $existingNames = StudentRegistration::pluck('nama_pelatih')
            ->map(fn ($name) => mb_strtolower(trim((string) $name)))
            ->flip()
            ->all();

        for ($i = $headerRowIndex + 1; $i < count($rowsArray); $i++) {
            $excelRowNumber = $i + 1;
            $rawValues = array_values($rowsArray[$i]);

            if ($this->isRowEmpty($rawValues)) {
                continue;
            }

            $row = [];
            foreach ($headers as $colIdx => $headerKey) {
                if ($headerKey !== '' && array_key_exists($colIdx, $rawValues)) {
                    $row[$headerKey] = $rawValues[$colIdx];
                }
            }

            $namaPelatih = $this->firstNonEmpty($row, [
                'trainee_name', 'trainee_full_name', 'nama_pelatih', 'nama_pelajar',
                'student_name', 'name', 'full_name', 'pelatih', 'nama',
            ]);

            if ($namaPelatih === null) {
                $this->skippedCount++;
                $this->skippedReasons[] = "Row {$excelRowNumber}: Missing Trainee Name.";
                continue;
            }

            $normalizedNameKey = mb_strtolower($namaPelatih);
            if (isset($existingNames[$normalizedNameKey])) {
                $this->skippedCount++;
                $this->skippedReasons[] = "Row {$excelRowNumber}: '{$namaPelatih}' is already registered.";
                continue;
            }

            $noTelefonPelatih = $this->firstNonEmpty($row, [
                'trainee_phone', 'trainee_phone_number', 'no_telefon_pelatih',
                'no_tel_pelatih', 'phone', 'phone_number', 'no_telefon', 'no_tel', 'contact', 'hp',
            ]) ?? '-';

            $noTelefonBapa = $this->firstNonEmpty($row, [
                'fathers_phone', 'father_s_phone', 'father_phone', 'fathers_phone_number',
                'no_telefon_bapa', 'no_tel_bapa', 'bapa',
            ]);

            $noTelefonIbu = $this->firstNonEmpty($row, [
                'mothers_phone', 'mother_s_phone', 'mother_phone', 'mothers_phone_number',
                'no_telefon_ibu', 'no_tel_ibu', 'ibu',
            ]);

            $center = $this->firstNonEmpty($row, [
                'institution_center', 'institution_center_name', 'accredited_center',
                'accredited_center_name', 'nama_pusat_bertauliah', 'pusat_bertauliah',
                'center', 'center_name', 'institution', 'pusat',
            ]) ?? '-';

            $program = $this->firstNonEmpty($row, [
                'selected_program', 'enrolled_program', 'program_pilihan',
                'program', 'course', 'kursus',
            ]) ?? '-';

            $regDateRaw = $this->firstNonEmptyRaw($row, [
                'reg_date', 'registration_date', 'tarikh_pendaftaran', 'tarikh', 'date',
            ]);
            $tarikhPendaftaran = $this->parseDate($regDateRaw);

            $alamat = $this->firstNonEmpty($row, [
                'mailing_address', 'full_residential_address', 'residential_address',
                'alamat_surat_menyurat', 'address', 'alamat',
            ]) ?? '-';

            $negeri = $this->firstNonEmpty($row, [
                'state', 'negeri',
            ]);

            $totalRegRaw = $this->firstNonEmptyRaw($row, [
                'total_register', 'total_registration', 'total_registration_fee',
                'total_fee', 'jumlah_yuran_pendaftaran', 'yuran_pendaftaran', 'registration_fee',
            ]);
            $totalReg = $this->parseMoney($totalRegRaw, 1900.00);
            if ($totalReg < 0) {
                $totalReg = 1900.00;
            }

            $preRegRaw = $this->firstNonEmptyRaw($row, [
                'pre_reg_amount', 'pre_reg', 'pre_registration_amount', 'pre_register_amount',
                'jumlah_pra_pendaftaran', 'pra_pendaftaran', 'deposit', 'amount_paid',
            ]);
            $preReg = $this->parseMoney($preRegRaw, 0.00);
            if ($preReg < 0) {
                $preReg = 0.00;
            }

            $statusRaw = $this->firstNonEmpty($row, ['status']);
            $status = $this->resolveStatus($statusRaw, $preReg, $totalReg);

            $namaPa = $this->firstNonEmpty($row, [
                'program_advisor', 'program_advisor_name', 'nama_pa', 'pa_name', 'pa',
            ]) ?? '-';

            $namaPengurus = $this->firstNonEmpty($row, [
                'manager', 'manager_name', 'nama_pengurus', 'pengurus',
            ]) ?? '-';

            $notes = $this->firstNonEmpty($row, [
                'notes', 'note', 'catatan', 'remarks', 'remark',
            ]);

            StudentRegistration::create([
                'nama_pelatih'             => Str::limit($namaPelatih, 255, ''),
                'no_telefon_pelatih'       => Str::limit($noTelefonPelatih, 30, ''),
                'no_telefon_bapa'          => $noTelefonBapa ? Str::limit($noTelefonBapa, 30, '') : null,
                'no_telefon_ibu'           => $noTelefonIbu ? Str::limit($noTelefonIbu, 30, '') : null,
                'nama_pusat_bertauliah'    => Str::limit($center, 255, ''),
                'program_pilihan'          => Str::limit($program, 255, ''),
                'tarikh_pendaftaran'       => $tarikhPendaftaran,
                'alamat_surat_menyurat'    => $alamat,
                'negeri'                   => $negeri ? Str::limit($negeri, 100, '') : null,
                'jumlah_yuran_pendaftaran' => $totalReg,
                'jumlah_pra_pendaftaran'   => $preReg,
                'status'                   => $status,
                'nama_pa'                  => Str::limit($namaPa, 255, ''),
                'nama_pengurus'            => Str::limit($namaPengurus, 255, ''),
                'notes'                    => $notes,
            ]);

            $existingNames[$normalizedNameKey] = true;
            $this->importedCount++;
        }
    }

    private function detectHeaderRow(array $rowsArray): array
    {
        $bestIndex = 0;
        $bestScore = -1;
        $bestHeaders = [];

        $limit = min(10, count($rowsArray));
        for ($i = 0; $i < $limit; $i++) {
            $cells = array_values($rowsArray[$i]);
            if ($this->isRowEmpty($cells)) {
                continue;
            }

            $normalized = [];
            $score = 0;
            foreach ($cells as $colIdx => $cell) {
                $key = $this->normalizeHeader((string) $cell);
                $normalized[$colIdx] = $key;
                if ($key === '') {
                    continue;
                }
                foreach (self::HEADER_KEYWORDS as $kw) {
                    if (str_contains($key, $kw)) {
                        $score++;
                        break;
                    }
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestIndex = $i;
                $bestHeaders = $normalized;
            }
        }

        return [$bestIndex, $bestHeaders];
    }

    private function normalizeHeader(string $header): string
    {
        $clean = trim($header);
        // Strip leading numbering like "1. " or "10) "
        $clean = preg_replace('/^\d+[\.\)\-:\s]+/', '', $clean);
        // Strip parenthetical suffixes like "(RM)" or "(Optional)"
        $clean = preg_replace('/\([^)]*\)/', '', $clean);
        // Strip trailing asterisks
        $clean = str_replace('*', '', $clean);

        return Str::slug(trim($clean), '_');
    }

    private function isRowEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if ($value !== null && trim((string) $value) !== '') {
                return false;
            }
        }
        return true;
    }

    private function firstNonEmpty(array $row, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row)) {
                $val = trim((string) $row[$key]);
                if ($val !== '' && $val !== '-') {
                    return $val;
                }
            }
        }
        return null;
    }

    private function firstNonEmptyRaw(array $row, array $keys)
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row)) {
                $val = $row[$key];
                if ($val !== null && trim((string) $val) !== '') {
                    return $val;
                }
            }
        }
        return null;
    }

    private function parseDate($value): string
    {
        if ($value === null || trim((string) $value) === '' || trim((string) $value) === '-') {
            return now()->toDateString();
        }

        if (is_numeric($value)) {
            try {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->toDateString();
            } catch (\Throwable $e) {
                return now()->toDateString();
            }
        }

        $str = trim((string) $value);
        foreach (['d/m/Y', 'd-m-Y', 'Y-m-d', 'm/d/Y'] as $format) {
            try {
                return Carbon::createFromFormat($format, $str)->toDateString();
            } catch (\Throwable $e) {
                // Try next format
            }
        }

        try {
            return Carbon::parse($str)->toDateString();
        } catch (\Throwable $e) {
            return now()->toDateString();
        }
    }

    private function parseMoney($value, float $default): float
    {
        if ($value === null || trim((string) $value) === '' || trim((string) $value) === '-') {
            return $default;
        }

        if (is_numeric($value)) {
            return round((float) $value, 2);
        }

        $cleaned = preg_replace('/[^0-9.\-]/', '', str_replace(',', '', (string) $value));
        if ($cleaned === '' || !is_numeric($cleaned)) {
            return $default;
        }

        return round((float) $cleaned, 2);
    }

    private function resolveStatus(?string $statusRaw, float $preReg, float $totalReg): string
    {
        if ($statusRaw !== null) {
            $lower = mb_strtolower($statusRaw);
            if ($lower === 'approved') {
                return 'Approved';
            }
            if ($lower === 'pending') {
                return 'Pending';
            }
            if ($lower === 'rejected') {
                return 'Rejected';
            }
        }

        return ($totalReg > 0 && $preReg >= $totalReg) ? 'Approved' : 'Pending';
    }
}
