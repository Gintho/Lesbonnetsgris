# Les Bonnets Gris

## Thème

Le site utilise **Inspiro Blocks** (WPZoom), un thème de blocs (Full Site Editing) personnalisé pour l'association. Le thème sur-mesure précédent a été abandonné (historique conservé dans les branches/tags git antérieurs : `refactor/administrabilite-20260708`, `feature/blocs-timeline-membres`, etc.) au profit de ce thème tiers, personnalisable directement via l'éditeur de site WordPress (Site Editor).

- `templates/` — modèles de page (HTML de blocs)
- `parts/` — parties de gabarit (header, footer, sidebar...)
- `patterns/` — compositions de blocs réutilisables (PHP, enregistrées comme motifs)
- `theme.json` — palette de couleurs, typographie, espacements (reconstruit — voir note ci-dessous)
- `functions.php`, `inc/` — code PHP du thème (chargement des polices, styles de blocs, plugins recommandés)

⚠️ **Note sur `theme.json` et `style.css`** : l'export du thème depuis le Site Editor WordPress n'a pas inclus ces deux fichiers (limite constatée de l'outil d'export, pas une erreur de manipulation). `style.css` a été reconstitué à l'identique à partir du fichier original. `theme.json` a été **reconstruit** à partir des données de palette/typographie récupérées via l'API WordPress.com (`site-editor-context`) et des propriétés CSS personnalisées détectées dans `style.css` — fonctionnel mais pas garanti pixel-parfait par rapport à l'original WPZoom. Ajustez les couleurs/polices exactes dans le Site Editor (Styles globaux) si besoin.

## Stack technique

- **CMS**: WordPress.com (plan Business/Commerce, site *Atomic*)
  - Staging (préproduction officielle) : `staging-e7b0-lesbonnetsgris.wpcomstaging.com`
  - Production : pas encore créée
  - ⚠️ Un autre site `lesbonnetsgris.wpcomstaging.com` existe aussi sur le compte mais n'est plus utilisé comme préprod — ne pas y connecter GitHub Deployments.
- **Versioning**: GitHub — [Gintho/Lesbonnetsgris](https://github.com/Gintho/Lesbonnetsgris)
- **Lint PHP**: Composer + WPCS (`composer lint` / `composer lint:fix`), ruleset `WordPress-Core`
- **Toolchain blocs**: `@wordpress/scripts` en place (`package.json`) mais **non utilisée actuellement** — Inspiro Blocks n'a pas de bloc Gutenberg sur-mesure, uniquement des blocs cœur + motifs (`patterns/`). Prête si un futur bloc custom est nécessaire.
- **CI**: GitHub Actions (`.github/workflows/lint.yml`) — exécute `composer lint` sur chaque PR vers `staging`/`main`
- **Déploiement**: GitHub Deployments (natif WordPress.com) — push déployé automatiquement sur staging

## Déploiement automatique GitHub → WordPress (staging)

Le code du thème vit **à la racine du dépôt**, comme avec le thème précédent — le connecteur GitHub Deployments de ce site copie tout le contenu du dépôt tel quel vers le répertoire configuré côté WordPress.

⚠️ **Action requise** : le répertoire de destination du déploiement WordPress.com pointait vers `/wp-content/themes/bonnets-gris` (ancien thème). Il faut le repointer vers `/wp-content/themes/inspiro-blocks` :

1. Admin du site de staging → `Hébergement` (Hosting Configuration) → **Déploiements**
2. Modifier le répertoire de destination du dépôt connecté : `/wp-content/themes/inspiro-blocks`
3. Vérifier que la branche suivie est bien celle que vous fusionnez (`staging` ou `main` selon votre choix)

Référence officielle : [Deploy from GitHub to WordPress.com](https://wordpress.com/support/github-deployments/)

## Connexion Claude Code ↔ WordPress (staging)

Le dépôt déclare le serveur MCP officiel de WordPress.com dans `.mcp.json`. Voir les sections précédentes de l'historique du projet pour l'activation (Réglages → Général → AI tools sur le site de staging, puis `/mcp` côté Claude Code pour l'autorisation OAuth).

## Liens

- Dépôt GitHub : https://github.com/Gintho/Lesbonnetsgris
- Documentation Inspiro Blocks (WPZoom) : https://www.wpzoom.com/documentation/inspiro-blocks/
