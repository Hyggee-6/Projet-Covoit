# Covoit'ISEN

Serveur pour projet Git & Framework : 10.30.58.52
Mdp : fsZp8o8HGfW4pWNzH4zu

Application de covoiturage pour les étudiants de l'ISEN.

---

## L'équipe
   Membre | Compte GitLab |
 |--------|---------------|
 | Ian TORNIER | i_tornie |
 | Nathan DECHARGE | n_dechar |
 | Gabriel THUET | g_thuet |
 | Baptiste LECHAT | b_lechat |


## Le projet

Covoit'ISEN est une plateforme de covoiturage dédiée aux étudiants de l'ISEN. Elle permet de proposer, trouver et réserver des trajets entre le domicile et l'école, ainsi qu'entre les différents campus.

### Fonctionnalités

- **Indispensable**
  - Inscription et authentification des utilisateurs (étudiants ISEN)
  - Création et publication d'annonces de trajet (conducteur)
  - Recherche et filtrage des trajets disponibles (passager)
  - Réservation de places dans un trajet

- **Souhaitable**
  - Notifications pour les nouveaux messages et réservations
  - Historique des trajets effectués

- **Bonus**
  - Intégration avec l'emploi du temps ISEN
  - Carte interactive pour visualiser les trajets

---

## Lancer l'application

```bash
# Cloner le dépôt
git clone git@gitlab.com:votre-groupe/covoit-isen.git

# Se placer dans le projet
cd covoit-isen

# Installer les dépendances
composer install

# Configurer l'application (copier le fichier d'exemple)
cp config/app_local.example.php config/app_local.php

# Configurer la base de données dans config/app_local.php
# (modifier les paramètres de connexion)

# Créer la base de données et les tables
sqlite3 database/covoit_bdd.sqlite < database/covoit_bdd.sql

# Lancer le serveur de développement
bin/cake server

# L'application est accessible à l'adresse : http://localhost:8765

#Figma terminé : https://www.figma.com/design/FGOpNOLRD4UDdjn64y3XAK/Untitled?node-id=0-1&t=UCdxk2UqgoLzNgbH-1
