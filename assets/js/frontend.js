/**
 * ListTrellis instant filters.
 *
 * Upgrades the plain GET filter form: changes are sent to the REST endpoint
 * and the results are swapped in without a page reload. The URL is kept in
 * sync, so filtered views can be shared and the back button works.
 */
( function () {
	'use strict';

	const settings = window.listtrellisData || {};
	const prefix = settings.prefix || 'lt_';
	const FIELDS = [
		'search',
		'category',
		'location',
		'min_price',
		'max_price',
		'orderby',
	];

	function init( root ) {
		const form = root.querySelector( '.listtrellis-filters' );
		const results = root.querySelector( '.listtrellis__results' );
		const config = JSON.parse( root.dataset.listtrellis || '{}' );
		let controller = null;
		let timer = null;

		root.classList.add( 'is-enhanced' );

		function currentFilters() {
			const filters = {};
			if ( form ) {
				const data = new FormData( form );
				FIELDS.forEach( ( key ) => {
					const value = ( data.get( prefix + key ) || '' )
						.toString()
						.trim();
					if ( value !== '' ) {
						filters[ key ] = value;
					}
				} );
			}
			return filters;
		}

		function updateUrl( filters, page ) {
			const url = new URL( window.location.href );
			FIELDS.concat( 'page' ).forEach( ( key ) =>
				url.searchParams.delete( prefix + key )
			);
			Object.keys( filters ).forEach( ( key ) =>
				url.searchParams.set( prefix + key, filters[ key ] )
			);
			if ( page > 1 ) {
				url.searchParams.set( prefix + 'page', page );
			}
			window.history.replaceState( null, '', url );
			return url;
		}

		function fixPageLinks( pageUrl ) {
			// Links rendered by the REST request point at the API; rebuild them.
			results.querySelectorAll( 'a[data-page]' ).forEach( ( link ) => {
				const url = new URL( pageUrl );
				url.searchParams.set( prefix + 'page', link.dataset.page );
				link.href = url.toString();
			} );
		}

		function load( page ) {
			const filters = currentFilters();
			const params = new URLSearchParams( filters );
			params.set( 'page', page || 1 );
			params.set( 'per_page', config.perPage || 9 );
			params.set( 'html', '1' );
			// Locked by the block/shortcode: always sent, never from the form.
			if ( config.category ) {
				params.set( 'category', config.category );
			}
			if ( config.location ) {
				params.set( 'location', config.location );
			}

			if ( controller ) {
				controller.abort();
			}
			controller = new AbortController();
			root.setAttribute( 'aria-busy', 'true' );

			const separator =
				settings.restUrl.indexOf( '?' ) === -1 ? '?' : '&';
			fetch( settings.restUrl + separator + params.toString(), {
				signal: controller.signal,
				headers: { Accept: 'application/json' },
			} )
				.then( ( response ) => {
					if ( ! response.ok ) {
						throw new Error( response.status );
					}
					return response.json();
				} )
				.then( ( data ) => {
					results.innerHTML = data.html;
					fixPageLinks( updateUrl( filters, page || 1 ) );
					root.removeAttribute( 'aria-busy' );
				} )
				.catch( ( error ) => {
					if ( error.name === 'AbortError' ) {
						return;
					}
					root.removeAttribute( 'aria-busy' );
					const message = document.createElement( 'p' );
					message.className = 'listtrellis__error';
					message.setAttribute( 'role', 'alert' );
					message.textContent =
						( settings.i18n && settings.i18n.error ) || 'Error';
					results.prepend( message );
				} );
		}

		if ( form ) {
			form.addEventListener( 'submit', ( event ) => {
				event.preventDefault();
				load( 1 );
			} );
			form.addEventListener( 'change', ( event ) => {
				if ( event.target.type !== 'search' ) {
					load( 1 );
				}
			} );
			form.addEventListener( 'input', ( event ) => {
				if (
					event.target.type === 'search' ||
					event.target.type === 'number'
				) {
					clearTimeout( timer );
					timer = setTimeout( () => load( 1 ), 350 );
				}
			} );
			form.addEventListener( 'reset', () => {
				// Let the browser clear the fields first, then restore the default sort.
				setTimeout( () => {
					const sort = form.querySelector(
						'[name="' + prefix + 'orderby"]'
					);
					if ( sort && sort.dataset.default ) {
						sort.value = sort.dataset.default;
					}
					form.querySelectorAll( 'input' ).forEach( ( input ) => {
						input.value = '';
					} );
					form.querySelectorAll( 'select' ).forEach( ( select ) => {
						if ( select !== sort ) {
							select.value = '';
						}
					} );
					load( 1 );
				} );
			} );
		}

		results.addEventListener( 'click', ( event ) => {
			const link = event.target.closest( 'a[data-page]' );
			if (
				! link ||
				event.metaKey ||
				event.ctrlKey ||
				event.shiftKey ||
				event.button !== 0
			) {
				return;
			}
			event.preventDefault();
			load( parseInt( link.dataset.page, 10 ) );
			root.scrollIntoView( { behavior: 'smooth', block: 'start' } );
		} );
	}

	function start() {
		if ( ! settings.restUrl || ! window.fetch ) {
			return; // The plain form still works with full page loads.
		}
		document
			.querySelectorAll( '.listtrellis[data-listtrellis]' )
			.forEach( init );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
} )();
