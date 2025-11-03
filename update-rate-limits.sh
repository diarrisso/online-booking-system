#!/bin/bash
# Update Claude Code Rate Limits
# Usage: ./update-rate-limits.sh [session_used] [week_used]

CONFIG_FILE=".claude/statusline-config.json"

# Colors
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m'

# Check if config file exists
if [ ! -f "$CONFIG_FILE" ]; then
    echo -e "${YELLOW}Config file not found. Creating default config...${NC}"
    mkdir -p .claude
    cat > "$CONFIG_FILE" << 'EOF'
{
  "rate_limits": {
    "session": {
      "limit": 200000,
      "used": 0
    },
    "week": {
      "limit": 2000000,
      "used": 0
    }
  },
  "model": "sonnet-4.5",
  "output_style": "full",
  "update_command": "./statusline-command.sh"
}
EOF
fi

# Function to update with jq if available
update_with_jq() {
    local session_used=$1
    local week_used=$2

    jq --arg su "$session_used" --arg wu "$week_used" \
       '.rate_limits.session.used = ($su | tonumber) | .rate_limits.week.used = ($wu | tonumber)' \
       "$CONFIG_FILE" > "${CONFIG_FILE}.tmp" && mv "${CONFIG_FILE}.tmp" "$CONFIG_FILE"
}

# Function to update without jq (fallback)
update_without_jq() {
    local session_used=$1
    local week_used=$2

    # Read current config
    local content=$(cat "$CONFIG_FILE")

    # Replace values using sed
    echo "$content" | \
        sed "s/\"session\": {[^}]*}/\"session\": {\"limit\": 200000, \"used\": $session_used}/" | \
        sed "s/\"week\": {[^}]*}/\"week\": {\"limit\": 2000000, \"used\": $week_used}/" \
        > "${CONFIG_FILE}.tmp" && mv "${CONFIG_FILE}.tmp" "$CONFIG_FILE"
}

# Parse arguments
if [ $# -eq 0 ]; then
    echo -e "${BLUE}Usage:${NC} $0 <session_used> [week_used]"
    echo ""
    echo "Examples:"
    echo "  $0 25000              # Update session to 25,000 tokens"
    echo "  $0 25000 150000       # Update session to 25,000 and week to 150,000"
    echo "  $0 reset              # Reset all counters to 0"
    echo ""
    exit 1
fi

# Handle reset command
if [ "$1" = "reset" ]; then
    SESSION_USED=0
    WEEK_USED=0
    echo -e "${YELLOW}Resetting all rate limit counters to 0...${NC}"
else
    SESSION_USED=$1
    WEEK_USED=${2:-$(jq -r '.rate_limits.week.used' "$CONFIG_FILE" 2>/dev/null || echo "0")}
fi

# Update config
if command -v jq &> /dev/null; then
    update_with_jq "$SESSION_USED" "$WEEK_USED"
else
    update_without_jq "$SESSION_USED" "$WEEK_USED"
fi

echo -e "${GREEN}✓ Rate limits updated!${NC}"
echo ""

# Show current status
./statusline-command.sh
