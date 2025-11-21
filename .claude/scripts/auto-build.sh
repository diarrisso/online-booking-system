#!/bin/bash
# Auto Build Script
# Builds the project and fixes any build errors

set -e

MAX_ATTEMPTS=${1:-2}
ATTEMPT=1

echo "=== Auto Build ==="

while [ $ATTEMPT -le $MAX_ATTEMPTS ]; do
    echo "--- Build attempt $ATTEMPT/$MAX_ATTEMPTS ---"

    if timeout 180 npm run build 2>&1; then
        echo ""
        echo "Build successful!"
        exit 0
    fi

    if [ $ATTEMPT -eq $MAX_ATTEMPTS ]; then
        echo ""
        echo "Build failed after $MAX_ATTEMPTS attempts."
        exit 1
    fi

    echo ""
    echo "Build failed. Asking Claude to fix..."

    claude --continue -p "The build failed. Analyze the errors and fix them. Then rebuild." \
        --max-turns 3 \
        --dangerously-skip-permissions

    ATTEMPT=$((ATTEMPT + 1))
done
