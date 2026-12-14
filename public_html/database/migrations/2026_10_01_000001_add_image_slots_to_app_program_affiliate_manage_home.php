<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageSlotsToAppProgramAffiliateManageHome extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $table = 'app_program_affiliate_manage_home';
        if (Schema::hasTable($table)) {
            $existing = Schema::getColumnListing($table);
            Schema::table($table, function (Blueprint $t) use ($existing) {
                for ($i = 4; $i <= 10; $i++) {
                    $col = 'image' . $i;
                    if (!in_array($col, $existing)) {
                        $t->text($col)->nullable();
                    }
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
        $table = 'app_program_affiliate_manage_home';
        if (Schema::hasTable($table)) {
            $existing = Schema::getColumnListing($table);
            Schema::table($table, function (Blueprint $t) use ($existing) {
                for ($i = 4; $i <= 10; $i++) {
                    $col = 'image' . $i;
                    if (in_array($col, $existing)) {
                        $t->dropColumn($col);
                    }
                }
            });
        }
    }
}
