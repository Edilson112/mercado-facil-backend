<?php

namespace App\Exceptions;

use Exception;

class RevenueException extends Exception
{
    public static function vehicleNotFound()
    {
        return new self('Veículo não encontrado');
    }

    public static function invalidAmount()
    {
        return new self('Valor deve ser maior que zero');
    }

    public static function futureDate()
    {
        return new self('Data não pode ser no futuro');
    }
}