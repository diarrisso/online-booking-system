#!/bin/bash

# Script de traduction automatique du projet
# Utilise Claude Code avec l'agent i18n-translation-expert

echo "🌍 Démarrage de la traduction du projet..."
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""

# Langues à traduire (FR, DE, EN)
LANGUAGES="français, allemand, anglais"

echo "📝 Langues cibles: $LANGUAGES"
echo ""

# Lancer Claude Code avec l'agent i18n-translation-expert
/home/masin/.local/bin/claude "Utilise l'agent i18n-translation-expert pour effectuer une traduction complète du projet. Tâches: 1) Scanner tous les fichiers Vue.js, Blade, et PHP pour identifier les textes hardcodés. 2) Créer/mettre à jour la structure des fichiers de traduction dans lang/ (fr, de, en). 3) Traduire tous les textes en français, allemand et anglais en respectant le contexte médical. 4) Remplacer tous les textes hardcodés par des appels à __() ou \$t(). 5) Vérifier que le LanguageSwitcher fonctionne. 6) Générer un rapport détaillé des modifications."

echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "✅ Script terminé!"
echo ""
echo "📋 Prochaines étapes:"
echo "  1. Vérifiez les fichiers dans lang/fr/, lang/de/, lang/en/"
echo "  2. Testez le changement de langue dans l'application"
echo "  3. Lancez npm run dev pour voir les changements"
echo ""
