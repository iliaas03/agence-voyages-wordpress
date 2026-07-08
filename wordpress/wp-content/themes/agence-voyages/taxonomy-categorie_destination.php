<?php
/**
 * Archive d'une catégorie de destination (ex : Europe, Afrique...).
 *
 * @package Agence_Voyages
 */

get_header();
$terme = get_queried_object();
?>

<section class="pb-0">
	<div class="container">
		<?php av_fil_ariane(); ?>
		<div class="section-titre">
			<span class="eyebrow">Catégorie</span>
			<h2><?php echo esc_html( $terme->name ); ?></h2>
			<?php if ( $terme->description ) : ?>
				<p><?php echo esc_html( $terme->description ); ?></p>
			<?php endif; ?>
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
				<p class="text-center">Aucune destination dans cette catégorie pour le moment.</p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
