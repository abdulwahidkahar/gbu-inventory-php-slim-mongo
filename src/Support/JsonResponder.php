<?php

declare(strict_types=1);

namespace App\Support;

use Slim\Psr7\Factory\ResponseFactory;
use Psr\Http\Message\ResponseInterface as Response;

final class JsonResponder
{
    public function success(array $data, int $status = 200): Response
    {
        return $this->respond([
            'success' => true,
            'data' => $data,
        ], $status);
    }

    public function error(string $message, int $status = 400): Response
    {
        return $this->respond([
            'success' => false,
            'message' => $message,
        ], $status);
    }

    public function validationError(array $errors): Response
    {
        return $this->respond([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $errors,
        ], 422);
    }

    private function respond(array $payload, int $status): Response
    {
        $response = (new ResponseFactory())->createResponse($status);
        $response->getBody()->write((string) json_encode($payload, JSON_PRETTY_PRINT));

        return $response->withHeader('Content-Type', 'application/json');
    }
}
