<?php

namespace app\services;

use app\models\ProductModel;

class ProductValidator
{

    public static function validate(array $input, ProductModel $productModel)
    {
        $errors = [
            'nom' => '',
            'description' => '',
            'prix_unitaire' => '',
            'category_id' => '',
            'stock' => ''
        ];

        $values = [
            'id' => $input['id'] ?? null,
            'nom' => trim((string)$input['nom'] ?? ''),
            'description' => trim((string)$input['description'] ?? ''),
            'prix_unitaire' => $input['prix_unitaire'] ?? 0.0,
            'category_id' => $input['category_id'] ?? null,
            'stock' => $input['stock'] ?? 0
        ];

        if (empty($values['nom'])) {
            $errors['nom'] = 'Le nom est requis.';
        } elseif (mb_strlen($values['nom']) < 3) {
            $errors['nom'] = 'Le nom doit contenir au moins 3 caractères.';
        }

        if (empty($values['description'])) {
            $errors['description'] = 'La description est requise.';
        } elseif (mb_strlen($values['description']) < 10) {
            $errors['description'] = 'La description doit contenir au moins 10 caractères.';
        }

        if (!is_numeric($values['prix_unitaire']) || $values['prix_unitaire'] <= 0) {
            $errors['prix_unitaire'] = 'Le prix unitaire doit être un nombre positif.';
        }

        if (empty($values['category_id'])) {
            $errors['category_id'] = 'La catégorie est requise.';
        }

        if (!is_numeric($values['stock']) || $values['stock'] < 0) {
            $errors['stock'] = 'Le stock doit être un nombre positif ou nul.';
        }

        if ($productModel) {
            if ($errors['nom'] === '') {
                if ($values['id']) {
                    $existingProduct = $productModel->findById($values['id']);
                    if ($existingProduct && $existingProduct['nom'] !== $values['nom'] && $productModel->nomExists($values['nom'])) {
                        $errors['nom'] = 'Un produit avec ce nom existe déjà.';
                    }
                } elseif ($productModel->nomExists($values['nom'])) {
                    $errors['nom'] = 'Un produit avec ce nom existe déjà.';
                }
            }
        }

        $ok = true;
        foreach ($errors as $m) {
            if ($m !== '') {
                $ok = false;
                break;
            }
        }
        return ['ok' => $ok, 'values' => $values, 'errors' => $errors];
    }

}