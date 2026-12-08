import { createRoot, render } from '@wordpress/element';
import HomeAdminApp from './components/HomeAdminApp';
import './home-admin.css';

document.addEventListener( 'DOMContentLoaded', () => {
	const rootEl = document.getElementById( 'aberdeen-home-admin-root' );
	if ( ! rootEl ) {
		return;
	}

	const config = window.aberdeenHomeAdminConfig || {};
	const app = <HomeAdminApp config={ config } />;

	if ( typeof createRoot === 'function' ) {
		createRoot( rootEl ).render( app );
	} else {
		render( app, rootEl );
	}
} );
