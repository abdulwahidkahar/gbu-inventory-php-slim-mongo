<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\InventoryItemRepository;
use App\Support\InventoryItemValidator;

final class InventoryItemService
{
    public function __construct(private InventoryItemRepository $repository) {}

    public function list(): array
    {
        return $this->repository->list();
    }

    public function find(string $id): ?array
    {
        return $this->repository->find($id);
    }

    public function create(array $payload): array
    {
        $errors = InventoryItemValidator::validate($payload);
        if ($errors !== []) {
            return ['errors' => $errors];
        }

        return $this->repository->create($this->normalize($payload));
    }

    public function update(string $id, array $payload): ?array
    {
        $errors = InventoryItemValidator::validate($payload, isUpdate: true);
        if ($errors !== []) {
            return ['errors' => $errors];
        }

        return $this->repository->update($id, $this->normalizeUpdate($payload));
    }

    public function delete(string $id): bool
    {
        return $this->repository->delete($id);
    }

    private function normalize(array $payload): array
    {
        return [
            'sku' => trim((string) $payload['sku']),
            'name' => trim((string) $payload['name']),
            'category' => trim((string) $payload['category']),
            'supplier_name' => trim((string) $payload['supplier_name']),
            'purchase_price' => (float) $payload['purchase_price'],
            'selling_price' => (float) $payload['selling_price'],
            'stock' => (int) $payload['stock'],
            'reorder_level' => (int) $payload['reorder_level'],
            'is_active' => array_key_exists('is_active', $payload) ? (bool) $payload['is_active'] : true,
        ];
    }

    private function normalizeUpdate(array $payload): array
    {
        $normalized = [];

        if (isset($payload['sku'])) {
            $normalized['sku'] = trim((string) $payload['sku']);
        }
        if (isset($payload['name'])) {
            $normalized['name'] = trim((string) $payload['name']);
        }
        if (isset($payload['category'])) {
            $normalized['category'] = trim((string) $payload['category']);
        }
        if (isset($payload['supplier_name'])) {
            $normalized['supplier_name'] = trim((string) $payload['supplier_name']);
        }
        if (isset($payload['purchase_price'])) {
            $normalized['purchase_price'] = (float) $payload['purchase_price'];
        }
        if (isset($payload['selling_price'])) {
            $normalized['selling_price'] = (float) $payload['selling_price'];
        }
        if (isset($payload['stock'])) {
            $normalized['stock'] = (int) $payload['stock'];
        }
        if (isset($payload['reorder_level'])) {
            $normalized['reorder_level'] = (int) $payload['reorder_level'];
        }
        if (isset($payload['is_active'])) {
            $normalized['is_active'] = (bool) $payload['is_active'];
        }

        return $normalized;
    }
}
