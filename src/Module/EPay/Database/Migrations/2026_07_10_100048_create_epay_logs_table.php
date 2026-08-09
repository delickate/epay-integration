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
        if (!Schema::hasTable('epay_logs')) 
        {
            Schema::create('epay_logs', function (Blueprint $table) {
                $table->id();

                $table->string('request_url', 500)->nullable();
                $table->text('request_headers')->nullable();
                $table->text('request_body')->nullable();
                $table->string('request_method', 20)->nullable();
                $table->string('http_code', 10)->nullable();
                $table->text('response')->nullable();

                $table->timestamps();

                $table->unsignedBigInteger('deleted_by')->nullable();
                $table->softDeletes();
            });
        }

        
        // Schema::table('epay_logs', function (Blueprint $table) {
        //     $table->engine = 'MyISAM';
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('epay_logs');
    }
};