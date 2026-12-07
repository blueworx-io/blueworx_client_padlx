/**
 * The programme grid in the block editor. The heading and intro are typed in place; the cards are a
 * list in the sidebar, shown here as they will look.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-programme-grid',
		'padlx-programme-grid',
		function ( props ) {
			var cards = Array.isArray( props.attributes.cards ) ? props.attributes.cards : [];
			return el(
				'div',
				{ className: 'padlx-section__inner' },
				el(
					'div',
					{ className: 'padlx-programme-grid__intro' },
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-h2', placeholder: __( 'Heading', D ) } ),
					p.text( props, 'text', { className: 'padlx-body padlx-muted', placeholder: __( 'A short intro', D ) } )
				),
				el(
					'ul',
					{ className: 'padlx-programme-grid__cards' },
					cards.map( function ( card, i ) {
						return el(
							'li',
							{ key: i, className: 'padlx-programme-card' },
							card.title ? el( 'h3', { className: 'padlx-h3' }, card.title ) : null,
							card.text ? el( 'p', { className: 'padlx-small' }, card.text ) : null,
							card.detail ? el( 'p', { className: 'padlx-programme-card__detail', style: { whiteSpace: 'pre-line' } }, card.detail ) : null,
							el(
								'div',
								{ className: 'padlx-programme-card__links' },
								( card.links || [] ).map( function ( link, n ) {
									return link.label && link.url ? el( 'span', { key: n, className: 'padlx-arrow-link' }, link.label ) : null;
								} )
							)
						);
					} )
				)
			);
		},
		function ( props ) {
			return [
				p.blockList( props, 'cards', {
					label: __( 'Cards', D ),
					open: true,
					itemLabel: __( 'Card', D ),
					addLabel: __( 'Add a card', D ),
					max: 4,
					fields: [
						{ key: 'title', label: __( 'Title', D ) },
						{ key: 'text', label: __( 'Text', D ), type: 'textarea' },
						{ key: 'detail', label: __( 'Detail (one or two lines)', D ), type: 'textarea' },
						{
							key: 'links',
							type: 'list',
							label: __( 'Links', D ),
							itemLabel: __( 'Link', D ),
							addLabel: __( 'Add a link', D ),
							max: 2,
							fields: [
								{ key: 'label', label: __( 'Words', D ) },
								{ key: 'url', label: __( 'Address', D ) },
							],
						},
					],
				} ),
			];
		}
	);
}() );
