# Gestion Criminel — BSN (Bureau de Sécurité Nationale)

Application web de gestion policière, créée en 2023 et reconstruite à partir du code d'origine.

- **Côté public** : actualités du BSN, avis de recherche **Wanted** et **dépôt de plainte** en ligne.
- **Côté agents** (espace protégé par mot de passe) : gestion de la **prison** (prisonniers, statut, casier judiciaire, photos), des **agents** (grade, département), des **informations** publiées sur le site et des **plaintes** reçues.

> Projet pédagogique : toutes les personnes présentes dans les données de démonstration sont fictives.

## Technologies (2023)

| Couche | Outil |
|---|---|
| Serveur | PHP 8 (procédural, PDO) |
| Base de données | MySQL 8.0 (InnoDB, utf8mb4) |
| Interface | HTML5, CSS3, Bootstrap 5.3, Font Awesome 6 |
| Interactions | jQuery 3.7 (recherche AJAX, aperçu des photos) |
| Déploiement | Apache (XAMPP / WAMP / Laragon) ou Docker |

## Pages principales

| Page | Adresse |
|---|---|
| Accueil + informations | `/` |
| Avis de recherche | `/index.php?page=wanted` |
| Dépôt de plainte | `/index.php?page=plainte` |
| Espace agents | `/admin/` |

## Installation

### Option 1 : lancement en un clic sous Windows (PHP et MySQL déjà installés)

```powershell
.\lancer.ps1
```

Le script démarre une instance MySQL propre au projet (dossier `.mysql`, port 3307), importe la base au premier lancement, puis ouvre le serveur PHP sur <http://localhost:8000>.

- `Ctrl+C` arrête le serveur web, puis `.\arreter.ps1` arrête MySQL.
- `.\lancer.ps1 -Reinitialiser` efface la base et remet les données de démonstration.

### Option 2 : XAMPP / WAMP / Laragon

1. Copiez le dossier dans `htdocs` (ou `www`).
2. Importez `database/policebase.sql` dans phpMyAdmin.
3. Si votre MySQL a un mot de passe, copiez `config/config.local.example.php` en `config/config.local.php` et renseignez-le.
4. Ouvrez <http://localhost/gestion-criminel/>.

### Option 3 : Docker

```powershell
docker compose up -d
```

Site : <http://localhost:8080>. phpMyAdmin : <http://localhost:8081> (root / root).

## Connexion à l'espace agents

| Identifiant | Mot de passe |
|---|---|
| `admin` | `admin123` |

Changez ce mot de passe avant toute mise en ligne. Pour générer un nouveau hash :

```powershell
php -r "echo password_hash('nouveau_mot_de_passe', PASSWORD_DEFAULT);"
```

puis mettez à jour la colonne `mot_de_passe` de la table `utilisateur`.

## Structure

```
gestion-criminel/
├── public/              ← seul dossier exposé sur le web
│   ├── index.php        site public (accueil, wanted, plainte, information)
│   ├── admin/           espace agents + recherche AJAX
│   ├── assets/          css, js, images (logo BSN en SVG)
│   └── uploads/         photos envoyées
├── src/                 logique PHP (connexion, contrôleurs, vues)
├── config/              paramètres de connexion
├── database/            policebase.sql (schéma + données de démo)
├── lancer.ps1 / arreter.ps1
└── Dockerfile / docker-compose.yml
```

## Modèle de données

`prisonnier` (statut : recherché / libre / en prison) · `casier` (crimes d'un prisonnier) · `agent` (→ `grade`, `departement`) · `plainte` · `information` · `utilisateur` · tables de référence `sexe`, `statut`.

## Améliorations par rapport à la version de 2023

- Requêtes préparées partout (la version d'origine était vulnérable aux injections SQL).
- Espace agents protégé par une connexion (mot de passe haché) et jetons CSRF sur tous les formulaires.
- Échappement de tout ce qui est affiché (protection XSS).
- Envoi de photos contrôlé (type réel du fichier, taille, nom aléatoire) ; les anciennes photos sont supprimées.
- Plusieurs crimes par prisonnier, recherche par nom / matricule / crime et filtre par statut.
- Modification et suppression des informations (désactivées dans l'original).
- Libellés (grade, département, statut) lus depuis la base au lieu d'être recopiés dans le code.
