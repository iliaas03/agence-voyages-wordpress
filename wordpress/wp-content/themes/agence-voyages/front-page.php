<?php
/**
 * Template de la page d'accueil.
 * Bannière + contenu Gutenberg de la page "Accueil" + sections dynamiques :
 * destinations populaires, avantages, témoignages, dernières actualités, contact rapide.
 *
 * @package Agence_Voyages
 */

get_header();
?>

<section class="av-hero">
	<div class="container">
		<div class="row">
			<div class="col-lg-7">
				<span class="eyebrow">Votre agence de voyages</span>
				<h1><?php bloginfo( 'name' ); ?><br>voyagez léger, on s'occupe du reste</h1>
				<p class="lead">Des séjours sur mesure conçus par des experts, du premier conseil jusqu'à votre retour de voyage. Découvrez nos destinations en Europe, Afrique, Asie, Amérique et au Moyen-Orient.</p>
				<div class="av-hero-actions">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'destination' ) ); ?>" class="btn-av-principal"><i class="bi bi-compass"></i> Voir les destinations</a>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-av-secondaire"><i class="bi bi-chat-dots"></i> Demander un devis</a>
				</div>
				<div class="av-hero-stats">
					<div><strong>15+</strong><span>années d'expérience</span></div>
					<div><strong>10 000+</strong><span>voyageurs satisfaits</span></div>
					<div><strong>40+</strong><span>destinations au catalogue</span></div>
				</div>
			</div>
		</div>
	</div>
	<a href="#av-presentation" class="av-scroll-down"><i class="bi bi-chevron-double-down"></i></a>
</section>

<section id="av-presentation">
	<div class="container">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</section>

<section class="bg-clair">
	<div class="container">
		<div class="section-titre">
			<span class="eyebrow">À découvrir</span>
			<h2>Destinations populaires</h2>
			<p>Une sélection de nos plus beaux séjours, du soleil des Cyclades aux paysages du Kenya.</p>
		</div>
		<div class="row g-4">
			<?php
			$destinations_pop = new WP_Query( array(
				'post_type'      => 'destination',
				'posts_per_page' => 4,
				'orderby'        => 'date',
				'order'          => 'DESC',
			) );

			if ( $destinations_pop->have_posts() ) :
				while ( $destinations_pop->have_posts() ) :
					$destinations_pop->the_post();
					?>
					<div class="col-lg-3 col-md-6">
						<?php get_template_part( 'template-parts/card', 'destination' ); ?>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				echo '<p class="text-center">Aucune destination pour le moment. Ajoutez-en depuis le tableau de bord WordPress.</p>';
			endif;
			?>
		</div>
		<div class="text-center mt-5">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'destination' ) ); ?>" class="btn-av-outline">Toutes nos destinations <i class="bi bi-arrow-right"></i></a>
		</div>
	</div>
</section>

<section id="av-avantages">
	<div class="container">
		<div class="section-titre">
			<span class="eyebrow">Pourquoi nous choisir</span>
			<h2>Les avantages de notre agence</h2>
			<p>Un accompagnement complet pensé pour vous simplifier la vie, du premier contact jusqu'à votre retour.</p>
		</div>
		<div class="row g-4">
			<div class="col-lg-3 col-md-6">
				<div class="av-avantage-card">
					<div class="icone"><i class="bi bi-tags"></i></div>
					<h3>Meilleurs prix garantis</h3>
					<p>Des tarifs négociés directement auprès de nos partenaires locaux, sans intermédiaire superflu.</p>
				</div>
			</div>
			<div class="col-lg-3 col-md-6">
				<div class="av-avantage-card">
					<div class="icone"><i class="bi bi-headset"></i></div>
					<h3>Support 24/7</h3>
					<p>Une équipe joignable à tout moment pendant votre séjour en cas de besoin ou d'imprévu.</p>
				</div>
			</div>
			<div class="col-lg-3 col-md-6">
				<div class="av-avantage-card">
					<div class="icone"><i class="bi bi-person-check"></i></div>
					<h3>Voyages sur mesure</h3>
					<p>Chaque séjour est personnalisé selon vos envies, votre budget et votre rythme de voyage.</p>
				</div>
			</div>
			<div class="col-lg-3 col-md-6">
				<div class="av-avantage-card">
					<div class="icone"><i class="bi bi-shield-check"></i></div>
					<h3>Assurance voyage incluse</h3>
					<p>Partez l'esprit tranquille grâce à une assurance rapatriement et annulation incluse dans nos offres.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="bg-clair">
	<div class="container">
		<div class="section-titre">
			<span class="eyebrow">Ils nous font confiance</span>
			<h2>Ce que disent nos voyageurs</h2>
		</div>
		<?php
		$temoignages = new WP_Query( array(
			'post_type'      => 'temoignage',
			'posts_per_page' => 6,
			'orderby'        => 'date',
			'order'          => 'DESC',
		) );

		if ( $temoignages->have_posts() ) :
			$total = $temoignages->post_count;
			?>
			<div id="avCarrouselTemoignages" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
				<div class="carousel-inner">
					<?php
					$i = 0;
					while ( $temoignages->have_posts() ) :
						$temoignages->the_post();
						$actif = ( 0 === $i ) ? ' active' : '';
						?>
						<div class="carousel-item<?php echo esc_attr( $actif ); ?>">
							<div class="row justify-content-center">
								<div class="col-lg-6">
									<?php get_template_part( 'template-parts/testimonial-item' ); ?>
								</div>
							</div>
						</div>
						<?php
						$i++;
					endwhile;
					wp_reset_postdata();
					?>
				</div>
				<?php if ( $total > 1 ) : ?>
				<button class="carousel-control-prev" type="button" data-bs-target="#avCarrouselTemoignages" data-bs-slide="prev">
					<span class="carousel-control-prev-icon" aria-hidden="true" style="filter:invert(1) grayscale(100%);"></span>
				</button>
				<button class="carousel-control-next" type="button" data-bs-target="#avCarrouselTemoignages" data-bs-slide="next">
					<span class="carousel-control-next-icon" aria-hidden="true" style="filter:invert(1) grayscale(100%);"></span>
				</button>
				<?php endif; ?>
			</div>
			<div class="text-center mt-4">
				<a href="<?php echo esc_url( home_url( '/temoignages/' ) ); ?>" class="btn-av-outline">Voir tous les témoignages <i class="bi bi-arrow-right"></i></a>
			</div>
			<?php
		endif;
		?>
	</div>
</section>

<section id="av-actualites">
	<div class="container">
		<div class="section-titre">
			<span class="eyebrow">Actualités</span>
			<h2>Nos dernières actualités</h2>
			<p>Conseils voyage, bons plans et actualités de l'agence.</p>
		</div>
		<div class="row g-4">
			<?php
			$actus = new WP_Query( array(
				'post_type'      => 'post',
				'posts_per_page' => 3,
			) );

			if ( $actus->have_posts() ) :
				while ( $actus->have_posts() ) :
					$actus->the_post();
					?>
					<div class="col-lg-4 col-md-6">
						<?php get_template_part( 'template-parts/card', 'actualite' ); ?>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<section class="bg-clair" id="av-contact-rapide">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8">
				<div class="av-contact-form-wrap text-center">
					<div class="section-titre">
						<span class="eyebrow">Une question ?</span>
						<h2>Contactez-nous rapidement</h2>
						<p>Laissez-nous vos coordonnées, un conseiller voyage vous recontacte sous 24h.</p>
					</div>
					<div class="text-start">
						<?php echo do_shortcode( '[contact-form-7 title="Formulaire de contact"]' ); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
