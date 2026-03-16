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

        $table->string('branch_id')->nullable();
        $table->string('branch_name')->nullable();
        $table->string('village')->nullable();
        $table->string('credit_officer_id')->nullable();
        $table->string('group_id')->nullable();
        $table->string('group_name')->nullable();
        $table->string('client_id')->nullable();
        $table->string('account_id')->nullable();
        $table->string('account_name')->nullable();
        $table->string('product_id')->nullable();

        $table->decimal('disb_amt', 15, 2)->nullable();
        $table->date('disbursed_on')->nullable();

        $table->decimal('installment_amt', 15, 2)->nullable();
        $table->decimal('actual_balance', 15, 2)->nullable();

        $table->decimal('arrears_amount', 15, 2)->nullable();
        $table->integer('arrears_days')->nullable();

        $table->date('last_paid_date')->nullable();

        $table->decimal('outstanding_principle', 15, 2)->nullable();
        $table->decimal('outstanding_interest', 15, 2)->nullable();

        $table->decimal('arrears_principle', 15, 2)->nullable();
        $table->decimal('arrears_interest', 15, 2)->nullable();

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
