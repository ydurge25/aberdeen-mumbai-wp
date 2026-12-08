import { __ } from '@wordpress/i18n';

export default function ContentSectionRow( {
	section,
	index,
	total,
	isExpanded,
	isDragging,
	isDragOver,
	onToggle,
	onChange,
	onMove,
	onRemove,
	onSelectImage,
	onClearImage,
	onDragStart,
	onDragOver,
	onDrop,
	onDragEnd,
} ) {
	const displayTitle =
		section.title && section.title.trim() !== ''
			? section.title
			: __( 'Untitled Content Section', 'aberdeen-mumbai' );

	return (
		<div
			className={ [
				'am-row',
				isExpanded ? 'am-row--expanded' : '',
				isDragging ? 'am-row--dragging' : '',
				isDragOver ? 'am-row--drag-over' : '',
			]
				.filter( Boolean )
				.join( ' ' ) }
			draggable
			onDragStart={ () => onDragStart( index ) }
			onDragOver={ ( e ) => {
				e.preventDefault();
				onDragOver( index );
			} }
			onDrop={ ( e ) => {
				e.preventDefault();
				onDrop( index );
			} }
			onDragEnd={ onDragEnd }
		>
			<div className="am-row__header">
				<div className="am-row__left">
					<span
						className="am-drag-handle"
						title={ __( 'Drag to reorder section', 'aberdeen-mumbai' ) }
						aria-hidden="true"
					>
						&#8942;&#8942;
					</span>
					<span className="am-row__index">
						{ String( index + 1 ).padStart( 2, '0' ) }
					</span>
					<button
						type="button"
						className="am-row__toggle-title"
						onClick={ () => onToggle( section.id ) }
						aria-expanded={ isExpanded }
					>
						{ displayTitle }
					</button>
				</div>

				<div className="am-row__actions">
					<button
						type="button"
						className="am-btn am-btn--secondary am-btn--icon"
						onClick={ () => onMove( index, index - 1 ) }
						disabled={ index === 0 }
						title={ __( 'Move section up', 'aberdeen-mumbai' ) }
						aria-label={ __( 'Move section up', 'aberdeen-mumbai' ) }
					>
						&uarr;
					</button>
					<button
						type="button"
						className="am-btn am-btn--secondary am-btn--icon"
						onClick={ () => onMove( index, index + 1 ) }
						disabled={ index === total - 1 }
						title={ __( 'Move section down', 'aberdeen-mumbai' ) }
						aria-label={ __( 'Move section down', 'aberdeen-mumbai' ) }
					>
						&darr;
					</button>
					<button
						type="button"
						className="am-btn am-btn--secondary am-btn--icon"
						onClick={ () => onToggle( section.id ) }
						aria-expanded={ isExpanded }
					>
						{ isExpanded
							? __( 'Collapse', 'aberdeen-mumbai' )
							: __( 'Expand', 'aberdeen-mumbai' ) }
					</button>
					<button
						type="button"
						className="am-btn am-btn--danger am-btn--icon"
						onClick={ () => onRemove( index ) }
						title={ __( 'Remove section', 'aberdeen-mumbai' ) }
					>
						{ __( 'Remove', 'aberdeen-mumbai' ) }
					</button>
				</div>
			</div>

			{ isExpanded && (
				<div className="am-row__body">
					<div className="am-row__fields">
						<div>
							<label
								className="am-field-label"
								htmlFor={ `section-title-${ section.id }` }
							>
								<span>{ __( 'Section Title', 'aberdeen-mumbai' ) }</span>
								<span className="am-field-hint">
									{ __( 'Displayed as section heading', 'aberdeen-mumbai' ) }
								</span>
							</label>
							<input
								id={ `section-title-${ section.id }` }
								type="text"
								className="am-input"
								value={ section.title }
								placeholder={ __( 'e.g. Programme Structure & Modules', 'aberdeen-mumbai' ) }
								onChange={ ( e ) => onChange( index, 'title', e.target.value ) }
							/>
						</div>

						<div>
							<label
								className="am-field-label"
								htmlFor={ `section-desc-${ section.id }` }
							>
								<span>{ __( 'Description', 'aberdeen-mumbai' ) }</span>
								<span className="am-field-hint">
									{ __( 'Detailed overview for this section', 'aberdeen-mumbai' ) }
								</span>
							</label>
							<textarea
								id={ `section-desc-${ section.id }` }
								className="am-textarea"
								rows={ 4 }
								value={ section.description }
								placeholder={ __( 'Describe curriculum highlights, teaching methods, or entry criteria...', 'aberdeen-mumbai' ) }
								onChange={ ( e ) => onChange( index, 'description', e.target.value ) }
							/>
						</div>
					</div>

					<div className="am-media-box">
						<span className="am-field-label">
							<span>{ __( 'Optional Section Image', 'aberdeen-mumbai' ) }</span>
							<span className="am-field-hint">
								{ __( 'Media Library', 'aberdeen-mumbai' ) }
							</span>
						</span>

						{ section.image_url ? (
							<div className="am-media-preview">
								<img src={ section.image_url } alt={ displayTitle } />
								<div className="am-media-preview__bar">
									<button
										type="button"
										className="am-btn am-btn--secondary am-btn--icon"
										onClick={ () => onSelectImage( index ) }
									>
										{ __( 'Replace Image', 'aberdeen-mumbai' ) }
									</button>
									<button
										type="button"
										className="am-btn am-btn--danger am-btn--icon"
										onClick={ () => onClearImage( index ) }
									>
										{ __( 'Remove Image', 'aberdeen-mumbai' ) }
									</button>
								</div>
							</div>
						) : (
							<div className="am-media-dropzone">
								<p>
									{ __( 'No image selected for this section.', 'aberdeen-mumbai' ) }
								</p>
								<button
									type="button"
									className="am-btn am-btn--secondary"
									onClick={ () => onSelectImage( index ) }
								>
									{ __( 'Select Image', 'aberdeen-mumbai' ) }
								</button>
							</div>
						) }
					</div>
				</div>
			) }
		</div>
	);
}
