/**
 * Comportements JavaScript du thème Agence Voyages.
 * Ne dépend que de Bootstrap 5 (déjà chargé par le thème).
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {

		/* Bouton "retour en haut" */
		var boutonHaut = document.getElementById( 'av-retour-haut' );
		if ( boutonHaut ) {
			window.addEventListener( 'scroll', function () {
				if ( window.scrollY > 400 ) {
					boutonHaut.classList.add( 'visible' );
				} else {
					boutonHaut.classList.remove( 'visible' );
				}
			} );

			boutonHaut.addEventListener( 'click', function () {
				window.scrollTo( { top: 0, behavior: 'smooth' } );
			} );
		}

		/* Réduction de l'en-tête au défilement */
		var entete = document.querySelector( '.av-header' );
		if ( entete ) {
			window.addEventListener( 'scroll', function () {
				if ( window.scrollY > 60 ) {
					entete.classList.add( 'shadow-sm' );
				} else {
					entete.classList.remove( 'shadow-sm' );
				}
			} );
		}

		/* Fermeture automatique du menu mobile après clic sur un lien */
		var liensNav = document.querySelectorAll( '#avNavMain .nav-link' );
		var menuCollapse = document.getElementById( 'avNavMain' );
		if ( liensNav.length && menuCollapse && window.bootstrap ) {
			var instance = window.bootstrap.Collapse.getOrCreateInstance( menuCollapse, { toggle: false } );
			liensNav.forEach( function ( lien ) {
				lien.addEventListener( 'click', function () {
					if ( menuCollapse.classList.contains( 'show' ) ) {
						instance.hide();
					}
				} );
			} );
		}
	} );
} )();
