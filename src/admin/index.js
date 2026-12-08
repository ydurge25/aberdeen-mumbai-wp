import { createRoot, render } from '@wordpress/element';
import ProgramMetaApp from './components/ProgramMetaApp';
import './admin.css';

document.addEventListener( 'DOMContentLoaded', () => {
	const rootEl = document.getElementById( 'aberdeen-program-meta-root' );
	const payloadInput = document.getElementById( 'aberdeen-program-meta-payload' );

	if ( ! rootEl ) {
		return;
	}

	let initialMeta = {};
	try {
		const raw = rootEl.getAttribute( 'data-initial-meta' );
		if ( raw ) {
			initialMeta = JSON.parse( raw );
		}
	} catch ( e ) {
		initialMeta = {};
	}

	const app = (
		<ProgramMetaApp
			initialMeta={ initialMeta }
			payloadInput={ payloadInput }
		/>
	);

	if ( typeof createRoot === 'function' ) {
		createRoot( rootEl ).render( app );
	} else {
		render( app, rootEl );
	}
} );
