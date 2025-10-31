<?php

use App\Enums\DiscountType;
use App\Enums\PaymentStatus;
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
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->decimal('discount', 10, 2)->default(0);
            $table->string('discount_type', 10)->default(DiscountType::FIXED->value);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('tax_amount', 15, 5)->default(0);
            $table->decimal('total_amount', 15, 5)->default(0);
            $table->decimal('paid_amount', 15, 5)->default(0);
            $table->decimal('due_amount', 15, 5)->default(0);
            $table->unsignedInteger('payment_status_id')->default(PaymentStatus::PENDING->value);
            $table->string('status')->default('pending');
            $table->string('payment_method')->nullable();
            $table->dateTime('order_date')->default(now());
            $table->timestamps();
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
