#!/bin/bash
# Daily Code Review Script
# Analyzes recent commits and generates a report

set -e

DAYS=${1:-1}
OUTPUT_FORMAT=${2:-text}

echo "=== Daily Code Review ==="
echo "Analyzing commits from last $DAYS day(s)..."

# Get recent commits
COMMITS=$(git log --since="$DAYS days ago" --oneline)

if [ -z "$COMMITS" ]; then
    echo "No commits in the last $DAYS day(s)."
    exit 0
fi

# Get diff
DIFF=$(git diff HEAD~$(git rev-list --count HEAD --since="$DAYS days ago")..HEAD 2>/dev/null || git diff HEAD~1..HEAD)

# Generate review with Claude
claude -p "Review these recent commits and code changes. Provide:
1. Summary of changes
2. Potential issues or bugs
3. Security concerns
4. Suggestions for improvement

Commits:
$COMMITS

Code changes:
$DIFF" \
    --output-format "$OUTPUT_FORMAT" \
    --max-turns 1
