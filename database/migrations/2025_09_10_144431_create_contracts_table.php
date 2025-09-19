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
        Schema::create('contracts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('client_id')->constrained()->cascadeOnDelete(); // link to client
                $table->foreignId('order_id')->nullable()->constrained()->cascadeOnDelete(); // optional link to order
                $table->string('contract_number')->unique();
                $table->date('start_date');
                $table->date('end_date')->nullable();
                $table->text('description')->nullable();
                $table->enum('status', ['draft', 'active', 'expired', 'terminated'])->default('draft');
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
