# SchoolPrepar - Plateforme de Gestion d'Orientation Scolaire

![Symfony](https://img.shields.io/badge/Symfony-6.4-purple)
![PHP](https://img.shields.io/badge/PHP-8.1-blue)
![License](https://img.shields.io/badge/Licence-MIT-green)

## Description

SchoolPrepar est une plateforme de gestion et d'orientation scolaire développée avec Symfony. Elle permet de consulter les filières, établissements, rendez-vous pour orientation, événements et conseils.

Réalisation: TP Développement Web (Symfony MVC).

## Fonctionnalités

- **Accueil**: Page d'accueil, À propos, Contact.
- **Filières**: Liste (/filieres), Détail (/filieres/{id}).
- **Établissements**: Liste (/etablissements), Détail (/etablissements/{id}).
- **Rendez-vous**: Liste (/rendezvous), Réserver (/rendezvous/reserver).
- **Conseillers, Événements, Admin**: Pages dédiées.

## Architecture MVC

```
schoolprepar/
├── src/Controller/     # Home, Filiere, Etablissement, RendezVous, etc.
├── templates/          # Twig views: home/, filiere/, etc.
├── config/            # Symfony config
├── assets/            # JS/CSS/Stimulus
└── docs/              # Diagrammes (à créer)
```

## Routes Principales

| Route | Controller | Action |
|-------|------------|--------|
| `/` | HomeController | index |
| `/about` | HomeController | about |
| `/contact` | HomeController | contact |
| `/filieres` | FiliereController | index |
| `/filieres/{id}` | FiliereController | show |
| `/etablissements` | EtablissementController | index |
| `/etablissements/{id}` | EtablissementController | show |
| `/rendezvous` | RendezVousController | index |
| `/rendezvous/reserver` | RendezVousController | create |

## Prérequis

- PHP 8.1+
- Composer
- Symfony CLI (optional)

## Installation & Lancement

1. Cloner:
   ```
   git clone <repo-url> .
   cd schoolprepar0
   ```

2. Dépendances:
   ```
   composer install
   ```

3. Env (DB si needed):
   ```
   cp .env .env.local
   ```

4. Base Doctrine (si entités):
   ```
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

5. Serveur dev:
   ```
   symfony server:start --no-tls
   ```
   Ouvrir: http://localhost:8000

## Diagrammes

Voir `docs/`:
- `diagramme_mvc.pdf`: Architecture MVC.
- `diagramme_classes.pdf`: Modèle entités (Filiere, Etablissement, etc.).

## Auteurs

- MOUZOU Kabana Esserewa Alexandre (GL, 2025-2026)
- Cours: IT232 - Développement Web II

## Licence

Travail académique. MIT pour code.

© 2026 SchoolPrepar
