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
            $table->string('reference')->index('transaction_ref_index');
            $table->foreignId('trans_account_id')->constrained('accounts', 'id');
            $table->foreignId('trans_user_id')->constrained('users', 'id');
            $table->decimal('balance_before', 16, 2);
            $table->decimal('balance_after', 16, 2);
            $table->string('type');
            $table->boolean('confirmed');
            $table->text('description')->nullable();
            $table->dateTime('transaction_date');
            $table->text('metal')
                ->nullable()
                ->comment('For transactions involving metals, this field specifies the type of metal (e.g., gold, silver).');
            $table->decimal('amount', 16, 2);
            $table->foreignId('transfer_id')->nullable()->constrained('transfers', 'id');
            $table->softDeletes();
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
