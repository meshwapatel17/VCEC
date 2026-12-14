<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEventFieldsToAffiliateHolidaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('affiliate_holidays')) {
            Schema::table('affiliate_holidays', function (Blueprint $table) {
                if (!Schema::hasColumn('affiliate_holidays', 'event_type')) {
                    $table->string('event_type')->default('Holiday')->nullable()->after('holidayname');
                }
                if (!Schema::hasColumn('affiliate_holidays', 'class_id')) {
                    $table->string('class_id')->nullable()->after('event_type');
                }
                if (!Schema::hasColumn('affiliate_holidays', 'section_id')) {
                    $table->string('section_id')->nullable()->after('class_id');
                }
                if (!Schema::hasColumn('affiliate_holidays', 'teacher_id')) {
                    $table->string('teacher_id')->nullable()->after('section_id');
                }
                if (!Schema::hasColumn('affiliate_holidays', 'group_name')) {
                    $table->string('group_name')->nullable()->after('teacher_id');
                }
                if (!Schema::hasColumn('affiliate_holidays', 'description')) {
                    $table->text('description')->nullable()->after('group_name');
                }
                if (!Schema::hasColumn('affiliate_holidays', 'end_date')) {
                    $table->date('end_date')->nullable()->after('holidayDate');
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
        if (Schema::hasTable('affiliate_holidays')) {
            Schema::table('affiliate_holidays', function (Blueprint $table) {
                $columns = ['event_type', 'class_id', 'section_id', 'teacher_id', 'group_name', 'description', 'end_date'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('affiliate_holidays', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
}
