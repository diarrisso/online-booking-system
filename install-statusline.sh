#!/bin/bash
# Claude Code Statusline - Installation Script
# Configures and sets up the statusline system

set -e  # Exit on error

# Colors
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

echo -e "${BLUE}╭─────────────────────────────────────────────────────╮${NC}"
echo -e "${BLUE}│${NC}  Claude Code Statusline - Installation              ${BLUE}│${NC}"
echo -e "${BLUE}╰─────────────────────────────────────────────────────╯${NC}"
echo ""

# Step 1: Check prerequisites
echo -e "${YELLOW}[1/5]${NC} Checking prerequisites..."

# Check bash
if ! command -v bash &> /dev/null; then
    echo -e "${RED}✗ bash not found${NC}"
    exit 1
fi
echo -e "${GREEN}  ✓ bash found${NC}"

# Check git (optional)
if command -v git &> /dev/null; then
    echo -e "${GREEN}  ✓ git found${NC}"
else
    echo -e "${YELLOW}  ⚠ git not found (optional)${NC}"
fi

# Check jq (optional but recommended)
if command -v jq &> /dev/null; then
    echo -e "${GREEN}  ✓ jq found (optimal performance)${NC}"
else
    echo -e "${YELLOW}  ⚠ jq not found (will use fallback parser)${NC}"
    echo -e "${YELLOW}    Install with: sudo apt install jq (Linux) or brew install jq (macOS)${NC}"
fi

echo ""

# Step 2: Create directories
echo -e "${YELLOW}[2/5]${NC} Creating directories..."
mkdir -p .claude/hooks
echo -e "${GREEN}  ✓ Directories created${NC}"
echo ""

# Step 3: Make scripts executable
echo -e "${YELLOW}[3/5]${NC} Setting permissions..."
chmod +x statusline-command.sh
chmod +x update-rate-limits.sh
chmod +x watch-rate-limits.sh
chmod +x .claude/hooks/session-start.sh
echo -e "${GREEN}  ✓ Scripts are now executable${NC}"
echo ""

# Step 4: Initialize configuration
echo -e "${YELLOW}[4/5]${NC} Initializing configuration..."

if [ -f ".claude/statusline-config.json" ]; then
    echo -e "${YELLOW}  ⚠ Configuration already exists${NC}"
    read -p "  Do you want to reset it? (y/N): " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        ./update-rate-limits.sh reset &>/dev/null
        echo -e "${GREEN}  ✓ Configuration reset${NC}"
    else
        echo -e "${BLUE}  ℹ Keeping existing configuration${NC}"
    fi
else
    ./update-rate-limits.sh reset &>/dev/null
    echo -e "${GREEN}  ✓ Configuration initialized${NC}"
fi
echo ""

# Step 5: Configure shell aliases (optional)
echo -e "${YELLOW}[5/5]${NC} Configuring shell aliases (optional)..."
echo ""
echo "To enable quick commands like 'rate', 'rate-update', etc., add this to your shell:"
echo ""
echo -e "${BLUE}# For Bash (add to ~/.bashrc):${NC}"
echo "  echo 'source $(pwd)/.claude-aliases' >> ~/.bashrc"
echo ""
echo -e "${BLUE}# For Zsh (add to ~/.zshrc):${NC}"
echo "  echo 'source $(pwd)/.claude-aliases' >> ~/.zshrc"
echo ""

read -p "Do you want to add aliases to your shell config now? (y/N): " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    # Detect shell
    if [ -n "$BASH_VERSION" ]; then
        SHELL_CONFIG="$HOME/.bashrc"
    elif [ -n "$ZSH_VERSION" ]; then
        SHELL_CONFIG="$HOME/.zshrc"
    else
        SHELL_CONFIG="$HOME/.bashrc"
    fi

    ALIAS_LINE="source $(pwd)/.claude-aliases"

    if grep -q ".claude-aliases" "$SHELL_CONFIG" 2>/dev/null; then
        echo -e "${YELLOW}  ⚠ Aliases already configured in $SHELL_CONFIG${NC}"
    else
        echo "" >> "$SHELL_CONFIG"
        echo "# Claude Code Statusline aliases" >> "$SHELL_CONFIG"
        echo "$ALIAS_LINE" >> "$SHELL_CONFIG"
        echo -e "${GREEN}  ✓ Aliases added to $SHELL_CONFIG${NC}"
        echo -e "${YELLOW}  ⚠ Reload your shell: source $SHELL_CONFIG${NC}"
    fi
else
    echo -e "${BLUE}  ℹ Skipped alias configuration${NC}"
fi

echo ""
echo -e "${GREEN}╭─────────────────────────────────────────────────────╮${NC}"
echo -e "${GREEN}│${NC}  Installation Complete! 🎉                          ${GREEN}│${NC}"
echo -e "${GREEN}╰─────────────────────────────────────────────────────╯${NC}"
echo ""
echo "Quick Start:"
echo "  1. Display status:         ./statusline-command.sh"
echo "  2. Update limits:          ./update-rate-limits.sh 50000 200000"
echo "  3. Monitor in real-time:   ./watch-rate-limits.sh"
echo "  4. Reset counters:         ./update-rate-limits.sh reset"
echo ""
echo "Documentation: STATUSLINE_README.md"
echo ""

# Test the installation
echo -e "${BLUE}Testing installation...${NC}"
echo ""
./statusline-command.sh
