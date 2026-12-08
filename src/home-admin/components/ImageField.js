import { __ } from '@wordpress/i18n';

export default function ImageField( {
	label,
	imageId,
	imageUrl,
	imageAlt,
	onChangeImage,
	onChangeAlt,
} ) {
	const openMediaLibrary = () => {
		if ( ! window.wp || ! window.wp.media ) {
			return;
		}
		const frame = window.wp.media( {
			title: label || __( 'Select Image', 'aberdeen-mumbai' ),
			button: { text: __( 'Use Image', 'aberdeen-mumbai' ) },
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
			onChangeImage(
				Number( attachment.id ) || 0,
				url,
				attachment.alt || imageAlt || ''
			);
		} );

		frame.open();
	};

	return (
		<div className="ha-image-field">
			<div className="ha-field" style={ { marginBottom: '6px' } }>
				<label>{ label || __( 'Image', 'aberdeen-mumbai' ) }</label>
				<div className="ha-image-preview">
					{ imageUrl && (
						<img
							src={ imageUrl }
							alt={ imageAlt || label || 'Preview' }
						/>
					) }
					<div style={ { display: 'flex', flexDirection: 'column', gap: '8px', flex: 1 } }>
						<div style={ { display: 'flex', gap: '8px', flexWrap: 'wrap' } }>
							<button
								type="button"
								className="ha-btn ha-btn--secondary ha-btn--sm"
								onClick={ openMediaLibrary }
							>
								{ __( 'Choose from Media Library', 'aberdeen-mumbai' ) }
							</button>
							{ imageId > 0 && (
								<button
									type="button"
									className="ha-btn ha-btn--danger ha-btn--sm"
									onClick={ () => onChangeImage( 0, '', imageAlt ) }
								>
									{ __( 'Reset to Default', 'aberdeen-mumbai' ) }
								</button>
							) }
						</div>
						<input
							type="text"
							className="ha-input"
							value={ imageAlt || '' }
							placeholder={ __( 'Accessible image alt text', 'aberdeen-mumbai' ) }
							onChange={ ( e ) => onChangeAlt( e.target.value ) }
						/>
					</div>
				</div>
			</div>
		</div>
	);
}
