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
        Schema::table('posts', function (Blueprint $table) {
            $table->enum('type', ['post', 'reel'])->default('post')->after('user_id');
            $table->boolean('allow_comments')->default(true)->after('location');
            $table->boolean('share_as_story')->default(false)->after('allow_comments');
            $table->timestamp('scheduled_at')->nullable()->after('share_as_story');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['type', 'allow_comments', 'share_as_story', 'scheduled_at']);
        });
    }
};
