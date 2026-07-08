<?php
/**
 * Fiche détaillée d'une destination (Custom Post Type "destination").
 *
 * @package Agence_Voyages
 */

get_header();
?>

<section class="pb-0">
	<div class="container">
		<?php av_fil_ariane(); ?>
	</div>
</section>

<?php
while ( have_posts() ) :
	the_post();
	$galerie = av_champ( 'galerie_photos' );
	?>
	<section class="pt-3">
		<div class="container">
			<div class="av-fiche-hero">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'av-hero', array( 'class' => 'w-100' ) ); ?>
				<?php else : ?>
					<img src="https://placehold.co/1200x460/0a3d62/ffffff?text=<?php echo esc_attr( urlencode( get_the_title() ) ); ?>" alt="<?php the_title_attribute(); ?>">
				<?php endif; ?>
			</div>

			<div class="row g-4">
				<div class="col-lg-8">
					<div class="av-lieu mb-2"><i class="bi bi-geo-alt-fill"></i> <?php echo esc_html( av_champ( 'ville' ) ); ?>, <?php echo esc_html( av_champ( 'pays' ) ); ?></div>
					<h1 class="mb-4"><?php the_title(); ?></h1>

					<div class="av-contenu-destination">
						<?php the_content(); ?>
					</div>

					<?php if ( ! empty( $galerie ) && is_array( $galerie ) ) : ?>
						<h3 class="mt-5 mb-3">Galerie photos</h3>
						<div class="row g-3 av-galerie">
							<?php foreach ( $galerie as $image ) : ?>
								<?php $url = is_array( $image ) ? $image['sizes']['av-carte'] ?? $image['url'] : wp_get_attachment_image_url( $image, 'av-carte' ); ?>
								<div class="col-md-4 col-6">
									<img src="<?php echo esc_url( $url ); ?>" alt="<?php the_title_attribute(); ?>" class="w-100">
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="col-lg-4">
					<div class="av-fiche-infos">
						<div class="prix">Dès <?php echo av_prix_formate(); ?></div>
						<p class="text-muted mb-0">par personne</p>
						<ul>
							<li><i class="bi bi-geo-alt"></i> Pays : <strong>&nbsp;<?php echo esc_html( av_champ( 'pays' ) ); ?></strong></li>
							<li><i class="bi bi-pin-map"></i> Ville : <strong>&nbsp;<?php echo esc_html( av_champ( 'ville' ) ); ?></strong></li>
							<li><i class="bi bi-clock"></i> Durée : <strong>&nbsp;<?php echo esc_html( av_champ( 'duree' ) ); ?></strong></li>
							<?php
							$cats = get_the_terms( get_the_ID(), 'categorie_destination' );
							if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) :
								?>
								<li><i class="bi bi-bookmark"></i> Catégorie : <strong>&nbsp;<?php echo esc_html( $cats[0]->name ); ?></strong></li>
							<?php endif; ?>
						</ul>
						<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-av-principal w-100 justify-content-center">
							<i class="bi bi-send"></i> Demander un devis
						</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="bg-clair">
		<div class="container">
			<div class="section-titre">
				<span class="eyebrow">À voir aussi</span>
				<h2>D'autres destinations qui pourraient vous plaire</h2>
			</div>
			<div class="row g-4">
				<?php
				$termes_ids = wp_list_pluck( get_the_terms( get_the_ID(), 'categorie_destination' ) ?: array(), 'term_id' );

				$similaires = new WP_Query( array(
					'post_type'      => 'destination',
					'posts_per_page' => 4,
					'post__not_in'   => array( get_the_ID() ),
					'tax_query'      => ! empty( $termes_ids ) ? array(
						array(
							'taxonomy' => 'categorie_destination',
							'field'    => 'term_id',
							'terms'    => $termes_ids,
						),
					) : array(),
				) );

				if ( $similaires->have_posts() ) :
					while ( $similaires->have_posts() ) :
						$similaires->the_post();
						?>
						<div class="col-lg-3 col-md-6">
							<?php get_template_part( 'template-parts/card', 'destination' ); ?>
						</div>
						<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>
	<?php
endwhile;
?>

<?php get_footer(); ?>
