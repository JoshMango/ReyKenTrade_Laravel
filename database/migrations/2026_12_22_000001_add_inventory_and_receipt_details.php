<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productdata', function (Blueprint $table) {
            $table->unsignedInteger('stock')->nullable();
            $table->boolean('published')->default(true);
        });
        Schema::table('orderitemdata', function (Blueprint $table) {
            $table->string('product_name')->nullable();
            $table->string('size')->nullable();
        });

        DB::table('productdata')->where('productName', 'Tire Example')
            ->where('productImage', 'Tire Example.png')->update([
                'productName' => 'All-Season 185', 'brand' => 'Unbranded',
                'productDesc' => 'An everyday all-season tire for city driving.',
            ]);

        // Preserve existing quantities when enforcing a single line per product.
        DB::table('cartdata')->selectRaw('user_id, product_id, MIN(cart_id) AS first_id, SUM(quantity) AS qty')
            ->groupBy('user_id', 'product_id')->havingRaw('COUNT(*) > 1')->get()
            ->each(function ($row) {
                DB::table('cartdata')->where('cart_id', $row->first_id)->update(['quantity' => $row->qty]);
                DB::table('cartdata')->where('user_id', $row->user_id)->where('product_id', $row->product_id)
                    ->where('cart_id', '!=', $row->first_id)->delete();
            });
        Schema::table('cartdata', fn (Blueprint $table) => $table->unique(['user_id', 'product_id']));
    }

    public function down(): void
    {
        Schema::table('cartdata', fn (Blueprint $table) => $table->dropUnique(['user_id', 'product_id']));
        Schema::table('orderitemdata', fn (Blueprint $table) => $table->dropColumn(['product_name', 'size']));
        Schema::table('productdata', fn (Blueprint $table) => $table->dropColumn(['stock', 'published']));
    }
};
