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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('legal_representative_name');
            $table->string('legal_representative_dni');
            $table->string('nit');
            $table->string('person_type');
            $table->string('legal_representative_email');
            $table->string('legal_name_company');
            $table->string('terms_and_coonditions');
            $table->string('procesing_of personal_data');
            $table->string('pdf_single_tac_registry');
            $table->string('pdf_bank_certificate');
            $table->string('pdf_leagl_representative_dni');
            $table->string('profile_photo');
            $table->string('account_holder_name');
            $table->string('bank_name');
            $table->string('account_type');
            $table->string('account_number');
            $table->string('billing_address');
            $table->string('billing_contact_phone_number');
            $table->string('billing_contact_email');
            $table->unsignedBigInteger('user_id');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->unique();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
