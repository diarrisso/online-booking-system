#!/bin/bash
# Real-time Rate Limits Monitor
# Watches and updates the statusline every N seconds

# Default refresh interval (seconds)
INTERVAL=${1:-10}

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

echo -e "${BLUE}🔄 Monitoring Rate Limits${NC} (refresh every ${INTERVAL}s, Ctrl+C to stop)"
echo ""

# Function to clear screen and show status
show_status() {
    clear
    echo -e "${YELLOW}Last updated: $(date '+%Y-%m-%d %H:%M:%S')${NC}"
    echo ""
    ./statusline-command.sh
    echo ""
    echo -e "${GREEN}💡 Tips:${NC}"
    echo "  • Update values: ./update-rate-limits.sh <session> <week>"
    echo "  • Reset counters: ./update-rate-limits.sh reset"
    echo "  • Change interval: ./watch-rate-limits.sh <seconds>"
    echo ""
    echo -e "${YELLOW}Press Ctrl+C to stop monitoring${NC}"
}

# Trap Ctrl+C to exit gracefully
trap 'echo -e "\n${GREEN}✓ Monitoring stopped${NC}"; exit 0' INT

# Main loop
while true; do
    show_status
    sleep $INTERVAL
done
