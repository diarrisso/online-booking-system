#!/bin/bash
#
# Medical AI Training - Setup Script
# 100% Local & GDPR Compliant
#

set -e

echo "🏥 Medical AI Training - Setup"
echo "================================"
echo ""

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check Python version
echo "📋 Checking prerequisites..."
PYTHON_VERSION=$(python3 --version 2>&1 | awk '{print $2}' | cut -d. -f1,2)
PYTHON_MAJOR=$(echo $PYTHON_VERSION | cut -d. -f1)
PYTHON_MINOR=$(echo $PYTHON_VERSION | cut -d. -f2)

if [ "$PYTHON_MAJOR" -lt 3 ] || ([ "$PYTHON_MAJOR" -eq 3 ] && [ "$PYTHON_MINOR" -lt 10 ]); then
    echo -e "${RED}❌ Python 3.10+ required. Found: $PYTHON_VERSION${NC}"
    echo "Please install Python 3.10 or higher"
    exit 1
fi

echo -e "${GREEN}✅ Python $PYTHON_VERSION${NC}"

# Check if virtual environment exists
if [ ! -d "../venv" ]; then
    echo ""
    echo "📦 Creating virtual environment..."
    cd ..
    python3 -m venv venv
    cd medical_ai
    echo -e "${GREEN}✅ Virtual environment created${NC}"
fi

# Activate virtual environment
echo ""
echo "🔌 Activating virtual environment..."
source ../venv/bin/activate

# Install dependencies
echo ""
echo "📥 Installing dependencies..."
pip install --upgrade pip > /dev/null 2>&1
pip install -r ../requirements.txt

# Check GPU availability
echo ""
echo "🎮 Checking GPU..."
python3 -c "import torch; gpu=torch.cuda.is_available(); print('✅ GPU Available' if gpu else '⚠️  No GPU - Training will be slower')"

# Check disk space
echo ""
echo "💾 Checking disk space..."
AVAILABLE_SPACE=$(df -h . | awk 'NR==2 {print $4}')
echo "Available: $AVAILABLE_SPACE"

# Create sample dataset if doesn't exist
if [ ! -d "training_data" ]; then
    echo ""
    echo "📁 Creating sample dataset structure..."
    python3 train_medical_vision.py --create-sample --dataset ./training_data
    echo -e "${GREEN}✅ Sample dataset created${NC}"
fi

echo ""
echo -e "${GREEN}🎉 Setup completed!${NC}"
echo ""
echo "📝 Next steps:"
echo "1. Add your medical images to: training_data/images/"
echo "2. Update annotations in: training_data/annotations.json"
echo "3. Run training:"
echo "   ./train.sh"
echo ""
echo "For more info: cat ../README_MEDICAL_AI_TRAINING.md"
