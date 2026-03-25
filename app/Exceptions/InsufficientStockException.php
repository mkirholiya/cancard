<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public int $productId;
    public int $available;
    public int $requested;

    public function __construct(string $message, int $productId, int $available, int $requested)
    {
        parent::__construct($message);
        $this->productId = $productId;
        $this->available = $available;
        $this->requested = $requested;
    }
}
