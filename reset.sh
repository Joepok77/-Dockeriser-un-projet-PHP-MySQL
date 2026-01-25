#!/bin/bash

echo "Arrêt des conteneurs..."
docker-compose down

echo "Suppression des volumes..."
docker-compose down -v

echo "Nettoyage des conteneurs et images orphelines..."
docker-compose down --remove-orphans

echo "Relance propre du projet..."
docker-compose up -d --build

echo "Reset terminé. Les conteneurs sont maintenant en cours d'exécution."
echo ""
echo "Statut des conteneurs :"
docker-compose ps
