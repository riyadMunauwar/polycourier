<?php 

namespace Riyad\PolyCourier\Gateways\Ecourier;

use Riyad\PolyCourier\AbstractCourier;
use Riyad\PolyCourier\DTO\Config;
use Riyad\PolyCourier\DTO\BaseDTO;
use Riyad\PolyCourier\DTO\CourierResult;
use Riyad\PolyCourier\GatewayRegistry;
use Riyad\PolyCourier\Client\Http;

class Ecourier extends AbstractCourier
{
    private string $apiKey;

    private Http $client;


    public function __construct()
    {
        $ecourierGateway = GatewayRegistry::instance();
        $metaData = $ecourierGateway->getMeta($this->name())['config'];

        $this->client = new Http(baseUrl: 'https://jsonplaceholder.typicode.com/', verifySsl: false);
        $this->apiKey = $metaData->apiKey;
    }


    public function name(): string 
    {
        return 'ecourier';
    }


    public function config(): Config 
    {
        return new Config([
            'displayName' => 'Ecourier',
            'description' => 'Description',
            'logoUrl' => 'logoUrl',
        ]);
    }
}