# Claude Code Automation Guide

Ce guide documente la configuration d'automatisation Claude Code pour le projet Online Booking System.

## Structure des fichiers

```
.claude/
├── scripts/
│   ├── auto-test-fix.sh      # Tests automatiques avec correction
│   ├── auto-lint-fix.sh      # Linting avec correction TypeScript
│   ├── auto-build.sh         # Build avec correction d'erreurs
│   ├── daily-review.sh       # Revue de code quotidienne
│   ├── pre-commit.sh         # Vérifications pré-commit
│   ├── translation-audit.sh  # Audit des traductions manquantes
│   └── translation-agent.sh  # Agent de traduction automatique
└── settings.json             # Configuration Claude
```

## Scripts d'automatisation

### 1. Auto Test & Fix

Exécute les tests et utilise Claude pour corriger automatiquement les échecs.

```bash
# Usage basique (3 tentatives par défaut)
.claude/scripts/auto-test-fix.sh

# Avec nombre de tentatives personnalisé
.claude/scripts/auto-test-fix.sh 5
```

**Fonctionnement:**
1. Lance `php artisan test`
2. Si échec, demande à Claude de corriger
3. Répète jusqu'à succès ou max tentatives

### 2. Auto Lint & Fix

Formate le code PHP et corrige les erreurs TypeScript.

```bash
.claude/scripts/auto-lint-fix.sh
```

**Actions:**
- Exécute `vendor/bin/pint --dirty` (PHP)
- Vérifie TypeScript avec `vue-tsc`
- Demande à Claude de corriger les erreurs de type

### 3. Auto Build

Build le projet avec correction automatique des erreurs.

```bash
# Usage basique (2 tentatives)
.claude/scripts/auto-build.sh

# Avec plus de tentatives
.claude/scripts/auto-build.sh 3
```

### 4. Daily Review

Génère un rapport de revue de code des commits récents.

```bash
# Revue du dernier jour
.claude/scripts/daily-review.sh

# Revue des 7 derniers jours
.claude/scripts/daily-review.sh 7

# Sortie JSON pour intégration CI
.claude/scripts/daily-review.sh 1 json
```

**Rapport inclut:**
- Résumé des changements
- Problèmes potentiels
- Préoccupations de sécurité
- Suggestions d'amélioration

### 5. Pre-commit

Vérifications complètes avant commit.

```bash
.claude/scripts/pre-commit.sh
```

**Vérifie:**
1. Formatage PHP (Pint)
2. Formatage JS/Vue
3. Erreurs TypeScript
4. Tests critiques

### 6. Translation Agent

Agent intelligent pour gérer les traductions FR/DE/EN.

```bash
# Audit - Trouver les traductions manquantes
.claude/scripts/translation-agent.sh audit

# Fix - Corriger les traductions manquantes
.claude/scripts/translation-agent.sh fix fr        # Français seulement
.claude/scripts/translation-agent.sh fix all       # Toutes les langues

# Full - Workflow complet (audit + fix + vérification)
.claude/scripts/translation-agent.sh full

# Compare - Comparer une clé dans toutes les langues
.claude/scripts/translation-agent.sh compare ui.buttons.save

# Search - Chercher un texte dans les traductions
.claude/scripts/translation-agent.sh search "Patient"
```

**Fonctionnalités:**
- Analyse des fichiers `lang/en/`, `lang/fr/`, `lang/de/`
- Détection des textes hardcodés dans les fichiers Vue
- Traduction automatique avec terminologie médicale appropriée
- Validation de la syntaxe PHP/JSON
- Rapport détaillé des clés manquantes

**Guidelines de traduction:**
- Français: vouvoiement (vous)
- Allemand: forme formelle (Sie)
- Terminologie médicale précise
- Ton professionnel et cohérent

## Utilisation avec Claude CLI

### Mode non-interactif

```bash
# Commande simple
claude -p "Analyser le code pour les failles de sécurité"

# Avec sortie JSON
claude -p "Compter les lignes de code" --output-format json

# Continuer une conversation
claude --continue -p "Maintenant optimiser les requêtes"
```

### Flags importants

| Flag | Description |
|------|-------------|
| `-p` / `--print` | Mode headless (non-interactif) |
| `--continue` | Reprendre dernière session |
| `--output-format json` | Sortie JSON parsable |
| `--max-turns N` | Limiter les itérations |
| `--dangerously-skip-permissions` | Sans confirmations |
| `--verbose` | Debug détaillé |

### Exemples pratiques

**Correction de bugs automatique:**
```bash
claude -p "Find and fix the bug in PatientController" \
  --max-turns 5 \
  --dangerously-skip-permissions
```

**Génération de tests:**
```bash
claude -p "Generate Pest tests for AppointmentService" \
  --output-format json
```

**Analyse de sécurité:**
```bash
claude -p "Audit this codebase for OWASP Top 10 vulnerabilities" \
  --max-turns 3
```

## Intégration GitHub Actions

### Workflow de base

```yaml
name: Claude Automation

on:
  push:
    branches: [main, develop]
  pull_request:
    branches: [main]

jobs:
  claude-review:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
        with:
          fetch-depth: 0

      - uses: anthropics/claude-code-action@v1
        with:
          anthropic_api_key: ${{ secrets.ANTHROPIC_API_KEY }}
          prompt: |
            Review this PR for:
            - Code quality
            - Security issues
            - Performance concerns
            - Laravel best practices
          claude_args: "--max-turns 3 --output-format json"
```

### Review automatique de PR

```yaml
name: PR Review

on:
  pull_request:
    types: [opened, synchronize]

jobs:
  review:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4

      - name: Get changed files
        id: files
        run: |
          echo "files=$(git diff --name-only ${{ github.event.pull_request.base.sha }} ${{ github.sha }} | tr '\n' ' ')" >> $GITHUB_OUTPUT

      - uses: anthropics/claude-code-action@v1
        with:
          anthropic_api_key: ${{ secrets.ANTHROPIC_API_KEY }}
          prompt: |
            Review these changed files: ${{ steps.files.outputs.files }}

            Focus on:
            1. Laravel 12 best practices
            2. Vue 3 Composition API patterns
            3. Security vulnerabilities
            4. Performance issues
```

### Tests automatiques avec correction

```yaml
name: Auto Fix Tests

on:
  workflow_dispatch:
  schedule:
    - cron: '0 6 * * *'  # Daily at 6 AM

jobs:
  auto-fix:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.4'

      - name: Install dependencies
        run: composer install

      - name: Run auto-fix
        run: |
          chmod +x .claude/scripts/auto-test-fix.sh
          .claude/scripts/auto-test-fix.sh 3
        env:
          ANTHROPIC_API_KEY: ${{ secrets.ANTHROPIC_API_KEY }}

      - name: Commit fixes
        if: success()
        run: |
          git config user.name "Claude Bot"
          git config user.email "claude@example.com"
          git add -A
          git diff --staged --quiet || git commit -m "fix: Auto-fix test failures"
          git push
```

## Configuration avancée

### Variables d'environnement

```bash
# .env ou export
export ANTHROPIC_API_KEY="sk-ant-..."
export CLAUDE_MAX_TURNS=5
export CLAUDE_OUTPUT_FORMAT=json
```

### Hooks personnalisés

Créez des scripts dans `.claude/hooks/` pour des événements spécifiques:

```bash
# .claude/hooks/SessionStart/init.sh
#!/bin/bash
echo "Session started at $(date)"
php artisan --version
npm --version
```

### Alias utiles

Ajoutez à votre `.bashrc` ou `.zshrc`:

```bash
# Claude automation aliases
alias ct='claude -p'
alias ctc='claude --continue -p'
alias ctest='.claude/scripts/auto-test-fix.sh'
alias clint='.claude/scripts/auto-lint-fix.sh'
alias cbuild='.claude/scripts/auto-build.sh'
alias creview='.claude/scripts/daily-review.sh'
```

## Bonnes pratiques

### Sécurité

1. **Ne jamais commiter** `ANTHROPIC_API_KEY`
2. **Utiliser des secrets GitHub** pour CI/CD
3. **Limiter `--max-turns`** pour contrôler les coûts
4. **Éviter `--dangerously-skip-permissions`** en production

### Performance

1. **Utiliser `--output-format json`** pour le parsing
2. **Définir des timeouts** dans les scripts
3. **Paralléliser** les tâches indépendantes
4. **Cacher les résultats** quand possible

### Fiabilité

1. **Toujours valider** les sorties de Claude
2. **Avoir des fallbacks** si Claude échoue
3. **Logger** toutes les automatisations
4. **Tester localement** avant CI/CD

## Dépannage

### Claude ne répond pas

```bash
# Vérifier la clé API
echo $ANTHROPIC_API_KEY

# Mode verbose
claude -p "test" --verbose
```

### Scripts échouent

```bash
# Vérifier les permissions
ls -la .claude/scripts/

# Exécuter avec debug
bash -x .claude/scripts/auto-test-fix.sh
```

### Timeout des builds

```bash
# Augmenter le timeout dans le script
timeout 300 npm run build  # 5 minutes
```

## Ressources

- [Claude Code Documentation](https://docs.anthropic.com/claude-code)
- [GitHub Actions](https://github.com/anthropics/claude-code-action)
- [API Reference](https://docs.anthropic.com/api)

---

**Dernière mise à jour:** 2025-11-20
