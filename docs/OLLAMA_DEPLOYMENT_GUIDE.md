# Guide de Déploiement Ollama - IA Médicale 100% RGPD

Ce guide explique comment installer et configurer Ollama pour l'assistant médical IA de votre application, en respectant à 100% le RGPD.

## 📋 Table des Matières

- [Pourquoi Ollama?](#pourquoi-ollama)
- [Installation Développement](#installation-développement)
- [Installation Production](#installation-production)
- [Configuration Laravel](#configuration-laravel)
- [Tests et Validation](#tests-et-validation)
- [Monitoring et Maintenance](#monitoring-et-maintenance)
- [Troubleshooting](#troubleshooting)

---

## 🔒 Pourquoi Ollama?

### Avantages pour un Cabinet Médical

✅ **100% RGPD Compliant**
- Les données médicales ne quittent JAMAIS votre serveur
- Pas de transfert vers USA (OpenAI) ou autres pays
- Audit trail complet
- Conformité HDS (Hébergement Données de Santé)

✅ **Gratuit et Open Source**
- Pas de coûts d'API (0€/mois vs 200-500€/mois pour GPT-4)
- Modèles open source (Llama 3, Mistral, etc.)
- Pas de limites de requêtes

✅ **Performances**
- Latence faible (même réseau local)
- Pas de dépendance internet
- Disponibilité 24/7

❌ **Inconvénients**
- Nécessite du matériel puissant (64GB RAM pour Llama 3 70B)
- Installation et maintenance technique
- Qualité légèrement inférieure aux modèles cloud (GPT-4, Claude)

---

## 🛠️ Installation Développement

### Prérequis

- **OS**: Linux (Ubuntu/Debian), macOS, Windows WSL
- **RAM**: 16GB minimum (8GB pour modèles légers)
- **Espace disque**: 50GB (pour les modèles)

### Installation sur WSL/Ubuntu

```bash
# 1. Installer Ollama
curl -fsSL https://ollama.com/install.sh | sh

# 2. Vérifier l'installation
ollama --version

# 3. Démarrer le serveur (terminal 1)
ollama serve

# 4. Dans un autre terminal, télécharger les modèles
ollama pull llama3:8b          # Modèle rapide (8GB RAM)
ollama pull llama3:70b         # Modèle puissant (40GB RAM)
ollama pull medllama2          # Spécialisé médical (8GB RAM)

# 5. Lister les modèles installés
ollama list

# 6. Tester un modèle
ollama run llama3:8b "Quels sont les symptômes du diabète?"
```

### Configuration Laravel Développement

Fichier `.env`:
```bash
AI_ENABLED=true
AI_PROVIDER=ollama
AI_MODEL=llama3:8b
OLLAMA_URL=http://localhost:11434
OLLAMA_TIMEOUT=120
```

### Test de Connexion

```bash
# Lancer le script de test
./test_ollama.sh
```

---

## 🚀 Installation Production

### Option 1: Même Serveur (Simple) ⭐ Recommandé pour débuter

**Architecture:**
```
┌─────────────────────────────────────┐
│   Serveur Production (1 serveur)   │
│                                     │
│  ┌──────────┐      ┌────────────┐  │
│  │  Laravel │◄────►│   Ollama   │  │
│  │  (web)   │      │ :11434     │  │
│  └──────────┘      └────────────┘  │
│                                     │
│  RAM: 64GB minimum                  │
│  CPU: 16 cores recommandé           │
│  Disque: 100GB SSD                  │
└─────────────────────────────────────┘
```

**Installation:**

```bash
# 1. Installer Ollama
curl -fsSL https://ollama.com/install.sh | sh

# 2. Configurer comme service systemd
sudo systemctl enable ollama
sudo systemctl start ollama
sudo systemctl status ollama

# 3. Télécharger le modèle recommandé
ollama pull llama3:70b

# 4. Vérifier que ça fonctionne
curl http://localhost:11434/api/version
```

**Configuration Laravel (.env production):**
```bash
AI_ENABLED=true
AI_PROVIDER=ollama
AI_MODEL=llama3:70b
OLLAMA_URL=http://localhost:11434
OLLAMA_TIMEOUT=120
```

**Avantages:**
- ✅ Configuration simple
- ✅ Pas de latence réseau
- ✅ 100% RGPD

**Inconvénients:**
- ❌ Serveur web doit avoir 64GB RAM
- ❌ Pas scalable

---

### Option 2: Serveur IA Dédié (Scalable) ⭐⭐ Recommandé pour production

**Architecture:**
```
┌──────────────┐         ┌──────────────────┐
│  Laravel 1   │         │  Serveur IA      │
│  (8GB RAM)   │◄───┐    │                  │
└──────────────┘    │    │  Ollama :11434   │
                    │    │                  │
┌──────────────┐    ├───►│  64GB RAM        │
│  Laravel 2   │◄───┘    │  16 cores CPU    │
│  (8GB RAM)   │  LAN    │  GPU optionnel   │
└──────────────┘ interne └──────────────────┘
```

**Installation sur le serveur IA:**

```bash
# 1. Installer Ollama
curl -fsSL https://ollama.com/install.sh | sh

# 2. Configurer pour écouter sur le réseau interne
sudo mkdir -p /etc/systemd/system/ollama.service.d
sudo tee /etc/systemd/system/ollama.service.d/override.conf > /dev/null <<EOF
[Service]
Environment="OLLAMA_HOST=0.0.0.0:11434"
EOF

# 3. Redémarrer
sudo systemctl daemon-reload
sudo systemctl restart ollama

# 4. Télécharger les modèles
ollama pull llama3:70b

# 5. Vérifier
curl http://localhost:11434/api/version
```

**Sécurité Firewall (CRITIQUE!):**

```bash
# Sur le serveur IA
# Supposons que vos serveurs Laravel ont les IPs:
# - 192.168.1.100 (Laravel 1)
# - 192.168.1.101 (Laravel 2)

# Autoriser UNIQUEMENT ces serveurs
sudo ufw allow from 192.168.1.100 to any port 11434
sudo ufw allow from 192.168.1.101 to any port 11434

# BLOQUER tous les autres accès
sudo ufw deny 11434

# Activer le firewall
sudo ufw enable
```

**Configuration Laravel (.env production):**
```bash
AI_ENABLED=true
AI_PROVIDER=ollama
AI_MODEL=llama3:70b
OLLAMA_URL=http://192.168.1.50:11434  # IP privée du serveur IA
OLLAMA_TIMEOUT=120
```

**Test de connectivité depuis Laravel:**
```bash
# Sur le serveur Laravel
curl http://192.168.1.50:11434/api/version
```

**Avantages:**
- ✅ Serveurs web légers (8GB RAM suffisent)
- ✅ Scalable horizontalement (plusieurs serveurs web)
- ✅ Isolation des ressources
- ✅ 100% RGPD (réseau privé)

**Inconvénients:**
- ❌ Coût d'un serveur supplémentaire
- ❌ Configuration réseau plus complexe

---

### Option 3: Cloud GPU (Haute Performance) - Avec Précautions RGPD

**Architecture:**
```
┌──────────────┐         ┌────────────────────┐
│   Laravel    │         │  Hetzner GPU       │
│   (France)   │◄───────►│  (Allemagne)       │
│              │  VPN    │                    │
│              │ WireGuard│  Ollama + GPU     │
│              │ crypté  │  RTX 4090         │
└──────────────┘         └────────────────────┘
```

**⚠️ IMPORTANT RGPD:**
- ✅ Utilisez UNIQUEMENT des fournisseurs EU: Hetzner (DE), OVH (FR), Scaleway (FR)
- ❌ JAMAIS AWS, GCP, Azure (datacenters USA)
- ✅ Obligatoire: VPN privé crypté (WireGuard/Tailscale)

**Fournisseurs GPU RGPD-Compliant:**

| Fournisseur | GPU | Prix/mois | Localisation |
|-------------|-----|-----------|--------------|
| Hetzner Cloud | RTX 4000 | ~€150 | Allemagne 🇩🇪 |
| OVH Public Cloud | Tesla V100 | ~€200 | France 🇫🇷 |
| Scaleway | NVIDIA L4 | ~€180 | France 🇫🇷 |

**Installation avec VPN WireGuard:**

Sur le serveur GPU (Hetzner):
```bash
# 1. Installer Ollama
curl -fsSL https://ollama.com/install.sh | sh

# 2. Télécharger modèle avec support GPU
ollama pull llama3:70b

# 3. Installer WireGuard
sudo apt update
sudo apt install wireguard

# 4. Configurer WireGuard (générer clés)
wg genkey | tee privatekey | wg pubkey > publickey

# 5. Configuration /etc/wireguard/wg0.conf
sudo tee /etc/wireguard/wg0.conf > /dev/null <<EOF
[Interface]
Address = 10.0.0.1/24
ListenPort = 51820
PrivateKey = <SERVEUR_PRIVATE_KEY>

[Peer]
PublicKey = <LARAVEL_PUBLIC_KEY>
AllowedIPs = 10.0.0.2/32
EOF

# 6. Démarrer WireGuard
sudo systemctl enable wg-quick@wg0
sudo systemctl start wg-quick@wg0

# 7. Configurer Ollama pour écouter sur VPN
sudo tee /etc/systemd/system/ollama.service.d/override.conf > /dev/null <<EOF
[Service]
Environment="OLLAMA_HOST=10.0.0.1:11434"
EOF

sudo systemctl daemon-reload
sudo systemctl restart ollama
```

Sur le serveur Laravel:
```bash
# 1. Installer WireGuard
sudo apt install wireguard

# 2. Configuration /etc/wireguard/wg0.conf
sudo tee /etc/wireguard/wg0.conf > /dev/null <<EOF
[Interface]
Address = 10.0.0.2/24
PrivateKey = <LARAVEL_PRIVATE_KEY>

[Peer]
PublicKey = <SERVEUR_PUBLIC_KEY>
Endpoint = <HETZNER_PUBLIC_IP>:51820
AllowedIPs = 10.0.0.1/32
PersistentKeepalive = 25
EOF

# 3. Démarrer WireGuard
sudo systemctl enable wg-quick@wg0
sudo systemctl start wg-quick@wg0

# 4. Tester la connexion VPN
ping 10.0.0.1
curl http://10.0.0.1:11434/api/version
```

**Configuration Laravel (.env):**
```bash
AI_ENABLED=true
AI_PROVIDER=ollama
AI_MODEL=llama3:70b
OLLAMA_URL=http://10.0.0.1:11434  # IP VPN privée
OLLAMA_TIMEOUT=120
```

**Avantages:**
- ✅ Performance GPU (5-10x plus rapide)
- ✅ Coût raisonnable (~€150-200/mois)
- ✅ Scalable
- ✅ RGPD si EU + VPN

**Inconvénients:**
- ❌ Configuration VPN complexe
- ❌ Coût mensuel récurrent
- ❌ Dépendance réseau internet

---

## 💾 Exigences Matériel par Modèle

| Modèle | RAM Min | RAM Recommandé | GPU | Tokens/sec (CPU) | Tokens/sec (GPU) | Qualité |
|--------|---------|----------------|-----|------------------|------------------|---------|
| `llama3:8b` | 8GB | 16GB | Optionnel | 15-20 | 80-100 | ⭐⭐⭐ |
| `llama3:70b` | 40GB | 64GB | Recommandé | 3-5 | 40-60 | ⭐⭐⭐⭐⭐ |
| `mistral:latest` | 8GB | 16GB | Optionnel | 18-25 | 90-120 | ⭐⭐⭐⭐ |
| `mixtral:8x7b` | 32GB | 48GB | Recommandé | 8-12 | 50-70 | ⭐⭐⭐⭐ |
| `medllama2` | 8GB | 16GB | Optionnel | 15-20 | 80-100 | ⭐⭐⭐ (médical) |

**Recommandations:**

- **Cabinet < 50 patients/jour**: `llama3:8b` (16GB RAM, pas de GPU)
- **Cabinet 50-200 patients/jour**: `llama3:70b` (64GB RAM, GPU optionnel)
- **Clinique > 200 patients/jour**: `llama3:70b` + GPU RTX 4090

---

## ⚙️ Configuration Laravel

### Fichier `config/ai.php`

Déjà configuré dans votre application:
```php
'provider' => env('AI_PROVIDER', 'ollama'),
'model' => env('AI_MODEL', 'llama3:70b'),

'ollama' => [
    'url' => env('OLLAMA_URL', 'http://localhost:11434'),
    'timeout' => env('OLLAMA_TIMEOUT', 120),
],
```

### Variables d'Environnement

**Développement (.env):**
```bash
AI_ENABLED=true
AI_PROVIDER=ollama
AI_MODEL=llama3:8b
OLLAMA_URL=http://localhost:11434
OLLAMA_TIMEOUT=120
```

**Production (.env):**
```bash
AI_ENABLED=true
AI_PROVIDER=ollama
AI_MODEL=llama3:70b
OLLAMA_URL=http://192.168.1.50:11434  # Ou 10.0.0.1 si VPN
OLLAMA_TIMEOUT=180  # Plus long pour modèles lourds
```

### Interface Admin

L'interface admin est déjà configurée dans:
- **Route**: `/admin/settings` (onglet "IA")
- **Composant**: `resources/js/pages/Admin/Settings/Unified.vue`

Vous pouvez changer le provider et le modèle sans toucher au code!

---

## 🧪 Tests et Validation

### Script de Test Automatique

Utilisez le script fourni:
```bash
./test_ollama.sh
```

### Test Manuel avec curl

```bash
# Test 1: Version
curl http://localhost:11434/api/version

# Test 2: Modèles disponibles
curl http://localhost:11434/api/tags | jq

# Test 3: Génération simple
curl http://localhost:11434/api/generate -d '{
  "model": "llama3:70b",
  "prompt": "Quels sont les symptômes du diabète de type 2?",
  "stream": false
}' | jq -r '.response'
```

### Test Depuis Laravel

Créez un test Pest:

```php
// tests/Feature/OllamaConnectionTest.php
it('connects to ollama successfully', function () {
    $agent = new MedicalAIAgent();

    $result = $agent->suggestDiagnostic(
        'Patient de 55 ans, soif excessive, fatigue, perte de poids'
    );

    expect($result)->toBeArray()
        ->and($result)->toHaveKeys(['diagnostics_differentiels', 'examens_recommandes']);
});
```

Lancez le test:
```bash
php artisan test --filter=OllamaConnectionTest
```

---

## 📊 Monitoring et Maintenance

### Monitoring Ollama

**Service Status:**
```bash
sudo systemctl status ollama
```

**Logs:**
```bash
# Logs en temps réel
sudo journalctl -u ollama -f

# Logs des 100 dernières lignes
sudo journalctl -u ollama -n 100
```

**Ressources système:**
```bash
# RAM utilisée par Ollama
ps aux | grep ollama | awk '{print $4"%", $11}'

# Statistiques complètes
htop  # Puis chercher 'ollama'
```

### Monitoring Laravel

Surveillez dans les logs Laravel (`storage/logs/laravel.log`):
```
[2024-10-22 14:23:45] local.ERROR: AI API call failed {"provider":"ollama","error":"Connection timeout"}
```

Ajoutez un healthcheck dans votre application:
```php
// routes/web.php
Route::get('/health/ollama', function () {
    try {
        $response = Http::timeout(5)->get(config('ai.ollama.url') . '/api/version');

        return response()->json([
            'status' => 'healthy',
            'version' => $response->json('version'),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'unhealthy',
            'error' => $e->getMessage(),
        ], 503);
    }
});
```

### Maintenance Régulière

**Nettoyage modèles inutilisés:**
```bash
# Lister les modèles
ollama list

# Supprimer un modèle
ollama rm medllama2

# Télécharger une nouvelle version
ollama pull llama3:70b
```

**Mise à jour Ollama:**
```bash
curl -fsSL https://ollama.com/install.sh | sh
sudo systemctl restart ollama
```

---

## 🔧 Troubleshooting

### Problème 1: "Connection refused"

**Symptôme:**
```
AI API call failed: Connection refused (http://localhost:11434)
```

**Solutions:**
```bash
# Vérifier que Ollama tourne
sudo systemctl status ollama

# Si pas démarré
sudo systemctl start ollama

# Vérifier le port
sudo netstat -tlnp | grep 11434

# Tester manuellement
curl http://localhost:11434/api/version
```

---

### Problème 2: "Model not found"

**Symptôme:**
```
AI API call failed: model "llama3:70b" not found
```

**Solutions:**
```bash
# Lister les modèles installés
ollama list

# Télécharger le modèle manquant
ollama pull llama3:70b

# Vérifier dans Laravel (.env)
AI_MODEL=llama3:70b  # Doit correspondre exactement
```

---

### Problème 3: Lenteur / Timeout

**Symptôme:**
```
AI API call failed: Timeout after 120 seconds
```

**Solutions:**

1. **Augmenter le timeout** (`.env`):
```bash
OLLAMA_TIMEOUT=300  # 5 minutes
```

2. **Utiliser un modèle plus léger**:
```bash
AI_MODEL=llama3:8b  # Au lieu de llama3:70b
```

3. **Ajouter un GPU** (voir section GPU)

4. **Vérifier la RAM disponible**:
```bash
free -h
```

Si < 40GB disponible pour llama3:70b, le système swap et ralentit considérablement.

---

### Problème 4: "Out of memory"

**Symptôme:**
```bash
# Dans journalctl
OOM killer terminated ollama process
```

**Solutions:**

1. **Utiliser un modèle plus léger**:
```bash
ollama pull llama3:8b  # Au lieu de llama3:70b
```

2. **Augmenter la RAM du serveur** (cloud):
```bash
# Exemple Hetzner
hcloud server-type-change server-name cx51 --upgrade-disk
```

3. **Activer le swap** (temporaire, ralentit):
```bash
sudo fallocate -l 32G /swapfile
sudo chmod 600 /swapfile
sudo mkswap /swapfile
sudo swapon /swapfile
```

---

### Problème 5: Firewall bloque la connexion

**Symptôme:**
```
Connection timeout (serveur distant)
```

**Solutions:**

```bash
# Vérifier le firewall (serveur IA)
sudo ufw status

# Autoriser le serveur Laravel
sudo ufw allow from 192.168.1.100 to any port 11434

# Tester depuis Laravel
curl -v http://192.168.1.50:11434/api/version
```

---

## 🔐 Conformité RGPD

### Checklist RGPD pour Ollama

✅ **Localisation des données**
- [ ] Serveur hébergé en UE (France, Allemagne, etc.)
- [ ] Pas de transfert vers pays tiers (USA, etc.)
- [ ] Documentation de l'hébergement (contrat HDS si besoin)

✅ **Sécurité**
- [ ] Firewall configuré (accès restreint)
- [ ] Logs d'accès activés
- [ ] Chiffrement en transit (HTTPS/VPN)
- [ ] Chiffrement au repos (disque chiffré)

✅ **Traçabilité**
- [ ] Logs des requêtes IA conservés
- [ ] Identifiant utilisateur dans les logs
- [ ] Retention policy définie (ex: 6 mois)

✅ **Transparence**
- [ ] Patients informés de l'usage IA
- [ ] Consentement explicite si nécessaire
- [ ] Politique de confidentialité mise à jour

### Documentation à Préparer

1. **Registre des traitements** (RGPD Article 30):
```
Traitement: Analyse médicale assistée par IA
Base légale: Intérêt légitime + consentement
Données: Notes médicales, symptômes, antécédents
Durée conservation: 10 ans (dossier médical)
Destinataires: Médecins du cabinet uniquement
Mesures sécurité: IA locale, pas de cloud externe
```

2. **AIPD** (Analyse d'Impact - si données sensibles):
Ollama = risque FAIBLE car données locales, mais documenter quand même.

3. **DPA** (si sous-traitant):
Si vous utilisez un hébergeur externe (Hetzner/OVH), signez une DPA (Data Processing Agreement).

---

## 📞 Support

### Ressources Officielles
- **Ollama**: https://github.com/ollama/ollama
- **Documentation**: https://github.com/ollama/ollama/blob/main/docs/api.md
- **Discord**: https://discord.gg/ollama

### Support Laravel/Application
- Vérifiez d'abord: `storage/logs/laravel.log`
- Healthcheck: `curl http://your-app.com/health/ollama`
- Tests: `php artisan test --filter=Ollama`

---

**Dernière mise à jour:** 2025-10-22
**Version:** 1.0
**Auteur:** Système de Gestion Cabinet Médical
