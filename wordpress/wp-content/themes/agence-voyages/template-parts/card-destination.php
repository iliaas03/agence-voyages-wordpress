<?php
/**
 * Carte d'affichage d'une destination (utilisée dans les boucles).
 *
 * @package Agence_Voyages
 */

$categories = get_the_terms( get_the_ID(), 'categorie_destination' );
$categorie  = ( ! empty( $categories ) && ! is_wp_error( $categories ) ) ? $categories[0]->name : '';
?>
<div class="av-carte-destination">
	<div class="av-img-wrap">
		<a href="<?php the_permalink(); ?>">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'av-carte', array( 'alt' => get_the_title() ) ); ?>
			<?php else : ?>
				<img src="https://placehold.co/600x400/0a3d62/ffffff?text=<?php echo esc_attr( urlencode( get_the_title() ) ); ?>" alt="<?php the_title_attribute(); ?>">
			<?php endif; ?>
		</a>
		<?php if ( $categorie ) : ?>
			<span class="av-categorie-badge"><?php echo esc_html( $categorie ); ?></span>
		<?php endif; ?>
		<?php if ( av_champ( 'prix' ) ) : ?>
			<span class="av-prix-badge">Dès <?php echo av_prix_formate(); ?></span>
		<?php endif; ?>
	</div>
	<div class="av-corps">
		<div class="av-lieu"><i class="bi bi-geo-alt-fill"></i> <?php echo esc_html( av_champ( 'ville' ) ); ?>, <?php echo esc_html( av_champ( 'pays' ) ); ?></div>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16 ) ); ?></p>
		<div class="av-meta">
			<span><i class="bi bi-clock"></i> <?php echo esc_html( av_champ( 'duree' ) ); ?></span>
			<a href="<?php the_permalink(); ?>" class="av-lire-plus">Découvrir <i class="bi bi-arrow-right"></i></a>
		</div>
	</div>
</div>
