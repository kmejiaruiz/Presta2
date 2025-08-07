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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->double('amount');
            $table->string('interest_type');
            $table->double('interest_percentage');
            $table->double('interest_amount');
            $table->double('total_amount');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('frequency');
            $table->string('payment_type');
            $table->double('payment_amount');
            $table->integer('payment_quantity');
            $table->double('last_payment_amount')->nullable();
            $table->foreignId('authorized_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamp('authorized_at')->nullable();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
