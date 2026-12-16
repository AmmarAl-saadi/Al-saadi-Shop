<?php
/*
 * Created At: 2026-05-03T10:41:18Z
 * Last Edited: 2026-05-03T10:41:18Z
 */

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
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('tax_rule_id')->nullable()->change();
            $table->unsignedInteger('shipping_rule_id')->nullable()->change();
            $table->string('bundle_deal_id')->nullable()->change();
            $table->integer('brand_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('tax_rule_id')->nullable(false)->change();
            $table->unsignedInteger('shipping_rule_id')->nullable(false)->change();
            $table->string('bundle_deal_id')->nullable(false)->change();
            $table->integer('brand_id')->nullable(false)->change();
        });
    }
};
