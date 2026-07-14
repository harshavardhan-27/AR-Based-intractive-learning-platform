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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone_number')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('roll_number')->nullable();
            $table->string('university_name')->nullable();
            $table->string('school_department')->nullable();
            $table->string('program')->nullable();
            $table->string('semester')->nullable();
            $table->string('section')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->string('parent_guardian_name')->nullable();
            $table->string('parent_phone_number')->nullable();
            $table->text('about_me')->nullable();
            $table->string('profile_photo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone_number',
                'registration_number',
                'roll_number',
                'university_name',
                'school_department',
                'program',
                'semester',
                'section',
                'date_of_birth',
                'gender',
                'address',
                'city',
                'state',
                'country',
                'zip_code',
                'emergency_contact',
                'parent_guardian_name',
                'parent_phone_number',
                'about_me',
                'profile_photo',
            ]);
        });
    }
};
