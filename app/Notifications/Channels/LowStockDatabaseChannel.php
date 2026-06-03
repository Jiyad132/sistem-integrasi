<?php

namespace App\Notifications\Channels;

use App\Models\InventoryNotification;
use App\Models\Product;
use App\Notifications\LowStockNotification;

class LowStockDatabaseChannel
{
    public function send(Product $notifiable, LowStockNotification $notification): void
    {
        $data = $notification->toInventoryDatabase($notifiable);

        InventoryNotification::updateOrCreate(
            ['product_id' => $data['product_id'], 'is_read' => false],
            ['message' => $data['message']]
        );
    }
}
