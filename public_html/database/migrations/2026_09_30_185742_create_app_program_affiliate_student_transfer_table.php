<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppProgramAffiliateStudentTransferTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_program_affiliate_student_transfer', function (Blueprint $table) {
            $table->id();
            $table->string('affiliate_id')->nullable();
            $table->string('transfer')->nullable();
            $table->string('status')->default('Active')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_program_affiliate_student_transfer');
    }
}
