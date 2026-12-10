<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('nursery_sales')
            ->orderBy('id')
            ->chunkById(500, function ($sales): void {
                $saleIds = $sales->pluck('id');
                $subtotals = DB::table('sale_items')
                    ->whereIn('nursery_sale_id', $saleIds)
                    ->selectRaw('nursery_sale_id, SUM(quantity_bought * unit_price) as subtotal')
                    ->groupBy('nursery_sale_id')
                    ->pluck('subtotal', 'nursery_sale_id');

                foreach ($sales as $sale) {
                    $subtotal = (float) ($subtotals[$sale->id] ?? 0);
                    $discount = (float) $sale->discount_rate;
                    $total = round($subtotal * (1 - $discount), 2);

                    DB::table('nursery_sales')
                        ->where('id', $sale->id)
                        ->update(['total_amount' => $total]);
                }
            });
    }

    public function down(): void
    {
        // Totals are derived data and cannot be restored to their previous values.
    }
};
