<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registration_options', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20); // 'center' or 'program'
            $table->string('name', 255);
            $table->timestamps();

            $table->unique(['type', 'name']);
        });

        $now = now();

        $centers = [
            'Ambitious College',
            'Jv Skill',
            'Adelphi College',
            'Iman Motor Academy',
            'Dual Training Institute',
            'Silverspoon International College',
            'Kolej Dayatech',
            'Noble School of Engineering',
            'Noble School City Campus',
            'Malaysia Technical Skill Academy',
        ];

        $programs = [
            'Teknologi Automotif',
            'Teknologi Automasi',
            'Teknologi Elektrik',
            'Teknologi Kimpalan',
            'Kenderaan Elektrik (EV)',
            'Pendidikan Awal Kanak-Kanak',
            'Pendidikan Prasekolah',
            'Seni Kulinari',
            'Pembuatan Roti',
            'Pastri',
            'Penyejukan & Penyamanan Udara',
            'Kecantikan',
        ];

        $rows = [];
        foreach ($centers as $name) {
            $rows[] = [
                'type'       => 'center',
                'name'       => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        foreach ($programs as $name) {
            $rows[] = [
                'type'       => 'program',
                'name'       => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('registration_options')->insert($rows);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_options');
    }
};
