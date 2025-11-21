#!/bin/bash
# Pre-commit automation script
# Run before committing to ensure code quality

set -e

echo "=== Pre-commit Checks ==="

# 1. Format PHP code
echo "1/4 Formatting PHP..."
vendor/bin/pint --dirty

# 2. Format JS/Vue code
echo "2/4 Formatting JS/Vue..."
npm run format 2>/dev/null || true

# 3. TypeScript check
echo "3/4 Checking TypeScript..."
if ! npx vue-tsc --noEmit; then
    echo "TypeScript errors! Fix before committing."
    exit 1
fi

# 4. Run critical tests
echo "4/4 Running tests..."
if ! php artisan test --stop-on-failure; then
    echo "Tests failed! Fix before committing."
    exit 1
fi

echo ""
echo "All pre-commit checks passed!"
