# GESTION DE COLIS

Application web PHP/MySQL pour gérer le suivi des colis d'une entreprise de livraison.

## Fonctionnalités

✅ **Ajouter un colis** — Enregistrement automatique avec numéro unique  
✅ **Afficher tous les colis** — Liste avec recherche temps réel (DataTables)  
✅ **Rechercher un colis** — Filtrage automatique pendant la saisie  
✅ **Modifier les étapes** — Suivi des colis à travers 5 étapes  
✅ **Historique complet** — Traçabilité de tous les changements d'étape  
✅ **Tableau de bord** — Statistiques en temps réel  

## Étapes d'un colis

Un colis passe obligatoirement dans cet ordre :
1. **Enregistré** — Colis créé dans le système
2. **Pris en charge** — Colis pris en charge par la livraison
3. **En transit** — Colis en cours de transport
4. **Arrivé à destination** — Colis arrivé à son point de destination
5. **Livré** — Colis livré au client (état final, modification interdite)

## Installation

### Prérequis
- XAMPP (Apache + MySQL + PHP)
- phpMyAdmin

### Étapes

1. **Placer le projet dans** `C:\xampp\htdocs\exam2\`

2. **Créer la base de données** dans phpMyAdmin :
   ```sql
   CREATE DATABASE suivi_colis CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Créer les tables** :
   ```sql
   USE suivi_colis;
   
   CREATE TABLE colis (
       id INT AUTO_INCREMENT PRIMARY KEY,
       numero_suivi VARCHAR(50) UNIQUE,
       client VARCHAR(100),
       telephone VARCHAR(20),
       description TEXT,
       statut VARCHAR(100),
       date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   
   CREATE TABLE suivi_colis (
       id INT AUTO_INCREMENT PRIMARY KEY,
       id_colis INT NOT NULL,
       ancien_statut VARCHAR(100),
       nouveau_statut VARCHAR(100),
       date_heure DATETIME DEFAULT CURRENT_TIMESTAMP,
       FOREIGN KEY (id_colis) REFERENCES colis(id) ON DELETE CASCADE
   );
   ```

4. **Accéder à l'application** :
   - Démarrer Apache et MySQL dans XAMPP
   - Aller à `http://localhost/exam2/suivi_colis/`

## Structure du projet

```
exam2/
└── suivi_colis/
    ├── index.php              (Tableau de bord avec statistiques)
    ├── colis.php              (Gestion des colis - ajout et liste)
    ├── suivi.php              (Détail du colis et changement d'étape)
    └── config/
        └── connexion.php      (Configuration BD)
```

## Utilisation

### Tableau de bord
- Affiche le nombre de colis : Livrés, En Transit, Arrivés
- Lien vers la gestion des colis

### Gestion des colis
- **Ajouter** : Formulaire pour créer un nouveau colis
- **Rechercher** : Filtre en temps réel (DataTables)
- **Détail** : Voir le suivi complet du colis

### Suivi d'un colis
- **Informations** : Numéro, client, statut actuel
- **Changer l'étape** : Dropdown avec les étapes disponibles
- **Historique** : Tous les changements d'étape avec dates

## Technologies

- **Backend** : PHP 7+ avec PDO
- **Base de données** : MySQL
- **Frontend** : Bootstrap 5, jQuery, DataTables
- **Architecture** : Procédural simple, requêtes préparées

## Auteur

Développé selon les spécifications du projet exam2.

---

**Prêt à être rendu au prof ! 🚀**
