<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `tables` MODIFY `status` ENUM('available', 'reserved', 'occupied') NOT NULL DEFAULT 'available'");

        Schema::table('tables', function (Blueprint $table) {
            $table->foreignId('reserved_by_user_id')->nullable()->after('status')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        DB::statement("UPDATE `tables` SET `status` = 'available' WHERE `status` = 'reserved'");

        Schema::table('tables', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reserved_by_user_id');
        });

        DB::statement("ALTER TABLE `tables` MODIFY `status` ENUM('available', 'occupied') NOT NULL DEFAULT 'available'");
    }
};
