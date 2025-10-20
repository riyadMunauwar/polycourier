<?php 

namespace Riyad\PolyCourier\Gateways\Pathao;

use Riyad\PolyCourier\AbstractCourier;
use Riyad\PolyCourier\DTO\Config;
use Riyad\PolyCourier\DTO\BaseDTO;
use Riyad\PolyCourier\DTO\CourierResult;
use Riyad\PolyCourier\GatewayRegistry;
use Riyad\PolyCourier\Client\Http;

class Pathao extends AbstractCourier
{
    private string $apiKey;

    private Http $client;


    public function __construct()
    {
        $pathaoGateway = GatewayRegistry::instance();
        $metaData = $pathaoGateway->getMeta($this->name())['config'];

        $this->client = new Http(baseUrl: 'https://jsonplaceholder.typicode.com/', verifySsl: false);
        $this->apiKey = $metaData->apiKey;
    }


    public function name(): string 
    {
        return 'pathao';
    }


    public function config(): Config 
    {
        return new Config([
            'displayName' => 'Pathao',
            'description' => 'Description',
            'logoUrl' => 'logoUrl',
        ]);
    }
}