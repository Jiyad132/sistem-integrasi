<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Repositories\Contracts\InventoryRepositoryInterface;

class EloquentInventoryRepository implements InventoryRepositoryInterface
{
    public function findProduct(int $id): Product
    {
        return Product::query()->lockForUpdate()->findOrFail($id);
    }

    public function createStockIn(array $data): StockIn
    {
        return StockIn::create($data);
    }

    public function createStockOut(array $data): StockOut
    {
        return StockOut::create($data);
    }
}
