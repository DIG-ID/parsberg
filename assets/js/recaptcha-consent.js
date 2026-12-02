/**
 * Google reCAPTCHA v3 for Contact Form 7, loaded only with Cookiebot consent (GDPR).
 *
 * CF7's own reCAPTCHA scripts are dequeued in functions.php. This script:
 * - loads reCAPTCHA from Google only once the visitor has consented (Cookiebot category, default "marketing");
 * - on submit, fetches a fresh token and puts it in the hidden _wpcf7_recaptcha_response field before CF7 sends the form;
 * - without consent, blocks the submit and shows a notice with a button to open the Cookiebot settings.
 *
 * Data comes from wp_localize_script: window.parsbergRecaptcha = { sitekey, action, consentCategory, notice, button }.
 */
( function () {
	'use strict';

	var cfg = window.parsbergRecaptcha || {};
	if ( ! cfg.sitekey ) {
		return;
	}

	var category = cfg.consentCategory || 'marketing';
	var loadPromise = null;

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

	function loadRecaptcha() {
		if ( loadPromise ) {
			return loadPromise;
		}
		loadPromise = new Promise( function ( resolve, reject ) {
			var script = document.createElement( 'script' );
			script.src = 'https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent( cfg.sitekey );
			script.async = true;
			script.onload = function () {
				window.grecaptcha.ready( resolve );
			};
			script.onerror = function () {
				loadPromise = null;
				reject( new Error( 'reCAPTCHA could not be loaded.' ) );
			};
			document.head.appendChild( script );
		} );
		return loadPromise;
	}

	function getToken() {
		return loadRecaptcha().then( function () {
			return window.grecaptcha.execute( cfg.sitekey, { action: cfg.action || 'contactform' } );
		} );
	}

	/* Notice shown in each form while there is no consent. */

	function getNotices() {
		return document.querySelectorAll( '.recaptcha-consent-notice' );
	}

	function createNotice( form ) {
		var notice = document.createElement( 'div' );
		notice.className = 'recaptcha-consent-notice';
		notice.setAttribute( 'role', 'note' );

		var text = document.createElement( 'p' );
		text.textContent = cfg.notice || '';
		notice.appendChild( text );

		var button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'recaptcha-consent-notice__button';
		button.textContent = cfg.button || 'Cookie-Einstellungen';
		button.addEventListener( 'click', function () {
			if ( window.Cookiebot && typeof window.Cookiebot.renew === 'function' ) {
				window.Cookiebot.renew();
			}
		} );
		notice.appendChild( button );

		var submit = form.querySelector( '.wpcf7-submit' );
		if ( submit && submit.parentNode ) {
			submit.parentNode.insertBefore( notice, submit );
		} else {
			form.appendChild( notice );
		}
	}

	function update() {
		var consent = hasConsent();
		getNotices().forEach( function ( notice ) {
			notice.hidden = consent;
		} );
		if ( consent ) {
			loadRecaptcha().catch( function ( error ) {
				console.error( error );
			} );
		}
	}

	function highlight( form ) {
		var notice = form.querySelector( '.recaptcha-consent-notice' );
		if ( ! notice ) {
			return;
		}
		notice.hidden = false;
		notice.classList.remove( 'is-highlighted' );
		void notice.offsetWidth; // Restart the animation.
		notice.classList.add( 'is-highlighted' );
		notice.scrollIntoView( { behavior: 'smooth', block: 'center' } );
	}

	/**
	 * Runs in the capture phase on document, i.e. before CF7's own submit listener on the form.
	 * The form is re-submitted with requestSubmit() once the token is set (data-recaptcha-ready lets that one through).
	 */
	function onSubmit( event ) {
		var form = event.target;
		if ( ! form.classList || ! form.classList.contains( 'wpcf7-form' ) ) {
			return;
		}

		if ( form.getAttribute( 'data-recaptcha-ready' ) ) {
			form.removeAttribute( 'data-recaptcha-ready' );
			return;
		}

		event.preventDefault();
		event.stopPropagation();

		if ( ! hasConsent() ) {
			highlight( form );
			return;
		}

		var submitter = event.submitter || null;

		getToken().then( function ( token ) {
			form.querySelectorAll( 'input[name="_wpcf7_recaptcha_response"]' ).forEach( function ( input ) {
				input.value = token;
			} );
			form.setAttribute( 'data-recaptcha-ready', '1' );
			if ( typeof form.requestSubmit === 'function' ) {
				form.requestSubmit( submitter && submitter.form === form ? submitter : undefined );
			} else {
				form.dispatchEvent( new Event( 'submit', { bubbles: true, cancelable: true } ) );
			}
		} ).catch( function ( error ) {
			form.removeAttribute( 'data-recaptcha-ready' );
			console.error( error );
		} );
	}

	function init() {
		document.querySelectorAll( 'form.wpcf7-form' ).forEach( createNotice );
		update();
	}

	document.addEventListener( 'submit', onSubmit, true );

	[ 'CookiebotOnConsentReady', 'CookiebotOnAccept', 'CookiebotOnDecline', 'CookiebotOnLoad' ].forEach( function ( name ) {
		window.addEventListener( name, update );
	} );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
