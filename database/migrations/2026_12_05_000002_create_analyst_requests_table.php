<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analyst_requests', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 100);
            $table->string('dni', 8);
            $table->string('phone', 20);
            $table->string('product', 100);
            $table->text('notes')->nullable();
            $table->boolean('consent')->default(true);
            $table->string('status', 30)->default('pendiente');
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analyst_requests');
    }
};
