<?php
/**
 * Template des résultats de recherche.
 *
 * @package Agence_Voyages
 */

get_header();
?>

<section class="pb-0">
	<div class="container">
		<?php av_fil_ariane(); ?>
		<div class="section-titre">
			<span class="eyebrow">Recherche</span>
			<h2><?php printf( '%s résultat(s) pour « %s »', esc_html( $wp_query->found_posts ), esc_html( get_search_query() ) ); ?></h2>
		</div>
	</div>
</section>

<section class="pt-0">
	<div class="container">
		<div class="row g-4">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					if ( 'destination' === get_post_type() ) :
						?>
						<div class="col-lg-3 col-md-6">
							<?php get_template_part( 'template-parts/card', 'destination' ); ?>
						</div>
						<?php
					else :
						?>
						<div class="col-lg-4 col-md-6">
							<?php get_template_part( 'template-parts/card', 'actualite' ); ?>
						</div>
						<?php
					endif;
				endwhile;
				?>
				<div class="col-12">
					<div class="av-pagination">
						<?php the_posts_pagination(); ?>
					</div>
				</div>
			<?php else : ?>
				<p class="text-center">Aucun résultat ne correspond à votre recherche.</p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
