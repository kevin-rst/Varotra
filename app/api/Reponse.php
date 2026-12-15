<?php

namespace app\api;
use Flight;

class Reponse
{
    public static function ok($data, int $code = 200): void
    {
        Flight::json($data, $code);
    }

    public static function erreur(string $message, int $code): void
    {
        Flight::json(['erreur' => $message], $code);
    }

    public static function erreurValidation(array $erreurs, int $code = 400): void
    {
        $messages = [];
        foreach ($erreurs as $champ => $message) {
            $label = str_replace('_', ' ', (string) $champ);
            $messages[] = $label . ' : ' . lcfirst((string) $message);
        }

        Flight::json(['erreur' => implode('; ', $messages)], $code);
    }
}