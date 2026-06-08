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
        // Jika table sudah ada, tambahkan kolom yang kurang
        if (Schema::hasTable('tables')) {
            Schema::table('tables', function (Blueprint $table) {
                if (!Schema::hasColumn('tables', 'table_number')) {
                    $table->string('table_number')->unique()->after('id');
                }
                if (!Schema::hasColumn('tables', 'capacity')) {
                    $table->integer('capacity')->default(2)->after('table_number');
                }
                if (!Schema::hasColumn('tables', 'location')) {
                    $table->string('location')->nullable()->after('capacity');
                }
                if (!Schema::hasColumn('tables', 'status')) {
                    $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available')->after('location');
                }
                if (!Schema::hasColumn('tables', 'qr_code_data')) {
                    $table->longText('qr_code_data')->nullable()->after('status');
                }
            });
        } else {
            // Jika table belum ada, buat dari awal
            Schema::create('tables', function (Blueprint $table) {
                $table->id();
                $table->string('table_number')->unique();
                $table->integer('capacity')->default(2);
                $table->string('location')->nullable();
                $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available');
                $table->longText('qr_code_data')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};
