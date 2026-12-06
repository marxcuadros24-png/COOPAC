<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 30)->unique();
            $table->string('full_name', 120);
            $table->string('document_type', 20);
            $table->string('document_number', 20);
            $table->string('address', 200);
            $table->string('district', 120)->nullable();
            $table->string('phone', 25);
            $table->string('email', 120);
            $table->boolean('is_minor')->default(false);
            $table->string('guardian_name', 120)->nullable();
            $table->string('branch', 120)->default('Oficina Principal Coracora');
            $table->date('incident_date')->nullable();
            $table->string('item_type', 20);
            $table->decimal('claimed_amount', 12, 2)->nullable();
            $table->string('item_description', 200);
            $table->string('claim_type', 20);
            $table->text('detail');
            $table->text('request_detail');
            $table->json('attachments')->nullable();
            $table->string('status', 30)->default('registrado');
            $table->timestamps();

            $table->index('claim_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
