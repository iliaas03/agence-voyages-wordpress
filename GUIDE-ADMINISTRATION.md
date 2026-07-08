# Guide d'administration du site — Agence de Voyages

Ce guide explique, étape par étape et sans jargon technique, comment gérer le contenu du site depuis le tableau de bord WordPress (`/wp-admin`). Il s'adresse à l'administrateur du site (non-développeur).

---

## 1. Se connecter au tableau de bord

Rendez-vous sur `https://votre-site.fr/wp-admin` et connectez-vous avec votre identifiant et mot de passe administrateur.

Le menu de gauche est votre point d'entrée pour tout gérer : Destinations, Articles (Actualités), Témoignages, Pages, Médias, Menus, Extensions.

---

## 2. Gérer les destinations

### Ajouter une destination

1. Dans le menu de gauche, cliquer sur **Destinations → Ajouter une destination**.
2. Renseigner :
   - **Titre** : le nom du séjour (ex. "Séjour à Santorin").
   - **Contenu** (grand bloc de texte) : la description complète de la destination, avec les blocs Gutenberg habituels (paragraphe, titre, liste...).
   - **Extrait** (dans la colonne de droite, à dérouler si besoin) : un court résumé affiché sur les cartes destinations.
   - **Image mise en avant** (bas de la colonne de droite) : l'image principale de la destination.
   - **Catégories de destination** (colonne de droite) : cocher Europe / Afrique / Asie / Amérique / Moyen-Orient.
   - **Informations sur la destination** (encart sous le contenu, ajouté par ACF) : Pays, Ville, Prix, Durée, Galerie photos.
3. Cliquer sur **Publier**.

### Modifier une destination

**Destinations → Toutes les destinations**, cliquer sur le titre de la destination à modifier, effectuer les changements, puis **Mettre à jour**.

### Supprimer une destination

Dans la liste **Destinations → Toutes les destinations**, survoler la ligne concernée puis cliquer sur **Corbeille**. Pour une suppression définitive, aller dans la Corbeille et cliquer sur **Supprimer définitivement**.

### Gérer les catégories de destination

**Destinations → Catégories de destination** (sous-menu) permet d'ajouter, renommer ou supprimer une catégorie (Europe, Afrique, Asie, Amérique, Moyen-Orient, ou toute nouvelle catégorie).

---

## 3. Publier des actualités

Les actualités utilisent les **Articles** natifs de WordPress.

1. **Articles → Ajouter un article**.
2. Renseigner le titre, le contenu (via Gutenberg), une image mise en avant et une catégorie (Conseils voyage, Bons plans, Vie de l'agence, ou une nouvelle catégorie créée depuis **Articles → Catégories**).
3. Cliquer sur **Publier**.

Les 3 derniers articles apparaissent automatiquement sur la page d'accueil, et tous les articles sont listés (avec pagination) sur la page **Actualités**.

Pour modifier ou supprimer un article, procéder comme pour les destinations (**Articles → Tous les articles**).

---

## 4. Gérer les témoignages

1. **Témoignages → Ajouter un témoignage**.
2. **Titre** : le nom du client (ex. "Sophie Martin").
3. **Contenu** : le texte de l'avis client.
4. **Image mise en avant** : la photo/avatar du client (optionnel).
5. Renseigner dans l'encart ACF : **Ville du client** et **Note** (de 1 à 5).
6. **Publier**.

Les témoignages apparaissent automatiquement dans le carrousel de la page d'accueil et dans la grille de la page **Témoignages**.

---

## 5. Gérer les pages

**Pages → Toutes les pages** permet de modifier le contenu des pages existantes (Accueil, À propos, Contact, Témoignages, Actualités) avec l'éditeur Gutenberg : ajout de titres, paragraphes, images, colonnes, listes, etc.

Pour créer une nouvelle page : **Pages → Ajouter**, rédiger le contenu, puis **Publier**. Pensez à l'ajouter au menu si nécessaire (voir section 7).

---

## 6. Gérer les images et médias

**Médias → Bibliothèque** centralise toutes les images du site. Vous pouvez :
- **Ajouter** de nouveaux fichiers (glisser-déposer ou bouton "Ajouter un fichier").
- **Modifier** le titre, le texte alternatif (important pour le référencement) et la description d'une image.
- **Supprimer** une image inutilisée.

Les images utilisées comme "image mise en avant" ou dans la "galerie photos" d'une destination proviennent toutes de cette bibliothèque.

---

## 7. Gérer les menus

**Apparence → Menus** :
- Sélectionner le **"Menu principal"** dans la liste déroulante en haut.
- Ajouter des pages, articles ou liens personnalisés depuis la colonne de gauche, puis cliquer sur **Ajouter au menu**.
- Réorganiser les éléments par glisser-déposer.
- Vérifier en bas de page que la case **"Menu principal"** est bien cochée dans "Emplacements du menu" (c'est ce qui affiche le menu en haut du site).
- Cliquer sur **Enregistrer le menu**.

---

## 8. Répondre aux demandes de contact

Les messages envoyés depuis le formulaire de contact (page Contact et formulaire rapide de l'accueil) sont gérés par le plugin **Contact Form 7** :

- Par défaut, chaque message envoyé déclenche un **email automatique** vers l'adresse configurée dans **Contact → [nom du formulaire] → onglet "Messagerie"**. C'est cette adresse qu'il faut surveiller pour répondre aux demandes.
- Pour modifier les champs du formulaire ou l'adresse de réception : **Contact → Formulaire de contact**, onglet **Formulaire** (champs) ou **Messagerie** (destinataire, objet de l'email).
- Champs déjà configurés : **nom**, **email**, **sujet**, **message**.

> Conseil : installer en complément le plugin gratuit **Flamingo** (des mêmes auteurs que Contact Form 7) pour conserver un historique des messages reçus directement dans l'administration WordPress, même en cas de souci d'envoi d'email.

---

## 9. Gérer les widgets

**Apparence → Widgets** : la zone **"Pied de page - Colonne 1"** permet d'ajouter des blocs (texte, liste de liens, réseaux sociaux...) qui s'afficheront dans le pied de page du site.

---

## 10. Bonnes pratiques SEO (avec Yoast SEO)

Pour chaque page, article ou destination, un encart **Yoast SEO** apparaît sous le contenu :
- **Titre SEO** : le titre affiché dans Google (idéalement différent du titre de la page, avec des mots-clés).
- **Méta description** : le court résumé affiché sous le titre dans les résultats de recherche.
- Le voyant vert/orange/rouge donne des indications d'amélioration automatiques.

---

## 11. Récapitulatif des rôles

| Action | Où ? |
|---|---|
| Ajouter/modifier/supprimer une destination | Destinations |
| Gérer les catégories de destination | Destinations → Catégories de destination |
| Publier une actualité | Articles → Ajouter |
| Ajouter un témoignage client | Témoignages → Ajouter |
| Modifier une page (Accueil, À propos...) | Pages → Toutes les pages |
| Gérer les images | Médias → Bibliothèque |
| Modifier le menu du site | Apparence → Menus |
| Consulter/répondre aux messages de contact | Contact (Contact Form 7) + boîte email |
| Modifier le pied de page | Apparence → Widgets |
| Optimiser le référencement | Encart Yoast SEO sur chaque contenu |

Avec ce fonctionnement, l'administrateur n'a besoin d'aucune connaissance en code : tout se pilote depuis le tableau de bord WordPress.
