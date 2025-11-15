/**
 * Hero Block Edit Component
 */

import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	InspectorControls,
	RichText,
	MediaUpload,
	MediaUploadCheck,
	BlockControls,
	AlignmentToolbar,
} from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	ToggleControl,
	Button,
	TextControl,
	RangeControl,
	ResponsiveWrapper,
	ToolbarGroup,
} from '@wordpress/components';
import { generateClassNames, getAlignmentClass } from '../_base/block-base';

/**
 * Edit component
 */
export default function Edit({ attributes, setAttributes }) {
	const {
		title,
		subtitle,
		backgroundImageId,
		backgroundImageUrl,
		ctaText,
		ctaLink,
		alignment,
		overlayOpacity,
		minHeight,
		ctaStyle,
		openInNewTab,
	} = attributes;

	const blockProps = useBlockProps({
		className: generateClassNames('wp-block-infinity-hero', {
			alignment,
			height: minHeight,
			'has-background': backgroundImageUrl ? 'true' : null,
		}),
		style: {
			backgroundImage: backgroundImageUrl ? `url(${backgroundImageUrl})` : undefined,
		},
	});

	const onSelectBackground = (media) => {
		setAttributes({
			backgroundImageId: media.id,
			backgroundImageUrl: media.url,
		});
	};

	const onRemoveBackground = () => {
		setAttributes({
			backgroundImageId: 0,
			backgroundImageUrl: '',
		});
	};

	return (
		<>
			<BlockControls>
				<ToolbarGroup>
					<AlignmentToolbar
						value={alignment}
						onChange={(value) => setAttributes({ alignment: value || 'center' })}
					/>
				</ToolbarGroup>
			</BlockControls>

			<InspectorControls>
				<PanelBody title={__('Hero Settings', 'infinity')} initialOpen={true}>
					<SelectControl
						label={__('Content Alignment', 'infinity')}
						value={alignment}
						options={[
							{ label: __('Left', 'infinity'), value: 'left' },
							{ label: __('Center', 'infinity'), value: 'center' },
							{ label: __('Right', 'infinity'), value: 'right' },
						]}
						onChange={(value) => setAttributes({ alignment: value })}
					/>

					<SelectControl
						label={__('Minimum Height', 'infinity')}
						value={minHeight}
						options={[
							{ label: __('Small (400px)', 'infinity'), value: 'small' },
							{ label: __('Medium (600px)', 'infinity'), value: 'medium' },
							{ label: __('Large (800px)', 'infinity'), value: 'large' },
							{ label: __('Full Screen', 'infinity'), value: 'full' },
						]}
						onChange={(value) => setAttributes({ minHeight: value })}
					/>
				</PanelBody>

				<PanelBody title={__('Background Image', 'infinity')} initialOpen={false}>
					<MediaUploadCheck>
						<MediaUpload
							onSelect={onSelectBackground}
							allowedTypes={['image']}
							value={backgroundImageId}
							render={({ open }) => (
								<>
									{backgroundImageUrl ? (
										<div className="hero-background-preview">
											<ResponsiveWrapper
												naturalWidth={600}
												naturalHeight={400}
											>
												<img src={backgroundImageUrl} alt="" />
											</ResponsiveWrapper>
											<div className="hero-background-actions">
												<Button onClick={open} variant="secondary">
													{__('Replace Image', 'infinity')}
												</Button>
												<Button onClick={onRemoveBackground} variant="link" isDestructive>
													{__('Remove Image', 'infinity')}
												</Button>
											</div>
										</div>
									) : (
										<Button onClick={open} variant="secondary">
											{__('Select Background Image', 'infinity')}
										</Button>
									)}
								</>
							)}
						/>
					</MediaUploadCheck>

					{backgroundImageUrl && (
						<RangeControl
							label={__('Overlay Opacity', 'infinity')}
							value={overlayOpacity}
							onChange={(value) => setAttributes({ overlayOpacity: value })}
							min={0}
							max={100}
							step={5}
							help={__('Adjust the darkness of the overlay', 'infinity')}
						/>
					)}
				</PanelBody>

				<PanelBody title={__('Call to Action', 'infinity')} initialOpen={false}>
					<SelectControl
						label={__('Button Style', 'infinity')}
						value={ctaStyle}
						options={[
							{ label: __('Primary', 'infinity'), value: 'primary' },
							{ label: __('Secondary', 'infinity'), value: 'secondary' },
							{ label: __('Outline', 'infinity'), value: 'outline' },
							{ label: __('Ghost', 'infinity'), value: 'ghost' },
						]}
						onChange={(value) => setAttributes({ ctaStyle: value })}
					/>

					<TextControl
						label={__('Button URL', 'infinity')}
						value={ctaLink}
						onChange={(value) => setAttributes({ ctaLink: value })}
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
				<div
					className="hero__overlay"
					style={{ opacity: overlayOpacity / 100 }}
				/>
				<div className={`hero__content hero__content--${alignment}`}>
					<RichText
						tagName="h1"
						className="hero__title"
						value={title}
						onChange={(value) => setAttributes({ title: value })}
						placeholder={__('Enter hero title...', 'infinity')}
						allowedFormats={['core/bold', 'core/italic']}
					/>
					<RichText
						tagName="p"
						className="hero__subtitle"
						value={subtitle}
						onChange={(value) => setAttributes({ subtitle: value })}
						placeholder={__('Enter subtitle...', 'infinity')}
						allowedFormats={['core/bold', 'core/italic']}
					/>
					{ctaText && (
						<div className="hero__cta">
							<RichText
								tagName="span"
								className={`button button--${ctaStyle}`}
								value={ctaText}
								onChange={(value) => setAttributes({ ctaText: value })}
								placeholder={__('Enter button text...', 'infinity')}
								allowedFormats={[]}
							/>
						</div>
					)}
					{!ctaText && (
						<Button
							variant="secondary"
							onClick={() => setAttributes({ ctaText: __('Get Started', 'infinity') })}
						>
							{__('Add CTA Button', 'infinity')}
						</Button>
					)}
				</div>
			</div>
		</>
	);
}
