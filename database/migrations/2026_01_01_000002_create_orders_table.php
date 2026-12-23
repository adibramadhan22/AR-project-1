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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->string('customer_name');
            $table->string('table_number', 20);
            $table->unsignedInteger('total');
            $table->string('payment_status')->default('Paid'); // Paid | Pending | Failed
            $table->string('status')->default('paid'); // paid | processing | done
            $table->boolean('is_archived')->default(false);
            $table->timestamps();

            $table->index(['is_archived', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
