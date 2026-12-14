<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExamDateToAppProgramStudentMarksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('app_program_student_marks')) {
            Schema::table('app_program_student_marks', function (Blueprint $table) {
                if (!Schema::hasColumn('app_program_student_marks', 'exam_date')) {
                    $table->date('exam_date')->nullable()->after('examination_name');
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
        if (Schema::hasTable('app_program_student_marks')) {
            Schema::table('app_program_student_marks', function (Blueprint $table) {
                if (Schema::hasColumn('app_program_student_marks', 'exam_date')) {
                    $table->dropColumn('exam_date');
                }
            });
        }
    }
}
