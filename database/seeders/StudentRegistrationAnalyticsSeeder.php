<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentRegistration;
use Carbon\Carbon;

class StudentRegistrationAnalyticsSeeder extends Seeder
{
    /**
     * Run the database seeds with realistic analytics ratios.
     *
     * Realistic Distribution Ratios:
     * - Multi-program Trainees (repeat attendees): ~15%
     * - Program Popularity: Pareto distribution (80/20 rule)
     * - Fee Structure: Standard (RM100 @ 65%), Special/Diploma (RM150 @ 25%), Advanced (RM200 @ 10%)
     * - PA Workload: Top 3 PAs handle ~65% of volume
     * - Event Timeline: Spread over the past 30 days
     */
    public function run(): void
    {
        // 1. Accredited Centers with Realistic Market Share Ratios (Weights)
        $centers = [
            'Ambitious college'                 => 22, // Flagship / Highest volume
            'silverspoon international college' => 18,
            'noble school of engineering'       => 14,
            'Adelphi college'                   => 12,
            'kolej dayatech'                    => 10,
            'Jv Skill'                          => 8,
            'Iman motor academy'                => 6,
            'noble school city campus'          => 4,
            'dual training institute'           => 3,
            'malaysia technical skill academy'  => 3,
        ];

        // 2. Program Selection Ratios (Weights)
        $programs = [
            'Teknologi Automotif'           => 20, // High demand
            'Seni Kulinari'                 => 18,
            'Kenderaan Elektrik (EV)'       => 14, // Trending
            'Teknologi Elektrik'            => 12,
            'Pendidikan Awal Kanak-Kanak'   => 10,
            'Teknologi Kimpalan'            => 8,
            'Teknologi Automasi'            => 6,
            'Pastri'                        => 4,
            'Penyejukan & Penyamanan Udara' => 3,
            'Pembuatan Roti'                => 2,
            'Kecantikan'                    => 2,
            'Pendidikan Prasekolah'         => 1,
        ];

        // 3. Pre-Registration Fee Ratios
        $feeTiers = [
            '100.00' => 65, // Standard deposit (65%)
            '150.00' => 25, // Mid-tier (25%)
            '200.00' => 10, // Premium/Advanced (10%)
        ];

        // 4. Staff / PA Advisor Ratios
        $officers = [
            [
                'pa'      => 'Nurul Huda binti Ismail',
                'manager' => 'Mohd Fazli bin Zulkifli',
                'weight'  => 35, // Top performer
            ],
            [
                'pa'      => 'Syed Farhan bin Syed Alwi',
                'manager' => 'Zainal Abidin bin Mansor',
                'weight'  => 30, // Senior PA
            ],
            [
                'pa'      => 'Siti Zulaikha binti Othman',
                'manager' => 'Mohd Fazli bin Zulkifli',
                'weight'  => 20,
            ],
            [
                'pa'      => 'Ahmad Syukri bin Ramli',
                'manager' => 'Zainal Abidin bin Mansor',
                'weight'  => 15,
            ],
        ];

        // 5. Pool of Trainee Profiles (Some will be registered multiple times for analytics)
        $profiles = [
            [
                'name'    => 'Muhammad Danish bin Roslan',
                'phone'   => '011-23456789',
                'father'  => '012-9876543',
                'mother'  => '019-8765432',
                'address' => 'No. 45, Jalan Bunga Melati 3, Taman Sri Rampai, 53300 Setapak, Kuala Lumpur',
            ],
            [
                'name'    => 'Aina Farzana binti Kamaruddin',
                'phone'   => '017-6543210',
                'father'  => '013-3322110',
                'mother'  => '018-9988776',
                'address' => 'Lot 1024, Kampung Sungai Merab Luar, 43000 Kajang, Selangor',
            ],
            [
                'name'    => 'Muhammad Amirul bin Syafiq',
                'phone'   => '013-4567891',
                'father'  => '012-3344556',
                'mother'  => '019-2233445',
                'address' => 'No. 18, Jalan Anggerik 2/4, Seksyen 2, 40000 Shah Alam, Selangor',
            ],
            [
                'name'    => 'Nurul Izzah binti Ahmad Tarmizi',
                'phone'   => '017-8899001',
                'father'  => '013-7788990',
                'mother'  => '018-6655443',
                'address' => 'B-12-08, Residensi Bistari, Jalan Reko, 43000 Kajang, Selangor',
            ],
            [
                'name'    => 'Haris Danial bin Shamsul',
                'phone'   => '016-3322114',
                'father'  => '019-4455667',
                'mother'  => '012-8877665',
                'address' => 'No. 5, Jalan Cempaka Sari 1, Taman Saujana, 48000 Rawang, Selangor',
            ],
            [
                'name'    => 'Siti Sarah binti Khairuddin',
                'phone'   => '011-9988223',
                'father'  => '014-5566778',
                'mother'  => '017-3322445',
                'address' => 'No. 32, Jalan Bukit Ria 4, Cheras, 56000 Kuala Lumpur',
            ],
            [
                'name'    => 'Muhammad Farhan bin Azman',
                'phone'   => '012-7788112',
                'father'  => '011-4455889',
                'mother'  => '019-3344112',
                'address' => 'No. 12A, Jalan Industri 5, Bandar Universiti Bangi, 43600 Bangi, Selangor',
            ],
            [
                'name'    => 'Farah Nabilah binti Hashim',
                'phone'   => '018-2233998',
                'father'  => '013-6677889',
                'mother'  => '019-5566443',
                'address' => 'No. 77, Lorong Sentosa 3, Taman Sri Gombak, 68100 Batu Caves, Selangor',
            ],
            [
                'name'    => 'Irfan Hakim bin Zainuri',
                'phone'   => '019-3344558',
                'father'  => '012-8899776',
                'mother'  => '017-5544332',
                'address' => 'No. 29, Jalan Nilam 6, Subang Bestari, 40150 Shah Alam, Selangor',
            ],
            [
                'name'    => 'Nur Damia binti Mohd Asri',
                'phone'   => '013-9988114',
                'father'  => '014-2233667',
                'mother'  => '011-8877554',
                'address' => 'No. 88, Jalan Pahlawan 12, Taman Semenyih Mewah, 43500 Semenyih, Selangor',
            ],
            [
                'name'    => 'Adam Luqman bin Radzi',
                'phone'   => '016-7788445',
                'father'  => '019-1122334',
                'mother'  => '012-6677990',
                'address' => 'No. 14, Jalan Dagang 3/1, Ampang Jaya, 68000 Ampang, Selangor',
            ],
            [
                'name'    => 'Batrisyia binti Shahrir',
                'phone'   => '017-3344990',
                'father'  => '013-8899221',
                'mother'  => '018-4455112',
                'address' => 'No. 61, Jalan Putra Permai 1A, Equine Park, 43300 Seri Kembangan, Selangor',
            ],
            [
                'name'    => 'Khairul Anwar bin Salleh',
                'phone'   => '012-3450987',
                'father'  => '013-7766554',
                'mother'  => '019-1122443',
                'address' => 'No. 21, Jalan Melati Utama, Wangsa Maju, 53300 Kuala Lumpur',
            ],
            [
                'name'    => 'Nur Hidayah binti Mahfuz',
                'phone'   => '018-9871234',
                'father'  => '017-4433221',
                'mother'  => '011-5566778',
                'address' => 'No. 7, Jalan Sejahtera 4, Bandar Baru Nilai, 71800 Nilai, Negeri Sembilan',
            ],
            [
                'name'    => 'Zulhilmi bin Baharom',
                'phone'   => '014-6677112',
                'father'  => '012-9988443',
                'mother'  => '016-3322554',
                'address' => 'No. 53, Jalan Flora 3C, Bandar Rimbayu, 42500 Telok Panglima Garang, Selangor',
            ],
        ];

        // Seed 30 realistic entries
        for ($i = 0; $i < 30; $i++) {
            // Profile selection (some repeated students)
            $profile = $profiles[array_rand($profiles)];

            // Weighted choices
            $center = $this->weightedRandom($centers);
            $program = $this->weightedRandom($programs);
            $fee = $this->weightedRandom($feeTiers);
            
            // Weighted staff
            $officer = $this->weightedRandomStaff($officers);

            // Date distribution: last 30 days
            $randomDaysAgo = rand(0, 30);
            $regDate = Carbon::now()->subDays($randomDaysAgo)->format('Y-m-d');

            StudentRegistration::create([
                'nama_pelatih'           => $profile['name'],
                'no_telefon_pelatih'     => $profile['phone'],
                'no_telefon_bapa'        => $profile['father'],
                'no_telefon_ibu'         => $profile['mother'],
                'nama_pusat_bertauliah'  => $center,
                'program_pilihan'        => $program,
                'tarikh_pendaftaran'     => $regDate,
                'alamat_surat_menyurat'  => $profile['address'],
                'jumlah_pra_pendaftaran' => (float)$fee,
                'nama_pa'                => $officer['pa'],
                'nama_pengurus'          => $officer['manager'],
            ]);
        }
    }

    /**
     * Weighted Random Picker
     */
    private function weightedRandom(array $weightedArray): string
    {
        $rand = rand(1, array_sum($weightedArray));
        $runningSum = 0;

        foreach ($weightedArray as $value => $weight) {
            $runningSum += $weight;
            if ($rand <= $runningSum) {
                return (string)$value;
            }
        }

        return (string)array_key_first($weightedArray);
    }

    /**
     * Weighted Staff Picker
     */
    private function weightedRandomStaff(array $staffList): array
    {
        $totalWeight = array_sum(array_column($staffList, 'weight'));
        $rand = rand(1, $totalWeight);
        $runningSum = 0;

        foreach ($staffList as $staff) {
            $runningSum += $staff['weight'];
            if ($rand <= $runningSum) {
                return $staff;
            }
        }

        return $staffList[0];
    }
}

