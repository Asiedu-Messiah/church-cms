<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['tithe', 'offering', 'pledge', 'building_fund', 'special'])->default('offering');
            $table->decimal('amount', 12, 2);
            $table->enum('payment_method', ['momo', 'vodafone_cash', 'airteltigo', 'cash'])->default('cash');
            $table->string('transaction_reference')->nullable();
            $table->date('contribution_date');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['member_id', 'contribution_date']);
            $table->index(['branch_id', 'type', 'contribution_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contributions');
    }
};
