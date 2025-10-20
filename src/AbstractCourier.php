<?php

namespace Riyad\PolyCourier;

use Riyad\PolyCourier\Contracts\CourierContract;
use Riyad\PolyCourier\DTO\BaseDTO;
use Riyad\PolyCourier\DTO\Config;
use Riyad\PolyCourier\DTO\CourierResult;
use Riyad\PolyCourier\Exceptions\UnsupportedFeatureException;

abstract class AbstractCourier implements CourierContract
{
    abstract public function name(): string;

    abstract public function config(): Config;

    public function createStore(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this createStore() method.");
    }

    public function updateStore(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this updateStore() method.");
    }

    public function getStore(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this getStore() method.");
    }

    public function createBulkShipment(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this createBulkShipment() method.");
    }

    public function createShipment(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this createBulkShipment() method.");
    }

    public function updateShipment(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this createBulkShipment() method.");
    }

    public function cancelShipment(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this cancelShipment() method.");
    }

    public function getShipment(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this getShipment() method.");
    }

    public function trackShipment(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this trackShipment() method.");
    }

    public function getCities(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this getCities() method.");
    }

    public function getThanas(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this getThanas() method.");
    }

    public function getAreas(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this getAreas() method.");
    }

    public function calculatePrice(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this calculatePrice() method.");
    }

    public function getBalance(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this getBalance() method.");
    }

    public function getStatus(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this getStatus() method.");
    }

    public function getSuccessRate(BaseDTO $dto): CourierResult
    {
        $className = get_class($this);

        throw new UnsupportedFeatureException("'{$className}' does not support this getSuccessRate() method.");
    }
}