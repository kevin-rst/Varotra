<?php

namespace app\api\v1;
use app\models\CommandeModel;
use Flight;
use app\api\Reponse;
use app\api\v1\CommandePresenterV1;

class CommandeControllerV1
{
    public static function lister()
    {
        $liste = CommandeModel::lister();
        foreach ($liste as &$commande) {
            $commande['status'] = CommandeModel::findMostRecentStatusById($commande['id'])['status'] ?? null;
            $commande = CommandePresenterV1::presenter($commande);
        }
        Reponse::ok($liste);
    }

    public static function lire($id)
    {
        $commande = CommandeModel::trouver($id);
        
        if ($commande) {
            $commande['status'] = CommandeModel::findMostRecentStatusById($id)['status'] ?? null;
            $commande = CommandePresenterV1::presenter($commande); 
            Reponse::ok($commande);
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
            Reponse::erreurValidation($erreurs);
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

    public function supprimer($id)
    {
        $commande = CommandeModel::trouver($id);
        if (!$commande) {
            Reponse::erreur('Commande '.$id.' non trouvée', 404);
            return;
        }

        $result = CommandeModel::supprimer((int)$id);
        if ($result) {
            Reponse::ok(['message' => 'Commande '.$id.' supprimée avec succès'], 204);
        } else {
            Reponse::erreur('Erreur lors de la suppression de la commande '.$id, 500);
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
                Reponse::erreurValidation($erreurs);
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