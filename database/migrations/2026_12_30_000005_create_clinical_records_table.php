<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('tooth_number', 2)->nullable();
            $table->string('title');
            $table->text('diagnosis')->nullable();
            $table->string('status', 20)->default('completed');
            $table->date('performed_at');
            $table->decimal('amount', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['provider_id', 'performed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_records');
    }
};
