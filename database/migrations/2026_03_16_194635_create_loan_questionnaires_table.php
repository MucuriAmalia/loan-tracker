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
        Schema::create('loan_questionnaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id')->constrained('loans')->onDelete('cascade');

            // 1. Business Performance
            $table->string('business_line')->nullable();
            $table->text('business_comment')->nullable();

            // 2. Business Status
            $table->string('business_status')->nullable();

            // 3. Loan Collaterals
            $table->string('collateral_item')->nullable();
            $table->string('collateral_status')->nullable();

            // 4. Collection Efforts
            $table->date('last_contact_date')->nullable();
            $table->boolean('client_visited')->nullable();
            $table->date('client_visited_date')->nullable();

            $table->boolean('agreement_made')->nullable();
            $table->date('agreement_date')->nullable();
            $table->text('agreement_description')->nullable();

            $table->boolean('demand_letter')->nullable();
            $table->date('demand_date')->nullable();
            $table->string('demand_attachment')->nullable();

            $table->boolean('client_reprocessed')->nullable();
            $table->date('reprocessed_date')->nullable();

            // 5–7 Comments
            $table->text('manager_comment')->nullable();
            $table->text('operations_manager_comment')->nullable();
            $table->text('coo_comment')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_questionnaires');
    }
};
