<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('nursery_sales')->get() as $sale) {
            $subtotal = (float) DB::table('sale_items')
                ->where('nursery_sale_id', $sale->id)
                ->get(['quantity_bought', 'unit_price'])
                ->sum(fn (object $item): float =>
                    (int) $item->quantity_bought * (float) $item->unit_price
                );

            $discount = (float) $sale->discount_rate;
            $total = round($subtotal * (1 - $discount), 2);

            DB::table('nursery_sales')
                ->where('id', $sale->id)
                ->update(['total_amount' => $total]);
        }
    }

    public function down(): void
    {
        // Totals are derived data and cannot be restored to their previous values.
    }
};
