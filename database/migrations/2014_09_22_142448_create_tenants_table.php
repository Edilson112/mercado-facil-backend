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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('status')->default(2); //0 = inaCTIVO, 1 = activo e 2 = teste
            $table->integer('package')->default(1); //1 = basic, 2 = full
            $table->double('price', 15, 2)->default(1000);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            // configs
            $table->string('logo', 191)->nullable();
            // fim
            $table->string('contact', 64)->nullable();
            $table->text('address')->nullable();

            //sms
            $table->integer('nr_sms')->default(0);
            $table->string('sender_name', 64)->default("LoanGestor");

            $table->integer('receipt_no')->default(0);
            $table->integer('nuit')->nullable();

            //mais dados
            $table->integer('no_of_workers')->nullable();
            $table->date('last_acess')->nullable();
            $table->date('activity_start_date')->nullable();
            $table->string('province', 191)->nullable();
            $table->string('institution_management', 191)->nullable();
            $table->string('alt_contact', 191)->nullable();
            $table->string('email', 191)->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
