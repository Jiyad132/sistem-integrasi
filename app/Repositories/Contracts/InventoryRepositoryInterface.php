<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;

interface InventoryRepositoryInterface
{
    public function findProduct(int $id): Product;
    public function createStockIn(array $data): StockIn;
    public function createStockOut(array $data): StockOut;
}
