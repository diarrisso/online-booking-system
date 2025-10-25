#!/bin/bash

# Script pour détecter les textes en dur dans les composants React Native
# Usage: ./scripts/find-hardcoded-text.sh

echo "🔍 Recherche des textes en dur dans les composants..."
echo "=================================================="
echo ""

# Couleurs pour la sortie
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Compteurs
total_files=0
files_with_hardcoded=0

# Fonction pour analyser un fichier
analyze_file() {
  local file=$1
  local has_issues=0
  local issues=()

  # Vérifier si le fichier importe useTranslation
  if ! grep -q "useTranslation" "$file"; then
    issues+=("  ⚠️  Manque import useTranslation")
    has_issues=1
  fi

  # Rechercher les textes en dur dans les composants Text
  # Exclut les styles, les variables, et les appels à t()
  local hardcoded=$(grep -n "<Text" "$file" | \
    grep -v "t('" | \
    grep -v "t(\"" | \
    grep -v "{t(" | \
    grep -v "styles" | \
    grep -E ">[^{<]+<" | \
    grep -v ">{" | \
    head -5)

  if [ ! -z "$hardcoded" ]; then
    issues+=("  📝 Textes potentiellement en dur trouvés:")
    while IFS= read -r line; do
      issues+=("     - Ligne: $line")
    done <<< "$hardcoded"
    has_issues=1
  fi

  # Rechercher les Alert.alert en dur
  local hardcoded_alerts=$(grep -n "Alert.alert" "$file" | \
    grep -v "t('" | \
    grep -v "t(\"" | \
    head -3)

  if [ ! -z "$hardcoded_alerts" ]; then
    issues+=("  🚨 Alert.alert potentiellement en dur:")
    while IFS= read -r line; do
      issues+=("     - Ligne: $line")
    done <<< "$hardcoded_alerts"
    has_issues=1
  fi

  # Afficher les résultats pour ce fichier
  if [ $has_issues -eq 1 ]; then
    echo -e "${RED}❌ $file${NC}"
    for issue in "${issues[@]}"; do
      echo "$issue"
    done
    echo ""
    files_with_hardcoded=$((files_with_hardcoded + 1))
  else
    echo -e "${GREEN}✅ $file${NC}"
  fi

  total_files=$((total_files + 1))
}

# Rechercher tous les fichiers .tsx dans src/screens
echo "Analyse des écrans (src/screens)..."
echo ""

if [ -d "src/screens" ]; then
  while IFS= read -r -d '' file; do
    analyze_file "$file"
  done < <(find src/screens -name "*.tsx" -print0)
else
  echo -e "${RED}❌ Dossier src/screens introuvable${NC}"
  echo "Assurez-vous d'exécuter ce script depuis le dossier medical-mobile/"
  exit 1
fi

# Résumé
echo ""
echo "=================================================="
echo -e "${YELLOW}📊 RÉSUMÉ${NC}"
echo "=================================================="
echo "Total de fichiers analysés: $total_files"
echo -e "Fichiers avec textes en dur: ${RED}$files_with_hardcoded${NC}"
echo -e "Fichiers traduits: ${GREEN}$((total_files - files_with_hardcoded))${NC}"

if [ $files_with_hardcoded -eq 0 ]; then
  echo ""
  echo -e "${GREEN}🎉 Excellent ! Tous les composants utilisent i18n !${NC}"
else
  echo ""
  echo -e "${YELLOW}⚠️  $files_with_hardcoded fichier(s) nécessite(nt) encore des traductions${NC}"
  echo ""
  echo "Prochaines étapes:"
  echo "1. Ouvrir les fichiers marqués en rouge"
  echo "2. Importer useTranslation: import { useTranslation } from 'react-i18next';"
  echo "3. Utiliser const { t } = useTranslation();"
  echo "4. Remplacer les textes en dur par t('key')"
  echo ""
  echo "📖 Voir I18N_QUICK_GUIDE.md pour des exemples"
fi

echo ""
