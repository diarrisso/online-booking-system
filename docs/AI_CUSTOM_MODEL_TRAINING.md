# Guide : Entraîner Votre Propre Modèle IA Médical

## TODO Complet - Étape par Étape

### Phase 1 : Préparation (2-3 mois)

- [ ] **1.1 Collecter les données**
  - [ ] Exporter les radiographies depuis votre système (minimum 1000 images)
  - [ ] Organiser par catégorie (normal, pneumonie, fracture, etc.)
  - [ ] Obtenir les diagnostics confirmés par les médecins
  - [ ] Anonymiser les données patients (retirer noms, dates, etc.)

- [ ] **1.2 Annoter les images**
  - [ ] Utiliser un outil d'annotation (LabelImg, CVAT, ou Roboflow)
  - [ ] Faire valider par 2+ médecins (consensus)
  - [ ] Créer un fichier CSV : `image_path, diagnostic, confidence, medecin_id`

- [ ] **1.3 Préparer l'environnement**
  ```bash
  # Créer environnement Python
  python3 -m venv venv_ai
  source venv_ai/bin/activate

  # Installer dépendances
  pip install tensorflow keras numpy pandas scikit-learn pillow
  ```

- [ ] **1.4 Structurer les données**
  ```
  data/
  ├── train/           (80% des images)
  │   ├── normal/
  │   ├── pneumonia/
  │   └── fracture/
  ├── validation/      (10%)
  └── test/            (10%)
  ```

---

### Phase 2 : Entraînement du Modèle (1-2 semaines)

- [ ] **2.1 Créer le script d'entraînement**
  ```python
  # scripts/ai/train_model.py
  import tensorflow as tf
  from tensorflow.keras.applications import ResNet50
  from tensorflow.keras.preprocessing.image import ImageDataGenerator

  # Transfer Learning - utiliser modèle pré-entraîné
  base_model = ResNet50(weights='imagenet', include_top=False, input_shape=(224, 224, 3))

  # Ajouter couches personnalisées
  model = tf.keras.Sequential([
      base_model,
      tf.keras.layers.GlobalAveragePooling2D(),
      tf.keras.layers.Dense(256, activation='relu'),
      tf.keras.layers.Dropout(0.5),
      tf.keras.layers.Dense(3, activation='softmax')  # 3 classes
  ])

  model.compile(optimizer='adam', loss='categorical_crossentropy', metrics=['accuracy'])

  # Entraîner
  train_datagen = ImageDataGenerator(rescale=1./255, rotation_range=20, zoom_range=0.2)
  train_generator = train_datagen.flow_from_directory('data/train', target_size=(224, 224))

  model.fit(train_generator, epochs=50, validation_data=val_generator)
  model.save('models/chest_xray_classifier_v1.h5')
  ```

- [ ] **2.2 Entraîner le modèle**
  ```bash
  python scripts/ai/train_model.py
  # Durée : 2-8 heures selon GPU
  ```

- [ ] **2.3 Évaluer la performance**
  - [ ] Accuracy > 85%
  - [ ] Sensibilité (rappel) pour chaque pathologie
  - [ ] Matrice de confusion
  - [ ] Valider avec médecins sur cas réels

---

### Phase 3 : Intégration avec Laravel (1 semaine)

- [ ] **3.1 Créer le script d'analyse**
  ```python
  # scripts/ai/analyze_image.py
  #!/usr/bin/env python3
  import argparse
  import json
  import tensorflow as tf
  from PIL import Image
  import numpy as np

  def main():
      parser = argparse.ArgumentParser()
      parser.add_argument('--image', required=True)
      parser.add_argument('--type', required=True)
      parser.add_argument('--context', default='{}')
      args = parser.parse_args()

      # Charger modèle
      model = tf.keras.models.load_model('models/chest_xray_classifier_v1.h5')

      # Préparer image
      img = Image.open(args.image).resize((224, 224))
      img_array = np.array(img) / 255.0
      img_array = np.expand_dims(img_array, axis=0)

      # Prédiction
      predictions = model.predict(img_array)[0]
      classes = ['normal', 'pneumonia', 'fracture']

      # Résultat structuré
      result = {
          'success': True,
          'urgency_level': 'urgent' if predictions[1] > 0.7 else 'routine',
          'confidence_score': float(max(predictions) * 100),
          'findings': [f"Analyse automatique de {args.type}"],
          'diagnosis_suggestions': [
              {'diagnosis': classes[i], 'probability': float(predictions[i] * 100)}
              for i in range(len(classes))
          ],
          'treatment_recommendations': [],
          'limitations': 'Modèle entraîné sur données locales. Validation médicale requise.'
      }

      print(json.dumps(result))

  if __name__ == '__main__':
      main()
  ```

- [ ] **3.2 Configurer Laravel**
  ```bash
  # .env
  AI_IMAGE_PROVIDER=python
  PYTHON_BINARY=/path/to/venv_ai/bin/python3
  AI_PYTHON_SCRIPT=/path/to/scripts/ai/analyze_image.py
  ```

- [ ] **3.3 Tester l'intégration**
  ```bash
  php artisan tinker
  >>> $agent = app(\App\Services\AI\MedicalAIAgent::class);
  >>> $result = $agent->analyzeMedicalImage('/path/to/test.jpg', 'xray');
  ```

---

### Phase 4 : Déploiement Production (1-2 semaines)

- [ ] **4.1 Optimisation**
  - [ ] Convertir en TensorFlow Lite (plus rapide)
  - [ ] Tester sur GPU dédié
  - [ ] Benchmark : < 5 secondes par image

- [ ] **4.2 Monitoring**
  - [ ] Logger toutes les prédictions
  - [ ] Alerter si confidence < 60%
  - [ ] Feedback médecins sur erreurs

- [ ] **4.3 Amélioration continue**
  - [ ] Collecter nouveaux cas
  - [ ] Ré-entraîner chaque 6 mois
  - [ ] Versionner les modèles (v1, v2, etc.)

---

## Ressources Nécessaires

### Matériel
- **GPU** : NVIDIA RTX 3080+ (ou Google Colab gratuit pour entraînement)
- **RAM** : 32GB minimum
- **Stockage** : 500GB+ pour images

### Compétences
- Python intermédiaire
- Bases de Machine Learning
- Ou embaucher un Data Scientist (3-6 mois de contrat)

### Budget Estimé
- **Option 1** : Interne - 0€ (mais votre temps)
- **Option 2** : Freelance ML - 5,000-15,000€
- **Option 3** : Entreprise spécialisée - 20,000-50,000€

---

## Alternative : Fine-tuning Ollama

Si vous ne voulez pas créer from scratch, vous pouvez **fine-tuner un modèle Ollama** :

```bash
# Créer fichier d'entraînement
# modelfile
FROM llava:13b

# Ajouter vos exemples
SYSTEM """Tu es un radiologue expert.
Voici des exemples de diagnostics corrects de notre cabinet:
- Image type X avec opacité basale = pneumonie probable
- Image type Y avec trait de fracture = fracture confirmée
"""
```

C'est plus simple mais moins précis qu'un modèle custom.

---

## Prochaine Étape Recommandée

1. **Maintenant** : Utilisez Ollama (fonctionne immédiatement)
2. **Dans 6 mois** : Collectez 1000+ images annotées
3. **Dans 1 an** : Entraînez votre premier modèle custom

**Commencez par collecter les données**, c'est l'étape la plus longue !
