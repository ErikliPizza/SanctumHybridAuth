<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('verification_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // References `users` table
            $table->string('code'); // Verification code
            $table->string('type'); // Type of verification (e.g., 'password_reset', '2fa')
            $table->timestamp('expires_at'); // Expiration timestamp
            $table->timestamps();
        });

        Schema::create('registration_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('contact');
            $table->string('verification_code');
            $table->timestamp('expires_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('registration_verifications');
        Schema::dropIfExists('verification_codes');
    }
};
