const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const DependencyExtractionWebpackPlugin = require( '@wordpress/dependency-extraction-webpack-plugin' );

const adminConfig = {
	...defaultConfig,
	entry: {
		index: path.resolve( __dirname, 'src/admin/index.js' ),
	},
	output: {
		...defaultConfig.output,
		path: path.resolve( __dirname, 'build/admin' ),
	},
};

const homeAdminConfig = {
	...defaultConfig,
	entry: {
		index: path.resolve( __dirname, 'src/home-admin/index.js' ),
	},
	output: {
		...defaultConfig.output,
		path: path.resolve( __dirname, 'build/home-admin' ),
	},
};

const interactivityConfig = {
	...defaultConfig,
	entry: {
		'programmes-filter': path.resolve(
			__dirname,
			'src/interactivity/programmes-filter.js'
		),
	},
	experiments: {
		...defaultConfig.experiments,
		outputModule: true,
	},
	output: {
		...defaultConfig.output,
		path: path.resolve( __dirname, 'build/interactivity' ),
		module: true,
		chunkFormat: 'module',
		environment: {
			...defaultConfig.output.environment,
			module: true,
		},
		library: {
			type: 'module',
		},
	},
	plugins: [
		...defaultConfig.plugins.filter(
			( plugin ) =>
				plugin.constructor.name !== 'DependencyExtractionWebpackPlugin'
		),
		new DependencyExtractionWebpackPlugin(),
	],
};

module.exports = [ adminConfig, homeAdminConfig, interactivityConfig ];
