<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fg_child_parts', function (Blueprint $table) {
            $table->id();
            $table->string('fg_part');
            $table->string('fg_name')->nullable();
            $table->string('child_part');
            $table->string('child_name')->nullable();
            $table->integer('qty_per_fg')->default(0);
            $table->integer('stock_child')->default(0);
            $table->integer('minimum_stock')->default(0);
            $table->string('status')->default('OK');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fg_child_parts');
    }
};