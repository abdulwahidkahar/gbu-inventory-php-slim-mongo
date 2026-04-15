<?php

declare(strict_types=1);

namespace App\Repositories;

use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Client;
use MongoDB\Collection;

final class InventoryItemRepository
{
    private Collection $collection;

    public function __construct(Client $client, string $databaseName, string $collectionName)
    {
        $this->collection = $client->selectCollection($databaseName, $collectionName);
    }

    public function list(): array
    {
        $cursor = $this->collection->find([], ['sort' => ['created_at' => -1]]);
        $items = [];

        foreach ($cursor as $document) {
            $items[] = $this->serialize((array) $document);
        }

        return $items;
    }

    public function find(string $id): ?array
    {
        if (!$this->isValidObjectId($id)) {
            return null;
        }

        $document = $this->collection->findOne(['_id' => new ObjectId($id)]);

        return $document ? $this->serialize((array) $document) : null;
    }

    public function create(array $payload): array
    {
        $now = new UTCDateTime();
        $payload['created_at'] = $now;
        $payload['updated_at'] = $now;

        $result = $this->collection->insertOne($payload);

        return $this->find((string) $result->getInsertedId());
    }

    public function update(string $id, array $payload): ?array
    {
        if (!$this->isValidObjectId($id)) {
            return null;
        }

        $existing = $this->find($id);
        if ($existing === null) {
            return null;
        }

        $payload['updated_at'] = new UTCDateTime();

        $this->collection->updateOne(
            ['_id' => new ObjectId($id)],
            ['$set' => $payload]
        );

        return $this->find($id);
    }

    public function delete(string $id): bool
    {
        if (!$this->isValidObjectId($id)) {
            return false;
        }

        $result = $this->collection->deleteOne(['_id' => new ObjectId($id)]);

        return $result->getDeletedCount() > 0;
    }

    private function isValidObjectId(string $id): bool
    {
        return preg_match('/^[a-f0-9]{24}$/i', $id) === 1;
    }

    private function serialize(array $document): array
    {
        return [
            'id' => isset($document['_id']) ? (string) $document['_id'] : null,
            'sku' => $document['sku'] ?? null,
            'name' => $document['name'] ?? null,
            'category' => $document['category'] ?? null,
            'supplier_name' => $document['supplier_name'] ?? null,
            'purchase_price' => $document['purchase_price'] ?? null,
            'selling_price' => $document['selling_price'] ?? null,
            'stock' => $document['stock'] ?? null,
            'reorder_level' => $document['reorder_level'] ?? null,
            'is_active' => $document['is_active'] ?? true,
            'created_at' => $this->formatDate($document['created_at'] ?? null),
            'updated_at' => $this->formatDate($document['updated_at'] ?? null),
        ];
    }

    private function formatDate(mixed $value): ?string
    {
        if (!$value instanceof UTCDateTime) {
            return null;
        }

        return $value->toDateTime()->format(DATE_ATOM);
    }
}
