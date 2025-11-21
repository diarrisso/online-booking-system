#!/bin/bash
# Auto Test & Fix Script
# Runs tests and uses Claude to fix failures automatically

set -e

MAX_ATTEMPTS=${1:-3}
ATTEMPT=1

echo "=== Auto Test & Fix ==="
echo "Max attempts: $MAX_ATTEMPTS"

while [ $ATTEMPT -le $MAX_ATTEMPTS ]; do
    echo ""
    echo "--- Attempt $ATTEMPT/$MAX_ATTEMPTS ---"

    # Run tests and capture output
    if php artisan test 2>&1; then
        echo ""
        echo "All tests passed!"
        exit 0
    fi

    if [ $ATTEMPT -eq $MAX_ATTEMPTS ]; then
        echo ""
        echo "Max attempts reached. Tests still failing."
        exit 1
    fi

    echo ""
    echo "Tests failed. Asking Claude to fix..."

    # Use Claude to fix the failures
    claude --continue -p "The tests failed. Please analyze the error output above and fix the failing tests. Run the tests again after fixing." \
        --max-turns 5 \
        --dangerously-skip-permissions

    ATTEMPT=$((ATTEMPT + 1))
done
