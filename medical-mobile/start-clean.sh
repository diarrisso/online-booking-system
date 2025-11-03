#!/bin/bash

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "🚀 Démarrage Expo avec cache vidé"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "📱 API Backend: http://172.24.56.219:8002/api/mobile/v1"
echo "🌐 Laravel Web: http://172.24.56.219:8002"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""

# Tuer les anciens processus
fuser -k 8081/tcp 2>/dev/null
sleep 1

# Supprimer les caches
rm -rf .expo node_modules/.cache

# Démarrer Expo avec cache vidé
npx expo start --clear --tunnel

echo ""
echo "✅ Expo démarré avec cache vidé!"
echo "📱 Scanne le QR code avec Expo Go sur ton téléphone"
