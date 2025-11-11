#!/usr/bin/env python3
"""
Medical Image Analysis AI Training Script
==========================================

Train a local vision model for medical image analysis.
100% GDPR compliant - No data leaves your infrastructure.

Supported Models:
- LLaVA (Llama + Vision) - Recommended for medical images
- Llama 3.2 Vision
- MedLLaVA (Medical fine-tuned LLaVA)

Usage:
    python train_medical_vision.py --model llava --dataset ./training_data --epochs 10
"""

import argparse
import json
import os
import sys
from pathlib import Path
from typing import List, Dict, Tuple

import torch
from torch.utils.data import Dataset, DataLoader
from PIL import Image
import numpy as np

# Try to import required libraries
try:
    from transformers import (
        AutoProcessor,
        LlavaForConditionalGeneration,
        TrainingArguments,
        Trainer,
    )
    from peft import LoraConfig, get_peft_model
except ImportError:
    print("❌ Required libraries not found!")
    print("Please install:")
    print("  pip install transformers peft pillow torch torchvision")
    sys.exit(1)


class MedicalImageDataset(Dataset):
    """
    Dataset for medical images with annotations

    Expected structure:
    training_data/
    ├── images/
    │   ├── xray_001.jpg
    │   ├── ultrasound_002.jpg
    │   └── ...
    └── annotations.json

    annotations.json format:
    [
        {
            "image": "xray_001.jpg",
            "type": "xray",
            "findings": "Opacity in right lower lobe suggestive of pneumonia",
            "diagnosis": ["Pneumonia", "Right lower lobe consolidation"],
            "treatment": ["Antibiotics", "Rest", "Hydration"]
        }
    ]
    """

    def __init__(self, data_dir: Path, processor):
        self.data_dir = Path(data_dir)
        self.images_dir = self.data_dir / "images"
        self.processor = processor

        # Load annotations
        annotations_file = self.data_dir / "annotations.json"
        if not annotations_file.exists():
            raise FileNotFoundError(f"Annotations file not found: {annotations_file}")

        with open(annotations_file, 'r', encoding='utf-8') as f:
            self.annotations = json.load(f)

        print(f"✅ Loaded {len(self.annotations)} medical images for training")

    def __len__(self):
        return len(self.annotations)

    def __getitem__(self, idx):
        annotation = self.annotations[idx]

        # Load image
        image_path = self.images_dir / annotation['image']
        image = Image.open(image_path).convert('RGB')

        # Build prompt for medical image analysis
        prompt = self.build_medical_prompt(annotation)

        # Build expected response
        response = self.build_medical_response(annotation)

        # Process with LLaVA processor
        inputs = self.processor(
            text=prompt,
            images=image,
            return_tensors="pt",
            padding=True
        )

        # Add labels (expected response)
        labels = self.processor.tokenizer(
            response,
            return_tensors="pt",
            padding=True
        )

        return {
            'input_ids': inputs['input_ids'].squeeze(),
            'attention_mask': inputs['attention_mask'].squeeze(),
            'pixel_values': inputs['pixel_values'].squeeze(),
            'labels': labels['input_ids'].squeeze()
        }

    def build_medical_prompt(self, annotation: Dict) -> str:
        """Build prompt for medical image analysis"""
        image_type = annotation.get('type', 'medical image')

        type_descriptions = {
            'xray': 'radiographie',
            'ultrasound': 'échographie',
            'ct': 'scanner (tomodensitométrie)',
            'mri': 'IRM',
            'ecg': 'électrocardiogramme'
        }

        image_desc = type_descriptions.get(image_type, 'image médicale')

        prompt = f"Analyse cette {image_desc} médicale et fournis:\n"
        prompt += "1. Les observations principales\n"
        prompt += "2. Les diagnostics possibles\n"
        prompt += "3. Les recommandations de traitement\n"
        prompt += "Réponds de manière structurée et professionnelle."

        return prompt

    def build_medical_response(self, annotation: Dict) -> str:
        """Build expected response from annotations"""
        response = "# Analyse de l'image médicale\n\n"

        if 'findings' in annotation:
            response += f"## Observations\n{annotation['findings']}\n\n"

        if 'diagnosis' in annotation:
            diagnoses = annotation['diagnosis']
            if isinstance(diagnoses, list):
                response += "## Diagnostics possibles\n"
                for diag in diagnoses:
                    response += f"- {diag}\n"
                response += "\n"
            else:
                response += f"## Diagnostic\n{diagnoses}\n\n"

        if 'treatment' in annotation:
            treatments = annotation['treatment']
            if isinstance(treatments, list):
                response += "## Recommandations de traitement\n"
                for treatment in treatments:
                    response += f"- {treatment}\n"
            else:
                response += f"## Traitement\n{treatments}\n"

        return response


class MedicalAITrainer:
    """Trainer for medical vision AI models"""

    def __init__(self, model_name: str = "llava-hf/llava-1.5-7b-hf"):
        self.model_name = model_name
        self.device = "cuda" if torch.cuda.is_available() else "cpu"

        print(f"🚀 Initializing Medical AI Trainer")
        print(f"   Model: {model_name}")
        print(f"   Device: {self.device}")

        # Load base model and processor
        print("📥 Loading base model...")
        self.processor = AutoProcessor.from_pretrained(model_name)
        self.model = LlavaForConditionalGeneration.from_pretrained(
            model_name,
            torch_dtype=torch.float16 if torch.cuda.is_available() else torch.float32,
            device_map="auto"
        )

        # Apply LoRA for efficient fine-tuning
        print("⚙️  Applying LoRA configuration...")
        lora_config = LoraConfig(
            r=16,  # LoRA rank
            lora_alpha=32,
            target_modules=["q_proj", "v_proj"],  # Attention layers
            lora_dropout=0.05,
            bias="none",
            task_type="CAUSAL_LM"
        )

        self.model = get_peft_model(self.model, lora_config)
        self.model.print_trainable_parameters()

    def train(
        self,
        train_dataset: Dataset,
        output_dir: str = "./medical_ai_model",
        epochs: int = 10,
        batch_size: int = 4,
        learning_rate: float = 2e-5
    ):
        """Fine-tune the model on medical images"""

        print(f"\n🎓 Starting training...")
        print(f"   Epochs: {epochs}")
        print(f"   Batch size: {batch_size}")
        print(f"   Learning rate: {learning_rate}")

        # Training arguments
        training_args = TrainingArguments(
            output_dir=output_dir,
            num_train_epochs=epochs,
            per_device_train_batch_size=batch_size,
            gradient_accumulation_steps=4,
            learning_rate=learning_rate,
            fp16=torch.cuda.is_available(),
            logging_steps=10,
            save_steps=100,
            save_total_limit=3,
            evaluation_strategy="no",
            remove_unused_columns=False,
            push_to_hub=False,
            report_to="none",
        )

        # Create trainer
        trainer = Trainer(
            model=self.model,
            args=training_args,
            train_dataset=train_dataset,
            tokenizer=self.processor.tokenizer,
        )

        # Train
        print("\n🏃 Training in progress...")
        trainer.train()

        # Save final model
        print(f"\n💾 Saving model to {output_dir}")
        trainer.save_model(output_dir)
        self.processor.save_pretrained(output_dir)

        print("✅ Training completed!")

        return trainer

    def export_to_ollama(self, model_dir: str, model_name: str = "medical-vision"):
        """
        Export trained model to Ollama format

        This creates a Modelfile for Ollama that can be imported with:
        ollama create medical-vision -f Modelfile
        """
        modelfile_path = Path(model_dir) / "Modelfile"

        modelfile_content = f"""# Medical Vision AI Model
# Fine-tuned LLaVA for medical image analysis
# 100% GDPR Compliant - Runs locally

FROM {self.model_name}

# System prompt for medical analysis
SYSTEM \"\"\"Tu es un médecin radiologue expert spécialisé dans l'analyse d'images médicales.
Tu analyses des radiographies, échographies, scanners, IRM et autres images médicales.
Tu fournis des observations détaillées, des diagnostics différentiels, et des recommandations de traitement.
IMPORTANT: Tes analyses sont des aides à la décision médicale. Le diagnostic définitif doit être confirmé par un médecin qualifié.\"\"\"

# Parameters optimized for medical analysis
PARAMETER temperature 0.3
PARAMETER top_p 0.9
PARAMETER top_k 40
PARAMETER num_predict 2000

# Template for medical image analysis
TEMPLATE \"\"\"{{ .System }}

USER: {{ .Prompt }}

ASSISTANT:\"\"\"
"""

        with open(modelfile_path, 'w', encoding='utf-8') as f:
            f.write(modelfile_content)

        print(f"\n📦 Ollama Modelfile created: {modelfile_path}")
        print(f"\nTo import into Ollama, run:")
        print(f"  cd {model_dir}")
        print(f"  ollama create {model_name} -f Modelfile")


def create_sample_dataset(output_dir: str):
    """
    Create a sample dataset structure for medical images

    This is a template - you need to add real medical images and annotations
    """
    output_path = Path(output_dir)
    images_dir = output_path / "images"

    # Create directories
    output_path.mkdir(parents=True, exist_ok=True)
    images_dir.mkdir(exist_ok=True)

    # Create sample annotations
    sample_annotations = [
        {
            "image": "sample_xray.jpg",
            "type": "xray",
            "findings": "Opacité dans le lobe inférieur droit suggérant une pneumonie",
            "diagnosis": ["Pneumonie", "Consolidation du lobe inférieur droit"],
            "treatment": ["Antibiotiques", "Repos", "Hydratation"],
            "urgency": "urgent"
        },
        {
            "image": "sample_ultrasound.jpg",
            "type": "ultrasound",
            "findings": "Structure kystique de 3cm au niveau du rein gauche",
            "diagnosis": ["Kyste rénal simple"],
            "treatment": ["Surveillance", "Échographie de contrôle dans 6 mois"],
            "urgency": "routine"
        }
    ]

    # Save annotations
    with open(output_path / "annotations.json", 'w', encoding='utf-8') as f:
        json.dump(sample_annotations, f, indent=2, ensure_ascii=False)

    print(f"✅ Sample dataset structure created at: {output_dir}")
    print(f"\n📝 Next steps:")
    print(f"1. Add your medical images to: {images_dir}/")
    print(f"2. Update annotations in: {output_path}/annotations.json")
    print(f"3. Run training: python train_medical_vision.py --dataset {output_dir}")


def main():
    parser = argparse.ArgumentParser(description="Train medical vision AI model")
    parser.add_argument(
        '--dataset',
        type=str,
        required=True,
        help='Path to training dataset directory'
    )
    parser.add_argument(
        '--model',
        type=str,
        default='llava-hf/llava-1.5-7b-hf',
        help='Base model to fine-tune (default: llava-1.5-7b)'
    )
    parser.add_argument(
        '--output',
        type=str,
        default='./medical_ai_model',
        help='Output directory for trained model'
    )
    parser.add_argument(
        '--epochs',
        type=int,
        default=10,
        help='Number of training epochs (default: 10)'
    )
    parser.add_argument(
        '--batch-size',
        type=int,
        default=4,
        help='Batch size (default: 4)'
    )
    parser.add_argument(
        '--lr',
        type=float,
        default=2e-5,
        help='Learning rate (default: 2e-5)'
    )
    parser.add_argument(
        '--create-sample',
        action='store_true',
        help='Create sample dataset structure'
    )
    parser.add_argument(
        '--export-ollama',
        action='store_true',
        help='Export trained model to Ollama format'
    )

    args = parser.parse_args()

    # Create sample dataset if requested
    if args.create_sample:
        create_sample_dataset(args.dataset)
        return

    # Initialize trainer
    trainer = MedicalAITrainer(model_name=args.model)

    # Load dataset
    print(f"\n📂 Loading dataset from: {args.dataset}")
    dataset = MedicalImageDataset(args.dataset, trainer.processor)

    # Train model
    trainer.train(
        train_dataset=dataset,
        output_dir=args.output,
        epochs=args.epochs,
        batch_size=args.batch_size,
        learning_rate=args.lr
    )

    # Export to Ollama if requested
    if args.export_ollama:
        trainer.export_to_ollama(args.output)

    print("\n🎉 Medical AI training pipeline completed!")
    print(f"\n📍 Model saved to: {args.output}")
    print("\n🚀 Next steps:")
    print("1. Test the model with sample images")
    print("2. Import into Ollama (if exported)")
    print("3. Integrate with your medical system")


if __name__ == "__main__":
    main()
