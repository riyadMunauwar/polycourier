<?php 

namespace Riyad\PolyCourier\Gateways\Redex;

use Riyad\PolyCourier\AbstractCourier;
use Riyad\PolyCourier\DTO\Config;
use Riyad\PolyCourier\DTO\BaseDTO;
use Riyad\PolyCourier\DTO\CourierResult;
use Riyad\PolyCourier\GatewayRegistry;
use Riyad\PolyCourier\Client\Http;

class Redex extends AbstractCourier
{
    private string $apiKey;

    private Http $client;


    public function __construct()
    {
        $redexGateway = GatewayRegistry::instance();
        $metaData = $redexGateway->getMeta($this->name())['config'];

        $this->client = new Http(baseUrl: 'https://jsonplaceholder.typicode.com/', verifySsl: false);
        $this->apiKey = $metaData->apiKey;
    }


    public function name(): string 
    {
        return 'redex';
    }


    public function config(): Config 
    {
        return new Config([
            'displayName' => 'Redex',
            'description' => 'Description',
            'logoUrl' => 'logoUrl',
        ]);
    }
}