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
            $table->string('business_name')->nullable()->after('name');
            $table->string('business_type')->nullable()->after('business_name'); // e.g., Studio, Individual, Agency
            $table->string('website')->nullable()->after('bio');
            $table->string('phone_number')->nullable()->after('email');
            $table->text('address')->nullable()->after('location');
            $table->json('services')->nullable()->after('bio'); // e.g., ['Wedding', 'Pre-wedding', 'Candid']
            $table->integer('experience_years')->nullable()->after('business_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'business_name',
                'business_type',
                'website',
                'phone_number',
                'address',
                'services',
                'experience_years'
            ]);
        });
    }
};
