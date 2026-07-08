<?php
/**
 * Template de secours (obligatoire dans un thème WordPress).
 * Utilisé si aucun autre gabarit plus spécifique ne correspond.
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

<section class="pt-0">
	<div class="container">
		<div class="row g-4">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<div class="col-lg-4 col-md-6">
						<?php get_template_part( 'template-parts/card', 'actualite' ); ?>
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
				<p class="text-center">Aucun contenu trouvé.</p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
