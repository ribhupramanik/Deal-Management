<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('deals', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_raised_to')->nullable();
            $table->string('invoice_raised_by')->nullable();
            $table->decimal('bill_amount', 15, 2)->nullable();
            $table->decimal('discounted_amount', 15, 2)->default(0);
            $table->date('deal_maturity_date')->nullable();
            $table->string('investment_risk_percentage')->nullable();
            $table->string('bill_number')->nullable();
            $table->text('company_profile')->nullable();
            $table->string('exporter_turn_over_1')->nullable();
            $table->string('exporter_turn_over_2')->nullable();
            $table->string('upload_bill')->nullable();
            $table->string('upload_cheque')->nullable();
            $table->string('upload_exporter_profile')->nullable();
            $table->string('upload_qr_code')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deals');
    }
};
