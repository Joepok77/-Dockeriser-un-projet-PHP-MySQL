#!/bin/bash

set -e

ENV=${1:-dev}

if [ "$ENV" != "dev" ] && [ "$ENV" != "prod" ]; then
    echo "Environnement invalide. Usage: ./reset.sh [dev|prod]"
    exit 1
fi

if [ "$ENV" = "dev" ]; then
    COMPOSE_FILE="docker-compose.dev.yml"
    PORT="8080"
else
    COMPOSE_FILE="docker-compose.prod.yml"
    PORT="80"
fi

echo "Reset de l'environnement $ENV..."
echo ""

echo "Arret des conteneurs..."
docker compose -f "$COMPOSE_FILE" down --remove-orphans

echo "Suppression des volumes..."
docker compose -f "$COMPOSE_FILE" down -v

echo "Nettoyage des images..."
docker image prune -f

echo "Reconstruction et relance..."
docker compose -f "$COMPOSE_FILE" up -d --build

echo ""
echo "Attente du demarrage..."
sleep 5

echo ""
echo "Reset termine."
echo ""
echo "Statut:"
docker compose -f "$COMPOSE_FILE" ps
echo ""
echo "Application: http://localhost:$PORT"
