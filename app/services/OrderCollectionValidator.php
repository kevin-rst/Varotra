<?php

namespace app\services;

use app\models\OrderCollectionModel;

class OrderCollectionValidator
{
    public static function validate(array $input): array
    {
        $fields = [
            'search_customer_name' => 'Le nom du client',
            'search_date_from' => 'La date de début',
            'search_date_to' => 'La date de fin',
            'search_total_min' => 'Le montant minimum',
            'search_total_max' => 'Le montant maximum',
        ];
        $values = [];
        $errors = [];

        foreach ($fields as $field => $label) {
            $rawValue = $input[$field] ?? '';
            if (!is_scalar($rawValue)) {
                $values[$field] = '';
                $errors[$field] = $label . ' est invalide.';
                continue;
            }

            $values[$field] = trim((string) $rawValue);
            $errors[$field] = '';
        }

        foreach (['search_date_from', 'search_date_to'] as $field) {
            if ($errors[$field] === '' && $values[$field] !== '' && !self::isValidDate($values[$field])) {
                $errors[$field] = $fields[$field] . ' n’est pas valide.';
                $values[$field] = '';
            }
        }

        foreach (['search_total_min', 'search_total_max'] as $field) {
            if (
                $errors[$field] === ''
                && $values[$field] !== ''
                && (
                    !is_numeric($values[$field])
                    || !is_finite((float) $values[$field])
                    || (float) $values[$field] < 0
                )
            ) {
                $errors[$field] = $fields[$field] . ' doit être un nombre positif ou nul.';
                $values[$field] = '';
            }
        }

        if (
            $values['search_date_from'] !== ''
            && $values['search_date_to'] !== ''
            && $values['search_date_from'] > $values['search_date_to']
        ) {
            $errors['search_date_to'] = 'La date de fin doit être postérieure ou égale à la date de début.';
            $values['search_date_to'] = '';
        }

        if (
            $values['search_total_min'] !== ''
            && $values['search_total_max'] !== ''
            && (float) $values['search_total_min'] > (float) $values['search_total_max']
        ) {
            $errors['search_total_max'] = 'Le montant maximum doit être supérieur ou égal au montant minimum.';
            $values['search_total_max'] = '';
        }

        return ['values' => $values, 'errors' => $errors];
    }

    private static function isValidDate(string $value): bool
    {
        $date = \DateTime::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }

    public static function validateForm(array $input, OrderCollectionModel $model, array $existingLines = []): array
    {
        $errors = [
            'customer_id' => '',
            'date_commande' => '',
            'date_livraison_prevue' => '',
            'lines' => '',
        ];

        $values = [
            'id' => trim((string) ($input['id'] ?? '')),
            'customer_id' => trim((string) ($input['customer_id'] ?? '')),
            'date_commande' => trim((string) ($input['date_commande'] ?? '')),
            'date_livraison_prevue' => trim((string) ($input['date_livraison_prevue'] ?? '')),
            'montant_total' => 0.0,
        ];

        $customers = $model->findCustomers();
        $allowedCustomerIds = array_map(static function ($customer) {
            return (int) $customer['id'];
        }, $customers);

        if ($values['customer_id'] === '' || !ctype_digit($values['customer_id'])) {
            $errors['customer_id'] = 'Le client est requis.';
        } elseif (!in_array((int) $values['customer_id'], $allowedCustomerIds, true)) {
            $errors['customer_id'] = 'Le client sélectionné est invalide.';
        }

        if ($values['date_commande'] === '') {
            $errors['date_commande'] = 'La date de commande est requise.';
        } elseif (!self::isValidDateTimeLocal($values['date_commande'])) {
            $errors['date_commande'] = 'La date de commande est invalide.';
        }

        if ($values['date_livraison_prevue'] !== '') {
            if (!self::isValidDateTimeLocal($values['date_livraison_prevue'])) {
                $errors['date_livraison_prevue'] = 'La date de livraison prévue est invalide.';
            } elseif ($errors['date_commande'] === '' && $values['date_livraison_prevue'] < $values['date_commande']) {
                $errors['date_livraison_prevue'] = 'La date de livraison prévue doit être postérieure à la date de commande.';
            }
        }

        $rawLines = $input['lines'] ?? [];
        if (!is_array($rawLines)) {
            $rawLines = [];
        }

        $products = $model->findProducts();
        $productsById = [];
        foreach ($products as $product) {
            $productsById[(int) $product['id']] = $product;
        }

        $existingQtyByProduct = [];
        foreach ($existingLines as $line) {
            $productId = (int) ($line['product_id'] ?? 0);
            $existingQtyByProduct[$productId] = ($existingQtyByProduct[$productId] ?? 0) + (int) ($line['quantite'] ?? 0);
        }

        $lineErrors = [];
        $normalizedLines = [];
        $requestedQtyByProduct = [];

        foreach ($rawLines as $index => $line) {
            $line = is_array($line) ? $line : [];
            $productIdRaw = trim((string) ($line['product_id'] ?? ''));
            $quantiteRaw = trim((string) ($line['quantite'] ?? ''));

            $lineErrors[$index] = [
                'product_id' => '',
                'quantite' => '',
            ];

            $normalized = [
                'product_id' => $productIdRaw,
                'quantite' => $quantiteRaw,
                'prix_unitaire' => '',
                'sous_total' => '',
                'product_nom' => '',
            ];

            if ($productIdRaw === '' || !ctype_digit($productIdRaw)) {
                $lineErrors[$index]['product_id'] = 'Produit requis.';
            } else {
                $productId = (int) $productIdRaw;

                if (!isset($productsById[$productId])) {
                    $lineErrors[$index]['product_id'] = 'Produit invalide.';
                } else {
                    $product = $productsById[$productId];
                    $normalized['product_nom'] = (string) $product['nom'];
                    $normalized['prix_unitaire'] = (string) $product['prix_unitaire'];

                    $requestedQtyByProduct[$productId] = ($requestedQtyByProduct[$productId] ?? 0);
                }
            }

            if ($quantiteRaw === '' || !ctype_digit($quantiteRaw) || (int) $quantiteRaw <= 0) {
                $lineErrors[$index]['quantite'] = 'Quantité invalide.';
            }

            if ($lineErrors[$index]['product_id'] === '' && $lineErrors[$index]['quantite'] === '') {
                $productId = (int) $productIdRaw;
                $qty = (int) $quantiteRaw;

                $requestedQtyByProduct[$productId] += $qty;
                $unit = (float) $productsById[$productId]['prix_unitaire'];

                $normalized['prix_unitaire'] = (string) $unit;
                $normalized['sous_total'] = (string) ($qty * $unit);
                $normalizedLines[] = [
                    'product_id' => $productId,
                    'quantite' => $qty,
                    'prix_unitaire' => $unit,
                    'product_nom' => $productsById[$productId]['nom'],
                    'sous_total' => $qty * $unit,
                ];
            }

            $rawLines[$index] = $normalized;
        }

        if (empty($rawLines)) {
            $errors['lines'] = 'Au moins une ligne de commande est requise.';
        }

        foreach ($requestedQtyByProduct as $productId => $qty) {
            $effectiveStock = (int) ($productsById[$productId]['stock'] ?? 0) + (int) ($existingQtyByProduct[$productId] ?? 0);
            if ($qty > $effectiveStock) {
                foreach ($rawLines as $index => $line) {
                    if ((int) ($line['product_id'] ?? 0) === $productId) {
                        $lineErrors[$index]['quantite'] = 'Stock insuffisant pour ce produit.';
                    }
                }
            }
        }

        $seenProducts = [];
        foreach ($rawLines as $index => $line) {
            $productId = (int) ($line['product_id'] ?? 0);
            if ($productId <= 0) {
                continue;
            }

            if (isset($seenProducts[$productId])) {
                $lineErrors[$index]['product_id'] = 'Produit déjà sélectionné. Modifiez la quantité de la ligne existante.';
            } else {
                $seenProducts[$productId] = true;
            }
        }

        foreach ($lineErrors as $lineError) {
            if ($lineError['product_id'] !== '' || $lineError['quantite'] !== '') {
                $errors['lines'] = 'Veuillez corriger les lignes de commande.';
                break;
            }
        }

        $values['montant_total'] = 0.0;
        foreach ($normalizedLines as $line) {
            $values['montant_total'] += (float) $line['sous_total'];
        }

        if ($values['date_commande'] !== '' && $errors['date_commande'] === '') {
            $values['date_commande'] = str_replace('T', ' ', $values['date_commande']) . ':00';
        }

        if ($values['date_livraison_prevue'] !== '' && $errors['date_livraison_prevue'] === '') {
            $values['date_livraison_prevue'] = str_replace('T', ' ', $values['date_livraison_prevue']) . ':00';
        } else {
            $values['date_livraison_prevue'] = null;
        }

        $ok = true;
        foreach ($errors as $error) {
            if ($error !== '') {
                $ok = false;
                break;
            }
        }

        return [
            'ok' => $ok,
            'errors' => $errors,
            'values' => $values,
            'lines' => $normalizedLines,
            'lineErrors' => $lineErrors,
            'lineValues' => $rawLines,
        ];
    }

    private static function isValidDateTimeLocal(string $value): bool
    {
        $date = \DateTime::createFromFormat('Y-m-d\\TH:i', $value);
        return $date !== false && $date->format('Y-m-d\\TH:i') === $value;
    }
}
