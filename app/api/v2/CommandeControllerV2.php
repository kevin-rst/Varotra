<?php

namespace app\api\v2;
use app\models\CommandeModel;
use Flight;
use app\api\Reponse;
use app\api\v2\CommandePresenterV2;

class CommandeControllerV2
{
    public static function lister()
    {
        $query = Flight::request()->query;
        $statut = isset($query->statut) && is_scalar($query->statut) && $query->statut !== ''
            ? (string) $query->statut
            : null;
        $page = isset($query->page) && filter_var($query->page, FILTER_VALIDATE_INT) !== false
            ? max(1, (int) $query->page)
            : 1;
        $limite = isset($query->limite) && filter_var($query->limite, FILTER_VALIDATE_INT) !== false
            ? max(1, (int) $query->limite)
            : 10;
        $decalage = ($page - 1) * $limite;

        $liste = CommandeModel::lister($statut, $limite, $decalage);
        foreach ($liste as &$commande) {
            $commande['status'] = CommandeModel::findMostRecentStatusById($commande['id'])['status'] ?? null;
            $commande = CommandePresenterV2::presenter($commande);
        }
        unset($commande);

        Reponse::ok([
            'data' => $liste,
            'meta' => [
                'page' => $page,
                'limite' => $limite,
                'total' => CommandeModel::compter($statut),
            ],
        ]);
    }

    public static function lire($id)
    {
        $commande = CommandeModel::trouver($id);
        
        if ($commande) {
            $commande['status'] = CommandeModel::findMostRecentStatusById($id)['status'] ?? null;
            $commande = CommandePresenterV2::presenter($commande); 
            Reponse::ok([
                'data' => $commande
            ]);
        } else {
            Reponse::erreur('Commande '.$id.' non trouvée', 404);
        }
    }

    public static function modifier($id)
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return;
        }

        $commande = CommandeModel::trouver($id);
        if (!$commande) {
            Reponse::erreur('Commande '.$id.' non trouvée', 404);
            return;
        }

        $erreurs = CommandeModel::valider($data);
        if (!empty($erreurs)) {
            Flight::json([
                'erreur' => [
                    'code' => "VALIDATION",
                    'message' => "Erreur de validation",
                    'champs' => $erreurs
                ]
            ], 400);
            return;
        }

        $result = CommandeModel::modifier((int)$id, $data);
        if ($result) {
            $commande = CommandeModel::trouver($id);
            Reponse::ok($commande);
        } else {
            Reponse::erreur('Erreur lors de la modification de la commande '.$id, 500);
        }
    }

    public static function creer()
    {
        $data = json_decode(Flight::request()->getBody(), true);

        if (!is_array($data)) {
            Reponse::erreur('Données JSON invalides', 400);
            return;
        }

        try {

            $erreurs = CommandeModel::valider($data);
            if (!empty($erreurs)) {
                Flight::json([
                    'erreur' => [
                        'code' => "VALIDATION",
                        'message' => "Erreur de validation",
                        'champs' => $erreurs
                    ]
                ], 400);
                return;
            }

            $id = CommandeModel::creer($data);

            if ($id) {
                $commande = CommandeModel::trouver($id);
                Flight::response()->header('Location', "/api/v1/commandes/$id");
                Reponse::ok($commande, 201);
            }
            
        } catch (\Exception $e) {
            Reponse::erreur('Erreur lors de la création de la commande: ' . $e->getMessage(), 500);
        }
    }
}