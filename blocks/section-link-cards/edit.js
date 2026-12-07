/**
 * The link cards in the block editor. The heading is typed in place; the cards are a list in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-link-cards',
		'padlx-link-cards',
		function ( props ) {
			var cards = Array.isArray( props.attributes.cards ) ? props.attributes.cards : [];
			return el(
				'div',
				{ className: 'padlx-section__inner' },
				p.text( props, 'heading', { tag: 'h2', className: 'padlx-h2', placeholder: __( 'Heading', D ) } ),
				p.text( props, 'text', { className: 'padlx-lede', placeholder: __( 'A line under the heading (optional)', D ) } ),
				el(
					'ul',
					{ className: 'padlx-link-cards__cards' },
					cards.map( function ( card, i ) {
						return el(
							'li',
							{ key: i, className: 'padlx-link-card padlx-tone--' + ( card.tone || 'olive' ) },
							card.imageUrl ? el( 'img', { className: 'padlx-link-card__photo', src: card.imageUrl, alt: '' } ) : null,
							el(
								'div',
								{ className: 'padlx-link-card__words' },
								el( 'h3', { className: 'padlx-h3' }, card.title ),
								el( 'p', { className: 'padlx-small' }, card.text ),
								card.linkLabel ? el( 'span', { className: 'padlx-arrow-link' }, card.linkLabel ) : null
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
					min: 1,
					max: 2,
					fields: [
						{ key: 'tone', label: __( 'Panel colour', D ), options: p.tones.slice( 1 ).concat( [ p.tones[ 0 ], { label: __( 'Tan', D ), value: 'tan' } ] ) },
						{ key: 'title', label: __( 'Title', D ) },
						{ key: 'text', label: __( 'Text', D ), type: 'textarea' },
						{ key: 'linkLabel', label: __( 'Link words', D ) },
						{ key: 'linkUrl', label: __( 'Link address', D ) },
						{ type: 'image' },
					],
				} ),
			];
		}
	);
}() );
