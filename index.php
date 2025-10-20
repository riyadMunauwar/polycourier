<?php 

require_once 'vendor/autoload.php';

// use Riyad\PolyCourier\DTO\BaseDTO;
// use Riyad\PolyCourier\CourierManager;
// use Riyad\PolyCourier\GatewayRegistry;
// use Riyad\PolyCourier\Gateways\Pathao\Pathao;
// use Riyad\PolyCourier\HookRegistry;


// $registry = GatewayRegistry::init();

// $manager = CourierManager::init($registry);




use Riyad\PolyCourier\Client\Http;
use Riyad\PolyCourier\Client\HttpException;


$http = new Http(baseUrl: 'https://jsonplaceholder.typicode.com/', verifySsl: false);
// $http->setBearerToken('YOUR_TOKEN');

try {
    // JSON request and response
    // $jsonData = $http->request(
    //     'users',
    //     'GET',
    //     [],
    //     [],
    //     ['page' => 1],
    //     'application/json'
    // )->json();
    // print_r($jsonData);

    // Raw response
    $rawData = $http->request(
        'posts',
        'GET'
    )->json();

    print_r($rawData);

} catch (HttpException $e) {
    var_dump("Error: " . $e->getMessage());
}