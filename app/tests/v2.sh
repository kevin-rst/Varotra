#!/bin/bash
BASE=http://localhost:8000/api/v2
curl -s $BASE/commandes > /tmp/v2_liste.json
curl -s $BASE/commandes/7 > /tmp/v2_une.json
# TODO : autres appels (404, création, validation)

# validation
curl -s -X POST $BASE/commandes \
  -H "Content-Type: application/json" \
  -d '{"customer_id":"","user_id":3, "status_id":1, "montant_total": -5, "lines":[],"date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'  

# création
curl -s -X POST $BASE/commandes \
  -H "Content-Type: application/json" \
  -d '{"customer_id":2,"user_id":3, "status_id":1, "montant_total": 10000, "lines":[],"date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'  

# modification
curl -s -X PUT $BASE/commandes/7 \
  -H "Content-Type: application/json" \
  -d '{"customer_id":2,"user_id":3,"status_id":2, "montant_total": 18000, "lines":[], "date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'

# 404
curl -s $BASE/commandes/99999     # 404 + JSON
curl -s $BASE/inconnu             # 404 + JSON

# suppression
curl -s -X DELETE $BASE/commandes/11