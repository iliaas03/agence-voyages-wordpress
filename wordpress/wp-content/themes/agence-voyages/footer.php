<?php
/**
 * Pied de page du site.
 *
 * @package Agence_Voyages
 */
?>
	<footer class="av-footer">
		<div class="container">
			<div class="row g-4">
				<div class="col-lg-4 col-md-6">
					<a class="navbar-brand d-inline-flex align-items-center gap-2 mb-3" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<i class="bi bi-airplane-engines"></i> <?php bloginfo( 'name' ); ?>
					</a>
					<p><?php bloginfo( 'description' ); ?> Votre agence de voyages de confiance pour des séjours sur mesure partout dans le monde.</p>
					<div class="av-reseaux">
						<a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
						<a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
						<a href="#" aria-label="X"><i class="bi bi-twitter-x"></i></a>
						<a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
					</div>
				</div>

				<div class="col-lg-2 col-md-6">
					<h4>Liens rapides</h4>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
						<li><a href="<?php echo esc_url( get_post_type_archive_link( 'destination' ) ); ?>">Destinations</a></li>
						<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">Actualités</a></li>
						<li><a href="<?php echo esc_url( home_url( '/a-propos/' ) ); ?>">À propos</a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
					</ul>
				</div>

				<div class="col-lg-3 col-md-6">
					<h4>Catégories</h4>
					<ul>
						<?php
						$termes = get_terms( array( 'taxonomy' => 'categorie_destination', 'hide_empty' => false ) );
						if ( ! empty( $termes ) && ! is_wp_error( $termes ) ) {
							foreach ( $termes as $terme ) {
								echo '<li><a href="' . esc_url( get_term_link( $terme ) ) . '">' . esc_html( $terme->name ) . '</a></li>';
							}
						}
						?>
					</ul>
				</div>

				<div class="col-lg-3 col-md-6">
					<h4>Contact</h4>
					<ul class="av-coord">
						<li><i class="bi bi-geo-alt"></i> <span>12 avenue des Voyageurs, 75000 Paris</span></li>
						<li><i class="bi bi-telephone"></i> <span>01 23 45 67 89</span></li>
						<li><i class="bi bi-envelope"></i> <span>contact@agence-voyages.fr</span></li>
					</ul>
				</div>
			</div>

			<div class="av-bas">
				&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> &mdash; Tous droits réservés. Thème développé par <a href="#">Ilias AL ACHOURI</a>.
			</div>
		</div>
	</footer>

	<button id="av-retour-haut" aria-label="Retour en haut"><i class="bi bi-arrow-up"></i></button>

	<?php wp_footer(); ?>
</body>
</html>
