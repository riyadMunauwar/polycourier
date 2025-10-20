<?php

namespace Riyad\PolyCourier\DTO;

class CourierResult extends BaseDTO
{
    public bool $success;
    public string $message;
    public ?array $errors;
    public ?string $gateway;
}