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
        Schema::create('transactions', function (Blueprint $table) {

    $table->id();

    $table->foreignId('company_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->foreignId('account_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->foreignId('category_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->foreignId('user_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->string('transaction_no')->unique();

    $table->date('transaction_date');

    $table->enum('type', [
        'income',
        'expense'
    ]);

    $table->decimal('amount', 18, 2);

    $table->text('description')->nullable();

    $table->enum('status', [
        'draft',
        'pending',
        'approved',
        'rejected'
    ])->default('draft');

    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
