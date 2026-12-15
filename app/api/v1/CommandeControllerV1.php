<?php

namespace app\api\v1;
use app\models\CommandeModel;
use Flight;
use app\api\Reponse;

class CommandeControllerV1
{
    public static function lister()
    {
        $liste = CommandeModel::lister();
        Reponse::ok($liste);
    }

    public static function lire($id)
    {
        $commande = CommandeModel::trouver($id);

        if ($commande) {
            Reponse::ok($commande);
        } else {
            Reponse::erreur('Commande '.$id.' non trouvée', 404);
        }
    }
}