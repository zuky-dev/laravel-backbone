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
            $table->string('account')->unique()->after('id');
            $table->string('first_name')->nullable()->after('email');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('title_before')->nullable()->after('last_name');
            $table->string('title_after')->nullable()->after('title_before');
            $table->json('user_settings')->nullable()->after('email');
            $table->dropColumn('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name');
            $table->dropColumn('account');
            $table->dropColumn('first_name');
            $table->dropColumn('last_name');
            $table->dropColumn('title_before');
            $table->dropColumn('title_after');
            $table->dropColumn('user_settings');
        });
    }
};
