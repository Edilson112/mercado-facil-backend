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
            $table->foreignId('tenant_id')
                ->nullable()
                ->constrained()
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreignId('vendor_id')->constrained('vendors'); // Relacionamento 1 para Muitos
            $table->foreignId('origin_channel_id')->constrained('origin_channels');
            $table->foreignId
                ('account_id')
                ->nullable()
                ->constrained('accounts')
                ->onUpdate('cascade')
                ->onDelete('set null');
            $table->decimal('amount', 10, 2);
            $table->string('mpesa_reference')->unique()->nullable(); // Reconciliação Automática (RN02)
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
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
