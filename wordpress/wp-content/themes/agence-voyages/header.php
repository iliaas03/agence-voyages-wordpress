<?php
/**
 * En-tête du site : <head> + navigation principale.
 *
 * @package Agence_Voyages
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="av-header">
	<nav class="navbar navbar-expand-lg py-3">
		<div class="container">
			<?php if ( has_custom_logo() ) : ?>
				<div class="me-2"><?php the_custom_logo(); ?></div>
			<?php else : ?>
				<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<i class="bi bi-airplane-engines"></i>
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#avNavMain" aria-controls="avNavMain" aria-expanded="false" aria-label="Ouvrir la navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse justify-content-end" id="avNavMain">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'menu-principal',
					'container'      => false,
					'menu_class'     => 'navbar-nav align-items-lg-center gap-lg-1 me-lg-3',
					'fallback_cb'    => false,
					'depth'          => 1,
				) );
				?>
				<form class="av-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<input type="search" name="s" placeholder="Rechercher..." value="<?php echo get_search_query(); ?>">
					<button type="submit" aria-label="Rechercher"><i class="bi bi-search"></i></button>
				</form>
			</div>
		</div>
	</nav>
</header>
