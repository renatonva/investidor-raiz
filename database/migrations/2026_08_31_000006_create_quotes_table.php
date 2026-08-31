<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->date('quoted_at');
            $table->decimal('price', 20, 8);
            $table->string('source')->default('manual');
            $table->timestamps();
            $table->unique(['asset_id', 'quoted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
