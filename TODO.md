# TODO — TP Préparation Examen (Décembre 2026)

## Identification du groupe

| Champ | Valeur |
|---|---|
| Étudiant 1 : nom, prénom |RAKOTOHARINAIVO  iriantsoa princis prudence |
| Étudiant 1 : numéro étudiant | ETU004653 |
| Étudiant 1 : user Git | princis iriantsoa|
| Étudiant 2 : nom, prénom | RAKOTONIRINA KANTO Jean Simeo|
| Étudiant 2 : numéro étudiant | ETU004801 |
| Étudiant 2 : user Git | jeansimeo |
| SGBD choisi (MySQL ou PostgreSQL) | SQLite |
| Lien du dépôt Git |https://github.com/princis-iriantsoa/TD-ecommerce-etudiant.git |
| Date de dernière mise à jour | 15/12/2026|



## plan de marche  les fait pour le moment sont 2.0 jusque a 2.4 
| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Étape 0 : installation FlightPHP, layout, header, footer, `page()` | ETU004653 | Fait | |
| [x] | Étape 1 : strucuture verification | ETU004801 | |  |
| [x] | Étape 2 : point d entre public/index  | ETU004801 | | |
| [x] | Étape 3 : layout| ETU004653 | | |
| [x] | Étape 4 : separation heder footer contenue | ETU004653 | | |
| [x] | Étape 5 : modification produit | ETU004801 | | |
| [x] | Étape 6 : verification chemin  assets/css/  | ETU004801 | | |
| [x] | Étape 7 : products.html (liste) et single-product.html | ETU004801 | | |
| [x] | Étape 7 : chemin comme /assets/css/bootstrap.min.css| ETU004653 | |  |
| [x] | verification  | ETU004653 + ETU004801 | | |



## 3.1 – Gestion des catégories

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [x] | Créer la table `categorie` dans SQLite | ETU004801 | À faire | |
| [x] | Insérer les catégories initiales | ETU004801 | À faire | Men's, Women's, Kid's |
| [x] | Créer le modèle `categorie.php` | ETU004801 | À faire | |
| [x] | Développer la fonction `liste_categories()` | ETU004801 | À faire | Récupération depuis SQLite |
| [x] | Charger le modèle dans `public/index.php` | ETU004653 | À faire | |
| [x] | Modifier la fonction `page()` dans `helpers.php` | ETU004653 | À faire | Transmettre les catégories |
| [x] | Modifier le menu dans `header.php` | ETU004653 | À faire | Affichage avec `foreach` |

