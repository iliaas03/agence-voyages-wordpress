<?php
/**
 * Template d'un article d'actualité.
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
			<div class="col-lg-8">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article class="single-article">
						<span class="av-date"><i class="bi bi-calendar3"></i> <?php echo esc_html( get_the_date() ); ?></span>
						<h1 class="mt-2 mb-3"><?php the_title(); ?></h1>
						<div class="av-article-meta">
							<span><i class="bi bi-person"></i> <?php the_author(); ?></span>
							<?php $cats = get_the_category_list( ', ' ); ?>
							<?php if ( $cats ) : ?>
								<span><i class="bi bi-tag"></i> <?php echo wp_kses_post( $cats ); ?></span>
							<?php endif; ?>
						</div>

						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'av-hero', array( 'class' => 'w-100' ) ); ?>
						<?php endif; ?>

						<div class="av-contenu-article">
							<?php the_content(); ?>
						</div>
					</article>

					<div class="d-flex justify-content-between mt-5 pt-4 border-top">
						<div><?php previous_post_link( '%link', '<i class="bi bi-arrow-left"></i> %title' ); ?></div>
						<div><?php next_post_link( '%link', '%title <i class="bi bi-arrow-right"></i>' ); ?></div>
					</div>
				<?php endwhile; ?>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
