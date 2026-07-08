<?php
/**
 * Template de la page d'erreur 404.
 *
 * @package Agence_Voyages
 */

get_header();
?>

<section class="av-404">
	<div class="container">
		<h1>404</h1>
		<h2>Oups, cette page n'existe pas</h2>
		<p class="mb-4">La page que vous recherchez a peut-être été déplacée ou n'existe plus.</p>

		<div class="d-flex justify-content-center mb-4">
			<?php get_search_form(); ?>
		</div>

		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-av-principal"><i class="bi bi-house"></i> Retour à l'accueil</a>
	</div>
</section>

<?php get_footer(); ?>
