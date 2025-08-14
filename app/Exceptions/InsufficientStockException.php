<?php

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpFoundation\Response;

class InsufficientStockException extends Exception
{
    protected $message;
    protected $status;

    public function __construct($message = "Sản phẩm không đủ tồn kho", $status = Response::HTTP_BAD_REQUEST)
    {
        parent::__construct($message, $status);
        $this->status = $status;
    }

    public function getStatusCode()
    {
        return $this->status;
    }
}
