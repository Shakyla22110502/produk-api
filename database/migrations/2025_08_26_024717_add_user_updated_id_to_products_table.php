<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('user_updated_id')->nullable()->after('user_created_id');
        });
    }
    /**
     * Reverse the migrations.
     */
     public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('user_updated_id');
        });
    }
};
