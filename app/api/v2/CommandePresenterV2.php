<?php

namespace app\api\v2;

class CommandePresenterV2
{
    public static function presenter(array $c): array
    {
        return [
            'id'            => (int) $c['id'],
            'customer_id'        => $c['customer_id'],
            'date_commande' => $c['date_commande'],
            'montant_total'       => ['valeur' => (int) $c['montant_total'], 'devise' => 'MGA'],
            'user_id'       => $c['user_id'],
            'date_livraison_prevue' => $c['date_livraison_prevue'],
            'status'        => $c['status'],
        ];
    }
}
