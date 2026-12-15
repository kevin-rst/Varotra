<?php

namespace app\api\v1;
use app\models\CommandeModel;
use Flight;

class CommandeControllerV1
{
    public static function lister()
    {
        $liste = CommandeModel::lister();
        Flight::json($liste);
    }

    public static function lire( $id)
    {
        // TODO : trouver la commande, répondre 200 avec l'objet
        //        ou 404 si elle n'existe pas (voir partie 3)
        $commande = CommandeModel::trouver($id);

        if ($commande) {
            Flight::json($commande);
        } else {
            Flight::json([
                'erreur' => 'Commande'.$id.'non trouvée'
            ], 404); 
        }
    }
}