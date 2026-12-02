/**
 * Google Map on the contact page, loaded only with consent (GDPR).
 *
 * The Google Maps API is loaded:
 * - automatically, if the visitor has given Cookiebot consent (category from parsbergMaps.consentCategory, default "marketing"),
 *   including when consent is given in the banner while the page is open;
 * - otherwise only after a click on the "Karte laden" button in the placeholder (for this page view only).
 *
 * Data comes from wp_localize_script: window.parsbergMaps = { apiUrl, consentCategory }.
 * Markup: template-parts/pages/contact/contact-form.php (.map-consent > .acf-map + .map-consent__placeholder).
 */
( function () {
	'use strict';

	var cfg = window.parsbergMaps || {};
	var category = cfg.consentCategory || 'marketing';
	var apiRequested = false;

	/**
	 * Consent from the Cookiebot API, or – before Cookiebot has loaded (it comes via GTM) – from its CookieConsent cookie.
	 */
	function hasConsent() {
		if ( window.Cookiebot && window.Cookiebot.consent && typeof window.Cookiebot.consent[ category ] !== 'undefined' ) {
			return !! window.Cookiebot.consent[ category ];
		}
		var match = document.cookie.match( /(?:^|;\s*)CookieConsent=([^;]*)/ );
		if ( ! match ) {
			return false;
		}
		var value = decodeURIComponent( match[ 1 ] );
		return new RegExp( category + ':\\s*true' ).test( value );
	}

	/* Map rendering (ACF Google Map field). */

	function initMarker( markerEl, map ) {
		var marker = new google.maps.Marker( {
			position: {
				lat: parseFloat( markerEl.getAttribute( 'data-lat' ) ),
				lng: parseFloat( markerEl.getAttribute( 'data-lng' ) )
			},
			map: map
		} );

		map.markers.push( marker );

		// If the marker contains HTML, add it to an info window.
		if ( markerEl.innerHTML.trim() ) {
			var infowindow = new google.maps.InfoWindow( { content: markerEl.innerHTML } );
			google.maps.event.addListener( marker, 'click', function () {
				infowindow.open( map, marker );
			} );
		}
	}

	function centerMap( map ) {
		var bounds = new google.maps.LatLngBounds();
		map.markers.forEach( function ( marker ) {
			bounds.extend( marker.getPosition() );
		} );

		if ( map.markers.length === 1 ) {
			map.setCenter( bounds.getCenter() );
		} else {
			map.fitBounds( bounds );
		}
	}

	function renderMap( el ) {
		// Read the markers BEFORE creating the map: new google.maps.Map() replaces the element's content.
		var markerEls = Array.prototype.slice.call( el.querySelectorAll( '.marker' ) );

		var map = new google.maps.Map( el, {
			zoom: parseInt( el.getAttribute( 'data-zoom' ), 10 ) || 16,
			mapTypeId: google.maps.MapTypeId.ROADMAP
		} );

		map.markers = [];
		markerEls.forEach( function ( markerEl ) {
			initMarker( markerEl, map );
		} );

		centerMap( map );
		return map;
	}

	// Callback of the Google Maps API (&callback=initMap).
	window.initMap = function () {
		document.querySelectorAll( '.acf-map' ).forEach( renderMap );
	};

	/* Loading. */

	function loadMap() {
		document.querySelectorAll( '.map-consent' ).forEach( function ( wrapper ) {
			wrapper.classList.add( 'is-loaded' );
			var placeholder = wrapper.querySelector( '.map-consent__placeholder' );
			if ( placeholder ) {
				placeholder.hidden = true;
			}
		} );

		if ( apiRequested || ! cfg.apiUrl ) {
			return;
		}
		apiRequested = true;

		var script = document.createElement( 'script' );
		script.src = cfg.apiUrl;
		script.async = true;
		document.head.appendChild( script );
	}

	function maybeLoadWithConsent() {
		if ( hasConsent() ) {
			loadMap();
		}
	}

	function init() {
		if ( ! document.querySelector( '.map-consent' ) ) {
			return;
		}

		document.querySelectorAll( '.js-map-consent-load' ).forEach( function ( button ) {
			button.addEventListener( 'click', loadMap );
		} );

		maybeLoadWithConsent();
		[ 'CookiebotOnConsentReady', 'CookiebotOnAccept' ].forEach( function ( name ) {
			window.addEventListener( name, maybeLoadWithConsent );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
