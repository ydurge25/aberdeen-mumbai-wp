/**
 * Delegated click-event tracker for [data-track] elements.
 *
 * Uses event delegation on document so dynamically rendered cards (via Interactivity API / REST)
 * are tracked automatically without re-binding. Uses fetch(..., { keepalive: true }) with
 * navigator.sendBeacon() fallback so navigation is never blocked or delayed.
 */
( function () {
	'use strict';

	document.addEventListener( 'click', function ( event ) {
		const target = event.target;
		if ( ! ( target instanceof Element ) ) {
			return;
		}

		const trackedEl = target.closest( '[data-track]' );
		if ( ! trackedEl ) {
			return;
		}

		const rawAttr = trackedEl.getAttribute( 'data-track' );
		if ( ! rawAttr ) {
			return;
		}

		let parsedPayload;
		try {
			parsedPayload = JSON.parse( rawAttr );
		} catch ( err ) {
			// Ignore invalid JSON gracefully without breaking page interaction.
			return;
		}

		if (
			! parsedPayload ||
			typeof parsedPayload !== 'object' ||
			parsedPayload.type !== 'click'
		) {
			return;
		}

		const config = window.aberdeenTrackingConfig || {};
		if ( ! config.endpoint ) {
			return;
		}

		const body = JSON.stringify( {
			payload: parsedPayload,
			page_url: window.location.pathname || '/',
		} );

		try {
			if ( typeof window.fetch === 'function' ) {
				window
					.fetch( config.endpoint, {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json',
							'X-WP-Nonce': config.nonce || '',
						},
						body: body,
						keepalive: true,
						credentials: 'same-origin',
					} )
					.catch( function () {
						// Fail silently so tracking errors never disrupt UX.
					} );
				return;
			}

			if ( typeof navigator.sendBeacon === 'function' ) {
				const sep = config.endpoint.indexOf( '?' ) !== -1 ? '&' : '?';
				const beaconUrl =
					config.endpoint +
					sep +
					'_wpnonce=' +
					encodeURIComponent( config.nonce || '' );
				const blob = new Blob( [ body ], { type: 'application/json' } );
				navigator.sendBeacon( beaconUrl, blob );
			}
		} catch ( err ) {
			// Tracking must never throw or block navigation.
		}
	} );
} )();
