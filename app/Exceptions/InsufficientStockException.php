<?php

namespace App\Exceptions;

use App\Models\GroceryItem;
use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(
        public readonly GroceryItem $groceryItem,
        public readonly int $requestedQuantity,
    ) {
        parent::__construct(sprintf(
            'Insufficient stock for "%s". Requested %d, available %d.',
            $groceryItem->name,
            $requestedQuantity,
            $groceryItem->stock_quantity,
        ));
    }
}
