<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('userdata', function (Blueprint $table) {
            $table->text('delivery_address')->nullable();
            $table->string('mobile', 20)->nullable();
        });
        Schema::table('orderdata', fn (Blueprint $table) => $table->string('recipient')->nullable());
    }

    public function down(): void
    {
        Schema::table('orderdata', fn (Blueprint $table) => $table->dropColumn('recipient'));
        Schema::table('userdata', fn (Blueprint $table) => $table->dropColumn(['delivery_address', 'mobile']));
    }
};
