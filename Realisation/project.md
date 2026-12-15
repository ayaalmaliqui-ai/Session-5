# Lost & Found

## 1. Présentation du projet

Lost & Found est une plateforme qui permet aux utilisateurs
de signaler des objets perdus ou trouvés et de faciliter
leur récupération.

## 2. Fonctionnalités

- Consulter les objets perdus.
- Consulter les objets trouvés.
- Afficher les détails des objets.
- Rechercher un objet.
- Afficher les statistiques.
- Gérer les catégories et les lieux.

## 3. MLD (Modèle Logique de Données)

### UTILISATEUR
- id_utilisateur (PK)
- nom
- email
- mot_de_passe
- telephone

### CATEGORIE
- id_categorie (PK)
- nom_categorie

### LIEU
- id_lieu (PK)
- nom_lieu

### OBJET
- id_objet (PK)
- titre
- description
- image
- statut
- date_declaration
- id_utilisateur (FK)
- id_categorie (FK)
- id_lieu (FK)

### MESSAGE
- id_message (PK)
- contenu
- date_envoi
- id_expediteur (FK)
- id_destinataire (FK)
- id_objet (FK)

### Relations
- UTILISATEUR (1,N) OBJET
- CATEGORIE (1,N) OBJET
- LIEU (1,N) OBJET
- UTILISATEUR (1,N) MESSAGE (expéditeur)
- UTILISATEUR (1,N) MESSAGE (destinataire)
- OBJET (1,N) MESSAGE

