/**
 * The photo band in the block editor. The photo is chosen in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-image-band',
		'padlx-image-band',
		function ( props ) {
			var a = props.attributes;
			return a.imageUrl
				? el( 'img', { className: 'padlx-image-band__photo', src: a.imageUrl, alt: '' } )
				: el( 'p', { className: 'padlx-body', style: { padding: '48px', textAlign: 'center' } }, __( 'Choose a photo in the sidebar.', D ) );
		},
		function ( props ) {
			var a = props.attributes;
			return [ p.imageControl( { label: __( 'Photo', D ), id: a.imageId, url: a.imageUrl, alt: a.imageAlt, onChange: props.setAttributes } ) ];
		}
	);
}() );
