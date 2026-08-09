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
        if (!Schema::hasTable('epay_end_points')) 
        {

            Schema::create('epay_end_points', function (Blueprint $table) {
                $table->id();

                $table->string('method', 20);
                $table->string('base_url', 500);
                $table->string('remaining_url', 500);
                $table->text('payloads')->nullable();

                $table->timestamps();
                $table->unsignedBigInteger('deleted_by')->nullable();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('epay_end_points');
    }
};