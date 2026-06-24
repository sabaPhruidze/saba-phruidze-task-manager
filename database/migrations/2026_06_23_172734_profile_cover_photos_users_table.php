<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // user profile photo
            $table->string('profile_photo')->nullable();
            // cover photo
            $table->string('cover_photo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    { // just tested how to remove added columns from here
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['profile_photo','cover_photo']);
        });
    }
};
