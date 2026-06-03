<?php

namespace App\Jobs;

use App\Models\Product;
use App\Notifications\LowStockNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckLowStockJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public ?int $productId = null)
    {
    }

    public function handle(): void
    {
        $query = Product::query();
        if ($this->productId) {
            $query->whereKey($this->productId);
        }

        $query->whereColumn('stock', '<=', 'minimum_stock')->each(function (Product $product): void {
            $product->notify(new LowStockNotification($product));
        });
    }
}
