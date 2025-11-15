/**
 * Button Block Edit Component
 */

import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls, RichText, URLInput } from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	ToggleControl,
	RadioControl,
	TextControl,
} from '@wordpress/components';
import { generateClassNames } from '../_base/block-base';

/**
 * Edit component
 */
export default function Edit({ attributes, setAttributes }) {
	const { text, url, style, size, icon, iconPosition, openInNewTab } = attributes;

	const blockProps = useBlockProps({
		className: generateClassNames('wp-block-infinity-button', {
			style,
			size,
			icon: icon ? 'true' : null,
		}),
	});

	return (
		<>
			<InspectorControls>
				<PanelBody title={__('Button Settings', 'infinity')} initialOpen={true}>
					<SelectControl
						label={__('Style', 'infinity')}
						value={style}
						options={[
							{ label: __('Primary', 'infinity'), value: 'primary' },
							{ label: __('Secondary', 'infinity'), value: 'secondary' },
							{ label: __('Outline', 'infinity'), value: 'outline' },
							{ label: __('Ghost', 'infinity'), value: 'ghost' },
						]}
						onChange={(value) => setAttributes({ style: value })}
					/>

					<SelectControl
						label={__('Size', 'infinity')}
						value={size}
						options={[
							{ label: __('Small', 'infinity'), value: 'small' },
							{ label: __('Medium', 'infinity'), value: 'medium' },
							{ label: __('Large', 'infinity'), value: 'large' },
						]}
						onChange={(value) => setAttributes({ size: value })}
					/>

					<ToggleControl
						label={__('Show Icon', 'infinity')}
						checked={icon}
						onChange={(value) => setAttributes({ icon: value })}
						help={__('Add an arrow icon to the button', 'infinity')}
					/>

					{icon && (
						<RadioControl
							label={__('Icon Position', 'infinity')}
							selected={iconPosition}
							options={[
								{ label: __('Before Text', 'infinity'), value: 'before' },
								{ label: __('After Text', 'infinity'), value: 'after' },
							]}
							onChange={(value) => setAttributes({ iconPosition: value })}
						/>
					)}
				</PanelBody>

				<PanelBody title={__('Link Settings', 'infinity')} initialOpen={false}>
					<TextControl
						label={__('URL', 'infinity')}
						value={url}
						onChange={(value) => setAttributes({ url: value })}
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
				<div className={`button button--${style} button--${size}`}>
					{icon && iconPosition === 'before' && (
						<span className="button__icon button__icon--before" aria-hidden="true">
							→
						</span>
					)}
					<RichText
						tagName="span"
						className="button__text"
						value={text}
						onChange={(value) => setAttributes({ text: value })}
						placeholder={__('Enter button text...', 'infinity')}
						allowedFormats={[]}
					/>
					{icon && iconPosition === 'after' && (
						<span className="button__icon button__icon--after" aria-hidden="true">
							→
						</span>
					)}
				</div>
				{url && (
					<div className="button-url-preview">
						<small>
							{__('Link:', 'infinity')} {url}
						</small>
					</div>
				)}
			</div>
		</>
	);
}
