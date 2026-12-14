<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToAffiliateOfflineStudentMarksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('affiliate_offline_student_marks')) {
            Schema::table('affiliate_offline_student_marks', function (Blueprint $table) {
                if (!Schema::hasColumn('affiliate_offline_student_marks', 'section')) {
                    $table->string('section')->nullable()->after('standard');
                }
                if (!Schema::hasColumn('affiliate_offline_student_marks', 'board_name')) {
                    $table->string('board_name')->nullable()->after('section');
                }
                if (!Schema::hasColumn('affiliate_offline_student_marks', 'examination_name')) {
                    $table->string('examination_name')->nullable()->after('board_name');
                }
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
        if (Schema::hasTable('affiliate_offline_student_marks')) {
            Schema::table('affiliate_offline_student_marks', function (Blueprint $table) {
                if (Schema::hasColumn('affiliate_offline_student_marks', 'examination_name')) {
                    $table->dropColumn('examination_name');
                }
                if (Schema::hasColumn('affiliate_offline_student_marks', 'board_name')) {
                    $table->dropColumn('board_name');
                }
                if (Schema::hasColumn('affiliate_offline_student_marks', 'section')) {
                    $table->dropColumn('section');
                }
            });
        }
    }
}
