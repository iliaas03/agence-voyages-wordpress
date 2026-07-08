# Site Web d'une Agence de Voyages — Projet WordPress

**Étudiant :** Ilias AL ACHOURI
**Type de projet :** Projet universitaire — Site vitrine sous WordPress (CMS)
**Langue du site :** Français

---

## 1. Présentation du projet

Ce projet consiste à réaliser le site web complet d'une **agence de voyages** en utilisant **WordPress comme CMS**, avec un thème sur mesure ("Agence Voyages"), l'éditeur **Gutenberg** pour la rédaction de contenu, **Bootstrap 5** pour la mise en page responsive, et des **plugins gratuits** pour les fonctionnalités courantes (formulaire de contact, champs personnalisés, SEO...).

L'administrateur gère l'intégralité du contenu (destinations, actualités, témoignages, pages, médias, menus) depuis le tableau de bord WordPress, sans avoir besoin de toucher au code.

---

## 2. Technologies utilisées

| Techno | Usage |
|---|---|
| WordPress | CMS principal |
| PHP | Thème sur mesure (templates, logique) |
| HTML5 / CSS3 | Structure et mise en forme |
| JavaScript (vanilla) | Interactions front-end (retour en haut, menu mobile...) |
| Bootstrap 5 (CDN) | Grille responsive, navbar, carrousel |
| Bootstrap Icons (CDN) | Icônes |
| Google Fonts — Poppins | Typographie moderne |

Aucun développement complexe : uniquement des fonctionnalités classiques de WordPress (Custom Post Types, taxonomies, menus, widgets, boucles `WP_Query`).

---

## 3. Arborescence du projet

```
CMS - Iliass AL ACHOURI/
├── README.md                        <- ce fichier
├── GUIDE-ADMINISTRATION.md          <- guide de gestion du contenu (pour l'administrateur)
├── demarrer-le-site.bat             <- lance le site local en un double-clic (voir section 6.0)
└── wordpress/                       <- installation WordPress complète et fonctionnelle
    ├── wp-admin/, wp-includes/...   <- cœur de WordPress (téléchargé depuis wordpress.org, non modifié)
    ├── wp-config.php                <- configuration de connexion à la base "agence_voyages"
    └── wp-content/
        ├── plugins/                 <- dossier des extensions (vide par défaut, voir section 5)
        └── themes/
            └── agence-voyages/              <- thème WordPress sur mesure (tout le code écrit pour ce projet)
                ├── style.css                <- en-tête du thème + tout le CSS personnalisé
                ├── functions.php            <- point d'entrée, charge les modules /inc
                ├── header.php               <- <head> + navigation principale
                ├── footer.php               <- pied de page
                ├── front-page.php           <- page d'accueil (bannière + sections dynamiques)
                ├── home.php                 <- page "Actualités" (liste des articles)
                ├── page.php                 <- template générique des pages (ex. À propos)
                ├── page-contact.php         <- template de la page Contact
                ├── page-temoignages.php     <- template de la page Témoignages
                ├── single.php               <- article d'actualité
                ├── single-destination.php   <- fiche détaillée d'une destination
                ├── archive-destination.php  <- liste de toutes les destinations
                ├── taxonomy-categorie_destination.php <- destinations filtrées par catégorie
                ├── search.php               <- résultats de recherche
                ├── 404.php                  <- page d'erreur 404
                ├── index.php                <- gabarit de secours (obligatoire WordPress)
                ├── inc/
                │   ├── theme-setup.php      <- supports, menus, images, scripts/styles, widgets
                │   ├── template-tags.php    <- fonctions d'aide (prix, étoiles, fil d'ariane...)
                │   ├── cpt-destinations.php <- Custom Post Type "Destinations" + taxonomie
                │   ├── cpt-temoignages.php  <- Custom Post Type "Témoignages"
                │   ├── acf-fields.php       <- déclaration des champs personnalisés (ACF)
                │   └── demo-content.php     <- générateur de contenu de démonstration
                ├── template-parts/
                │   ├── card-destination.php <- carte d'affichage d'une destination
                │   ├── card-actualite.php   <- carte d'affichage d'un article
                │   └── testimonial-item.php <- bloc d'affichage d'un témoignage
                └── assets/
                    └── js/
                        └── custom.js        <- interactions JavaScript du thème
```

> Le dossier `wordpress/` ne contient que le **thème**. Le cœur de WordPress (`wp-admin`, `wp-includes`, etc.) doit être téléchargé séparément depuis [wordpress.org](https://wordpress.org/download/) — voir la procédure d'installation ci-dessous.

---

## 4. Le thème "Agence Voyages"

Thème WordPress **classique** (non "block theme"), pensé pour être simple à comprendre et à maintenir :

- **CSS** : toutes les couleurs et espacements sont centralisés en haut de `style.css` sous forme de variables CSS (`--av-bleu`, `--av-turquoise`, `--av-blanc`...).
- **Palette** : bleu (`#0a3d62`), blanc (`#ffffff`), turquoise (`#17c3b2`).
- **Typographie** : Poppins (Google Fonts).
- **Responsive** : grille Bootstrap 5 (`col-lg-`, `col-md-`...) + media queries dans `style.css`.
- **Icônes** : Bootstrap Icons (`<i class="bi bi-...">`).
- Aucun page builder (pas d'Elementor) : tout le contenu éditorial passe par **Gutenberg** (blocs natifs : paragraphe, titre, liste, colonnes, shortcode...).

### Custom Post Types

| CPT | Slug | Description |
|---|---|---|
| Destinations | `destination` | Voyages proposés par l'agence. Archive publique `/destinations/`. |
| Témoignages | `temoignage` | Avis clients. Non publics (pas de page individuelle), affichés via des requêtes sur l'accueil et la page Témoignages. |

### Taxonomie

- **Catégorie de destination** (`categorie_destination`) : Europe, Afrique, Asie, Amérique, Moyen-Orient. Hiérarchique, comme les catégories d'articles.

### Champs personnalisés (ACF)

Déclarés en PHP dans `inc/acf-fields.php` via `acf_add_local_field_group()` (aucun réglage manuel à refaire dans l'admin, les champs apparaissent automatiquement dès qu'ACF est actif) :

**Groupe "Informations sur la destination"** (post type `destination`) :
- `pays` (texte)
- `ville` (texte)
- `prix` (nombre, affiché avec le suffixe €)
- `duree` (texte, ex. "7 jours / 6 nuits")
- `galerie_photos` (galerie d'images)

**Groupe "Informations sur le client"** (post type `temoignage`) :
- `nom_client` (texte)
- `ville_client` (texte)
- `note` (nombre, de 1 à 5)
- `destination_liee` (relation optionnelle vers une destination)

> Le thème reste fonctionnel même sans ACF actif : la fonction `av_champ()` (`inc/template-tags.php`) utilise `get_field()` si ACF est présent, sinon elle bascule automatiquement sur `get_post_meta()`. ACF apporte simplement une interface d'édition plus confortable dans l'administration.

### Générateur de contenu de démonstration

Le thème ajoute une page **Outils → Contenu de démonstration** dans l'administration. Un clic sur le bouton crée automatiquement :

- 5 catégories de destination,
- 8 destinations (avec image, pays, ville, prix, durée),
- 5 actualités réparties dans 3 catégories,
- 6 témoignages clients (avec note et avatar),
- les pages Accueil / À propos / Contact / Témoignages / Actualités,
- le menu principal, assigné à l'emplacement correspondant,
- les réglages de lecture (page d'accueil statique + page des articles).

L'outil est **idempotent** : il ne recrée pas de contenu s'il en détecte déjà (aucun doublon en cas de clics multiples). Les images sont téléchargées depuis des services de placeholders libres (`picsum.photos`, `i.pravatar.cc`) — le serveur doit donc avoir un accès Internet sortant lors de l'exécution. Il est recommandé de retirer cette page d'administration (ou de désactiver `inc/demo-content.php`) une fois le vrai contenu de l'agence saisi.

---

## 5. Liste des plugins utilisés (gratuits uniquement)

| Plugin | Rôle |
|---|---|
| **Contact Form 7** | Formulaire de contact (page Contact + formulaire rapide sur l'accueil) |
| **Custom Post Type UI** *(optionnel)* | Alternative visuelle aux CPT déjà déclarés en PHP dans le thème — utile pour vérifier/ajuster la configuration depuis l'admin |
| **Advanced Custom Fields (version gratuite)** | Interface d'édition des champs personnalisés (pays, ville, prix, durée, galerie, note client...) |
| **Yoast SEO** | Optimisation SEO de base (titres, méta-descriptions, sitemap XML) |
| **Smush** | Compression et optimisation des images |
| **LiteSpeed Cache** *(ou WP Super Cache selon l'hébergeur)* | Mise en cache et optimisation des performances |

Aucun plugin premium n'est utilisé. Elementor Pro n'est pas utilisé — tout le contenu passe par Gutenberg et le thème sur mesure.

---

## 6. Installation

> **Ce projet est livré déjà installé et fonctionnel.** WordPress a été téléchargé, installé, configuré avec une base de données locale (Laragon/MySQL), et le contenu de démonstration a été généré (voir section 6.3 pour le démarrer immédiatement). La procédure d'installation complète ci-dessous reste documentée pour pouvoir redéployer le projet sur un autre serveur/hébergement.

### 6.0. Démarrer le site déjà installé (le plus rapide)

1. S'assurer que **MySQL est démarré** (via Laragon : bouton "Démarrer tout", ou juste le service MySQL).
2. Double-cliquer sur **`demarrer-le-site.bat`** à la racine du projet (ou exécuter la commande qu'il contient : `php -S localhost:8090 -t wordpress`).
3. Ouvrir un navigateur sur **http://localhost:8090/** pour voir le site public, ou **http://localhost:8090/wp-admin/** pour l'administration.

**Identifiants administrateur :**

| Champ | Valeur |
|---|---|
| URL admin | http://localhost:8090/wp-admin/ |
| Utilisateur | `admin` |
| Mot de passe | `AgenceVoyages2026!` |
| Base de données | `agence_voyages` (utilisateur MySQL `root`, sans mot de passe — configuration Laragon par défaut) |

> ⚠️ **Sécurité :** ces identifiants sont volontairement simples pour un usage local/pédagogique. **Changez le mot de passe administrateur** (Utilisateurs → Profil) avant toute mise en ligne publique du site, et générez de nouvelles clés secrètes dans `wordpress/wp-config.php` (section `AUTH_KEY` et suivantes, via [le générateur officiel](https://api.wordpress.org/secret-key/1.1/salt/)).

Le contenu de démonstration (8 destinations, 5 actualités, 6 témoignages, pages, menu) a déjà été généré via **Outils → Contenu de démonstration**. Les identifiants de connexion à la base et les clés de sécurité sont définis dans `wordpress/wp-config.php`.

**Plugins :** aucun plugin n'est installé par défaut dans cet environnement de test (afin de ne livrer que du code sous licence libre téléchargeable séparément). Le formulaire de contact affichera donc le shortcode `[contact-form-7 ...]` en texte brut tant que le plugin **Contact Form 7** n'a pas été installé et activé — voir section 6.2, étape 6.

### 6.1. Pré-requis (pour une réinstallation sur un autre serveur)

- Un serveur avec PHP ≥ 7.4 et MySQL/MariaDB (en local : [WAMP](https://www.wampserver.com/), [Laragon](https://laragon.org/) ou [XAMPP](https://www.apachefriends.org/) sous Windows).
- Un accès Internet (pour les polices Google Fonts, les icônes Bootstrap, les scripts CDN et le générateur de contenu de démonstration).

### 6.2. Étapes

1. **Télécharger WordPress** depuis [https://fr.wordpress.org/download/](https://fr.wordpress.org/download/) et extraire son contenu dans `CMS - Iliass AL ACHOURI/wordpress/` (en fusionnant avec le dossier `wp-content` déjà présent, qui contient le thème).
2. **Créer une base de données** MySQL (ex. `agence_voyages`) via phpMyAdmin ou la ligne de commande.
3. **Copier `wp-config-sample.php` en `wp-config.php`** et renseigner le nom de la base, l'utilisateur et le mot de passe MySQL.
4. **Lancer l'installation** en ouvrant `http://localhost/CMS - Iliass AL ACHOURI/wordpress/` dans le navigateur et suivre l'assistant (titre du site, identifiants administrateur, langue → choisir **Français**).
5. Se connecter à l'administration (`/wp-admin`) puis aller dans **Apparence → Thèmes** et **activer le thème "Agence Voyages"**.
6. Installer et activer les plugins listés au point 5, via **Extensions → Ajouter** (recherche par nom).
7. Dans **Contact Form 7**, créer un formulaire intitulé exactement **"Formulaire de contact"** avec les champs : nom, email, sujet, message (voir le guide d'administration pour le détail).
8. Aller dans **Outils → Contenu de démonstration** et cliquer sur **"Générer le contenu de démonstration"** pour peupler automatiquement le site (destinations, actualités, témoignages, pages, menu).
9. Vérifier dans **Réglages → Lecture** que la page "Accueil" est bien définie comme page d'accueil statique et "Actualités" comme page des articles (fait automatiquement par l'étape 8).
10. Vérifier dans **Apparence → Menus** que le "Menu principal" est bien assigné à l'emplacement "Menu principal".

Le site est alors immédiatement consultable avec un jeu de données réaliste, prêt à être adapté avec le contenu réel de l'agence.

---

## 7. Livrables

- [x] Arborescence complète du projet WordPress (thème + documentation)
- [x] Liste des plugins utilisés (voir section 5)
- [x] Explications d'installation (voir section 6)
- [x] Thème sur mesure "Agence Voyages" (thème complet, pas de thème enfant nécessaire puisqu'il ne dérive d'aucun thème existant)
- [x] Fichiers personnalisés : `functions.php`, templates PHP, `style.css`, `assets/js/custom.js`
- [x] Custom Post Types : Destinations, Témoignages (+ taxonomie Catégorie de destination)
- [x] Champs personnalisés ACF : pays, ville, prix, durée, galerie photos, nom/ville/note client
- [x] Menus : Menu principal (Accueil, Destinations, Actualités, À propos, Contact)
- [x] Widgets : zone de widgets pied de page (`footer-1`)
- [x] Guide d'administration du contenu (voir `GUIDE-ADMINISTRATION.md`)
- [x] Site testé sur une véritable installation WordPress locale (PHP 8.1 + MySQL 8, via Laragon) : installation, activation du thème, permaliens, génération du contenu de démonstration et navigation sur toutes les pages vérifiées sans erreur ni avertissement PHP

---

## 8. Crédits

Projet réalisé par **Ilias AL ACHOURI** dans le cadre d'un projet universitaire utilisant WordPress comme CMS.
