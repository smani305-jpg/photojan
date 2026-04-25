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
        Schema::table('bookings', function (Blueprint $table) {
            // Drop foreign key if using mysql/pgsql. SQLite handles it differently in L11.
            // A simpler approach for broad capability is just to make it nullable.
            $table->unsignedBigInteger('customer_id')->nullable()->change();
            $table->string('customer_name')->after('customer_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable(false)->change();
            $table->dropColumn('customer_name');
        });
    }
};
