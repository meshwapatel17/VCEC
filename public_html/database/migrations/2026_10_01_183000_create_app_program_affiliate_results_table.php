<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppProgramAffiliateResultsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('app_program_affiliate_results')) {
            Schema::create('app_program_affiliate_results', function (Blueprint $table) {
                $table->id();
                $table->string('affiliate_id')->nullable();
                $table->string('student_name');
                $table->string('photo')->nullable();
                $table->string('class')->nullable();
                $table->string('section')->nullable();
                $table->string('session')->nullable();
                $table->string('marks')->nullable();
                $table->string('rank')->nullable();
                $table->string('exam_name')->nullable();
                $table->string('status')->default('Active')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_program_affiliate_results');
    }
}
