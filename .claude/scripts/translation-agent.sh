#!/bin/bash
# Translation Agent Script
# Uses Claude to find and fix missing translations

set -e

MODE=${1:-audit}  # audit, fix, or full
TARGET_LANG=${2:-all}  # fr, de, en, or all

echo "=== Translation Agent ==="
echo "Mode: $MODE"
echo "Target: $TARGET_LANG"
echo ""

case $MODE in
    audit)
        # Run audit first
        .claude/scripts/translation-audit.sh

        echo ""
        echo "Analyzing with Claude..."

        claude -p "Analyze the translation audit output above.

For this Laravel + Vue.js project with FR/DE/EN support:

1. Summarize what translations are missing
2. Identify patterns (entire files missing vs specific keys)
3. Flag any critical UI text that needs immediate translation
4. Suggest priority order for translations

Output a structured report." \
            --max-turns 1
        ;;

    fix)
        echo "Finding missing translations and fixing them..."

        if [ "$TARGET_LANG" = "all" ]; then
            LANGS="fr de"
        else
            LANGS="$TARGET_LANG"
        fi

        claude -p "You are a translation agent for a medical practice management system.

TASK: Find and fix all missing translations in this Laravel + Vue.js project.

LANGUAGES: $LANGS (reference: English)

STEPS:
1. Read the English translation files in lang/en/
2. For each target language ($LANGS):
   - Compare with English keys
   - Add missing translations with appropriate medical/professional terminology
   - Maintain consistent tone (formal, professional)

3. Check Vue components in resources/js/pages/ for hardcoded text
   - Replace with \$t('key') calls
   - Add keys to appropriate lang files

4. Ensure translations are:
   - Contextually accurate for medical domain
   - Gender-neutral where appropriate
   - Consistent with existing translations

IMPORTANT:
- For French: Use formal 'vous' not 'tu'
- For German: Use formal 'Sie' not 'du'
- Medical terms should be accurate

After fixing, run: php artisan test --filter=Translation (if exists)

Report what was translated and any terms that need human review." \
            --max-turns 10 \
            --dangerously-skip-permissions
        ;;

    full)
        echo "Running full translation workflow..."

        # Step 1: Audit
        echo "Step 1/3: Auditing translations..."
        .claude/scripts/translation-audit.sh

        # Step 2: Fix missing
        echo ""
        echo "Step 2/3: Fixing missing translations..."

        claude -p "Complete translation workflow for medical practice management system.

PHASE 1 - BACKEND (Laravel):
1. Read all files in lang/en/
2. For each file, ensure lang/fr/ and lang/de/ have all keys
3. Translate missing keys appropriately

PHASE 2 - FRONTEND (Vue):
1. Scan resources/js/pages/**/*.vue for hardcoded text
2. Extract text that should be translated
3. Add to appropriate translation files
4. Update Vue files to use \$t() calls

PHASE 3 - VALIDATION:
1. Ensure no duplicate keys
2. Check for consistent terminology
3. Validate JSON/PHP syntax

TRANSLATION GUIDELINES:
- Medical terminology must be accurate
- Use formal address (vous/Sie)
- Keep UI text concise
- Maintain consistent tone

Report:
- Files modified
- Keys added per language
- Any terms needing human review
- Suggested next steps" \
            --max-turns 15 \
            --dangerously-skip-permissions

        # Step 3: Verify
        echo ""
        echo "Step 3/3: Verifying translations..."
        .claude/scripts/translation-audit.sh
        ;;

    compare)
        # Compare specific key across languages
        KEY=${2:-""}
        if [ -z "$KEY" ]; then
            echo "Usage: $0 compare <key>"
            echo "Example: $0 compare ui.buttons.save"
            exit 1
        fi

        echo "Comparing key: $KEY"
        echo ""

        # Extract file and key
        FILE=$(echo "$KEY" | cut -d. -f1)
        SUBKEY=$(echo "$KEY" | cut -d. -f2-)

        for lang in en fr de; do
            echo "[$lang]:"
            php -r "
                \$data = include 'lang/$lang/$FILE.php';
                \$keys = explode('.', '$SUBKEY');
                \$value = \$data;
                foreach (\$keys as \$k) {
                    \$value = \$value[\$k] ?? '(not found)';
                }
                echo \$value . PHP_EOL;
            " 2>/dev/null || echo "(file not found)"
        done
        ;;

    search)
        # Search for untranslated text
        SEARCH=${2:-""}
        if [ -z "$SEARCH" ]; then
            echo "Usage: $0 search <text>"
            exit 1
        fi

        echo "Searching for: $SEARCH"
        echo ""

        echo "In translation files:"
        grep -r "$SEARCH" lang/ --include="*.php" -l 2>/dev/null || echo "Not found in lang/"

        echo ""
        echo "In Vue files (potential hardcoded):"
        grep -r "$SEARCH" resources/js/ --include="*.vue" -l 2>/dev/null || echo "Not found in Vue files"
        ;;

    *)
        echo "Usage: $0 <mode> [target]"
        echo ""
        echo "Modes:"
        echo "  audit              - Find missing translations (default)"
        echo "  fix [lang|all]     - Fix missing translations"
        echo "  full               - Complete translation workflow"
        echo "  compare <key>      - Compare key across languages"
        echo "  search <text>      - Search for text in translations"
        echo ""
        echo "Examples:"
        echo "  $0 audit"
        echo "  $0 fix fr"
        echo "  $0 fix all"
        echo "  $0 full"
        echo "  $0 compare ui.buttons.save"
        echo "  $0 search 'Patient'"
        ;;
esac
