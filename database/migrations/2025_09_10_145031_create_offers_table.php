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
        Schema::create('offers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('client_id')->constrained()->cascadeOnDelete(); // link to client
        $table->foreignId('order_id')->nullable()->constrained()->cascadeOnDelete(); // optional link to order
        $table->string('offer_number')->unique();
        $table->date('valid_until')->nullable();
        $table->decimal('total', 10, 2)->default(0);
        $table->enum('status', ['draft', 'sent', 'accepted', 'rejected'])->default('draft');
        $table->text('description')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
