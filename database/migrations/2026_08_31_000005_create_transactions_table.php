<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained()->cascadeOnDelete();
            $table->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10);
            $table->date('traded_at');
            $table->decimal('quantity', 20, 8);
            $table->decimal('price', 20, 8);
            $table->decimal('fees', 20, 8)->default(0);
            $table->timestamps();
            $table->index(['portfolio_id', 'traded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
