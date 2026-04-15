<?php

declare(strict_types=1);

use App\Controllers\InventoryItemController;
use App\Repositories\InventoryItemRepository;
use App\Services\InventoryItemService;
use App\Support\Env;
use App\Support\JsonResponder;
use MongoDB\Client;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

Env::load(dirname(__DIR__) . '/.env');

$app = AppFactory::create();
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();

$jsonResponder = new JsonResponder();
$mongoClient = new Client(Env::get('MONGO_URI', 'mongodb://localhost:27017'));
$repository = new InventoryItemRepository(
    $mongoClient,
    Env::get('MONGO_DATABASE', 'gbu_inventory'),
    Env::get('MONGO_COLLECTION', 'inventory_items')
);
$service = new InventoryItemService($repository);
$controller = new InventoryItemController($service, $jsonResponder);

$app->get('/health', [$controller, 'health']);
$app->get('/api/inventory-items', [$controller, 'index']);
$app->get('/api/inventory-items/{id}', [$controller, 'show']);
$app->post('/api/inventory-items', [$controller, 'store']);
$app->put('/api/inventory-items/{id}', [$controller, 'update']);
$app->delete('/api/inventory-items/{id}', [$controller, 'destroy']);

$errorMiddleware = $app->addErrorMiddleware(true, true, true);
$errorMiddleware->setDefaultErrorHandler(
    function ($request, Throwable $exception) use ($jsonResponder) {
        return $jsonResponder->error($exception->getMessage(), 500);
    }
);

$app->run();
