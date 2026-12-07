<?php

namespace app\services;

use app\models\UserModel;

class Validator
{
    public static function containsUpper(string $str): bool
    {
        return preg_match('/[A-Z]/', $str) === 1;
    }

    public static function containsLower(string $str): bool
    {
        return preg_match('/[a-z]/', $str) === 1;
    }

    public static function containsNum(string $str): bool
    {
        return preg_match('/[0-9]/', $str) === 1;
    }

    public static function containsSpecChar(string $str): bool
    {
        return preg_match('/[^a-zA-Z0-9]/', $str) === 1;
    }

    public static function validateRegister(array $input, UserModel $repo = null)
    {
        $errors = [
            'nom' => '',
            'email' => '',
            'password' => '',
        ];

        $values = [
            'nom' => trim((string)($input['nom'] ?? '')),
            'email' => trim((string)($input['email'] ?? '')),
        ];

        $password = (string)($input['password'] ?? '');

        if (mb_strlen($values['nom']) < 2) $errors['nom'] = "Le nom doit contenir au moins 2 caractères.";

        if ($values['email'] === '') $errors['email'] = "L'email est obligatoire.";
        elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL))
            $errors['email'] = "L'email n'est pas valide (ex: nom@domaine.com).";

        if (strlen($password) < 8)
            $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères.";
        elseif (!self::containsUpper($password))
            $errors['password'] = "Le mot de passe doit contenir au moins une lettre majuscule.";
        elseif (!self::containsLower($password))
            $errors['password'] = "Le mot de passe doit contenir au moins une lettre minuscule.";
        elseif (!self::containsNum($password))
            $errors['password'] = "Le mot de passe doit contenir au moins un chiffre.";
        elseif (!self::containsSpecChar($password))
            $errors['password'] = "Le mot de passe doit contenir au moins un caractère spécial.";

        if ($repo && $errors['email'] === '' && $repo->emailExists($values['email'])) {
            $errors['email'] = "Cet email est déjà utilisé.";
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

    public static function validateLogin(array $input, UserModel $repo = null)
    {
        $errors = [
            'email' => '',
            'password' => ''
        ];

        $values = [
            'email' => trim((string) ($input['email'] ?? ''))
        ];

        $password = (string) ($input['password'] ?? '');

        if ($values['email'] === '') $errors['email'] = "L'email est obligatoire.";
        elseif ($repo && !$repo->emailExists($values['email'])) 
            $errors['email'] = "Vérifiez l'email.";

        if (strlen($password) < 8)
            $errors['password'] = "Le mot de passe doit contenir au moins 8 caractères.";
        elseif (!self::containsUpper($password))
            $errors['password'] = "Le mot de passe doit contenir au moins une lettre majuscule.";
        elseif (!self::containsLower($password))
            $errors['password'] = "Le mot de passe doit contenir au moins une lettre minuscule.";
        elseif (!self::containsNum($password))
            $errors['password'] = "Le mot de passe doit contenir au moins un chiffre.";
        elseif (!self::containsSpecChar($password))
            $errors['password'] = "Le mot de passe doit contenir au moins un caractère spécial.";


        // verify identity
        if ($repo && $errors['password'] === '') {
            $result = $repo->getUserByEMail($values['email']);

            if ($result) {
                if (!password_verify($password, $result['mot_de_passe'])) {
                    $errors['password'] = "Vérifiez le mot de passe.";
                }
            } else {
                $errors['email'] = "Vérifiez l'email.";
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

    public static function validatePassword(string $password) 
    {
        $errors = [
            'password' => ''
        ];

        $values = [
            'password' => $password
        ];

        if (strlen($password) < 8)
            $errors = "Le mot de passe doit contenir au moins 8 caractères.";
        elseif (!self::containsUpper($password))
            $errors = "Le mot de passe doit contenir au moins une lettre majuscule.";
        elseif (!self::containsLower($password))
            $errors = "Le mot de passe doit contenir au moins une lettre minuscule.";
        elseif (!self::containsNum($password))
            $errors = "Le mot de passe doit contenir au moins un chiffre.";
        elseif (!self::containsSpecChar($password))
            $errors = "Le mot de passe doit contenir au moins un caractère spécial.";

        $ok = true;
        foreach ($errors as $m) {
            if ($m !== '') {
                $ok = false;
                break;
            }
        }

        return ['ok' => $ok ,'errors' => $errors, 'values' => $values];
    }

    public static function validateProfil(array $input, UserModel $utilisateurModel)
    {
        $errors = [
            'nom' => '',
            'email' => '',
            'confirm_password' => ''
        ];

        $values = [
            'id' => $input['id'] ?? null,
            'nom' => trim((string)($input['nom'] ?? '')),
            'email' => trim((string)($input['email'] ?? '')),
        ];

        $confirm_password = (string)($input['confirm_password'] ?? '');

        if (mb_strlen($values['nom']) < 2) $errors['nom'] = "Le nom doit contenir au moins 2 caractères.";

        if ($values['email'] === '') $errors['email'] = "L'email est obligatoire.";
        elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL))
            $errors['email'] = "L'email n'est pas valide (ex: utilisateur@exemple.com).";

        $utilisateur = $utilisateurModel->findById($values['id']);

        if ($utilisateurModel && $errors['email'] === '' && $utilisateur['email'] !== $values['email'] && $utilisateurModel->emailExists($values['email'])) {
            $errors['email'] = "Cet email est déjà utilisé.";
        }

        if ($confirm_password === '') {
            $errors['confirm_password'] = "Le mot de passe est obligatoire.";
        } elseif (!password_verify($confirm_password, $utilisateur['mot_de_passe'])) {
            $errors['confirm_password'] = "Le mot de passe est incorrect.";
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

    public static function validateMdp(array $input, UserModel $utilisateurModel)
    {
        $errors = [
            'current_password' => '',
            'new_password' => '',
            'confirm_new_password' => ''
        ];

        $values = [
            'id' => $input['id'] ?? null,
            'current_password' => (string)($input['current_password'] ?? ''),
            'new_password' => (string)($input['new_password'] ?? ''),
            'confirm_new_password' => (string)($input['confirm_new_password'] ?? '')
        ];

        $utilisateur = $utilisateurModel->findById($values['id']);

        if ($values['current_password'] === '') {
            $errors['current_password'] = "Le mot de passe actuel est obligatoire.";
        } elseif (!password_verify($values['current_password'], $utilisateur['mot_de_passe'])) {
            $errors['current_password'] = "Le mot de passe actuel est incorrect.";
        }

        if (strlen($values['new_password']) < 8)
            $errors['new_password'] = "Le nouveau mot de passe doit contenir au moins 8 caractères.";
        elseif (!self::containsUpper($values['new_password']))
            $errors['new_password'] = "Le nouveau mot de passe doit contenir au moins une lettre majuscule.";
        elseif (!self::containsLower($values['new_password']))
            $errors['new_password'] = "Le nouveau mot de passe doit contenir au moins une lettre minuscule.";
        elseif (!self::containsNum($values['new_password']))
            $errors['new_password'] = "Le nouveau mot de passe doit contenir au moins un chiffre.";
        elseif (!self::containsSpecChar($values['new_password']))
            $errors['new_password'] = "Le nouveau mot de passe doit contenir au moins un caractère spécial.";

        if ($values['confirm_new_password'] === '') {
            $errors['confirm_new_password'] = "La confirmation du nouveau mot de passe est obligatoire.";
        } elseif ($values['new_password'] !== $values['confirm_new_password']) {
            $errors['confirm_new_password'] = "La confirmation du nouveau mot de passe ne correspond pas.";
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
