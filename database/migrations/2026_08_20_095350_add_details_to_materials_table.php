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
        Schema::table('materials', function (Blueprint $table) {
            $table->string('code')->nullable()->unique()->after('id');
            $table->string('category')->nullable()->after('name');
            $table->string('supplier')->nullable()->after('reorder_level');
            $table->string('status')->default('active')->after('supplier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->dropColumn(['code', 'category', 'supplier', 'status']);
        });
    }
};
