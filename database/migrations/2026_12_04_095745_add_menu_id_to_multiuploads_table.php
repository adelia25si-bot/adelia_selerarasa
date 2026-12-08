<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('multiuploads', function (Blueprint $table) {
            $table->unsignedBigInteger('menu_id')->nullable()->change();
        });

        DB::table('multiuploads')
            ->where('menu_id', 0)
            ->update(['menu_id' => null]);

        Schema::table('multiuploads', function (Blueprint $table) {
            $table->foreign('menu_id')
                ->references('id')
                ->on('menus')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('multiuploads', function (Blueprint $table) {
            $table->dropForeign(['menu_id']);
            $table->dropColumn('menu_id');
        });
    }
};
