<?php
/**
 * Carte d'affichage d'un article d'actualité (utilisée dans les boucles).
 *
 * @package Agence_Voyages
 */
?>
<div class="av-carte-actu">
	<div class="av-img-wrap">
		<a href="<?php the_permalink(); ?>">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'av-carte', array( 'alt' => get_the_title() ) ); ?>
			<?php else : ?>
				<img src="https://placehold.co/600x400/17c3b2/ffffff?text=<?php echo esc_attr( urlencode( get_the_title() ) ); ?>" alt="<?php the_title_attribute(); ?>">
			<?php endif; ?>
		</a>
	</div>
	<div class="av-corps">
		<span class="av-date"><i class="bi bi-calendar3"></i> <?php echo esc_html( get_the_date() ); ?></span>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
		<a href="<?php the_permalink(); ?>" class="av-lire-plus">Lire la suite <i class="bi bi-arrow-right"></i></a>
	</div>
</div>
