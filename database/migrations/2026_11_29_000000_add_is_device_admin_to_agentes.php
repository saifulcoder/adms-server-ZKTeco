<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Whether the agent should be an administrator on the office's terminals.
     * populate() sends Pri from this flag so a re-populate keeps admins.
     */
    public function up(): void
    {
        Schema::table('agentes', function (Blueprint $table) {
            $table->boolean('is_device_admin')->default(false)->after('fingerprint_data');
        });
    }

    public function down(): void
    {
        Schema::table('agentes', function (Blueprint $table) {
            $table->dropColumn('is_device_admin');
        });
    }
};
