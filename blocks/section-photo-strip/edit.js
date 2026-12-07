/**
 * The photo strip in the block editor. The photos are a list in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-photo-strip',
		'padlx-photo-strip',
		function ( props ) {
			var photos = ( Array.isArray( props.attributes.photos ) ? props.attributes.photos : [] ).filter( function ( ph ) { return ph.imageUrl; } );
			if ( ! photos.length ) {
				return el( 'p', { className: 'padlx-body', style: { padding: '48px', textAlign: 'center' } }, __( 'Add photos in the sidebar.', D ) );
			}
			return el(
				'div',
				{ className: 'padlx-photo-strip__row' },
				photos.map( function ( ph, i ) {
					return el( 'img', { key: i, className: 'padlx-photo-strip__photo', src: ph.imageUrl, alt: '' } );
				} )
			);
		},
		function ( props ) {
			return [
				p.blockList( props, 'photos', {
					label: __( 'Photos', D ),
					open: true,
					itemLabel: __( 'Photo', D ),
					addLabel: __( 'Add a photo', D ),
					min: 1,
					max: 6,
					fields: [ { type: 'image' } ],
				} ),
			];
		}
	);
}() );
