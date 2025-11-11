#!/bin/bash

echo "🧪 Test de connexion à Ollama..."

# Récupérer l'URL depuis .env
OLLAMA_URL=$(grep OLLAMA_URL .env | cut -d '=' -f2)

if [ -z "$OLLAMA_URL" ]; then
    OLLAMA_URL="http://localhost:11434"
fi

echo "URL: $OLLAMA_URL"

# Test 1: Vérifier que Ollama répond
echo -e "\n1️⃣ Test de connectivité..."
if curl -s "$OLLAMA_URL/api/version" > /dev/null; then
    echo "✅ Ollama est accessible"
else
    echo "❌ Ollama ne répond pas"
    exit 1
fi

# Test 2: Lister les modèles disponibles
echo -e "\n2️⃣ Modèles installés:"
curl -s "$OLLAMA_URL/api/tags" | jq -r '.models[].name'

# Test 3: Test d'inférence simple
echo -e "\n3️⃣ Test d'inférence (prompt médical simple)..."
curl -s "$OLLAMA_URL/api/generate" -d '{
  "model": "llama3:70b",
  "prompt": "Donne en 2 lignes maximum: Quels sont les symptômes principaux du diabète de type 2?",
  "stream": false
}' | jq -r '.response'

echo -e "\n✅ Test terminé!"
