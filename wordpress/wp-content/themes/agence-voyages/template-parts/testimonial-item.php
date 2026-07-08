<?php
/**
 * Bloc d'affichage d'un témoignage client (utilisé dans un carrousel Bootstrap).
 *
 * @package Agence_Voyages
 */
?>
<div class="av-temoignage-card">
	<?php if ( has_post_thumbnail() ) : ?>
		<?php the_post_thumbnail( 'av-avatar', array( 'class' => 'av-avatar', 'alt' => get_the_title() ) ); ?>
	<?php else : ?>
		<img class="av-avatar" src="https://placehold.co/150x150/1e6091/ffffff?text=<?php echo esc_attr( substr( get_the_title(), 0, 1 ) ); ?>" alt="<?php the_title_attribute(); ?>">
	<?php endif; ?>

	<div class="av-etoiles"><?php echo av_afficher_etoiles( av_champ( 'note' ) ); ?></div>
	<p class="avis">&laquo; <?php the_content(); ?> &raquo;</p>
	<div class="nom"><?php the_title(); ?></div>
	<div class="ville"><?php echo esc_html( av_champ( 'ville_client' ) ); ?></div>
</div>
