<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       // Tabel Statistik Kerja (Untuk grafik "Avg hours/weeks")
Schema::create('work_stats', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id');
    $table->date('date'); // Tanggal kerja
    $table->integer('hours_worked'); // Jumlah jam (misal 8, 9, 10)
    $table->timestamps();
});

// Tabel Karyawan (Untuk list "Salaries and incentive")
Schema::create('employees', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('role'); // misal: Designer, Developer
    $table->decimal('salary', 10, 2);
    $table->enum('status', ['Waiting', 'Done', 'Failed']);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboard');
    }
};
