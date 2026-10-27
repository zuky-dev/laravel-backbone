<?php

use Illuminate\Support\Facades\Schema;
use App\Core\Models\Developer\DynamicConfig;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dynamic_configs', function (Blueprint $table) {
            $table->string('name')->primary();
            $table->string('label');
            $table->enum('type', DynamicConfig::TYPES);
            $table->json('enums')->nullable();
            $table->text('value')->nullable();
            $table->text('default_value')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dynamic_configs');
    }
};
