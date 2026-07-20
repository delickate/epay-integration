<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEpayClientInfoTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('epay_client_info')) 
        {
            Schema::create('epay_client_info', function (Blueprint $table) {
                $table->integer('epay_id')->primary();
                $table->string('epay_client_id', 191)->nullable();
                $table->string('epay_client_secret_key', 191)->nullable();
                $table->string('epay_token_type', 100)->nullable();
                $table->text('epay_access_token')->nullable();
                $table->dateTime('epay_last_updated')->nullable();
                $table->unsignedBigInteger('deleted_by')->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->engine = 'MyISAM';
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('epay_client_info');
    }
}
