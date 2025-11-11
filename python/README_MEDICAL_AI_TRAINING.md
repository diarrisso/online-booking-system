# 🏥 Medical AI Training - 100% Local & GDPR Compliant

## 🎯 Objectif

Entraîner une IA locale pour analyser des images médicales **SANS envoyer les données vers l'Amérique** (OpenAI/Anthropic).

✅ **100% GDPR Compliant**
✅ **Souveraineté des données médicales**
✅ **Fonctionne hors ligne**
✅ **Pas de coûts API récurrents**

---

## 📋 Prérequis

### 1. Installation Python (3.10+)

```bash
# Vérifier version Python
python3 --version  # Doit être >= 3.10

# Si pas installé (Ubuntu/Debian)
sudo apt update
sudo apt install python3.10 python3-pip python3-venv
```

### 2. GPU Recommandé (Optionnel mais rapide)

- **NVIDIA GPU** avec CUDA (ex: RTX 3060, RTX 4060, A100)
- **Minimum 8GB VRAM** pour LLaVA 7B
- **16GB+ VRAM** recommandé pour LLaVA 13B

**Sans GPU:** L'entraînement fonctionnera mais sera **beaucoup plus lent** (CPU only).

### 3. Installation des dépendances

```bash
cd python/

# Créer environnement virtuel
python3 -m venv venv
source venv/bin/activate  # Linux/Mac
# ou: venv\Scripts\activate  # Windows

# Installer dépendances
pip install --upgrade pip
pip install -r requirements.txt

# Si GPU NVIDIA, installer CUDA support
pip install torch torchvision --index-url https://download.pytorch.org/whl/cu118
```

---

## 📊 Préparation du Dataset

### Étape 1: Créer la structure

```bash
cd medical_ai/

# Créer structure de dataset
python train_medical_vision.py --create-sample --dataset ./training_data
```

Cela crée:
```
training_data/
├── images/              ← Vos images médicales ici
└── annotations.json     ← Annotations des images
```

### Étape 2: Ajouter vos images

Copiez vos images médicales dans `training_data/images/`:

```bash
# Exemples d'images supportées
training_data/images/
├── xray_pneumonia_001.jpg
├── xray_fracture_002.jpg
├── ultrasound_kidney_003.jpg
├── ct_brain_004.jpg
└── mri_spine_005.jpg
```

**Formats supportés:** JPG, JPEG, PNG, DICOM (.dcm)

### Étape 3: Annoter les images

Éditez `training_data/annotations.json`:

```json
[
  {
    "image": "xray_pneumonia_001.jpg",
    "type": "xray",
    "findings": "Opacité dans le lobe inférieur droit suggérant une pneumonie",
    "diagnosis": [
      "Pneumonie",
      "Consolidation du lobe inférieur droit"
    ],
    "treatment": [
      "Antibiotiques (Amoxicilline 1g x3/jour pendant 7 jours)",
      "Repos",
      "Hydratation abondante",
      "Contrôle radiologique dans 2 semaines"
    ],
    "urgency": "urgent"
  },
  {
    "image": "ultrasound_kidney_003.jpg",
    "type": "ultrasound",
    "findings": "Structure kystique de 3cm au niveau du rein gauche, paroi fine, contenu anéchogène",
    "diagnosis": [
      "Kyste rénal simple (Bosniak I)"
    ],
    "treatment": [
      "Surveillance",
      "Échographie de contrôle dans 6-12 mois",
      "Aucun traitement nécessaire si asymptomatique"
    ],
    "urgency": "routine"
  }
]
```

**Conseils:**
- **Minimum 100-200 images** pour un bon modèle
- **500+ images** recommandé pour excellente performance
- Variez les types d'images (rayons X, échographies, scanners, IRM)
- Annotez avec précision - la qualité > quantité

---

## 🚀 Entraînement du Modèle

### Entraînement Basique

```bash
python train_medical_vision.py \
  --dataset ./training_data \
  --output ./medical_ai_model \
  --epochs 10 \
  --batch-size 4 \
  --lr 2e-5
```

### Entraînement Avancé (GPU puissant)

```bash
python train_medical_vision.py \
  --dataset ./training_data \
  --model llava-hf/llava-1.5-13b-hf \  # Modèle 13B (meilleur mais plus lent)
  --output ./medical_ai_model_13b \
  --epochs 20 \
  --batch-size 8 \
  --lr 1e-5
```

### Paramètres

| Paramètre | Description | Valeur recommandée |
|-----------|-------------|-------------------|
| `--dataset` | Dossier du dataset | `./training_data` |
| `--model` | Modèle de base | `llava-hf/llava-1.5-7b-hf` (7B) ou `llava-1.5-13b-hf` (13B) |
| `--output` | Dossier de sortie | `./medical_ai_model` |
| `--epochs` | Nombre d'époques | 10-20 |
| `--batch-size` | Taille du batch | 4 (GPU 8GB), 8 (GPU 16GB+) |
| `--lr` | Learning rate | `2e-5` |

**Temps d'entraînement estimé:**
- 100 images × 10 epochs = **~2-4 heures** (GPU RTX 3060)
- 500 images × 20 epochs = **~10-20 heures** (GPU RTX 3060)

---

## 🔄 Intégration avec Ollama

### Étape 1: Exporter le modèle

```bash
python train_medical_vision.py \
  --dataset ./training_data \
  --output ./medical_ai_model \
  --epochs 10 \
  --export-ollama  # ← Important!
```

### Étape 2: Importer dans Ollama

```bash
cd medical_ai_model/
ollama create medical-vision -f Modelfile
```

### Étape 3: Tester

```bash
# Test avec une image
ollama run medical-vision "Analyse cette radiographie" \
  --image /path/to/xray.jpg
```

### Étape 4: Configurer dans Laravel

Éditez `.env`:

```env
# AI Configuration
AI_PROVIDER=ollama
OLLAMA_URL=http://localhost:11434
OLLAMA_MODEL=llama3:70b            # Pour texte
OLLAMA_VISION_MODEL=medical-vision  # Pour images médicales ✅
```

---

## 🧪 Test du Modèle

### Script de test rapide

```python
from transformers import AutoProcessor, LlavaForConditionalGeneration
from PIL import Image

# Charger modèle entraîné
processor = AutoProcessor.from_pretrained("./medical_ai_model")
model = LlavaForConditionalGeneration.from_pretrained("./medical_ai_model")

# Charger image
image = Image.open("test_xray.jpg")

# Analyser
prompt = "Analyse cette radiographie médicale et fournis les observations, diagnostics et recommandations."
inputs = processor(text=prompt, images=image, return_tensors="pt")
outputs = model.generate(**inputs, max_new_tokens=500)
result = processor.decode(outputs[0], skip_special_tokens=True)

print(result)
```

---

## 📈 Amélioration Continue

### Ajouter plus de données

```bash
# 1. Ajouter nouvelles images à training_data/images/
# 2. Mettre à jour annotations.json
# 3. Ré-entraîner le modèle

python train_medical_vision.py \
  --dataset ./training_data \
  --output ./medical_ai_model_v2 \
  --epochs 10
```

### Fine-tuning incrémental

```bash
# Charger modèle précédent et continuer l'entraînement
python train_medical_vision.py \
  --dataset ./training_data_new \
  --model ./medical_ai_model \  # ← Utiliser modèle précédent
  --output ./medical_ai_model_v2 \
  --epochs 5  # Moins d'époques car déjà pré-entraîné
```

---

## 💡 Conseils de Production

### 1. Qualité des données

✅ **DO:**
- Utiliser images haute résolution
- Annoter avec soin par des médecins qualifiés
- Varier les pathologies et cas
- Inclure cas normaux ET anormaux

❌ **DON'T:**
- Utiliser images floues ou mal cadrées
- Copier annotations d'Internet sans vérification
- Avoir dataset déséquilibré (ex: 90% rayons X, 10% autres)

### 2. Sécurité & Conformité

✅ **Anonymisation:**
```bash
# Retirer métadonnées DICOM avant entraînement
exiftool -all= training_data/images/*.jpg
```

✅ **RGPD:**
- Ne pas stocker noms/dates de naissance dans annotations
- Utiliser IDs anonymes pour images
- Documenter consentement des patients

### 3. Monitoring

```python
# Ajouter logging dans votre système
Log::info('Medical AI Analysis', [
    'model_version' => 'v2.0',
    'confidence_score' => $analysis['confidence_score'],
    'image_type' => 'xray',
    'processing_time' => $processingTime,
]);
```

---

## 🐛 Troubleshooting

### Erreur: Out of Memory (OOM)

```bash
# Solution 1: Réduire batch size
--batch-size 2  # ou 1

# Solution 2: Utiliser modèle plus petit
--model llava-hf/llava-1.5-7b-hf  # au lieu de 13b

# Solution 3: Gradient accumulation (plus lent mais utilise moins de RAM)
--gradient-accumulation-steps 8
```

### Erreur: CUDA not available

```bash
# Vérifier CUDA
python3 -c "import torch; print(torch.cuda.is_available())"

# Si False, réinstaller PyTorch avec CUDA
pip uninstall torch torchvision
pip install torch torchvision --index-url https://download.pytorch.org/whl/cu118
```

### Modèle ne performe pas bien

1. **Ajouter plus de données** (minimum 200 images)
2. **Augmenter epochs** (essayer 20-30)
3. **Vérifier qualité des annotations**
4. **Utiliser modèle plus grand** (13B au lieu de 7B)

---

## 📚 Ressources

### Datasets Médicaux Publics

- **ChestX-ray14**: 112,000 rayons X thoraciques
- **MIMIC-CXR**: 377,000 rayons X + rapports
- **RSNA Pneumonia Detection**: Détection pneumonie
- **NIH Chest X-rays**: Dataset public NIH

**⚠️ IMPORTANT:** Vérifier licences avant utilisation!

### Modèles Recommandés

| Modèle | Taille | VRAM | Performance |
|--------|--------|------|-------------|
| LLaVA 7B | 7B params | 8GB | Bon |
| LLaVA 13B | 13B params | 16GB | Excellent |
| MedLLaVA | 7B params | 8GB | Optimisé médical |

---

## 🎯 Roadmap

- [ ] Support DICOM natif
- [ ] Détection automatique de région anatomique
- [ ] Comparaison temporelle (avant/après)
- [ ] Export PACS compatible
- [ ] Interface web pour annotation
- [ ] Validation par médecins (Human-in-the-loop)

---

**Questions?** Consultez la documentation complète ou contactez l'équipe de développement.

**Licence:** Propriétaire - Usage médical uniquement
**Version:** 1.0.0
**Dernière mise à jour:** 10 novembre 2025
