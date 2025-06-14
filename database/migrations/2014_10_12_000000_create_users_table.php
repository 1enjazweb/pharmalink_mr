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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            $table->enum('role', ['supplier', 'pharmacy'])->default('pharmacy');
            $table->string('phone')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('profile_image')->nullable();
 

 $table->string('banquely_account')->nullable();
           $table->string('masrafi_account')->nullable();
           $table->string('sedade_account')->nullable();

        $table->datetime('trial_ends_at')->nullable();



            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('users');
    }
};


