<?php

namespace app\services;

use app\models\UserModel;

class AdminUserValidator
{
    public static function validate(array $input, UserModel $userModel, bool $editing): array
    {
        $passwordIsScalar = is_scalar($input['password'] ?? '');
        $confirmationIsScalar = is_scalar($input['confirm_password'] ?? '');
        $errors = [
            'id' => '',
            'nom' => '',
            'email' => '',
            'role_id' => '',
            'password' => '',
            'confirm_password' => '',
        ];
        $values = [
            'id' => self::scalarString($input['id'] ?? ''),
            'nom' => self::scalarString($input['nom'] ?? ''),
            'email' => self::scalarString($input['email'] ?? ''),
            'role_id' => self::scalarString($input['role_id'] ?? ''),
            'password' => is_scalar($input['password'] ?? '') ? (string) ($input['password'] ?? '') : '',
            'confirm_password' => is_scalar($input['confirm_password'] ?? '') ? (string) ($input['confirm_password'] ?? '') : '',
        ];
        if (!$passwordIsScalar) {
            $errors['password'] = 'Le mot de passe est invalide.';
        }
        if (!$confirmationIsScalar) {
            $errors['confirm_password'] = 'La confirmation du mot de passe est invalide.';
        }

        if (mb_strlen($values['nom']) < 2) {
            $errors['nom'] = 'Le nom doit contenir au moins 2 caractères.';
        } elseif (mb_strlen($values['nom']) > 20) {
            $errors['nom'] = 'Le nom ne peut pas dépasser 20 caractères.';
        }

        if ($values['email'] === '') {
            $errors['email'] = "L'email est obligatoire.";
        } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "L'email n'est pas valide.";
        } elseif (strlen($values['email']) > 50) {
            $errors['email'] = "L'email ne peut pas dépasser 50 caractères.";
        }

        if ($values['role_id'] === '' || !ctype_digit($values['role_id']) || (int) $values['role_id'] < 1) {
            $errors['role_id'] = 'Veuillez sélectionner un rôle valide.';
        } elseif (!$userModel->roleIsManaged((int) $values['role_id'])) {
            $errors['role_id'] = 'Le rôle sélectionné ne peut pas être attribué.';
        } else {
            $values['role_id'] = (int) $values['role_id'];
        }

        $existingUser = null;
        if ($editing) {
            if ($values['id'] === '' || !ctype_digit($values['id']) || (int) $values['id'] < 1) {
                $errors['id'] = 'L’utilisateur à modifier est invalide.';
            } else {
                $existingUser = $userModel->findManagedById((int) $values['id']);
                if (!$existingUser) {
                    $errors['id'] = 'Cet utilisateur n’existe pas ou ne peut pas être modifié.';
                }
            }
        }

        if ($errors['email'] === '') {
            $excludeId = $existingUser ? (int) $existingUser['id'] : null;
            if ($userModel->emailExists($values['email'], $excludeId)) {
                $errors['email'] = 'Cet email est déjà utilisé.';
            }
        }

        if (!$editing && $values['password'] === '') {
            $errors['password'] = 'Le mot de passe est obligatoire.';
        } elseif ($editing && $values['password'] === '' && $values['confirm_password'] !== '') {
            $errors['password'] = 'Renseignez le mot de passe à confirmer.';
        } elseif ($values['password'] !== '') {
            if ($errors['password'] === '') {
                $errors['password'] = self::passwordError($values['password']);
            }
            if ($values['confirm_password'] === '') {
                $errors['confirm_password'] = 'La confirmation du mot de passe est obligatoire.';
            } elseif ($values['password'] !== $values['confirm_password']) {
                $errors['confirm_password'] = 'La confirmation du mot de passe ne correspond pas.';
            }
        }

        $ok = !array_filter($errors);

        return ['ok' => $ok, 'errors' => $errors, 'values' => $values];
    }

    public static function validateFilters(array $input, array $roles): array
    {
        $errors = [
            'search_nom' => '',
            'search_email' => '',
            'search_role' => '',
            'search_actif' => '',
        ];
        $values = [];

        foreach (['search_nom', 'search_email', 'search_role', 'search_actif'] as $field) {
            $rawValue = $input[$field] ?? '';
            if (!is_scalar($rawValue)) {
                $values[$field] = '';
                $errors[$field] = 'Valeur de filtre invalide.';
                continue;
            }

            $values[$field] = trim((string) $rawValue);
        }

        if ($values['search_role'] !== '') {
            $validRoleIds = array_map(static function (array $role): string {
                return (string) $role['id'];
            }, $roles);

            if (!ctype_digit($values['search_role']) || !in_array($values['search_role'], $validRoleIds, true)) {
                $values['search_role'] = '';
                $errors['search_role'] = 'Rôle de filtre invalide.';
            }
        }

        if ($values['search_actif'] !== '' && !in_array($values['search_actif'], ['0', '1'], true)) {
            $values['search_actif'] = '';
            $errors['search_actif'] = 'Statut de filtre invalide.';
        }

        return ['values' => $values, 'errors' => $errors];
    }

    private static function scalarString($value): string
    {
        return is_scalar($value) ? trim((string) $value) : '';
    }

    private static function passwordError(string $password): string
    {
        if (strlen($password) < 8) {
            return 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if (!Validator::containsUpper($password)) {
            return 'Le mot de passe doit contenir au moins une lettre majuscule.';
        }
        if (!Validator::containsLower($password)) {
            return 'Le mot de passe doit contenir au moins une lettre minuscule.';
        }
        if (!Validator::containsNum($password)) {
            return 'Le mot de passe doit contenir au moins un chiffre.';
        }
        if (!Validator::containsSpecChar($password)) {
            return 'Le mot de passe doit contenir au moins un caractère spécial.';
        }

        return '';
    }
}
