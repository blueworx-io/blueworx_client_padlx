/**
 * The venue tiles in the block editor. The heading is typed in place; the tiles are a list in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-venue-tiles',
		'padlx-venue-tiles',
		function ( props ) {
			var tiles = Array.isArray( props.attributes.tiles ) ? props.attributes.tiles : [];
			return el(
				'div',
				{ className: 'padlx-section__inner' },
				p.text( props, 'heading', { tag: 'h2', className: 'padlx-h2', placeholder: __( 'Heading', D ) } ),
				el(
					'ul',
					{ className: 'padlx-venue-tiles__tiles' },
					tiles.map( function ( tile, i ) {
						return el(
							'li',
							{ key: i, className: 'padlx-venue-tile' },
							tile.imageUrl ? el( 'img', { className: 'padlx-venue-tile__photo', src: tile.imageUrl, alt: '' } ) : null,
							el(
								'div',
								{ className: 'padlx-venue-tile__words' },
								tile.tag ? el( 'p', { className: 'padlx-tag' }, tile.tag ) : null,
								el( 'h3', { className: 'padlx-h3' }, tile.name ),
								el( 'p', { className: 'padlx-small' }, tile.text )
							)
						);
					} )
				)
			);
		},
		function ( props ) {
			return [
				p.blockList( props, 'tiles', {
					label: __( 'Centres', D ),
					open: true,
					itemLabel: __( 'Centre', D ),
					addLabel: __( 'Add a centre', D ),
					max: 4,
					fields: [
						{ key: 'tag', label: __( 'Tag, such as NOW OPEN', D ) },
						{ key: 'name', label: __( 'Name', D ) },
						{ key: 'text', label: __( 'Text', D ) },
						{ type: 'image' },
					],
				} ),
			];
		}
	);
}() );
