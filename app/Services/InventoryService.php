<?php

namespace App\Services;

use App\Jobs\CheckLowStockJob;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Repositories\Contracts\InventoryRepositoryInterface;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryService
{
    public function __construct(private readonly InventoryRepositoryInterface $inventoryRepository)
    {
    }

    public function stockIn(array $data): StockIn
    {
        return DB::transaction(function () use ($data): StockIn {
            $product = $this->inventoryRepository->findProduct((int) $data['product_id']);
            $product->increment('stock', (int) $data['quantity']);
            CheckLowStockJob::dispatch($product->id);

            return $this->inventoryRepository->createStockIn($data);
        });
    }

    public function stockOut(array $data): StockOut
    {
        return DB::transaction(function () use ($data): StockOut {
            $product = $this->inventoryRepository->findProduct((int) $data['product_id']);
            $quantity = (int) $data['quantity'];

            if ($product->stock < $quantity) {
                throw new InvalidArgumentException('Stok tidak mencukupi.');
            }

            $product->decrement('stock', $quantity);
            CheckLowStockJob::dispatch($product->id);

            return $this->inventoryRepository->createStockOut($data);
        });
    }
}
