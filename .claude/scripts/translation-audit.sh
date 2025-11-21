#!/bin/bash
# Translation Audit Script
# Finds missing translations across FR/DE/EN languages

set -e

LANG_DIR="/home/masin/phpStormProjects/online-booking-system/lang"
OUTPUT_FILE="/tmp/translation-audit-$(date +%Y%m%d_%H%M%S).txt"

echo "=== Translation Audit ===" | tee "$OUTPUT_FILE"
echo "Analyzing: FR, DE, EN" | tee -a "$OUTPUT_FILE"
echo "" | tee -a "$OUTPUT_FILE"

# Get all translation files
echo "--- Backend (Laravel lang files) ---" | tee -a "$OUTPUT_FILE"

for file in "$LANG_DIR/en"/*.php; do
    filename=$(basename "$file")
    echo "" | tee -a "$OUTPUT_FILE"
    echo "File: $filename" | tee -a "$OUTPUT_FILE"

    # Extract keys from English file
    en_keys=$(grep -oP "^\s*['\"]([^'\"]+)['\"]" "$file" | tr -d "' \"" | sort -u)

    for lang in fr de; do
        lang_file="$LANG_DIR/$lang/$filename"
        if [ -f "$lang_file" ]; then
            lang_keys=$(grep -oP "^\s*['\"]([^'\"]+)['\"]" "$lang_file" | tr -d "' \"" | sort -u)

            # Find missing keys
            missing=$(comm -23 <(echo "$en_keys") <(echo "$lang_keys"))
            if [ -n "$missing" ]; then
                echo "  Missing in $lang:" | tee -a "$OUTPUT_FILE"
                echo "$missing" | sed 's/^/    - /' | tee -a "$OUTPUT_FILE"
            fi
        else
            echo "  WARNING: $lang_file does not exist!" | tee -a "$OUTPUT_FILE"
        fi
    done
done

# Check Vue i18n files
echo "" | tee -a "$OUTPUT_FILE"
echo "--- Frontend (Vue i18n) ---" | tee -a "$OUTPUT_FILE"

VUE_LANG_DIR="/home/masin/phpStormProjects/online-booking-system/resources/js/i18n"
if [ -d "$VUE_LANG_DIR" ]; then
    for file in "$VUE_LANG_DIR/en"/*.json 2>/dev/null; do
        if [ -f "$file" ]; then
            filename=$(basename "$file")
            echo "" | tee -a "$OUTPUT_FILE"
            echo "File: $filename" | tee -a "$OUTPUT_FILE"

            en_keys=$(jq -r 'paths | map(tostring) | join(".")' "$file" 2>/dev/null | sort -u)

            for lang in fr de; do
                lang_file="$VUE_LANG_DIR/$lang/$filename"
                if [ -f "$lang_file" ]; then
                    lang_keys=$(jq -r 'paths | map(tostring) | join(".")' "$lang_file" 2>/dev/null | sort -u)
                    missing=$(comm -23 <(echo "$en_keys") <(echo "$lang_keys"))
                    if [ -n "$missing" ]; then
                        echo "  Missing in $lang:" | tee -a "$OUTPUT_FILE"
                        echo "$missing" | sed 's/^/    - /' | tee -a "$OUTPUT_FILE"
                    fi
                fi
            done
        fi
    done
fi

# Find hardcoded strings in Vue files
echo "" | tee -a "$OUTPUT_FILE"
echo "--- Potential hardcoded strings in Vue ---" | tee -a "$OUTPUT_FILE"
grep -r --include="*.vue" -h ">[A-Z][a-z].*</" resources/js/pages/ 2>/dev/null | \
    grep -v '\$t(' | grep -v '{{' | head -20 | tee -a "$OUTPUT_FILE"

echo "" | tee -a "$OUTPUT_FILE"
echo "Audit saved to: $OUTPUT_FILE"
echo ""
echo "Run translation agent? Use: .claude/scripts/translation-agent.sh"
