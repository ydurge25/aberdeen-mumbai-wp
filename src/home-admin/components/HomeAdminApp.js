import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import ImageField from './ImageField';

const TABS = [
	{ id: 'hero', label: __( 'Hero Slider & Stats', 'aberdeen-mumbai' ) },
	{ id: 'why', label: __( 'Why Choose Aberdeen', 'aberdeen-mumbai' ) },
	{ id: 'discover', label: __( 'Discover Mumbai', 'aberdeen-mumbai' ) },
	{ id: 'programmes', label: __( 'Our Programmes', 'aberdeen-mumbai' ) },
	{ id: 'careers', label: __( 'Careers & Mid CTA', 'aberdeen-mumbai' ) },
	{ id: 'life', label: __( 'Students Life', 'aberdeen-mumbai' ) },
	{ id: 'alumni', label: __( 'Alumni Section', 'aberdeen-mumbai' ) },
	{ id: 'news', label: __( 'Latest News & CTA', 'aberdeen-mumbai' ) },
];

export default function HomeAdminApp( { config } ) {
	const [ data, setData ] = useState( () => config.initialContent || {} );
	const [ activeTab, setActiveTab ] = useState( 'hero' );
	const [ saving, setSaving ] = useState( false );
	const [ status, setStatus ] = useState( null );

	const updateSection = ( sectionKey, field, value ) => {
		setData( ( prev ) => ( {
			...prev,
			[ sectionKey ]: {
				...( prev[ sectionKey ] || {} ),
				[ field ]: value,
			},
		} ) );
	};

	const updateListItem = ( path, index, patch ) => {
		setData( ( prev ) => {
			if ( Array.isArray( prev[ path ] ) ) {
				return {
					...prev,
					[ path ]: prev[ path ].map( ( item, i ) =>
						i === index ? { ...item, ...patch } : item
					),
				};
			}
			const [ sectionKey, listKey ] = path.split( '.' );
			const list = prev[ sectionKey ]?.[ listKey ] || [];
			return {
				...prev,
				[ sectionKey ]: {
					...prev[ sectionKey ],
					[ listKey ]: list.map( ( item, i ) =>
						i === index ? { ...item, ...patch } : item
					),
				},
			};
		} );
	};

	const moveListItem = ( path, fromIndex, toIndex ) => {
		setData( ( prev ) => {
			const isTop = Array.isArray( prev[ path ] );
			const list = isTop
				? [ ...prev[ path ] ]
				: [ ...( prev[ path.split( '.' )[ 0 ] ]?.[ path.split( '.' )[ 1 ] ] || [] ) ];

			if ( toIndex < 0 || toIndex >= list.length ) {
				return prev;
			}
			const [ moved ] = list.splice( fromIndex, 1 );
			list.splice( toIndex, 0, moved );

			if ( isTop ) {
				return { ...prev, [ path ]: list };
			}
			const [ sectionKey, listKey ] = path.split( '.' );
			return {
				...prev,
				[ sectionKey ]: {
					...prev[ sectionKey ],
					[ listKey ]: list,
				},
			};
		} );
	};

	const addListItem = ( path, template ) => {
		setData( ( prev ) => {
			if ( Array.isArray( prev[ path ] ) ) {
				return { ...prev, [ path ]: [ ...prev[ path ], template ] };
			}
			const [ sectionKey, listKey ] = path.split( '.' );
			const list = prev[ sectionKey ]?.[ listKey ] || [];
			return {
				...prev,
				[ sectionKey ]: {
					...prev[ sectionKey ],
					[ listKey ]: [ ...list, template ],
				},
			};
		} );
	};

	const removeListItem = ( path, index ) => {
		setData( ( prev ) => {
			if ( Array.isArray( prev[ path ] ) ) {
				return {
					...prev,
					[ path ]: prev[ path ].filter( ( _, i ) => i !== index ),
				};
			}
			const [ sectionKey, listKey ] = path.split( '.' );
			const list = prev[ sectionKey ]?.[ listKey ] || [];
			return {
				...prev,
				[ sectionKey ]: {
					...prev[ sectionKey ],
					[ listKey ]: list.filter( ( _, i ) => i !== index ),
				},
			};
		} );
	};

	const handleSave = async () => {
		setSaving( true );
		setStatus( null );
		try {
			const res = await window.fetch( config.endpoint, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-WP-Nonce': config.nonce,
				},
				credentials: 'same-origin',
				body: JSON.stringify( data ),
			} );
			const json = await res.json();
			if ( ! res.ok ) {
				throw new Error( json?.message || 'Save failed.' );
			}
			if ( json.content ) {
				setData( json.content );
			}
			setStatus( {
				type: 'success',
				text: __( 'Home page content saved and published.', 'aberdeen-mumbai' ),
			} );
		} catch ( err ) {
			setStatus( {
				type: 'error',
				text: err.message || __( 'Unable to save content.', 'aberdeen-mumbai' ),
			} );
		} finally {
			setSaving( false );
		}
	};

	const handleReset = async () => {
		if (
			! window.confirm(
				__( 'Reset all Home Page sections back to default theme content?', 'aberdeen-mumbai' )
			)
		) {
			return;
		}
		setSaving( true );
		setStatus( null );
		try {
			const res = await window.fetch( config.endpoint, {
				method: 'DELETE',
				headers: { 'X-WP-Nonce': config.nonce },
				credentials: 'same-origin',
			} );
			const json = await res.json();
			if ( json.content ) {
				setData( json.content );
			}
			setStatus( {
				type: 'success',
				text: __( 'Home page content reset to defaults.', 'aberdeen-mumbai' ),
			} );
		} catch ( err ) {
			setStatus( { type: 'error', text: err.message } );
		} finally {
			setSaving( false );
		}
	};

	const renderRepeaterControls = ( path, index, total ) => (
		<div className="ha-item-card__actions">
			<button
				type="button"
				className="ha-btn ha-btn--secondary ha-btn--sm"
				disabled={ index === 0 }
				onClick={ () => moveListItem( path, index, index - 1 ) }
			>
				&uarr;
			</button>
			<button
				type="button"
				className="ha-btn ha-btn--secondary ha-btn--sm"
				disabled={ index === total - 1 }
				onClick={ () => moveListItem( path, index, index + 1 ) }
			>
				&darr;
			</button>
			<button
				type="button"
				className="ha-btn ha-btn--danger ha-btn--sm"
				disabled={ total <= 1 }
				onClick={ () => removeListItem( path, index ) }
			>
				{ __( 'Remove', 'aberdeen-mumbai' ) }
			</button>
		</div>
	);

	return (
		<div className="aberdeen-home-admin">
			<div className="ha-topbar">
				<div>
					<h1 className="ha-topbar__title">
						{ __( 'Home Page Content Manager', 'aberdeen-mumbai' ) }
					</h1>
					<p className="ha-topbar__subtitle">
						{ __( 'Edit all sections, images, and cards rendered on the University of Aberdeen Mumbai homepage.', 'aberdeen-mumbai' ) }
					</p>
				</div>
				<div className="ha-topbar__actions">
					<a
						href={ config.homeUrl }
						target="_blank"
						rel="noopener noreferrer"
						className="ha-btn ha-btn--ghost-light"
					>
						{ __( 'View Home Page', 'aberdeen-mumbai' ) } &rarr;
					</a>
					<button
						type="button"
						className="ha-btn ha-btn--ghost-light"
						onClick={ handleReset }
						disabled={ saving }
					>
						{ __( 'Reset Defaults', 'aberdeen-mumbai' ) }
					</button>
					<button
						type="button"
						className="ha-btn ha-btn--gold"
						onClick={ handleSave }
						disabled={ saving }
					>
						{ saving
							? __( 'Saving...', 'aberdeen-mumbai' )
							: __( 'Save Home Content', 'aberdeen-mumbai' ) }
					</button>
				</div>
			</div>

			{ status && (
				<div className={ `ha-status-banner ha-status-banner--${ status.type }` }>
					{ status.text }
				</div>
			) }

			<div className="ha-layout">
				<nav className="ha-tabs" aria-label={ __( 'Home Page Sections', 'aberdeen-mumbai' ) }>
					{ TABS.map( ( tab ) => (
						<button
							key={ tab.id }
							type="button"
							className={ `ha-tab ${ activeTab === tab.id ? 'is-active' : '' }` }
							onClick={ () => setActiveTab( tab.id ) }
						>
							{ tab.label }
						</button>
					) ) }
				</nav>

				<div className="ha-panel">
					{ activeTab === 'hero' && (
						<>
							<div className="ha-panel__header">
								<h2 className="ha-panel__title">{ __( 'Hero Slider Slides', 'aberdeen-mumbai' ) }</h2>
								<button
									type="button"
									className="ha-btn ha-btn--secondary ha-btn--sm"
									onClick={ () =>
										addListItem( 'hero_slides', {
											headline: '',
											subhead: '',
											image_id: 0,
											image_url: config.defaults?.hero_slides?.[ 0 ]?.image_url || '',
											image_alt: '',
										} )
									}
								>
									+ { __( 'Add Slide', 'aberdeen-mumbai' ) }
								</button>
							</div>
							{ ( data.hero_slides || [] ).map( ( slide, i ) => (
								<div className="ha-item-card" key={ i }>
									<div className="ha-item-card__top">
										<span className="ha-item-card__badge">Slide #{ i + 1 }</span>
										{ renderRepeaterControls( 'hero_slides', i, data.hero_slides.length ) }
									</div>
									<div className="ha-field">
										<label>{ __( 'Headline', 'aberdeen-mumbai' ) }</label>
										<input
											type="text"
											className="ha-input"
											value={ slide.headline || '' }
											onChange={ ( e ) => updateListItem( 'hero_slides', i, { headline: e.target.value } ) }
										/>
									</div>
									<div className="ha-field">
										<label>{ __( 'Subheading', 'aberdeen-mumbai' ) }</label>
										<textarea
											rows={ 2 }
											className="ha-textarea"
											value={ slide.subhead || '' }
											onChange={ ( e ) => updateListItem( 'hero_slides', i, { subhead: e.target.value } ) }
										/>
									</div>
									<ImageField
										label={ __( 'Slide Background Image', 'aberdeen-mumbai' ) }
										imageId={ slide.image_id || 0 }
										imageUrl={ slide.image_url || '' }
										imageAlt={ slide.image_alt || '' }
										onChangeImage={ ( id, url, alt ) =>
											updateListItem( 'hero_slides', i, {
												image_id: id,
												image_url: url || config.defaults?.hero_slides?.[ 0 ]?.image_url || '',
												image_alt: alt,
											} )
										}
										onChangeAlt={ ( alt ) => updateListItem( 'hero_slides', i, { image_alt: alt } ) }
									/>
								</div>
							) ) }

							<div className="ha-panel__header" style={ { marginTop: '24px' } }>
								<h2 className="ha-panel__title">{ __( 'Hero Stat Cards', 'aberdeen-mumbai' ) }</h2>
								<button
									type="button"
									className="ha-btn ha-btn--secondary ha-btn--sm"
									onClick={ () =>
										addListItem( 'stat_cards', {
											title: '',
											text: '',
											image_id: 0,
											image_url: config.defaults?.stat_cards?.[ 0 ]?.image_url || '',
											image_alt: '',
										} )
									}
								>
									+ { __( 'Add Stat Card', 'aberdeen-mumbai' ) }
								</button>
							</div>
							{ ( data.stat_cards || [] ).map( ( card, i ) => (
								<div className="ha-item-card" key={ i }>
									<div className="ha-item-card__top">
										<span className="ha-item-card__badge">Stat Card #{ i + 1 }</span>
										{ renderRepeaterControls( 'stat_cards', i, data.stat_cards.length ) }
									</div>
									<div className="ha-grid-2">
										<div className="ha-field">
											<label>{ __( 'Stat Title (e.g. Top 20)', 'aberdeen-mumbai' ) }</label>
											<input
												type="text"
												className="ha-input"
												value={ card.title || '' }
												onChange={ ( e ) => updateListItem( 'stat_cards', i, { title: e.target.value } ) }
											/>
										</div>
										<div className="ha-field">
											<label>{ __( 'Description', 'aberdeen-mumbai' ) }</label>
											<input
												type="text"
												className="ha-input"
												value={ card.text || '' }
												onChange={ ( e ) => updateListItem( 'stat_cards', i, { text: e.target.value } ) }
											/>
										</div>
									</div>
									<ImageField
										label={ __( 'Card Image', 'aberdeen-mumbai' ) }
										imageId={ card.image_id || 0 }
										imageUrl={ card.image_url || '' }
										imageAlt={ card.image_alt || '' }
										onChangeImage={ ( id, url, alt ) =>
											updateListItem( 'stat_cards', i, {
												image_id: id,
												image_url: url || config.defaults?.stat_cards?.[ 0 ]?.image_url || '',
												image_alt: alt,
											} )
										}
										onChangeAlt={ ( alt ) => updateListItem( 'stat_cards', i, { image_alt: alt } ) }
									/>
								</div>
							) ) }
						</>
					) }

					{ activeTab === 'why' && (
						<>
							<div className="ha-panel__header">
								<h2 className="ha-panel__title">{ __( 'Why Choose Aberdeen', 'aberdeen-mumbai' ) }</h2>
								<button
									type="button"
									className="ha-btn ha-btn--secondary ha-btn--sm"
									onClick={ () =>
										addListItem( 'why_aberdeen.cards', {
											title: '',
											text: '',
											image_id: 0,
											image_url: config.defaults?.why_aberdeen?.cards?.[ 0 ]?.image_url || '',
											image_alt: '',
										} )
									}
								>
									+ { __( 'Add Card', 'aberdeen-mumbai' ) }
								</button>
							</div>
							<div className="ha-field">
								<label>{ __( 'Section Heading', 'aberdeen-mumbai' ) }</label>
								<input
									type="text"
									className="ha-input"
									value={ data.why_aberdeen?.heading || '' }
									onChange={ ( e ) => updateSection( 'why_aberdeen', 'heading', e.target.value ) }
								/>
							</div>
							<div className="ha-field">
								<label>{ __( 'Section Subtitle', 'aberdeen-mumbai' ) }</label>
								<textarea
									rows={ 2 }
									className="ha-textarea"
									value={ data.why_aberdeen?.subtitle || '' }
									onChange={ ( e ) => updateSection( 'why_aberdeen', 'subtitle', e.target.value ) }
								/>
							</div>
							{ ( data.why_aberdeen?.cards || [] ).map( ( card, i ) => (
								<div className="ha-item-card" key={ i }>
									<div className="ha-item-card__top">
										<span className="ha-item-card__badge">Card #{ i + 1 }</span>
										{ renderRepeaterControls( 'why_aberdeen.cards', i, data.why_aberdeen.cards.length ) }
									</div>
									<div className="ha-field">
										<label>{ __( 'Card Title', 'aberdeen-mumbai' ) }</label>
										<input
											type="text"
											className="ha-input"
											value={ card.title || '' }
											onChange={ ( e ) => updateListItem( 'why_aberdeen.cards', i, { title: e.target.value } ) }
										/>
									</div>
									<div className="ha-field">
										<label>{ __( 'Card Description', 'aberdeen-mumbai' ) }</label>
										<textarea
											rows={ 2 }
											className="ha-textarea"
											value={ card.text || '' }
											onChange={ ( e ) => updateListItem( 'why_aberdeen.cards', i, { text: e.target.value } ) }
										/>
									</div>
									<ImageField
										label={ __( 'Card Image', 'aberdeen-mumbai' ) }
										imageId={ card.image_id || 0 }
										imageUrl={ card.image_url || '' }
										imageAlt={ card.image_alt || '' }
										onChangeImage={ ( id, url, alt ) =>
											updateListItem( 'why_aberdeen.cards', i, {
												image_id: id,
												image_url: url || config.defaults?.why_aberdeen?.cards?.[ 0 ]?.image_url || '',
												image_alt: alt,
											} )
										}
										onChangeAlt={ ( alt ) => updateListItem( 'why_aberdeen.cards', i, { image_alt: alt } ) }
									/>
								</div>
							) ) }
						</>
					) }

					{ activeTab === 'discover' && (
						<>
							<div className="ha-panel__header">
								<h2 className="ha-panel__title">{ __( 'Discover Aberdeen Mumbai', 'aberdeen-mumbai' ) }</h2>
							</div>
							<div className="ha-field">
								<label>{ __( 'Section Heading', 'aberdeen-mumbai' ) }</label>
								<input
									type="text"
									className="ha-input"
									value={ data.discover?.heading || '' }
									onChange={ ( e ) => updateSection( 'discover', 'heading', e.target.value ) }
								/>
							</div>
							<div className="ha-field">
								<label>{ __( 'Description', 'aberdeen-mumbai' ) }</label>
								<textarea
									rows={ 4 }
									className="ha-textarea"
									value={ data.discover?.description || '' }
									onChange={ ( e ) => updateSection( 'discover', 'description', e.target.value ) }
								/>
							</div>
							<ImageField
								label={ __( 'Banner Image', 'aberdeen-mumbai' ) }
								imageId={ data.discover?.image_id || 0 }
								imageUrl={ data.discover?.image_url || '' }
								imageAlt={ data.discover?.image_alt || '' }
								onChangeImage={ ( id, url, alt ) => {
									updateSection( 'discover', 'image_id', id );
									updateSection( 'discover', 'image_url', url || config.defaults?.discover?.image_url || '' );
									updateSection( 'discover', 'image_alt', alt );
								} }
								onChangeAlt={ ( alt ) => updateSection( 'discover', 'image_alt', alt ) }
							/>
						</>
					) }

					{ activeTab === 'programmes' && (
						<>
							<div className="ha-panel__header">
								<h2 className="ha-panel__title">{ __( 'Our Programmes Section', 'aberdeen-mumbai' ) }</h2>
							</div>
							<div className="ha-field">
								<label>{ __( 'Section Heading', 'aberdeen-mumbai' ) }</label>
								<input
									type="text"
									className="ha-input"
									value={ data.programmes?.heading || '' }
									onChange={ ( e ) => updateSection( 'programmes', 'heading', e.target.value ) }
								/>
							</div>
							<div className="ha-item-card">
								<div className="ha-item-card__top">
									<span className="ha-item-card__badge">{ __( 'Undergraduate Card', 'aberdeen-mumbai' ) }</span>
								</div>
								<div className="ha-grid-2">
									<div className="ha-field">
										<label>{ __( 'Title', 'aberdeen-mumbai' ) }</label>
										<input
											type="text"
											className="ha-input"
											value={ data.programmes?.ug_title || '' }
											onChange={ ( e ) => updateSection( 'programmes', 'ug_title', e.target.value ) }
										/>
									</div>
									<div className="ha-field">
										<label>{ __( 'Link Label', 'aberdeen-mumbai' ) }</label>
										<input
											type="text"
											className="ha-input"
											value={ data.programmes?.ug_cta_label || '' }
											onChange={ ( e ) => updateSection( 'programmes', 'ug_cta_label', e.target.value ) }
										/>
									</div>
								</div>
								<div className="ha-field">
									<label>{ __( 'Description', 'aberdeen-mumbai' ) }</label>
									<textarea
										rows={ 2 }
										className="ha-textarea"
										value={ data.programmes?.ug_desc || '' }
										onChange={ ( e ) => updateSection( 'programmes', 'ug_desc', e.target.value ) }
									/>
								</div>
								<ImageField
									label={ __( 'Undergraduate Image', 'aberdeen-mumbai' ) }
									imageId={ data.programmes?.ug_image_id || 0 }
									imageUrl={ data.programmes?.ug_image_url || '' }
									imageAlt={ data.programmes?.ug_image_alt || '' }
									onChangeImage={ ( id, url, alt ) => {
										updateSection( 'programmes', 'ug_image_id', id );
										updateSection( 'programmes', 'ug_image_url', url || config.defaults?.programmes?.ug_image_url || '' );
										updateSection( 'programmes', 'ug_image_alt', alt );
									} }
									onChangeAlt={ ( alt ) => updateSection( 'programmes', 'ug_image_alt', alt ) }
								/>
							</div>

							<div className="ha-item-card">
								<div className="ha-item-card__top">
									<span className="ha-item-card__badge">{ __( 'Postgraduate Card', 'aberdeen-mumbai' ) }</span>
								</div>
								<div className="ha-grid-2">
									<div className="ha-field">
										<label>{ __( 'Title', 'aberdeen-mumbai' ) }</label>
										<input
											type="text"
											className="ha-input"
											value={ data.programmes?.pg_title || '' }
											onChange={ ( e ) => updateSection( 'programmes', 'pg_title', e.target.value ) }
										/>
									</div>
									<div className="ha-field">
										<label>{ __( 'Link Label', 'aberdeen-mumbai' ) }</label>
										<input
											type="text"
											className="ha-input"
											value={ data.programmes?.pg_cta_label || '' }
											onChange={ ( e ) => updateSection( 'programmes', 'pg_cta_label', e.target.value ) }
										/>
									</div>
								</div>
								<div className="ha-field">
									<label>{ __( 'Description', 'aberdeen-mumbai' ) }</label>
									<textarea
										rows={ 2 }
										className="ha-textarea"
										value={ data.programmes?.pg_desc || '' }
										onChange={ ( e ) => updateSection( 'programmes', 'pg_desc', e.target.value ) }
									/>
								</div>
								<ImageField
									label={ __( 'Postgraduate Image', 'aberdeen-mumbai' ) }
									imageId={ data.programmes?.pg_image_id || 0 }
									imageUrl={ data.programmes?.pg_image_url || '' }
									imageAlt={ data.programmes?.pg_image_alt || '' }
									onChangeImage={ ( id, url, alt ) => {
										updateSection( 'programmes', 'pg_image_id', id );
										updateSection( 'programmes', 'pg_image_url', url || config.defaults?.programmes?.pg_image_url || '' );
										updateSection( 'programmes', 'pg_image_alt', alt );
									} }
									onChangeAlt={ ( alt ) => updateSection( 'programmes', 'pg_image_alt', alt ) }
								/>
							</div>
						</>
					) }

					{ activeTab === 'careers' && (
						<>
							<div className="ha-panel__header">
								<h2 className="ha-panel__title">{ __( 'Careers & Employability', 'aberdeen-mumbai' ) }</h2>
							</div>
							<div className="ha-grid-2">
								<div className="ha-field">
									<label>{ __( 'Section Heading', 'aberdeen-mumbai' ) }</label>
									<input
										type="text"
										className="ha-input"
										value={ data.careers?.heading || '' }
										onChange={ ( e ) => updateSection( 'careers', 'heading', e.target.value ) }
									/>
								</div>
								<div className="ha-field">
									<label>{ __( 'Button Label', 'aberdeen-mumbai' ) }</label>
									<input
										type="text"
										className="ha-input"
										value={ data.careers?.cta_label || '' }
										onChange={ ( e ) => updateSection( 'careers', 'cta_label', e.target.value ) }
									/>
								</div>
							</div>
							<div className="ha-field">
								<label>{ __( 'Paragraph 1', 'aberdeen-mumbai' ) }</label>
								<textarea
									rows={ 3 }
									className="ha-textarea"
									value={ data.careers?.paragraph_1 || '' }
									onChange={ ( e ) => updateSection( 'careers', 'paragraph_1', e.target.value ) }
								/>
							</div>
							<div className="ha-field">
								<label>{ __( 'Paragraph 2', 'aberdeen-mumbai' ) }</label>
								<textarea
									rows={ 3 }
									className="ha-textarea"
									value={ data.careers?.paragraph_2 || '' }
									onChange={ ( e ) => updateSection( 'careers', 'paragraph_2', e.target.value ) }
								/>
							</div>
							<ImageField
								label={ __( 'Careers Image', 'aberdeen-mumbai' ) }
								imageId={ data.careers?.image_id || 0 }
								imageUrl={ data.careers?.image_url || '' }
								imageAlt={ data.careers?.image_alt || '' }
								onChangeImage={ ( id, url, alt ) => {
									updateSection( 'careers', 'image_id', id );
									updateSection( 'careers', 'image_url', url || config.defaults?.careers?.image_url || '' );
									updateSection( 'careers', 'image_alt', alt );
								} }
								onChangeAlt={ ( alt ) => updateSection( 'careers', 'image_alt', alt ) }
							/>

							<div className="ha-panel__header" style={ { marginTop: '24px' } }>
								<h2 className="ha-panel__title">{ __( 'Mid-Page CTA Banner', 'aberdeen-mumbai' ) }</h2>
							</div>
							<div className="ha-grid-2">
								<div className="ha-field">
									<label>{ __( 'CTA Heading', 'aberdeen-mumbai' ) }</label>
									<input
										type="text"
										className="ha-input"
										value={ data.mid_cta?.heading || '' }
										onChange={ ( e ) => updateSection( 'mid_cta', 'heading', e.target.value ) }
									/>
								</div>
								<div className="ha-field">
									<label>{ __( 'Button Label', 'aberdeen-mumbai' ) }</label>
									<input
										type="text"
										className="ha-input"
										value={ data.mid_cta?.button_label || '' }
										onChange={ ( e ) => updateSection( 'mid_cta', 'button_label', e.target.value ) }
									/>
								</div>
							</div>
							<div className="ha-field">
								<label>{ __( 'CTA Description', 'aberdeen-mumbai' ) }</label>
								<textarea
									rows={ 2 }
									className="ha-textarea"
									value={ data.mid_cta?.text || '' }
									onChange={ ( e ) => updateSection( 'mid_cta', 'text', e.target.value ) }
								/>
							</div>
							<ImageField
								label={ __( 'CTA Portrait Image', 'aberdeen-mumbai' ) }
								imageId={ data.mid_cta?.image_id || 0 }
								imageUrl={ data.mid_cta?.image_url || '' }
								imageAlt={ data.mid_cta?.image_alt || '' }
								onChangeImage={ ( id, url, alt ) => {
									updateSection( 'mid_cta', 'image_id', id );
									updateSection( 'mid_cta', 'image_url', url || config.defaults?.mid_cta?.image_url || '' );
									updateSection( 'mid_cta', 'image_alt', alt );
								} }
								onChangeAlt={ ( alt ) => updateSection( 'mid_cta', 'image_alt', alt ) }
							/>
						</>
					) }

					{ activeTab === 'life' && (
						<>
							<div className="ha-panel__header">
								<h2 className="ha-panel__title">{ __( 'Students Life at Aberdeen', 'aberdeen-mumbai' ) }</h2>
								<button
									type="button"
									className="ha-btn ha-btn--secondary ha-btn--sm"
									onClick={ () =>
										addListItem( 'student_life.cards', {
											title: '',
											text: '',
											image_id: 0,
											image_url: config.defaults?.student_life?.cards?.[ 0 ]?.image_url || '',
											image_alt: '',
										} )
									}
								>
									+ { __( 'Add Card', 'aberdeen-mumbai' ) }
								</button>
							</div>
							<div className="ha-grid-2">
								<div className="ha-field">
									<label>{ __( 'Section Heading', 'aberdeen-mumbai' ) }</label>
									<input
										type="text"
										className="ha-input"
										value={ data.student_life?.heading || '' }
										onChange={ ( e ) => updateSection( 'student_life', 'heading', e.target.value ) }
									/>
								</div>
								<div className="ha-field">
									<label>{ __( 'Mobile CTA Label', 'aberdeen-mumbai' ) }</label>
									<input
										type="text"
										className="ha-input"
										value={ data.student_life?.cta_label || '' }
										onChange={ ( e ) => updateSection( 'student_life', 'cta_label', e.target.value ) }
									/>
								</div>
							</div>
							<div className="ha-field">
								<label>{ __( 'Section Subtitle', 'aberdeen-mumbai' ) }</label>
								<textarea
									rows={ 2 }
									className="ha-textarea"
									value={ data.student_life?.subtitle || '' }
									onChange={ ( e ) => updateSection( 'student_life', 'subtitle', e.target.value ) }
								/>
							</div>
							{ ( data.student_life?.cards || [] ).map( ( card, i ) => (
								<div className="ha-item-card" key={ i }>
									<div className="ha-item-card__top">
										<span className="ha-item-card__badge">Life Card #{ i + 1 }</span>
										{ renderRepeaterControls( 'student_life.cards', i, data.student_life.cards.length ) }
									</div>
									<div className="ha-field">
										<label>{ __( 'Card Title', 'aberdeen-mumbai' ) }</label>
										<input
											type="text"
											className="ha-input"
											value={ card.title || '' }
											onChange={ ( e ) => updateListItem( 'student_life.cards', i, { title: e.target.value } ) }
										/>
									</div>
									<div className="ha-field">
										<label>{ __( 'Card Text', 'aberdeen-mumbai' ) }</label>
										<textarea
											rows={ 2 }
											className="ha-textarea"
											value={ card.text || '' }
											onChange={ ( e ) => updateListItem( 'student_life.cards', i, { text: e.target.value } ) }
										/>
									</div>
									<ImageField
										label={ __( 'Card Image', 'aberdeen-mumbai' ) }
										imageId={ card.image_id || 0 }
										imageUrl={ card.image_url || '' }
										imageAlt={ card.image_alt || '' }
										onChangeImage={ ( id, url, alt ) =>
											updateListItem( 'student_life.cards', i, {
												image_id: id,
												image_url: url || config.defaults?.student_life?.cards?.[ 0 ]?.image_url || '',
												image_alt: alt,
											} )
										}
										onChangeAlt={ ( alt ) => updateListItem( 'student_life.cards', i, { image_alt: alt } ) }
									/>
								</div>
							) ) }
						</>
					) }

					{ activeTab === 'alumni' && (
						<>
							<div className="ha-panel__header">
								<h2 className="ha-panel__title">{ __( 'Discover Our Alumni', 'aberdeen-mumbai' ) }</h2>
							</div>
							<div className="ha-grid-2">
								<div className="ha-field">
									<label>{ __( 'Section Heading', 'aberdeen-mumbai' ) }</label>
									<input
										type="text"
										className="ha-input"
										value={ data.alumni?.heading || '' }
										onChange={ ( e ) => updateSection( 'alumni', 'heading', e.target.value ) }
									/>
								</div>
								<div className="ha-field">
									<label>{ __( 'Button Label', 'aberdeen-mumbai' ) }</label>
									<input
										type="text"
										className="ha-input"
										value={ data.alumni?.cta_label || '' }
										onChange={ ( e ) => updateSection( 'alumni', 'cta_label', e.target.value ) }
									/>
								</div>
							</div>
							<div className="ha-field">
								<label>{ __( 'Paragraph 1', 'aberdeen-mumbai' ) }</label>
								<textarea
									rows={ 3 }
									className="ha-textarea"
									value={ data.alumni?.paragraph_1 || '' }
									onChange={ ( e ) => updateSection( 'alumni', 'paragraph_1', e.target.value ) }
								/>
							</div>
							<div className="ha-field">
								<label>{ __( 'Paragraph 2', 'aberdeen-mumbai' ) }</label>
								<textarea
									rows={ 3 }
									className="ha-textarea"
									value={ data.alumni?.paragraph_2 || '' }
									onChange={ ( e ) => updateSection( 'alumni', 'paragraph_2', e.target.value ) }
								/>
							</div>
							<ImageField
								label={ __( 'Alumni Image', 'aberdeen-mumbai' ) }
								imageId={ data.alumni?.image_id || 0 }
								imageUrl={ data.alumni?.image_url || '' }
								imageAlt={ data.alumni?.image_alt || '' }
								onChangeImage={ ( id, url, alt ) => {
									updateSection( 'alumni', 'image_id', id );
									updateSection( 'alumni', 'image_url', url || config.defaults?.alumni?.image_url || '' );
									updateSection( 'alumni', 'image_alt', alt );
								} }
								onChangeAlt={ ( alt ) => updateSection( 'alumni', 'image_alt', alt ) }
							/>
						</>
					) }

					{ activeTab === 'news' && (
						<>
							<div className="ha-panel__header">
								<h2 className="ha-panel__title">{ __( 'Latest News', 'aberdeen-mumbai' ) }</h2>
								<button
									type="button"
									className="ha-btn ha-btn--secondary ha-btn--sm"
									onClick={ () =>
										addListItem( 'news.items', {
											title: '',
											image_id: 0,
											image_url: config.defaults?.news?.items?.[ 0 ]?.image_url || '',
											image_alt: '',
										} )
									}
								>
									+ { __( 'Add News Row', 'aberdeen-mumbai' ) }
								</button>
							</div>
							<div className="ha-field">
								<label>{ __( 'Section Heading', 'aberdeen-mumbai' ) }</label>
								<input
									type="text"
									className="ha-input"
									value={ data.news?.heading || '' }
									onChange={ ( e ) => updateSection( 'news', 'heading', e.target.value ) }
								/>
							</div>
							<div className="ha-item-card">
								<div className="ha-item-card__top">
									<span className="ha-item-card__badge">{ __( 'Featured News Card', 'aberdeen-mumbai' ) }</span>
								</div>
								<div className="ha-grid-2">
									<div className="ha-field">
										<label>{ __( 'Featured Title', 'aberdeen-mumbai' ) }</label>
										<input
											type="text"
											className="ha-input"
											value={ data.news?.featured?.title || '' }
											onChange={ ( e ) =>
												updateSection( 'news', 'featured', {
													...( data.news?.featured || {} ),
													title: e.target.value,
												} )
											}
										/>
									</div>
									<div className="ha-field">
										<label>{ __( 'Read More Label', 'aberdeen-mumbai' ) }</label>
										<input
											type="text"
											className="ha-input"
											value={ data.news?.featured?.link_label || '' }
											onChange={ ( e ) =>
												updateSection( 'news', 'featured', {
													...( data.news?.featured || {} ),
													link_label: e.target.value,
												} )
											}
										/>
									</div>
								</div>
								<div className="ha-field">
									<label>{ __( 'Featured Description', 'aberdeen-mumbai' ) }</label>
									<textarea
										rows={ 3 }
										className="ha-textarea"
										value={ data.news?.featured?.description || '' }
										onChange={ ( e ) =>
											updateSection( 'news', 'featured', {
												...( data.news?.featured || {} ),
												description: e.target.value,
											} )
										}
									/>
								</div>
								<ImageField
									label={ __( 'Featured News Image', 'aberdeen-mumbai' ) }
									imageId={ data.news?.featured?.image_id || 0 }
									imageUrl={ data.news?.featured?.image_url || '' }
									imageAlt={ data.news?.featured?.image_alt || '' }
									onChangeImage={ ( id, url, alt ) =>
										updateSection( 'news', 'featured', {
											...( data.news?.featured || {} ),
											image_id: id,
											image_url: url || config.defaults?.news?.featured?.image_url || '',
											image_alt: alt,
										} )
									}
									onChangeAlt={ ( alt ) =>
										updateSection( 'news', 'featured', {
											...( data.news?.featured || {} ),
											image_alt: alt,
										} )
									}
								/>
							</div>

							{ ( data.news?.items || [] ).map( ( item, i ) => (
								<div className="ha-item-card" key={ i }>
									<div className="ha-item-card__top">
										<span className="ha-item-card__badge">News Row #{ i + 1 }</span>
										{ renderRepeaterControls( 'news.items', i, data.news.items.length ) }
									</div>
									<div className="ha-field">
										<label>{ __( 'Headline', 'aberdeen-mumbai' ) }</label>
										<input
											type="text"
											className="ha-input"
											value={ item.title || '' }
											onChange={ ( e ) => updateListItem( 'news.items', i, { title: e.target.value } ) }
										/>
									</div>
									<ImageField
										label={ __( 'Thumbnail', 'aberdeen-mumbai' ) }
										imageId={ item.image_id || 0 }
										imageUrl={ item.image_url || '' }
										imageAlt={ item.image_alt || '' }
										onChangeImage={ ( id, url, alt ) =>
											updateListItem( 'news.items', i, {
												image_id: id,
												image_url: url || config.defaults?.news?.items?.[ 0 ]?.image_url || '',
												image_alt: alt,
											} )
										}
										onChangeAlt={ ( alt ) => updateListItem( 'news.items', i, { image_alt: alt } ) }
									/>
								</div>
							) ) }

							<div className="ha-panel__header" style={ { marginTop: '24px' } }>
								<h2 className="ha-panel__title">{ __( 'Bottom CTA Banner', 'aberdeen-mumbai' ) }</h2>
							</div>
							<div className="ha-grid-2">
								<div className="ha-field">
									<label>{ __( 'CTA Heading', 'aberdeen-mumbai' ) }</label>
									<input
										type="text"
										className="ha-input"
										value={ data.bottom_cta?.heading || '' }
										onChange={ ( e ) => updateSection( 'bottom_cta', 'heading', e.target.value ) }
									/>
								</div>
								<div className="ha-field">
									<label>{ __( 'Button Label', 'aberdeen-mumbai' ) }</label>
									<input
										type="text"
										className="ha-input"
										value={ data.bottom_cta?.button_label || '' }
										onChange={ ( e ) => updateSection( 'bottom_cta', 'button_label', e.target.value ) }
									/>
								</div>
							</div>
							<div className="ha-field">
								<label>{ __( 'CTA Description', 'aberdeen-mumbai' ) }</label>
								<textarea
									rows={ 2 }
									className="ha-textarea"
									value={ data.bottom_cta?.text || '' }
									onChange={ ( e ) => updateSection( 'bottom_cta', 'text', e.target.value ) }
								/>
							</div>
							<ImageField
								label={ __( 'Bottom CTA Image', 'aberdeen-mumbai' ) }
								imageId={ data.bottom_cta?.image_id || 0 }
								imageUrl={ data.bottom_cta?.image_url || '' }
								imageAlt={ data.bottom_cta?.image_alt || '' }
								onChangeImage={ ( id, url, alt ) => {
									updateSection( 'bottom_cta', 'image_id', id );
									updateSection( 'bottom_cta', 'image_url', url || config.defaults?.bottom_cta?.image_url || '' );
									updateSection( 'bottom_cta', 'image_alt', alt );
								} }
								onChangeAlt={ ( alt ) => updateSection( 'bottom_cta', 'image_alt', alt ) }
							/>
						</>
					) }
				</div>
			</div>
		</div>
	);
}
