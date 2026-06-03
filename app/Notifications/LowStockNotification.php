<?php

namespace App\Notifications;

use App\Models\Product;
use App\Notifications\Channels\LowStockDatabaseChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LowStockNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Product $product)
    {
    }

    public function via(object $notifiable): array
    {
        return [LowStockDatabaseChannel::class];
    }

    public function toInventoryDatabase(object $notifiable): array
    {
        $message = "Stok Produk {$this->product->name} tersisa {$this->product->stock} {$this->product->unit}.";

        return ['product_id' => $this->product->id, 'message' => $message];
    }
}
