# ─────────────────────────────────────────────
# Makefile — Raccourcis pour le projet NeoBank API
# Usage : make <commande>
# ─────────────────────────────────────────────

.PHONY: help up down restart logs shell install jwt

## Aide : liste toutes les commandes disponibles
help:
	@echo ""
	@echo "Commandes disponibles :"
	@echo "  make setup     → Premier démarrage complet (build + install + jwt)"
	@echo "  make up        → Démarrer tous les conteneurs"
	@echo "  make down      → Arrêter et supprimer les conteneurs"
	@echo "  make restart   → Redémarrer tous les conteneurs"
	@echo "  make logs      → Afficher les logs en temps réel"
	@echo "  make shell     → Ouvrir un shell dans le conteneur PHP"
	@echo "  make install   → Installer les dépendances Composer"
	@echo "  make jwt       → Générer les clés JWT"
	@echo "  make passwords → Réinitialiser les mots de passe (après import dump)"
	@echo "  make migrate   → Exécuter les migrations Doctrine"
	@echo "  make cache     → Vider le cache Symfony"
	@echo ""

## Premier démarrage complet
setup:
	bash setup.sh

## Démarrer tous les services Docker
up:
	docker-compose up -d

## Arrêter et supprimer les conteneurs
down:
	docker-compose down

## Redémarrer
restart: down up

## Afficher les logs en temps réel
logs:
	docker-compose logs -f

## Ouvrir un shell dans le conteneur PHP
shell:
	docker-compose exec php bash

## Installer les dépendances Composer
install:
	docker-compose exec php composer install

## Générer les clés JWT
jwt:
	docker-compose exec php bin/console lexik:jwt:generate-keypair --skip-if-exists

## Réinitialiser les mots de passe (nécessaire après import du dump)
passwords:
	docker-compose exec php bin/console app:reset-passwords

## Exécuter les migrations Doctrine
migrate:
	docker-compose exec php bin/console doctrine:migrations:migrate --no-interaction

## Vider le cache Symfony
cache:
	docker-compose exec php bin/console cache:clear

## Générer les entités depuis la base de données
entities:
	docker-compose exec php bin/console doctrine:mapping:import "App\Entity" annotation --path=src/Entity
	docker-compose exec php bin/console make:entity --regenerate App
