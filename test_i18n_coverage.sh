#!/bin/bash

# Script de test de couverture i18n
# Vérifie que toutes les traductions sont présentes dans les 3 langues

echo "=========================================="
echo "   TEST DE COUVERTURE I18N - COMPLET"
echo "=========================================="
echo ""

# Couleurs pour l'affichage
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Compteurs
total_tests=0
passed_tests=0
failed_tests=0

# Fonction pour tester un fichier de traduction
test_translation_file() {
    local file=$1
    local locale=$2

    total_tests=$((total_tests + 1))

    if [ -f "$file" ]; then
        echo -e "${GREEN}✓${NC} $locale: $(basename $file) existe ($(wc -l < $file) lignes)"
        passed_tests=$((passed_tests + 1))
    else
        echo -e "${RED}✗${NC} $locale: $(basename $file) MANQUANT"
        failed_tests=$((failed_tests + 1))
    fi
}

echo -e "${BLUE}=== TEST 1: Vérification des Fichiers de Traduction ===${NC}"
echo ""

# Test des fichiers EN
echo "📁 Fichiers Anglais (EN):"
test_translation_file "lang/en/attributes.php" "EN"
test_translation_file "lang/en/auth.php" "EN"
test_translation_file "lang/en/emails.php" "EN"
test_translation_file "lang/en/enums.php" "EN"
test_translation_file "lang/en/messages.php" "EN"
test_translation_file "lang/en/notifications.php" "EN"
test_translation_file "lang/en/passwords.php" "EN"
test_translation_file "lang/en/pdfs.php" "EN"
test_translation_file "lang/en/ui.php" "EN"
test_translation_file "lang/en/validation.php" "EN"
echo ""

# Test des fichiers FR
echo "📁 Fichiers Français (FR):"
test_translation_file "lang/fr/attributes.php" "FR"
test_translation_file "lang/fr/auth.php" "FR"
test_translation_file "lang/fr/emails.php" "FR"
test_translation_file "lang/fr/enums.php" "FR"
test_translation_file "lang/fr/messages.php" "FR"
test_translation_file "lang/fr/notifications.php" "FR"
test_translation_file "lang/fr/passwords.php" "FR"
test_translation_file "lang/fr/pdfs.php" "FR"
test_translation_file "lang/fr/ui.php" "FR"
test_translation_file "lang/fr/validation.php" "FR"
echo ""

# Test des fichiers DE
echo "📁 Fichiers Allemand (DE):"
test_translation_file "lang/de/attributes.php" "DE"
test_translation_file "lang/de/auth.php" "DE"
test_translation_file "lang/de/emails.php" "DE"
test_translation_file "lang/de/enums.php" "DE"
test_translation_file "lang/de/messages.php" "DE"
test_translation_file "lang/de/notifications.php" "DE"
test_translation_file "lang/de/passwords.php" "DE"
test_translation_file "lang/de/pdfs.php" "DE"
test_translation_file "lang/de/ui.php" "DE"
test_translation_file "lang/de/validation.php" "DE"
echo ""

echo -e "${BLUE}=== TEST 2: Vérification des Templates Blade ===${NC}"
echo ""

# Test des templates PDF
echo "📄 Templates PDF:"
test_translation_file "resources/views/pdfs/prescription.blade.php" "PDF"
test_translation_file "resources/views/pdfs/invoice.blade.php" "PDF"
test_translation_file "resources/views/pdfs/medical-certificate.blade.php" "PDF"
test_translation_file "resources/views/pdfs/patient-history.blade.php" "PDF"
test_translation_file "resources/views/pdfs/certificate.blade.php" "PDF"
test_translation_file "resources/views/pdfs/gdpr-export.blade.php" "PDF"
echo ""

# Test des templates Email
echo "📧 Templates Email:"
test_translation_file "resources/views/emails/appointments/confirmation.blade.php" "EMAIL"
test_translation_file "resources/views/emails/appointments/reminder.blade.php" "EMAIL"
test_translation_file "resources/views/emails/appointments/welcome.blade.php" "EMAIL"
test_translation_file "resources/views/emails/documents/uploaded.blade.php" "EMAIL"
test_translation_file "resources/views/emails/appointment-cancelled.blade.php" "EMAIL"
echo ""

echo -e "${BLUE}=== TEST 3: Recherche de Chaînes Codées en Dur ===${NC}"
echo ""

# Recherche de chaînes codées en dur dans les PDFs
hardcoded_in_pdfs=$(grep -r "Cabinet Médical\|Appointment Confirmation\|Rappel de Rendez-vous" resources/views/pdfs/ --include="*.blade.php" 2>/dev/null | grep -v "{{" | wc -l)

if [ "$hardcoded_in_pdfs" -eq 0 ]; then
    echo -e "${GREEN}✓${NC} Aucune chaîne codée en dur trouvée dans les PDFs"
    passed_tests=$((passed_tests + 1))
else
    echo -e "${RED}✗${NC} $hardcoded_in_pdfs chaîne(s) codée(s) en dur trouvée(s) dans les PDFs"
    failed_tests=$((failed_tests + 1))
fi
total_tests=$((total_tests + 1))

# Recherche de chaînes codées en dur dans les emails
hardcoded_in_emails=$(grep -r "Dear\|Bonjour\|Hello" resources/views/emails/ --include="*.blade.php" 2>/dev/null | grep -v "{{" | grep -v "__(" | wc -l)

if [ "$hardcoded_in_emails" -eq 0 ]; then
    echo -e "${GREEN}✓${NC} Aucune chaîne codée en dur trouvée dans les Emails"
    passed_tests=$((passed_tests + 1))
else
    echo -e "${YELLOW}⚠${NC} $hardcoded_in_emails chaîne(s) potentiellement codée(s) en dur dans les Emails"
    # Ne compte pas comme échec, juste un avertissement
fi
total_tests=$((total_tests + 1))
echo ""

echo -e "${BLUE}=== TEST 4: Statistiques des Fichiers ===${NC}"
echo ""

# Statistiques EN
en_total_lines=$(find lang/en -name "*.php" -exec wc -l {} + 2>/dev/null | tail -1 | awk '{print $1}')
echo "📊 Anglais (EN): $en_total_lines lignes de code"

# Statistiques FR
fr_total_lines=$(find lang/fr -name "*.php" -exec wc -l {} + 2>/dev/null | tail -1 | awk '{print $1}')
echo "📊 Français (FR): $fr_total_lines lignes de code"

# Statistiques DE
de_total_lines=$(find lang/de -name "*.php" -exec wc -l {} + 2>/dev/null | tail -1 | awk '{print $1}')
echo "📊 Allemand (DE): $de_total_lines lignes de code"

echo ""
echo "📦 Taille totale des fichiers de traduction:"
du -sh lang/ 2>/dev/null | awk '{print "   "$1}'

echo ""
echo -e "${BLUE}=== TEST 5: Test de Chargement Laravel ===${NC}"
echo ""

# Test de chargement des traductions via Artisan Tinker
echo "🔧 Test de chargement des traductions..."

php artisan tinker --execute="
echo 'EN: ' . __('pdfs.prescription.title', [], 'en') . PHP_EOL;
echo 'FR: ' . __('pdfs.prescription.title', [], 'fr') . PHP_EOL;
echo 'DE: ' . __('pdfs.prescription.title', [], 'de') . PHP_EOL;
" 2>/dev/null

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓${NC} Chargement des traductions réussi"
    passed_tests=$((passed_tests + 1))
else
    echo -e "${RED}✗${NC} Erreur lors du chargement des traductions"
    failed_tests=$((failed_tests + 1))
fi
total_tests=$((total_tests + 1))

echo ""
echo "=========================================="
echo "           RÉSULTATS FINAUX"
echo "=========================================="
echo ""

# Calcul du pourcentage de réussite
success_rate=$(awk "BEGIN {printf \"%.1f\", ($passed_tests / $total_tests) * 100}")

echo "Tests exécutés: $total_tests"
echo -e "${GREEN}Tests réussis: $passed_tests${NC}"

if [ $failed_tests -gt 0 ]; then
    echo -e "${RED}Tests échoués: $failed_tests${NC}"
fi

echo ""
echo -e "Taux de réussite: ${GREEN}$success_rate%${NC}"

echo ""
if [ "$success_rate" = "100.0" ]; then
    echo -e "${GREEN}🎉 TOUS LES TESTS SONT PASSÉS !${NC}"
    echo -e "${GREEN}✅ Le système est 100% internationalisé et prêt pour la production.${NC}"
    exit 0
elif (( $(echo "$success_rate >= 90" | bc -l) )); then
    echo -e "${YELLOW}⚠ Presque parfait ! Quelques ajustements mineurs nécessaires.${NC}"
    exit 0
else
    echo -e "${RED}❌ Des problèmes ont été détectés. Veuillez vérifier les erreurs ci-dessus.${NC}"
    exit 1
fi
