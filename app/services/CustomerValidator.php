<?php

namespace app\services;

use app\models\CustomerModel;

class CustomerValidator {

    public static function validate(array $input, CustomerModel $customerModel = null)
    {
        $errors = [
            'nom' => '',
            'email' => '',
            'telephone' => '',
            'adresse' => ''
        ];

        $values = [
            'id' => $input['id'] ?? null,
            'nom' => trim((string)$input['nom'] ?? ''),
            'email' => trim((string)$input['email'] ?? ''),
            'telephone' => trim((string)$input['telephone'] ?? ''),
            'adresse' => trim((string)$input['adresse'] ?? '')
        ];

        if (empty($values['nom'])) {
            $errors['nom'] = 'Le nom est requis.';
        } elseif (mb_strlen($values['nom']) < 3) {
            $errors['nom'] = 'Le nom doit contenir au moins 3 caractères.';
        }

        if (empty($values['email'])) {
            $errors['email'] = 'L\'email est requis.';
        } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'email n\'est pas valide.';
        }

        if (empty($values['telephone'])) {
            $errors['telephone'] = 'Le téléphone est requis.';
        } elseif (!preg_match('/^\+?\d{10,15}$/', $values['telephone'])) {
            $errors['telephone'] = 'Le téléphone n\'est pas valide.';
        }

        if (empty($values['adresse'])) {
            $errors['adresse'] = 'L\'adresse est requise.';
        } else if (mb_strlen($values['adresse']) < 3) {
            $errors['adresse'] = 'L\'adresse doit contenir au moins 3 caractères.';
        }

        if ($customerModel) {
            if ($errors['email'] === '') {
                if ($values['id']) {
                    $existingCustomer = $customerModel->findById($values['id']);
                    if ($existingCustomer && $existingCustomer['email'] !== $values['email'] && $customerModel->emailExists($values['email'])) {
                        $errors['email'] = 'Un client avec cet email existe déjà.';
                    }
                } elseif ($customerModel->emailExists($values['email'])) {
                    $errors['email'] = 'Un client avec cet email existe déjà.';
                }
            }  

            if ($errors['telephone'] === '') {
                if ($values['id']) {
                    $existingCustomer = $customerModel->findById($values['id']);
                    if ($existingCustomer && $existingCustomer['telephone'] !== $values['telephone'] && $customerModel->telephoneExists($values['telephone'])) {
                        $errors['telephone'] = 'Un client avec ce téléphone existe déjà.';
                    }
                } elseif ($customerModel->telephoneExists($values['telephone'])) {
                    $errors['telephone'] = 'Un client avec ce téléphone existe déjà.';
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

        return ['ok' => $ok, 'errors' => $errors, 'values' => $values];
    }

}