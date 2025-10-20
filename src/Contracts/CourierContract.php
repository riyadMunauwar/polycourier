<?php

namespace Riyad\PolyCourier\Contracts;

use Riyad\PolyCourier\DTO\BaseDTO;
use Riyad\PolyCourier\DTO\CourierResult;
use Riyad\PolyCourier\DTO\Config;

interface CourierContract
{
    public function name(): string;

    public function config(): Config;

    public function createStore(BaseDTO $dto): CourierResult;

    public function updateStore(BaseDTO $dto): CourierResult;

    public function getStore(BaseDTO $dto): CourierResult;

    public function createBulkShipment(BaseDTO $dto): CourierResult;

    public function createShipment(BaseDTO $dto): CourierResult;

    public function updateShipment(BaseDTO $dto): CourierResult;

    public function cancelShipment(BaseDTO $dto): CourierResult;

    public function getShipment(BaseDTO $dto): CourierResult;

    public function trackShipment(BaseDTO $dto): CourierResult;

    public function getCities(BaseDTO $dto): CourierResult;

    public function getThanas(BaseDTO $dto): CourierResult;

    public function getAreas(BaseDTO $dto): CourierResult;

    public function calculatePrice(BaseDTO $dto): CourierResult;

    public function getBalance(BaseDTO $dto): CourierResult;

    public function getStatus(BaseDTO $dto): CourierResult;

    public function getSuccessRate(BaseDTO $dto): CourierResult;
}