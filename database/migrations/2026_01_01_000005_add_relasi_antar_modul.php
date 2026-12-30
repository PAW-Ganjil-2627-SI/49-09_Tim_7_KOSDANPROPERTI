<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            $table->foreignId('kamar_id')->nullable()->constrained('kamars')->nullOnDelete();
        });

        Schema::table('staff_kos', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
        });

        Schema::create('kamar_staff', function (Blueprint $table) {
            $table->foreignId('kamar_id')->constrained('kamars')->cascadeOnDelete();
            $table->foreignId('staff_id')->constrained('staff_kos')->cascadeOnDelete();
            $table->primary(['kamar_id', 'staff_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar_staff');

        Schema::table('staff_kos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('inventaris', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kamar_id');
        });
    }
};
