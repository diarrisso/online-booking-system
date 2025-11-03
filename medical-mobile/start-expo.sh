#!/bin/bash

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "🚀 Démarrage Expo pour mobile"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

# Obtenir l'IP WiFi Windows (avec port forwarding)
LOCAL_IP="192.168.2.155"

echo ""
echo "📱 Configuration:"
echo "   IP Locale: $LOCAL_IP"
echo "   API Backend: http://$LOCAL_IP:8002/api/mobile/v1"
echo "   Metro Bundler: http://$LOCAL_IP:8081"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""

# Tuer les anciens processus
fuser -k 8081/tcp 2>/dev/null
sleep 2

# Définir variables d'environnement
export REACT_NATIVE_PACKAGER_HOSTNAME=$LOCAL_IP

# Démarrer Expo
echo "🔄 Démarrage Expo..."
npx expo start --host lan

echo ""
echo "✅ Pour te connecter depuis ton téléphone:"
echo "   1. Ouvre Expo Go"
echo "   2. Scanne le QR code ci-dessus"
echo "   OU tape manuellement: exp://$LOCAL_IP:8081"
