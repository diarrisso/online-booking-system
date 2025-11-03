#!/bin/bash
# Claude Code Statusline - Rate Limits Display
# Shows session and weekly rate limits

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
BLUE='\033[0;34m'
CYAN='\033[0;36m'
GRAY='\033[0;90m'
NC='\033[0m' # No Color

# Configuration file
CONFIG_FILE=".claude/statusline-config.json"

# Read values from config file if it exists
if [ -f "$CONFIG_FILE" ]; then
    # Parse JSON using jq if available, otherwise use defaults
    if command -v jq &> /dev/null; then
        SESSION_LIMIT=$(jq -r '.rate_limits.session.limit' "$CONFIG_FILE")
        SESSION_USED=$(jq -r '.rate_limits.session.used' "$CONFIG_FILE")
        WEEK_LIMIT=$(jq -r '.rate_limits.week.limit' "$CONFIG_FILE")
        WEEK_USED=$(jq -r '.rate_limits.week.used' "$CONFIG_FILE")
        MODEL=$(jq -r '.model' "$CONFIG_FILE")
        OUTPUT_STYLE=$(jq -r '.output_style' "$CONFIG_FILE")
    else
        # Fallback: simple grep parsing
        SESSION_LIMIT=$(grep -A2 '"session"' "$CONFIG_FILE" | grep '"limit"' | grep -o '[0-9]*')
        SESSION_USED=$(grep -A2 '"session"' "$CONFIG_FILE" | grep '"used"' | grep -o '[0-9]*')
        WEEK_LIMIT=$(grep -A2 '"week"' "$CONFIG_FILE" | grep '"limit"' | grep -o '[0-9]*')
        WEEK_USED=$(grep -A2 '"week"' "$CONFIG_FILE" | grep '"used"' | grep -o '[0-9]*')
        MODEL="sonnet-4.5"
        OUTPUT_STYLE="full"
    fi
else
    # Default values
    SESSION_LIMIT=200000
    SESSION_USED=0
    WEEK_LIMIT=2000000
    WEEK_USED=0
    MODEL="sonnet-4.5"
    OUTPUT_STYLE="full"
fi

# Calculate remaining
SESSION_REMAINING=$((SESSION_LIMIT - SESSION_USED))
WEEK_REMAINING=$((WEEK_LIMIT - WEEK_USED))

# Calculate percentages (avoid division by zero)
if [ $SESSION_LIMIT -gt 0 ]; then
    SESSION_PERCENT=$((SESSION_USED * 100 / SESSION_LIMIT))
else
    SESSION_PERCENT=0
fi

if [ $WEEK_LIMIT -gt 0 ]; then
    WEEK_PERCENT=$((WEEK_USED * 100 / WEEK_LIMIT))
else
    WEEK_PERCENT=0
fi

# Determine color based on usage
if [ $SESSION_PERCENT -lt 50 ]; then
    SESSION_COLOR=$GREEN
elif [ $SESSION_PERCENT -lt 80 ]; then
    SESSION_COLOR=$YELLOW
else
    SESSION_COLOR=$RED
fi

if [ $WEEK_PERCENT -lt 50 ]; then
    WEEK_COLOR=$GREEN
elif [ $WEEK_PERCENT -lt 80 ]; then
    WEEK_COLOR=$YELLOW
else
    WEEK_COLOR=$RED
fi

# Format numbers with separators
format_number() {
    printf "%'d" "$1" 2>/dev/null || echo "$1"
}

SESSION_USED_FMT=$(format_number $SESSION_USED)
SESSION_LIMIT_FMT=$(format_number $SESSION_LIMIT)
SESSION_REMAINING_FMT=$(format_number $SESSION_REMAINING)
WEEK_USED_FMT=$(format_number $WEEK_USED)
WEEK_LIMIT_FMT=$(format_number $WEEK_LIMIT)
WEEK_REMAINING_FMT=$(format_number $WEEK_REMAINING)

# Get repository info
REPO_NAME=$(basename "$(pwd)")
BRANCH=$(git branch --show-current 2>/dev/null || echo "no-git")

# Git status indicator
if git rev-parse --git-dir > /dev/null 2>&1; then
    GIT_STATUS=$(git status --porcelain 2>/dev/null | wc -l)
    if [ "$GIT_STATUS" -gt 0 ]; then
        GIT_INDICATOR="${YELLOW}●${NC}"
    else
        GIT_INDICATOR="${GREEN}✓${NC}"
    fi
else
    GIT_INDICATOR=""
fi

# Build statusline output
echo ""
echo -e "${GRAY}╭─────────────────────────────────────────────────────────────────────────────╮${NC}"
echo -e "${GRAY}│${NC} ${BLUE}📊 Rate Limits${NC}                                                              ${GRAY}│${NC}"
echo -e "${GRAY}├─────────────────────────────────────────────────────────────────────────────┤${NC}"
echo -e "${GRAY}│${NC}   ${SESSION_COLOR}Session:${NC} ${SESSION_USED_FMT}/${SESSION_LIMIT_FMT} tokens ${SESSION_COLOR}(${SESSION_PERCENT}%)${NC} ${GRAY}→${NC} ${SESSION_COLOR}${SESSION_REMAINING_FMT} remaining${NC}     ${GRAY}│${NC}"
echo -e "${GRAY}│${NC}   ${WEEK_COLOR}Week:${NC}    ${WEEK_USED_FMT}/${WEEK_LIMIT_FMT} tokens ${WEEK_COLOR}(${WEEK_PERCENT}%)${NC} ${GRAY}→${NC} ${WEEK_COLOR}${WEEK_REMAINING_FMT} remaining${NC}  ${GRAY}│${NC}"
echo -e "${GRAY}├─────────────────────────────────────────────────────────────────────────────┤${NC}"
echo -e "${GRAY}│${NC} ${CYAN}🤖 Model:${NC} ${MODEL}  ${GRAY}|${NC}  ${CYAN}📁 Repo:${NC} ${REPO_NAME} (${BRANCH}) ${GIT_INDICATOR}  ${GRAY}|${NC}  ${CYAN}📤 Style:${NC} ${OUTPUT_STYLE}  ${GRAY}│${NC}"
echo -e "${GRAY}╰─────────────────────────────────────────────────────────────────────────────╯${NC}"
echo ""
