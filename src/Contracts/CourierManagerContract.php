<?php

namespace Riyad\PolyCourier\Contracts;

use Riyad\PolyCourier\Contracts\CourierContract;

interface CourierManagerContract
{
    public function register(string $name, callable $factory, array $meta = []): void;

    public function unregister(string $name): void;

    public function gateway(string $gateway): CourierContract;

    public function map(callable $callback): array;

    public function filter(callable $callback): array;
}