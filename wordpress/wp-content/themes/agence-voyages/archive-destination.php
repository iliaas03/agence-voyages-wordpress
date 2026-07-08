<?php
/**
 * Archive du Custom Post Type "destination" (liste de toutes les destinations).
 *
 * @package Agence_Voyages
 */

get_header();
?>

<section class="pb-0">
	<div class="container">
		<?php av_fil_ariane(); ?>
		<div class="section-titre">
			<span class="eyebrow">Nos voyages</span>
			<h2>Toutes nos destinations</h2>
			<p>Filtrez par catégorie pour trouver le voyage qui vous ressemble.</p>
		</div>
		<?php av_filtres_categories_destination(); ?>
	</div>
</section>

<section class="pt-0">
	<div class="container">
		<div class="row g-4">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<div class="col-lg-3 col-md-6">
						<?php get_template_part( 'template-parts/card', 'destination' ); ?>
					</div>
					<?php
				endwhile;
				?>
				<div class="col-12">
					<div class="av-pagination">
						<?php the_posts_pagination(); ?>
					</div>
				</div>
			<?php else : ?>
				<p class="text-center">Aucune destination pour le moment. Ajoutez-en depuis le tableau de bord WordPress (menu « Destinations »).</p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
