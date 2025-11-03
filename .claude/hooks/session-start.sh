#!/bin/bash
# Claude Code Session Start Hook
# Displays project summary and rate limits

# Colors
BLUE='\033[0;34m'
GREEN='\033[0;32m'
CYAN='\033[0;36m'
NC='\033[0m'

echo -e "${BLUE}📋 Résumé du projet - Système de gestion de cabinet médical${NC}"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

# Git info
BRANCH=$(git branch --show-current 2>/dev/null)
echo -e "${GREEN}🌿 Branche actuelle:${NC} $BRANCH"
echo ""

# Recent commits
echo -e "${CYAN}📝 Derniers commits:${NC}"
git log --oneline -3 2>/dev/null | head -3
echo ""

# Git status
echo -e "${CYAN}📊 Statut Git:${NC}"
git status --short 2>/dev/null | head -5
if [ $(git status --short 2>/dev/null | wc -l) -gt 5 ]; then
    echo "..."
fi
echo ""

# Display rate limits
if [ -f "statusline-command.sh" ]; then
    ./statusline-command.sh
fi

echo -e "${GREEN}✅ Prêt à travailler!${NC} Laravel 11 + Vue 3 + Inertia.js"
