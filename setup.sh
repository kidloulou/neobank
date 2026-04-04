#!/usr/bin/env bash
# ─────────────────────────────────────────────────────────────────────────────
# setup.sh — Script de premier démarrage du projet NeoBank API
# Usage : bash setup.sh
# ─────────────────────────────────────────────────────────────────────────────
set -e

CYAN='\033[0;36m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

echo -e "${CYAN}╔════════════════════════════════════════╗${NC}"
echo -e "${CYAN}║       NeoBank API — Premier démarrage   ║${NC}"
echo -e "${CYAN}╚════════════════════════════════════════╝${NC}"
echo ""

# 1. Démarrage des conteneurs Docker
echo -e "${YELLOW}▶ Démarrage des conteneurs Docker...${NC}"
docker-compose up -d --build
echo -e "${GREEN}✓ Conteneurs démarrés${NC}"
echo ""

# 2. Attente que MySQL soit prêt (healthcheck)
echo -e "${YELLOW}▶ Attente de MySQL...${NC}"
until docker-compose exec -T mysql mysqladmin ping -u neobank_user -pneobank_password --silent 2>/dev/null; do
    printf '.'
    sleep 2
done
echo -e "\n${GREEN}✓ MySQL prêt${NC}"
echo ""

# 3. Installation des dépendances Composer
echo -e "${YELLOW}▶ Installation des dépendances Composer...${NC}"
docker-compose exec php composer install
echo -e "${GREEN}✓ Dépendances installées${NC}"
echo ""

# 4. Génération des clés JWT
echo -e "${YELLOW}▶ Génération des clés JWT RSA...${NC}"
docker-compose exec php bin/console lexik:jwt:generate-keypair --skip-if-exists
echo -e "${GREEN}✓ Clés JWT générées dans config/jwt/${NC}"
echo ""

# 5. Vider le cache
echo -e "${YELLOW}▶ Cache Symfony...${NC}"
docker-compose exec php bin/console cache:clear
echo -e "${GREEN}✓ Cache vidé${NC}"
echo ""

echo -e "${GREEN}╔════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║           Projet prêt !                         ║${NC}"
echo -e "${GREEN}╠════════════════════════════════════════════════╣${NC}"
echo -e "${GREEN}║  API        →  http://localhost:8080/api        ║${NC}"
echo -e "${GREEN}║  Swagger    →  http://localhost:8080/api/docs   ║${NC}"
echo -e "${GREEN}║  Login      →  POST /auth/login                 ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "Exemple de login :"
echo -e '  curl -X POST http://localhost:8080/auth/login \'
echo -e '       -H "Content-Type: application/json" \'
echo -e '       -d '"'"'{"username":"fbullock","password":"votre_mot_de_passe"}'"'"
