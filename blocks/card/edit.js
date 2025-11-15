/**
 * Card Block Edit Component
 */

import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, RichText, MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	ToggleControl,
	Button,
	TextControl,
	ResponsiveWrapper,
} from '@wordpress/components';
import { generateClassNames } from '../_base/block-base';

/**
 * Edit component
 */
export default function Edit({ attributes, setAttributes }) {
	const { title, content, imageId, imageUrl, imageAlt, link, style, openInNewTab } = attributes;

	const blockProps = useBlockProps({
		className: generateClassNames('wp-block-infinity-card', {
			style,
			'has-image': imageUrl ? 'true' : null,
		}),
	});

	const onSelectImage = (media) => {
		setAttributes({
			imageId: media.id,
			imageUrl: media.url,
			imageAlt: media.alt || '',
		});
	};

	const onRemoveImage = () => {
		setAttributes({
			imageId: 0,
			imageUrl: '',
			imageAlt: '',
		});
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={__('Card Settings', 'infinity')} initialOpen={true}>
					<SelectControl
						label={__('Style', 'infinity')}
						value={style}
						options={[
							{ label: __('Default', 'infinity'), value: 'default' },
							{ label: __('Bordered', 'infinity'), value: 'bordered' },
							{ label: __('Elevated', 'infinity'), value: 'elevated' },
							{ label: __('Horizontal', 'infinity'), value: 'horizontal' },
						]}
						onChange={(value) => setAttributes({ style: value })}
					/>
				</PanelBody>

				<PanelBody title={__('Image Settings', 'infinity')} initialOpen={false}>
					<MediaUploadCheck>
						<MediaUpload
							onSelect={onSelectImage}
							allowedTypes={['image']}
							value={imageId}
							render={({ open }) => (
								<>
									{imageUrl ? (
										<div className="card-image-preview">
											<ResponsiveWrapper
												naturalWidth={300}
												naturalHeight={200}
											>
												<img src={imageUrl} alt={imageAlt} />
											</ResponsiveWrapper>
											<div className="card-image-actions">
												<Button onClick={open} variant="secondary">
													{__('Replace Image', 'infinity')}
												</Button>
												<Button onClick={onRemoveImage} variant="link" isDestructive>
													{__('Remove Image', 'infinity')}
												</Button>
											</div>
										</div>
									) : (
										<Button onClick={open} variant="secondary">
											{__('Select Image', 'infinity')}
										</Button>
									)}
								</>
							)}
						/>
					</MediaUploadCheck>
				</PanelBody>

				<PanelBody title={__('Link Settings', 'infinity')} initialOpen={false}>
					<TextControl
						label={__('URL', 'infinity')}
						value={link}
						onChange={(value) => setAttributes({ link: value })}
						placeholder={__('https://example.com', 'infinity')}
						type="url"
					/>

					<ToggleControl
						label={__('Open in New Tab', 'infinity')}
						checked={openInNewTab}
						onChange={(value) => setAttributes({ openInNewTab: value })}
					/>
				</PanelBody>
			</InspectorControls>

			<div {...blockProps}>
				<div className={`card card--${style}`}>
					{imageUrl && (
						<div className="card__image">
							<img src={imageUrl} alt={imageAlt} />
						</div>
					)}
					<div className="card__content">
						<RichText
							tagName="h3"
							className="card__title"
							value={title}
							onChange={(value) => setAttributes({ title: value })}
							placeholder={__('Enter card title...', 'infinity')}
							allowedFormats={['core/bold', 'core/italic']}
						/>
						<RichText
							tagName="p"
							className="card__text"
							value={content}
							onChange={(value) => setAttributes({ content: value })}
							placeholder={__('Enter card content...', 'infinity')}
							allowedFormats={['core/bold', 'core/italic', 'core/link']}
						/>
						{link && (
							<div className="card__link-preview">
								<small>
									{__('Link:', 'infinity')} {link}
								</small>
							</div>
						)}
					</div>
				</div>
			</div>
		</>
	);
}
