<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddServiceRateToStaticData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('static_data', function (Blueprint $table) {
            $table->double('service_rate', 8, 2)->nullable()->after('value')->comment('Base rate for service types in RM');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('static_data', function (Blueprint $table) {
            $table->dropColumn('service_rate');
        });
    }
}
