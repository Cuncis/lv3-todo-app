<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('todos', 'priority')) {
            Schema::table('todos', function (Blueprint $table) {
                $table->string('priority')->nullable()->default('medium');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('todos', 'priority')) {
            Schema::table('todos', function (Blueprint $table) {
                $table->dropColumn('priority');
            });
        }
    }
};
