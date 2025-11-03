# Claude Code Statusline - Rate Limits Display

Affiche les rate limites de Claude Code (session et hebdomadaire) dans une statusline personnalisée.

## 📁 Fichiers

- `statusline-command.sh` - Script principal d'affichage
- `update-rate-limits.sh` - Script pour mettre à jour les valeurs
- `.claude/statusline-config.json` - Configuration des limites

## 🚀 Utilisation

### Afficher les rate limites

```bash
./statusline-command.sh
```

Affiche:
- **Session**: Tokens utilisés/limite pour la session actuelle
- **Week**: Tokens utilisés/limite pour la semaine
- **Model**: Modèle Claude utilisé (ex: sonnet-4.5)
- **Repo**: Nom du dépôt et branche Git active
- **Style**: Style de sortie configuré

### Mettre à jour les valeurs

```bash
# Mettre à jour uniquement la session
./update-rate-limits.sh 30000

# Mettre à jour session + week
./update-rate-limits.sh 30000 175000

# Réinitialiser tous les compteurs
./update-rate-limits.sh reset
```

## 🎨 Indicateurs de couleur

- **Vert** (0-49%): Utilisation normale
- **Jaune** (50-79%): Attention, approche de la limite
- **Rouge** (80-100%): Limite presque atteinte

## ⚙️ Configuration

Modifiez `.claude/statusline-config.json` pour ajuster:

```json
{
  "rate_limits": {
    "session": {
      "limit": 200000,
      "used": 30048
    },
    "week": {
      "limit": 2000000,
      "used": 175000
    }
  },
  "model": "sonnet-4.5",
  "output_style": "full"
}
```

### Limites par plan Claude

| Plan | Tokens/Session | Tokens/Semaine |
|------|----------------|----------------|
| Free | 50,000 | 250,000 |
| Pro | 200,000 | 2,000,000 |
| Team | 500,000 | 5,000,000 |

## 🔗 Intégration avec Claude Code

Pour afficher automatiquement au démarrage, ajoutez à votre `.claude/hooks/session-start.sh`:

```bash
#!/bin/bash
./statusline-command.sh
```

## 📊 Exemple de sortie

```
╭─────────────────────────────────────────────────────────────────────────────╮
│ 📊 Rate Limits                                                              │
├─────────────────────────────────────────────────────────────────────────────┤
│   Session: 30048/200000 tokens (15%) → 169952 remaining     │
│   Week:    175000/2000000 tokens (8%) → 1825000 remaining  │
├─────────────────────────────────────────────────────────────────────────────┤
│ 🤖 Model: sonnet-4.5  |  📁 Repo: online-booking-system (main) ✓  |  📤 Style: full  │
╰─────────────────────────────────────────────────────────────────────────────╯
```

## 🛠️ Dépendances

- `bash` (requis)
- `jq` (optionnel, pour meilleure performance)
- `git` (optionnel, pour info repo)

Si `jq` n'est pas installé, le script utilisera une méthode de parsing alternative.

## 📝 Notes

- Les valeurs doivent être mises à jour manuellement après chaque session
- Consultez vos limites actuelles sur: https://console.anthropic.com/settings/limits
- Le script détecte automatiquement les changements Git non commités (●)

## 🔧 Dépannage

**Le script ne fonctionne pas:**
```bash
# Vérifiez les permissions
chmod +x statusline-command.sh update-rate-limits.sh

# Vérifiez la configuration
cat .claude/statusline-config.json
```

**Les couleurs ne s'affichent pas:**
- Assurez-vous que votre terminal supporte les codes ANSI
- Essayez un terminal moderne (iTerm2, Windows Terminal, etc.)

**Les valeurs ne se mettent pas à jour:**
```bash
# Installez jq pour un meilleur parsing JSON
sudo apt install jq  # Linux
brew install jq      # macOS
```
