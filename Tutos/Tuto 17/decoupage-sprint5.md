
# Découpage du Sprint S5

## Mission globale

Créer une page PHP modulaire qui charge une liste d’articles stockée dans un tableau et l’affiche proprement dans la page d’accueil.

## Plan de travail découpé

| Étape | Action | Fichier cible | Condition de validation |
|---|---|---|---|
| 1 | Déclarer le tableau `$articles` contenant 3 articles. | `data/articles.php` | Le fichier contient un tableau `$articles` avec 3 articles valides. |
| 2 | Écrire une fonction PHP qui formate un article et retourne son HTML. | `includes/functions.php` | La fonction reçoit un article en paramètre et retourne un HTML propre. |
| 3 | Inclure les fichiers nécessaires et afficher les articles avec une boucle `foreach`. | `index.php` | La boucle parcourt les 3 articles sans erreur de syntaxe. |
| 4 | Tester et vérifier l'affichage des articles dans le navigateur. | Navigateur Web | Les 3 articles apparaissent correctement avec leur titre et leur résumé, sans erreur PHP. |

## Vérification finale

La dernière étape est consacrée à la recette visuelle et au test dans le navigateur.

Les 3 articles doivent être affichés correctement, avec leurs titres et résumés, sans message d'erreur PHP.
