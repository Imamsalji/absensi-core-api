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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nip')->nullable();
            $table->enum('role', ['admin', 'hrd', 'karyawan'])->default('karyawan');
            $table->string('jabatan')->nullable();
            $table->unsignedBigInteger('department_id');
            $table->enum('status', ['active', 'nonactive'])->default('active');
            $table->string('foto')->nullable();

            // Definisi foreign key
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('nip');
            $table->dropColumn('role');
            $table->dropColumn('jabatan');
            $table->dropColumn('department_id');
            $table->dropColumn('status');
            $table->dropColumn('foto');
        });
    }
};
