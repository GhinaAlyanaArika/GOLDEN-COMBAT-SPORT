<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('registration_number')->unique(); // Contoh: GCS-2026-000151
            $table->enum('type', ['reguler', 'free_trial'])->default('reguler');
            
            // 01 Data Anak
            $table->string('full_name');
            $table->enum('gender', ['Laki-laki', 'Perempuan']);
            $table->string('birth_place');
            $table->date('birth_date');
            $table->string('street_address');
            $table->string('house_number');
            $table->string('rt', 5);
            $table->string('rw', 5);
            $table->string('village'); // Kelurahan/Desa
            $table->string('district'); // Kecamatan
            $table->string('city'); // Kabupaten/Kota
            $table->string('province');
            $table->string('postal_code', 5);
            $table->text('medical_history')->nullable();

            // 02 Data Orang Tua/Wali
            $table->string('parent_name');
            $table->string('whatsapp');
            $table->string('instagram')->nullable();

            // 03 Program & Status Dashboard
            $table->string('program')->default('Silat');
            $table->enum('package', ['Paket 1', 'Paket 2', 'Free Trial'])->default('Paket 1');
            $table->string('schedule_session')->nullable(); // Sabtu, 07.30-09.30 / Kamis, 16.00-18.00
            $table->enum('status', ['Aktif', 'Menunggu Review', 'Menunggu Pembayaran', 'Perlu Verifikasi'])->default('Menunggu Review');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};