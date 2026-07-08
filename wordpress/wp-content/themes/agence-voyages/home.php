<?php
/**
 * Template de la page "Actualités" (liste des articles, avec pagination).
 *
 * @package Agence_Voyages
 */

get_header();
?>

<section class="pt-5 pb-0">
	<div class="container">
		<?php av_fil_ariane(); ?>
		<div class="section-titre">
			<span class="eyebrow">Blog</span>
			<h2>Nos actualités</h2>
			<p>Conseils voyage, bons plans et actualités de l'agence.</p>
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
					?>
					<div class="col-lg-4 col-md-6">
						<?php get_template_part( 'template-parts/card', 'actualite' ); ?>
					</div>
					<?php
				endwhile;
				?>
			<?php else : ?>
				<p class="text-center">Aucun article publié pour le moment.</p>
			<?php endif; ?>
		</div>

		<div class="av-pagination">
			<?php
			the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => '<i class="bi bi-chevron-left"></i>',
				'next_text' => '<i class="bi bi-chevron-right"></i>',
			) );
			?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
