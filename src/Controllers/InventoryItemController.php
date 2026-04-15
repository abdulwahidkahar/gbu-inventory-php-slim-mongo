<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\InventoryItemService;
use App\Support\JsonResponder;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class InventoryItemController
{
    public function __construct(
        private InventoryItemService $service,
        private JsonResponder $responder
    ) {
    }

    public function health(Request $request, Response $response): Response
    {
        return $this->responder->success([
            'status' => 'ok',
            'service' => 'php-slim-mongo',
        ]);
    }

    public function index(Request $request, Response $response): Response
    {
        return $this->responder->success($this->service->list());
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $item = $this->service->find($args['id']);

        if ($item === null) {
            return $this->responder->error('Inventory item not found', 404);
        }

        return $this->responder->success($item);
    }

    public function store(Request $request, Response $response): Response
    {
        $payload = is_array($request->getParsedBody()) ? $request->getParsedBody() : [];
        $result = $this->service->create($payload);

        if (isset($result['errors'])) {
            return $this->responder->validationError($result['errors']);
        }

        return $this->responder->success($result, 201);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $payload = is_array($request->getParsedBody()) ? $request->getParsedBody() : [];
        $result = $this->service->update($args['id'], $payload);

        if (isset($result['errors'])) {
            return $this->responder->validationError($result['errors']);
        }

        if ($result === null) {
            return $this->responder->error('Inventory item not found', 404);
        }

        return $this->responder->success($result);
    }

    public function destroy(Request $request, Response $response, array $args): Response
    {
        if (!$this->service->delete($args['id'])) {
            return $this->responder->error('Inventory item not found', 404);
        }

        return $this->responder->success([
            'message' => 'Inventory item deleted successfully',
        ]);
    }
}
