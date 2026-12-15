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
   public function up(): void
{
    Schema::table('user_track_events', function (Blueprint $table) {
        if (!Schema::hasColumn('user_track_events', 'created_at')) {
            $table->timestamp('created_at')->nullable();
        }
        if (!Schema::hasColumn('user_track_events', 'updated_at')) {
            $table->timestamp('updated_at')->nullable();
        }
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_track_events', function (Blueprint $table) {
            $table->dropTimestamps(); // Removes created_at and updated_at columns
        });
    }
};
