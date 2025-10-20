<?php 

namespace Riyad\PolyCourier\Gateways\Steadfast;

use Riyad\PolyCourier\AbstractCourier;
use Riyad\PolyCourier\DTO\Config;
use Riyad\PolyCourier\DTO\BaseDTO;
use Riyad\PolyCourier\DTO\CourierResult;
use Riyad\PolyCourier\GatewayRegistry;
use Riyad\PolyCourier\Client\Http;

class Steadfast extends AbstractCourier
{
    private string $apiKey;

    private Http $client;


    public function __construct()
    {
        $steadfastGateway = GatewayRegistry::instance();
        $metaData = $steadfastGateway->getMeta($this->name())['config'];

        $this->client = new Http(baseUrl: 'https://jsonplaceholder.typicode.com/', verifySsl: false);
        $this->apiKey = $metaData->apiKey;
    }


    public function name(): string 
    {
        return 'steadfast';
    }


    public function config(): Config 
    {
        return new Config([
            'displayName' => 'Steadfast',
            'description' => 'Description',
            'logoUrl' => 'logoUrl',
        ]);
    }
}