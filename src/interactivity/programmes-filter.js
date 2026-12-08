import { store, getContext } from '@wordpress/interactivity';

const resolveTypeFromPath = ( pathname, validSlugs ) => {
	const cleaned = ( pathname || '' ).replace( /^\/+|\/+$/g, '' );
	const parts = cleaned.split( '/' );
	const last = parts[ parts.length - 1 ] || '';
	if ( validSlugs.includes( last ) ) {
		return last;
	}
	return 'all';
};

const { state, actions } = store( 'aberdeen/programmes', {
	state: {
		activeType: 'all',
		isLoading: false,
		isEmpty: false,
		hasError: false,
		errorMessage: '',
		heading: 'All Programmes',
		description: '',
		restBase: '',
		validSlugs: [ 'undergraduate', 'postgraduate' ],
		pendingHtml: '',
		renderVersion: 0,
		get isFilterActive() {
			const ctx = getContext();
			return state.activeType === ( ctx && ctx.type ? ctx.type : 'all' );
		},
		get isNotFilterActive() {
			const ctx = getContext();
			return state.activeType !== ( ctx && ctx.type ? ctx.type : 'all' );
		},
		get ariaCurrentValue() {
			const ctx = getContext();
			return state.activeType === ( ctx && ctx.type ? ctx.type : 'all' )
				? 'page'
				: 'false';
		},
		get showResults() {
			return ! state.isLoading && ! state.isEmpty && ! state.hasError;
		},
	},
	actions: {
		*selectType( event ) {
			if (
				event.metaKey ||
				event.ctrlKey ||
				event.shiftKey ||
				event.altKey
			) {
				return;
			}

			event.preventDefault();

			const context = getContext();
			const target = event.currentTarget;
			const nextType =
				( context && context.type ) ||
				target?.getAttribute( 'data-type' ) ||
				'all';
			const targetUrl = target?.href || window.location.href;

			if ( nextType === state.activeType && ! state.hasError ) {
				return;
			}

			yield actions.fetchProgrammes( nextType, targetUrl, true );
		},
		*fetchProgrammes( nextType, targetUrl, shouldPushState ) {
			state.isLoading = true;
			state.hasError = false;
			state.errorMessage = '';

			try {
				const sep = state.restBase.includes( '?' ) ? '&' : '?';
				const endpoint = `${ state.restBase }${ sep }type=${ encodeURIComponent(
					nextType
				) }`;

				const response = yield fetch( endpoint, {
					method: 'GET',
					headers: {
						Accept: 'application/json',
					},
				} );

				if ( ! response.ok ) {
					throw new Error( `HTTP ${ response.status }` );
				}

				const data = yield response.json();

				state.activeType = data.activeType || nextType;
				state.heading = data.heading || state.heading;
				state.description = data.description || '';
				state.isEmpty = Number( data.totalCount || 0 ) === 0;
				state.pendingHtml = data.html || '';
				state.renderVersion += 1;

				if ( data.docTitle ) {
					document.title = data.docTitle;
				}

				if ( shouldPushState && targetUrl && window.history?.pushState ) {
					window.history.pushState(
						{ type: state.activeType },
						'',
						targetUrl
					);
				}
			} catch ( err ) {
				state.hasError = true;
				state.errorMessage =
					'Unable to load programmes right now. Please try again.';
			} finally {
				state.isLoading = false;
			}
		},
	},
	callbacks: {
		init() {
			window.addEventListener( 'popstate', ( event ) => {
				const nextType =
					event.state && event.state.type
						? event.state.type
						: resolveTypeFromPath(
								window.location.pathname,
								state.validSlugs || []
						  );

				actions.fetchProgrammes(
					nextType,
					window.location.href,
					false
				);
			} );
		},
		syncResults() {
			if ( state.renderVersion < 1 ) {
				return;
			}
			const container = document.getElementById(
				'programmes-results-container'
			);
			if ( container ) {
				container.innerHTML = state.pendingHtml;
			}
		},
	},
} );
