<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cdi_rates', function (Blueprint $table) {
            $table->date('rate_date')->primary();
            $table->decimal('annual_rate', 10, 6);
            $table->string('source')->default('manual');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cdi_rates');
    }
};
