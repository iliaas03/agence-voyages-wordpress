<?php
/**
 * Générateur de contenu de démonstration.
 *
 * Ajoute une page "Outils > Contenu de démonstration" permettant à
 * l'administrateur de créer en un clic : les catégories de destination,
 * 8 destinations, 5 actualités, 6 témoignages, les pages principales
 * (Accueil, Contact, Témoignages, À propos) et le menu principal.
 *
 * Ce module est un outil d'installation : il peut être désactivé ou
 * supprimé une fois le contenu réel saisi par l'agence.
 *
 * @package Agence_Voyages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Page d'administration.
 */
function av_demo_menu_admin() {
	add_management_page(
		'Contenu de démonstration',
		'Contenu de démonstration',
		'manage_options',
		'av-demo-content',
		'av_demo_page_admin'
	);
}
add_action( 'admin_menu', 'av_demo_menu_admin' );

function av_demo_page_admin() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$rapport = array();

	if ( isset( $_POST['av_demo_nonce'] ) && wp_verify_nonce( $_POST['av_demo_nonce'], 'av_demo_generer' ) ) {
		$rapport = av_generer_contenu_demo();
	}
	?>
	<div class="wrap">
		<h1>Contenu de démonstration - Agence Voyages</h1>
		<p>Cet outil crée automatiquement un jeu de données d'exemple pour présenter le site : catégories, 8 destinations, 5 actualités, 6 témoignages, ainsi que les pages Accueil / Contact / Témoignages / À propos et le menu principal.</p>
		<p><strong>Astuce :</strong> l'outil est idempotent : si un contenu existe déjà (ex. des destinations), il ne sera pas dupliqué.</p>

		<?php if ( ! empty( $rapport ) ) : ?>
			<div class="notice notice-success">
				<p><strong>Contenu généré :</strong></p>
				<ul style="list-style:disc;margin-left:20px;">
					<?php foreach ( $rapport as $ligne ) : ?>
						<li><?php echo esc_html( $ligne ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<form method="post">
			<?php wp_nonce_field( 'av_demo_generer', 'av_demo_nonce' ); ?>
			<p class="submit">
				<input type="submit" class="button button-primary" value="Générer le contenu de démonstration">
			</p>
		</form>
	</div>
	<?php
}

/**
 * Télécharge une image distante et l'attache à un article (utilise les
 * fonctions médias de WordPress). Retourne l'ID de l'image ou 0 en cas d'échec.
 */
function av_demo_telecharger_image( $url, $post_id, $description = '' ) {
	if ( ! function_exists( 'media_sideload_image' ) ) {
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}

	$id = media_sideload_image( $url, $post_id, $description, 'id' );

	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Génère l'ensemble du contenu de démonstration.
 *
 * @return array Rapport des actions effectuées (affiché à l'écran).
 */
function av_generer_contenu_demo() {
	$rapport = array();

	/* -----------------------------------------------------------
	 * 0. Nettoyage du contenu d'exemple installé par défaut par WordPress
	 * --------------------------------------------------------- */
	$article_defaut = get_post( 1 );
	if ( $article_defaut && 'Hello world!' === $article_defaut->post_title && 'trash' !== $article_defaut->post_status ) {
		wp_trash_post( 1 );
	}
	$page_defaut = get_page_by_path( 'sample-page' );
	if ( $page_defaut && 'trash' !== $page_defaut->post_status ) {
		wp_trash_post( $page_defaut->ID );
	}

	/* -----------------------------------------------------------
	 * 1. Catégories de destination
	 * --------------------------------------------------------- */
	$categories = array( 'Europe', 'Afrique', 'Asie', 'Amérique', 'Moyen-Orient' );
	foreach ( $categories as $cat ) {
		if ( ! term_exists( $cat, 'categorie_destination' ) ) {
			wp_insert_term( $cat, 'categorie_destination' );
		}
	}
	$rapport[] = '5 catégories de destination créées (Europe, Afrique, Asie, Amérique, Moyen-Orient).';

	/* -----------------------------------------------------------
	 * 2. Destinations (8)
	 * --------------------------------------------------------- */
	$destinations = array(
		array(
			'titre' => 'Séjour à Santorin',
			'cat'   => 'Europe', 'pays' => 'Grèce', 'ville' => 'Santorin',
			'prix' => 899, 'duree' => '7 jours / 6 nuits',
			'image' => 'https://picsum.photos/seed/santorin/1200/800',
			'texte' => "Découvrez les célèbres maisons blanches aux dômes bleus perchées sur les falaises de Santorin. Ce séjour vous emmène à la découverte des couchers de soleil les plus photographiés du monde, des plages de sable volcanique et des villages typiques d'Oia et de Fira.\n\nAu programme : excursion en bateau autour de la caldeira, dégustation de vins locaux dans les vignobles volcaniques et temps libre pour flâner dans les ruelles pittoresques.",
		),
		array(
			'titre' => 'Circuit à Marrakech',
			'cat'   => 'Afrique', 'pays' => 'Maroc', 'ville' => 'Marrakech',
			'prix' => 549, 'duree' => '5 jours / 4 nuits',
			'image' => 'https://picsum.photos/seed/marrakech/1200/800',
			'texte' => "Plongez dans l'effervescence de la place Jemaa el-Fna, perdez-vous dans les souks colorés et détendez-vous dans un riad traditionnel au cœur de la médina.\n\nCe circuit comprend la visite des jardins Majorelle, une excursion d'une journée dans les montagnes de l'Atlas et un dîner spectacle sous les étoiles dans le désert d'Agafay.",
		),
		array(
			'titre' => 'Aventure à Bali',
			'cat'   => 'Asie', 'pays' => 'Indonésie', 'ville' => 'Bali',
			'prix' => 1290, 'duree' => '10 jours / 9 nuits',
			'image' => 'https://picsum.photos/seed/bali/1200/800',
			'texte' => "Entre rizières en terrasses, temples sacrés et plages de rêve, Bali est une destination qui allie sérénité et aventure.\n\nCe séjour inclut la visite des temples d'Ubud, une initiation au surf à Canggu et une escapade en bateau vers les îles Gili pour découvrir des fonds marins exceptionnels.",
		),
		array(
			'titre' => 'Road trip à New York',
			'cat'   => 'Amérique', 'pays' => 'États-Unis', 'ville' => 'New York',
			'prix' => 1450, 'duree' => '8 jours / 7 nuits',
			'image' => 'https://picsum.photos/seed/newyork/1200/800',
			'texte' => "La ville qui ne dort jamais vous ouvre ses portes : Times Square, Central Park, Brooklyn Bridge et la Statue de la Liberté n'attendent que vous.\n\nCe forfait comprend un hébergement à Manhattan, un pass illimité pour les transports en commun et une excursion en hélicoptère au-dessus de la skyline new-yorkaise.",
		),
		array(
			'titre' => 'Découverte de Dubaï',
			'cat'   => 'Moyen-Orient', 'pays' => 'Émirats Arabes Unis', 'ville' => 'Dubaï',
			'prix' => 1099, 'duree' => '6 jours / 5 nuits',
			'image' => 'https://picsum.photos/seed/dubai/1200/800',
			'texte' => "Entre gratte-ciels futuristes, désert doré et shopping de luxe, Dubaï offre un dépaysement total.\n\nAu programme : safari en 4x4 dans le désert avec dîner bédouin, visite du Burj Khalifa et croisière sur une boutre traditionnelle dans la marina.",
		),
		array(
			'titre' => 'Escapade à Rome',
			'cat'   => 'Europe', 'pays' => 'Italie', 'ville' => 'Rome',
			'prix' => 699, 'duree' => '4 jours / 3 nuits',
			'image' => 'https://picsum.photos/seed/rome/1200/800',
			'texte' => "Remontez le temps dans la Ville Éternelle : Colisée, Forum Romain, fontaine de Trevi et musées du Vatican vous attendent.\n\nCe court séjour comprend une visite guidée coupe-file du Colisée et une dégustation de spécialités romaines dans le quartier du Trastevere.",
		),
		array(
			'titre' => 'Safari au Kenya',
			'cat'   => 'Afrique', 'pays' => 'Kenya', 'ville' => 'Masaï Mara',
			'prix' => 1690, 'duree' => '9 jours / 8 nuits',
			'image' => 'https://picsum.photos/seed/kenya/1200/800',
			'texte' => "Partez à la rencontre des Big Five dans la réserve du Masaï Mara, l'une des plus belles réserves naturelles d'Afrique.\n\nCe safari comprend des sorties en 4x4 avec guide francophone, une nuit en lodge de charme et une rencontre avec la communauté Masaï.",
		),
		array(
			'titre' => 'Trésors de Kyoto',
			'cat'   => 'Asie', 'pays' => 'Japon', 'ville' => 'Kyoto',
			'prix' => 1590, 'duree' => '8 jours / 7 nuits',
			'image' => 'https://picsum.photos/seed/kyoto/1200/800',
			'texte' => "Ancienne capitale impériale, Kyoto séduit par ses temples millénaires, ses jardins zen et ses quartiers de geishas.\n\nCe voyage inclut la visite du pavillon d'or Kinkaku-ji, la traversée de la forêt de bambous d'Arashiyama et une cérémonie du thé traditionnelle.",
		),
	);

	$existe_deja = ( new WP_Query( array( 'post_type' => 'destination', 'posts_per_page' => 1, 'fields' => 'ids' ) ) )->found_posts;

	if ( $existe_deja > 0 ) {
		$rapport[] = 'Des destinations existent déjà : création ignorée (aucun doublon créé).';
	} else {
		foreach ( $destinations as $dest ) {
			$post_id = wp_insert_post( array(
				'post_title'   => $dest['titre'],
				'post_content' => wpautop( $dest['texte'] ),
				'post_excerpt' => wp_trim_words( $dest['texte'], 24 ),
				'post_status'  => 'publish',
				'post_type'    => 'destination',
			) );

			if ( ! $post_id || is_wp_error( $post_id ) ) {
				continue;
			}

			wp_set_object_terms( $post_id, $dest['cat'], 'categorie_destination' );

			update_post_meta( $post_id, 'pays', $dest['pays'] );
			update_post_meta( $post_id, 'ville', $dest['ville'] );
			update_post_meta( $post_id, 'prix', $dest['prix'] );
			update_post_meta( $post_id, 'duree', $dest['duree'] );

			$image_id = av_demo_telecharger_image( $dest['image'], $post_id, $dest['titre'] );
			if ( $image_id ) {
				set_post_thumbnail( $post_id, $image_id );
				if ( function_exists( 'update_field' ) ) {
					update_field( 'galerie_photos', array( $image_id ), $post_id );
				}
			}
		}
		$rapport[] = '8 destinations créées avec image, pays, ville, prix et durée.';
	}

	/* -----------------------------------------------------------
	 * 3. Actualités (5 articles standards)
	 * --------------------------------------------------------- */
	$actualites = array(
		array(
			'titre'    => '5 conseils pour bien préparer votre prochain voyage',
			'cat'      => 'Conseils voyage',
			'image'    => 'https://picsum.photos/seed/actu-conseils/1200/800',
			'texte'    => "Préparer un voyage ne s'improvise pas. Voici cinq conseils essentiels de nos experts pour partir l'esprit tranquille : réserver tôt pour bénéficier des meilleurs tarifs, vérifier la validité de votre passeport, souscrire une assurance voyage adaptée, préparer une trousse de pharmacie de base et se renseigner sur les coutumes locales.\n\nNos conseillers sont disponibles en agence pour vous accompagner dans chacune de ces étapes et vous proposer les formalités adaptées à votre destination.",
		),
		array(
			'titre'    => 'Nos meilleures offres pour l\'été',
			'cat'      => 'Bons plans',
			'image'    => 'https://picsum.photos/seed/actu-ete/1200/800',
			'texte'    => "L'été approche et nos équipes ont sélectionné pour vous les meilleures offres de la saison sur nos destinations phares : Grèce, Maroc, Italie et bien d'autres.\n\nProfitez de réductions allant jusqu'à 20% pour toute réservation effectuée avant la fin du mois. Places limitées, contactez votre agence dès maintenant pour ne pas manquer ces offres exclusives.",
		),
		array(
			'titre'    => 'Voyager responsable : nos engagements',
			'cat'      => 'Vie de l\'agence',
			'image'    => 'https://picsum.photos/seed/actu-responsable/1200/800',
			'texte'    => "Le tourisme responsable est au cœur de nos préoccupations. Nous travaillons exclusivement avec des partenaires locaux engagés dans une démarche durable et reversons une partie de nos bénéfices à des associations locales.\n\nDécouvrez nos engagements pour un tourisme plus respectueux des populations et de l'environnement.",
		),
		array(
			'titre'    => 'Ouverture de notre nouvelle agence',
			'cat'      => 'Vie de l\'agence',
			'image'    => 'https://picsum.photos/seed/actu-agence/1200/800',
			'texte'    => "C'est avec grand plaisir que nous annonçons l'ouverture de notre nouvelle agence, plus spacieuse et plus moderne, pour mieux vous accueillir et vous conseiller dans la préparation de vos voyages.\n\nVenez découvrir nos nouveaux locaux et profiter d'une offre de bienvenue exclusive réservée à nos premiers visiteurs.",
		),
		array(
			'titre'    => 'Destinations tendance pour l\'année prochaine',
			'cat'      => 'Conseils voyage',
			'image'    => 'https://picsum.photos/seed/actu-tendance/1200/800',
			'texte'    => "Chaque année apporte son lot de nouvelles destinations tendance. Cette année, le Japon, le Kenya et les Émirats Arabes Unis figurent parmi les destinations les plus demandées par nos clients.\n\nNos conseillers vous aident à choisir la destination qui correspond le mieux à vos envies et à votre budget.",
		),
	);

	// Vérification par titre (et non par simple présence d'articles) car WordPress
	// crée toujours un article "Hello world!" par défaut à l'installation.
	$actus_creees = 0;
	foreach ( $actualites as $actu ) {
		$deja = new WP_Query( array(
			'post_type'      => 'post',
			'title'          => $actu['titre'],
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post_status'    => 'any',
		) );
		if ( $deja->have_posts() ) {
			continue;
		}

		if ( ! term_exists( $actu['cat'], 'category' ) ) {
			wp_insert_term( $actu['cat'], 'category' );
		}
		$terme = get_term_by( 'name', $actu['cat'], 'category' );

		$post_id = wp_insert_post( array(
			'post_title'   => $actu['titre'],
			'post_content' => wpautop( $actu['texte'] ),
			'post_excerpt' => wp_trim_words( $actu['texte'], 24 ),
			'post_status'  => 'publish',
			'post_type'    => 'post',
			'post_category'=> $terme ? array( $terme->term_id ) : array(),
		) );

		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}

		$image_id = av_demo_telecharger_image( $actu['image'], $post_id, $actu['titre'] );
		if ( $image_id ) {
			set_post_thumbnail( $post_id, $image_id );
		}
		$actus_creees++;
	}

	$rapport[] = $actus_creees > 0
		? $actus_creees . ' actualité(s) créée(s) et réparties dans leurs catégories.'
		: 'Les actualités de démonstration existaient déjà : création ignorée.';

	/* -----------------------------------------------------------
	 * 4. Témoignages (6)
	 * --------------------------------------------------------- */
	$temoignages = array(
		array( 'nom' => 'Sophie Martin', 'ville' => 'Lyon', 'note' => 5, 'avatar' => 'https://i.pravatar.cc/150?img=32',
			'avis' => "Un voyage à Santorin organisé au petit soin. Tout était parfait, de la réservation à l'accompagnement sur place. Je recommande vivement cette agence !" ),
		array( 'nom' => 'Karim Benali', 'ville' => 'Marseille', 'note' => 5, 'avatar' => 'https://i.pravatar.cc/150?img=12',
			'avis' => "Excellent accueil en agence, des conseillers à l'écoute qui ont su nous proposer un circuit au Maroc sur mesure. Une équipe très professionnelle." ),
		array( 'nom' => 'Claire Dubois', 'ville' => 'Bordeaux', 'note' => 4, 'avatar' => 'https://i.pravatar.cc/150?img=45',
			'avis' => "Séjour à Bali magnifique, très bien organisé. Petit bémol sur le vol retour, mais l'agence a su gérer le souci rapidement." ),
		array( 'nom' => 'Thomas Leroy', 'ville' => 'Paris', 'note' => 5, 'avatar' => 'https://i.pravatar.cc/150?img=51',
			'avis' => "Notre safari au Kenya restera un souvenir inoubliable. Le guide était exceptionnel et l'agence a pensé à tous les détails." ),
		array( 'nom' => 'Amandine Petit', 'ville' => 'Lille', 'note' => 5, 'avatar' => 'https://i.pravatar.cc/150?img=25',
			'avis' => "Nous avons réservé notre voyage de noces à Kyoto avec cette agence : un service haut de gamme et des recommandations parfaitement adaptées." ),
		array( 'nom' => 'Yassine Alami', 'ville' => 'Toulouse', 'note' => 4, 'avatar' => 'https://i.pravatar.cc/150?img=15',
			'avis' => "Très bon rapport qualité-prix pour notre séjour à Dubaï. L'équipe a été réactive à chacune de nos questions avant le départ." ),
	);

	$existe_temoignages = ( new WP_Query( array( 'post_type' => 'temoignage', 'posts_per_page' => 1, 'fields' => 'ids' ) ) )->found_posts;

	if ( $existe_temoignages > 0 ) {
		$rapport[] = 'Des témoignages existent déjà : création ignorée.';
	} else {
		foreach ( $temoignages as $t ) {
			$post_id = wp_insert_post( array(
				'post_title'   => $t['nom'],
				'post_content' => wpautop( $t['avis'] ),
				'post_status'  => 'publish',
				'post_type'    => 'temoignage',
			) );

			if ( ! $post_id || is_wp_error( $post_id ) ) {
				continue;
			}

			update_post_meta( $post_id, 'nom_client', $t['nom'] );
			update_post_meta( $post_id, 'ville_client', $t['ville'] );
			update_post_meta( $post_id, 'note', $t['note'] );

			$image_id = av_demo_telecharger_image( $t['avatar'], $post_id, $t['nom'] );
			if ( $image_id ) {
				set_post_thumbnail( $post_id, $image_id );
			}
		}
		$rapport[] = '6 témoignages clients créés.';
	}

	/* -----------------------------------------------------------
	 * 5. Pages principales
	 * --------------------------------------------------------- */
	$page_accueil_id = av_demo_creer_page_si_absente( 'Accueil', av_demo_contenu_accueil() );
	$page_apropos_id = av_demo_creer_page_si_absente( 'À propos', av_demo_contenu_apropos() );
	$page_contact_id = av_demo_creer_page_si_absente( 'Contact', av_demo_contenu_contact() );
	$page_temoin_id  = av_demo_creer_page_si_absente( 'Témoignages', "<!-- wp:paragraph -->\n<p>Découvrez les avis de nos voyageurs.</p>\n<!-- /wp:paragraph -->" );
	$page_actus_id   = av_demo_creer_page_si_absente( 'Actualités', '' );

	$rapport[] = 'Pages Accueil, À propos, Contact, Témoignages et Actualités créées (si absentes).';

	// Définit Accueil comme page d'accueil statique et Actualités comme page des articles.
	if ( $page_accueil_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_accueil_id );
	}
	if ( $page_actus_id ) {
		update_option( 'page_for_posts', $page_actus_id );
	}
	$rapport[] = 'Réglages "Lecture" configurés : Accueil en page d\'accueil, Actualités en page des articles.';

	/* -----------------------------------------------------------
	 * 6. Menu principal
	 * --------------------------------------------------------- */
	$menu_name = 'Menu principal';
	$menu_id   = 0;
	$menu_existant = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu_existant ) {
		$menu_id = wp_create_nav_menu( $menu_name );

		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'  => 'Accueil',
			'menu-item-url'    => home_url( '/' ),
			'menu-item-status' => 'publish',
		) );
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'  => 'Destinations',
			'menu-item-url'    => get_post_type_archive_link( 'destination' ),
			'menu-item-status' => 'publish',
		) );
		if ( $page_actus_id ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => 'Actualités',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page_actus_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
		}
		if ( $page_apropos_id ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => 'À propos',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page_apropos_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
		}
		if ( $page_contact_id ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => 'Contact',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page_contact_id,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
		}

		$emplacements = get_theme_mod( 'nav_menu_locations' );
		$emplacements['menu-principal'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $emplacements );

		$rapport[] = 'Menu principal créé avec 5 liens et assigné à l\'emplacement "Menu principal".';
	} else {
		$rapport[] = 'Le menu principal existe déjà : création ignorée.';
	}

	return $rapport;
}

/**
 * Crée une page si elle n'existe pas déjà (recherche par titre).
 */
function av_demo_creer_page_si_absente( $titre, $contenu ) {
	$existante = new WP_Query( array(
		'post_type'      => 'page',
		'title'          => $titre,
		'posts_per_page' => 1,
		'post_status'    => 'any',
		'fields'         => 'ids',
	) );
	if ( $existante->have_posts() ) {
		return (int) $existante->posts[0];
	}

	$id = wp_insert_post( array(
		'post_title'   => $titre,
		'post_content' => $contenu,
		'post_status'  => 'publish',
		'post_type'    => 'page',
	) );

	return is_wp_error( $id ) ? 0 : $id;
}

/**
 * Contenu Gutenberg pré-rempli pour la page Accueil.
 * L'administrateur peut librement modifier ces blocs depuis l'éditeur.
 */
function av_demo_contenu_accueil() {
	return <<<HTML
<!-- wp:heading {"level":1} -->
<h1>Voyagez léger, on s'occupe du reste</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Depuis plus de 15 ans, notre agence conçoit des voyages sur mesure aux quatre coins du monde. Que vous rêviez de plages paradisiaques, de circuits culturels ou d'aventures authentiques, notre équipe de conseillers vous accompagne à chaque étape pour un voyage sans souci.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Cette page d'accueil est modifiable directement depuis l'éditeur WordPress (Gutenberg). Les sections « Destinations populaires », « Avantages », « Témoignages » et « Dernières actualités » sont générées automatiquement par le thème à la suite de ce texte.</p>
<!-- /wp:paragraph -->
HTML;
}

/**
 * Contenu Gutenberg pré-rempli pour la page À propos.
 */
function av_demo_contenu_apropos() {
	return <<<HTML
<!-- wp:heading -->
<h2>Notre histoire</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Fondée il y a plus de 15 ans par une équipe de passionnés de voyage, notre agence a d'abord accompagné quelques dizaines de familles avant de devenir une référence locale du voyage sur mesure. Aujourd'hui, ce sont plus de 10 000 voyageurs qui nous ont fait confiance pour organiser leur séjour.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Notre mission</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Rendre le voyage accessible, sûr et mémorable pour chacun de nos clients, en proposant des séjours personnalisés au meilleur rapport qualité-prix, et un accompagnement humain avant, pendant et après le voyage.</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2>Nos valeurs</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><li>Écoute et conseil personnalisé</li><li>Transparence sur les prix et les prestations</li><li>Tourisme responsable et respect des populations locales</li><li>Disponibilité avant, pendant et après le séjour</li></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2>Notre équipe</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Une équipe de conseillers voyage expérimentés, chacun spécialisé sur une zone géographique, se tient à votre disposition en agence, par téléphone ou par email pour construire avec vous le voyage qui vous ressemble.</p>
<!-- /wp:paragraph -->
HTML;
}

/**
 * Contenu Gutenberg pré-rempli pour la page Contact (inclut le shortcode
 * du formulaire créé avec Contact Form 7 / WPForms Lite).
 */
function av_demo_contenu_contact() {
	return <<<HTML
<!-- wp:paragraph -->
<p>Une question, un projet de voyage ou une demande de devis ? Notre équipe vous répond sous 24 à 48h.</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[contact-form-7 title="Formulaire de contact"]
<!-- /wp:shortcode -->
HTML;
}
