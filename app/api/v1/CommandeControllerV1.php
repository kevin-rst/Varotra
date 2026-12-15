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

    public static function lire($id)
    {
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