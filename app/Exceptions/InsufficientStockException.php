<?php

namespace App\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    public function __construct(string $message = "Stock tidak mencukupi.", int $code = 422)
    {
        parent::__construct($message, $code);
    }

    public function render(): \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
    {
        return back()
            ->with('error', $this->getMessage())
            ->withInput();
    }
}
