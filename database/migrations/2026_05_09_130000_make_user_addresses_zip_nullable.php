<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user_addresses')) {
            DB::statement('ALTER TABLE `user_addresses` MODIFY `zip` VARCHAR(255) NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('user_addresses')) {
            DB::statement("ALTER TABLE `user_addresses` MODIFY `zip` VARCHAR(255) NOT NULL");
        }
    }
};
