<?php

declare(strict_types=1);

namespace App\Support;

final class InventoryItemValidator
{
    public static function validate(array $payload, bool $isUpdate = false): array
    {
        $errors = [];
        $requiredStringFields = ['sku', 'name', 'category', 'supplier_name'];
        $requiredNumericFields = ['purchase_price', 'selling_price', 'stock', 'reorder_level'];

        // For create, all fields are required. For update, only provided fields are validated
        if (!$isUpdate) {
            foreach ($requiredStringFields as $field) {
                if (!isset($payload[$field]) || trim((string) $payload[$field]) === '') {
                    $errors[$field] = 'Field is required';
                }
            }

            foreach ($requiredNumericFields as $field) {
                if (!isset($payload[$field]) || !is_numeric($payload[$field])) {
                    $errors[$field] = 'Field must be numeric';
                }
            }
        } else {
            // For update, only validate fields that are provided
            foreach ($requiredStringFields as $field) {
                if (isset($payload[$field]) && trim((string) $payload[$field]) === '') {
                    $errors[$field] = 'Field is required';
                }
            }

            foreach ($requiredNumericFields as $field) {
                if (isset($payload[$field]) && !is_numeric($payload[$field])) {
                    $errors[$field] = 'Field must be numeric';
                }
            }
        }

        if (isset($payload['purchase_price']) && is_numeric($payload['purchase_price']) && (float) $payload['purchase_price'] < 0) {
            $errors['purchase_price'] = 'Purchase price must be greater than or equal to 0';
        }

        if (isset($payload['selling_price']) && is_numeric($payload['selling_price']) && (float) $payload['selling_price'] < 0) {
            $errors['selling_price'] = 'Selling price must be greater than or equal to 0';
        }

        if (isset($payload['stock']) && is_numeric($payload['stock']) && (int) $payload['stock'] < 0) {
            $errors['stock'] = 'Stock must be greater than or equal to 0';
        }

        if (isset($payload['reorder_level']) && is_numeric($payload['reorder_level']) && (int) $payload['reorder_level'] < 0) {
            $errors['reorder_level'] = 'Reorder level must be greater than or equal to 0';
        }

        if (!isset($payload['is_active'])) {
            $payload['is_active'] = true;
        }

        return $errors;
    }
}
