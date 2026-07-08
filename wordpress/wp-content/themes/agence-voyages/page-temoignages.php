<?php
/**
 * Template de la page Témoignages (grille complète des avis clients).
 * Utilisé automatiquement par WordPress pour la page dont le slug est "temoignages".
 *
 * @package Agence_Voyages
 */

get_header();
?>

<section class="pb-0">
	<div class="container">
		<?php av_fil_ariane(); ?>
		<div class="section-titre">
			<span class="eyebrow">Avis clients</span>
			<h2>Ce que disent nos voyageurs</h2>
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</div>
</section>

<section class="pt-0">
	<div class="container">
		<div class="row g-4">
			<?php
			$temoignages = new WP_Query( array(
				'post_type'      => 'temoignage',
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			) );

			if ( $temoignages->have_posts() ) :
				while ( $temoignages->have_posts() ) :
					$temoignages->the_post();
					?>
					<div class="col-lg-4 col-md-6">
						<?php get_template_part( 'template-parts/testimonial-item' ); ?>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				echo '<p class="text-center">Aucun témoignage pour le moment.</p>';
			endif;
			?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
