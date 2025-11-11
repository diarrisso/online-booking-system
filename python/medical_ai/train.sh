#!/bin/bash
#
# Medical AI Training - Quick Train Script
# Run this after adding your images and annotations
#

set -e

echo "🚀 Medical AI Training"
echo "======================"
echo ""

# Activate virtual environment
source ../venv/bin/activate

# Default parameters
DATASET="./training_data"
OUTPUT="./medical_ai_model"
EPOCHS=10
BATCH_SIZE=4
LR="2e-5"
EXPORT_OLLAMA=false

# Parse arguments
while [[ $# -gt 0 ]]; do
    case $1 in
        --epochs)
            EPOCHS="$2"
            shift 2
            ;;
        --batch-size)
            BATCH_SIZE="$2"
            shift 2
            ;;
        --export-ollama)
            EXPORT_OLLAMA=true
            shift
            ;;
        *)
            echo "Unknown option: $1"
            exit 1
            ;;
    esac
done

echo "Configuration:"
echo "  Dataset: $DATASET"
echo "  Output: $OUTPUT"
echo "  Epochs: $EPOCHS"
echo "  Batch Size: $BATCH_SIZE"
echo "  Learning Rate: $LR"
echo "  Export to Ollama: $EXPORT_OLLAMA"
echo ""

# Check if dataset exists
if [ ! -d "$DATASET" ]; then
    echo "❌ Dataset not found: $DATASET"
    echo "Run ./setup.sh first!"
    exit 1
fi

# Check if images exist
IMAGE_COUNT=$(find "$DATASET/images" -type f \( -iname "*.jpg" -o -iname "*.jpeg" -o -iname "*.png" \) 2>/dev/null | wc -l)
echo "📊 Found $IMAGE_COUNT images in dataset"

if [ "$IMAGE_COUNT" -lt 10 ]; then
    echo "⚠️  Warning: Less than 10 images. Training may not be effective."
    echo "   Add more images for better results (recommended: 100+)"
    echo ""
    read -p "Continue anyway? (y/N) " -n 1 -r
    echo
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        exit 1
    fi
fi

# Start training
echo ""
echo "🎓 Starting training..."
echo ""

if [ "$EXPORT_OLLAMA" = true ]; then
    python3 train_medical_vision.py \
        --dataset "$DATASET" \
        --output "$OUTPUT" \
        --epochs "$EPOCHS" \
        --batch-size "$BATCH_SIZE" \
        --lr "$LR" \
        --export-ollama
else
    python3 train_medical_vision.py \
        --dataset "$DATASET" \
        --output "$OUTPUT" \
        --epochs "$EPOCHS" \
        --batch-size "$BATCH_SIZE" \
        --lr "$LR"
fi

echo ""
echo "🎉 Training completed!"
echo ""
echo "📦 Model saved to: $OUTPUT"

if [ "$EXPORT_OLLAMA" = true ]; then
    echo ""
    echo "To import into Ollama, run:"
    echo "  cd $OUTPUT"
    echo "  ollama create medical-vision -f Modelfile"
fi
