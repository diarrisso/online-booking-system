#!/bin/bash
# Auto Lint & Fix Script
# Formats code with Pint and fixes TypeScript errors

set -e

echo "=== Auto Lint & Fix ==="

# PHP formatting with Pint
echo "Running PHP Pint..."
vendor/bin/pint --dirty

# TypeScript check
echo ""
echo "Checking TypeScript..."
if ! npx vue-tsc --noEmit 2>&1; then
    echo ""
    echo "TypeScript errors found. Asking Claude to fix..."

    claude -p "Fix the TypeScript errors shown above. Only fix type errors, don't refactor." \
        --max-turns 3 \
        --dangerously-skip-permissions

    echo ""
    echo "Re-checking TypeScript..."
    npx vue-tsc --noEmit
fi

echo ""
echo "All linting passed!"
