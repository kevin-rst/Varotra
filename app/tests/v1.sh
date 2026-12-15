#!/bin/bash
BASE=http://localhost:8000/api/v1
curl -s $BASE/commandes > /tmp/v1_liste.json
curl -s $BASE/commandes/7 > /tmp/v1_une.json
# TODO : autres appels (404, création, validation)

# validation
curl -s -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"customer_id":"","user_id":3, "status_id":1, "montant_total": -5, "lines":[],"date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'  

# création
curl -s -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"customer_id":2,"user_id":3, "status_id":1, "montant_total": 10000, "lines":[],"date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'  

# modification
curl -s -X PUT http://localhost:8000/api/v1/commandes/7 \
  -H "Content-Type: application/json" \
  -d '{"customer_id":2,"user_id":3,"status_id":2, "montant_total": 18000, "lines":[], "date_commande":"2026-12-15","date_livraison_prevue":"2026-12-20"}'

# 404
curl -i http://localhost:8000/api/v1/commandes/99999     # 404 + JSON
curl -i http://localhost:8000/api/v1/inconnu             # 404 + JSON

# suppression
curl -i -X DELETE http://localhost:8000/api/v1/commandes/11