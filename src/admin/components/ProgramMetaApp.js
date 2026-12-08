import { useState, useEffect } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import ContentSectionRow from './ContentSectionRow';

const createEmptySection = () => ( {
	id: 'sec_' + Date.now() + '_' + Math.floor( Math.random() * 1000 ),
	title: '',
	description: '',
	image_id: 0,
	image_url: '',
} );

export default function ProgramMetaApp( { initialMeta, payloadInput } ) {
	const [ academicYear, setAcademicYear ] = useState(
		initialMeta?.academic_year || ''
	);
	const [ duration, setDuration ] = useState( initialMeta?.duration || '' );
	const [ sections, setSections ] = useState( () => {
		const raw = Array.isArray( initialMeta?.content_sections )
			? initialMeta.content_sections
			: [];
		return raw.map( ( item, idx ) => ( {
			id: item.id || `sec_${ idx }_${ Date.now() }`,
			title: item.title || '',
			description: item.description || '',
			image_id: Number( item.image_id ) || 0,
			image_url: item.image_url || '',
		} ) );
	} );

	const [ expandedIds, setExpandedIds ] = useState( () =>
		sections.length > 0 ? [ sections[ 0 ].id ] : []
	);
	const [ dragIndex, setDragIndex ] = useState( null );
	const [ dragOverIndex, setDragOverIndex ] = useState( null );

	// Keep the hidden metabox payload input synchronized for nonce-protected PHP save.
	useEffect( () => {
		if ( ! payloadInput ) {
			return;
		}
		payloadInput.value = JSON.stringify( {
			academic_year: academicYear,
			duration,
			content_sections: sections,
		} );
	}, [ academicYear, duration, sections, payloadInput ] );

	const handleAddSection = () => {
		const next = createEmptySection();
		setSections( ( prev ) => [ ...prev, next ] );
		setExpandedIds( ( prev ) => [ ...prev, next.id ] );
	};

	const handleRemoveSection = ( index ) => {
		setSections( ( prev ) => {
			const target = prev[ index ];
			if ( target ) {
				setExpandedIds( ( ids ) => ids.filter( ( id ) => id !== target.id ) );
			}
			return prev.filter( ( _, i ) => i !== index );
		} );
	};

	const handleSectionChange = ( index, field, value ) => {
		setSections( ( prev ) =>
			prev.map( ( item, i ) =>
				i === index ? { ...item, [ field ]: value } : item
			)
		);
	};

	const handleMoveSection = ( fromIndex, toIndex ) => {
		if (
			toIndex < 0 ||
			toIndex >= sections.length ||
			fromIndex === toIndex
		) {
			return;
		}
		setSections( ( prev ) => {
			const updated = [ ...prev ];
			const [ moved ] = updated.splice( fromIndex, 1 );
			updated.splice( toIndex, 0, moved );
			return updated;
		} );
	};

	const handleToggleRow = ( id ) => {
		setExpandedIds( ( prev ) =>
			prev.includes( id )
				? prev.filter( ( item ) => item !== id )
				: [ ...prev, id ]
		);
	};

	const handleExpandAll = () => {
		setExpandedIds( sections.map( ( s ) => s.id ) );
	};

	const handleCollapseAll = () => {
		setExpandedIds( [] );
	};

	const handleSelectImage = ( index ) => {
		if ( ! window.wp || ! window.wp.media ) {
			return;
		}

		const i18n = window.aberdeenProgramAdmin?.i18n || {};
		const frame = window.wp.media( {
			title: i18n.mediaTitle || __( 'Select Section Image', 'aberdeen-mumbai' ),
			button: {
				text: i18n.mediaButton || __( 'Use this image', 'aberdeen-mumbai' ),
			},
			multiple: false,
			library: { type: 'image' },
		} );

		frame.on( 'select', () => {
			const attachment = frame.state().get( 'selection' ).first().toJSON();
			const url =
				attachment.sizes?.large?.url ||
				attachment.sizes?.medium_large?.url ||
				attachment.url ||
				'';
			setSections( ( prev ) =>
				prev.map( ( item, i ) =>
					i === index
						? {
								...item,
								image_id: Number( attachment.id ) || 0,
								image_url: url,
						  }
						: item
				)
			);
		} );

		frame.open();
	};

	const handleClearImage = ( index ) => {
		setSections( ( prev ) =>
			prev.map( ( item, i ) =>
				i === index ? { ...item, image_id: 0, image_url: '' } : item
			)
		);
	};

	const handleDrop = ( dropIndex ) => {
		if ( dragIndex !== null && dragIndex !== dropIndex ) {
			handleMoveSection( dragIndex, dropIndex );
		}
		setDragIndex( null );
		setDragOverIndex( null );
	};

	const yearMissing = academicYear.trim() === '';
	const durationMissing = duration.trim() === '';

	return (
		<div className="aberdeen-admin-app">
			<div className="am-header">
				<div>
					<h2 className="am-header__title">
						{ __( 'Aberdeen Mumbai — Programme Configuration', 'aberdeen-mumbai' ) }
					</h2>
					<p className="am-header__subtitle">
						{ __(
							'Manage key intake metadata and modular content sections rendered on the programme detail page.',
							'aberdeen-mumbai'
						) }
					</p>
				</div>
				<span className="am-header__badge">
					{ __( 'React Custom Fields', 'aberdeen-mumbai' ) }
				</span>
			</div>

			<div className="am-meta-grid">
				<div className="am-card">
					<label className="am-field-label" htmlFor="am-academic-year">
						<span>{ __( 'Academic Year', 'aberdeen-mumbai' ) }</span>
						<span className="am-field-hint">
							{ __( 'e.g. 2025-26', 'aberdeen-mumbai' ) }
						</span>
					</label>
					<input
						id="am-academic-year"
						type="text"
						className={ `am-input ${ yearMissing ? 'am-input--error' : '' }` }
						value={ academicYear }
						placeholder="2025-26"
						onChange={ ( e ) => setAcademicYear( e.target.value ) }
					/>
					{ yearMissing && (
						<p className="am-error-text">
							{ __( 'Recommended for programme cards and schema.', 'aberdeen-mumbai' ) }
						</p>
					) }
				</div>

				<div className="am-card">
					<label className="am-field-label" htmlFor="am-duration">
						<span>{ __( 'Duration', 'aberdeen-mumbai' ) }</span>
						<span className="am-field-hint">
							{ __( 'e.g. 3 Years', 'aberdeen-mumbai' ) }
						</span>
					</label>
					<input
						id="am-duration"
						type="text"
						className={ `am-input ${ durationMissing ? 'am-input--error' : '' }` }
						value={ duration }
						placeholder="3 Years"
						onChange={ ( e ) => setDuration( e.target.value ) }
					/>
					{ durationMissing && (
						<p className="am-error-text">
							{ __( 'Recommended for programme cards and overview.', 'aberdeen-mumbai' ) }
						</p>
					) }
				</div>
			</div>

			<div className="am-repeater-toolbar">
				<div className="am-repeater-heading">
					<h3>{ __( 'Content Sections', 'aberdeen-mumbai' ) }</h3>
					<span className="am-count-pill">
						{ sections.length }{ ' ' }
						{ sections.length === 1
							? __( 'Section', 'aberdeen-mumbai' )
							: __( 'Sections', 'aberdeen-mumbai' ) }
					</span>
				</div>

				<div className="am-toolbar-actions">
					{ sections.length > 0 && (
						<>
							<button
								type="button"
								className="am-btn am-btn--secondary"
								onClick={ handleExpandAll }
							>
								{ __( 'Expand All', 'aberdeen-mumbai' ) }
							</button>
							<button
								type="button"
								className="am-btn am-btn--secondary"
								onClick={ handleCollapseAll }
							>
								{ __( 'Collapse All', 'aberdeen-mumbai' ) }
							</button>
						</>
					) }
					<button
						type="button"
						className="am-btn am-btn--primary"
						onClick={ handleAddSection }
					>
						+ { __( 'Add Content Section', 'aberdeen-mumbai' ) }
					</button>
				</div>
			</div>

			{ sections.length === 0 ? (
				<div className="am-empty-state">
					<p>
						{ __(
							'No content sections added yet. Add modular curriculum, entry requirements, or career sections.',
							'aberdeen-mumbai'
						) }
					</p>
					<button
						type="button"
						className="am-btn am-btn--primary"
						onClick={ handleAddSection }
					>
						+ { __( 'Add First Section', 'aberdeen-mumbai' ) }
					</button>
				</div>
			) : (
				<div className="am-repeater-list">
					{ sections.map( ( section, index ) => (
						<ContentSectionRow
							key={ section.id }
							section={ section }
							index={ index }
							total={ sections.length }
							isExpanded={ expandedIds.includes( section.id ) }
							isDragging={ dragIndex === index }
							isDragOver={ dragOverIndex === index && dragIndex !== index }
							onToggle={ handleToggleRow }
							onChange={ handleSectionChange }
							onMove={ handleMoveSection }
							onRemove={ handleRemoveSection }
							onSelectImage={ handleSelectImage }
							onClearImage={ handleClearImage }
							onDragStart={ setDragIndex }
							onDragOver={ setDragOverIndex }
							onDrop={ handleDrop }
							onDragEnd={ () => {
								setDragIndex( null );
								setDragOverIndex( null );
							} }
						/>
					) ) }
				</div>
			) }
		</div>
	);
}
