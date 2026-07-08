<?php
/**
 * Template de la page Contact.
 * Utilisé automatiquement par WordPress pour la page dont le slug est "contact".
 *
 * @package Agence_Voyages
 */

get_header();
?>

<section class="pb-0">
	<div class="container">
		<?php av_fil_ariane(); ?>
		<div class="section-titre">
			<span class="eyebrow">Contact</span>
			<h2>Parlons de votre prochain voyage</h2>
			<p>Une question, un devis, une réservation ? Notre équipe vous répond sous 24 à 48h ouvrées.</p>
		</div>
	</div>
</section>

<section class="pt-0">
	<div class="container">
		<div class="row g-4">
			<div class="col-lg-5">
				<div class="av-contact-info">
					<h3>Nos coordonnées</h3>
					<ul>
						<li><i class="bi bi-geo-alt"></i> <span>12 avenue des Voyageurs<br>75000 Paris, France</span></li>
						<li><i class="bi bi-telephone"></i> <span>01 23 45 67 89</span></li>
						<li><i class="bi bi-envelope"></i> <span>contact@agence-voyages.fr</span></li>
						<li><i class="bi bi-clock"></i> <span>Du lundi au samedi, 9h &ndash; 18h30</span></li>
					</ul>
					<div class="av-reseaux">
						<a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
						<a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
						<a href="#" aria-label="X"><i class="bi bi-twitter-x"></i></a>
					</div>
				</div>
				<div class="av-mini-carte">
					<iframe src="https://www.openstreetmap.org/export/embed.html?bbox=2.30%2C48.84%2C2.38%2C48.88&layer=mapnik" width="100%" height="260" style="border:0" loading="lazy" title="Localisation de l'agence"></iframe>
				</div>
			</div>

			<div class="col-lg-7">
				<div class="av-contact-form-wrap">
					<?php
					while ( have_posts() ) :
						the_post();
						the_content();
					endwhile;
					?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
