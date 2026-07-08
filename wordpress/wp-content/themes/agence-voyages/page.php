<?php
/**
 * Template générique pour les pages (ex : À propos).
 * Le contenu est entièrement géré via l'éditeur Gutenberg dans l'administration.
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

<section class="pt-3">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-9">
				<?php
				while ( have_posts() ) :
					the_post();

					if ( has_post_thumbnail() ) {
						echo '<div class="mb-4">';
						the_post_thumbnail( 'av-hero', array( 'class' => 'av-intro-img w-100' ) );
						echo '</div>';
					}

					the_title( '<h1 class="mb-4">', '</h1>' );
					the_content();
				endwhile;
				?>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
