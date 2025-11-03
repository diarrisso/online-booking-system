# 🚀 Quick Start - Claude Code Statusline

## Installation en 30 secondes

```bash
./install-statusline.sh
```

## Commandes essentielles

```bash
# 1️⃣ Afficher les rate limites
./statusline-command.sh

# 2️⃣ Mettre à jour (exemple: 50k session, 200k week)
./update-rate-limits.sh 50000 200000

# 3️⃣ Réinitialiser les compteurs
./update-rate-limits.sh reset

# 4️⃣ Monitoring en temps réel (refresh toutes les 5 secondes)
./watch-rate-limits.sh 5
```

## Avec les alias (après installation)

```bash
rate                  # Afficher
rate-update 50000     # Mettre à jour session
rate-reset            # Réinitialiser
rate-watch            # Monitorer
rate-help             # Aide complète
```

## Configuration manuelle

Éditez `.claude/statusline-config.json`:

```json
{
  "rate_limits": {
    "session": {
      "limit": 200000,
      "used": 39592
    },
    "week": {
      "limit": 2000000,
      "used": 185000
    }
  },
  "model": "sonnet-4.5",
  "output_style": "full"
}
```

## Limites par plan Claude

| Plan | Session | Week |
|------|---------|------|
| Free | 50k | 250k |
| Pro | 200k | 2M |
| Team | 500k | 5M |

## Affichage automatique

Le hook `.claude/hooks/session-start.sh` affiche automatiquement les rate limites à chaque démarrage de Claude Code.

## Indicateurs de couleur

- 🟢 **Vert** (0-49%): Utilisation normale
- 🟡 **Jaune** (50-79%): Attention, limite approche
- 🔴 **Rouge** (80-100%): Limite presque atteinte

## Exemple de sortie

```
╭─────────────────────────────────────────────────────────────────────────────╮
│ 📊 Rate Limits                                                              │
├─────────────────────────────────────────────────────────────────────────────┤
│   Session: 39,592/200,000 tokens (19%) → 160,408 remaining     │
│   Week:    185,000/2,000,000 tokens (9%) → 1,815,000 remaining  │
├─────────────────────────────────────────────────────────────────────────────┤
│ 🤖 Model: sonnet-4.5  |  📁 Repo: online-booking-system (main) ✓  |  📤 Style: full  │
╰─────────────────────────────────────────────────────────────────────────────╯
```

## Dépannage rapide

**Les scripts ne s'exécutent pas:**
```bash
chmod +x *.sh .claude/hooks/*.sh
```

**jq non installé (optionnel mais recommandé):**
```bash
# Linux
sudo apt install jq

# macOS
brew install jq
```

## Documentation complète

Voir `STATUSLINE_README.md` pour la documentation complète.
