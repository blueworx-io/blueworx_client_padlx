/**
 * The benefit cards in the block editor. The heading and line are typed in place; the cards are a list in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;
	var assets = ( window.padlxBlocksData && window.padlxBlocksData.assets ) || '';
	var icons = [
		{ label: __( 'Courts', D ), value: 'courts' },
		{ label: __( 'Cafe and lifestyle', D ), value: 'lifestyle' },
		{ label: __( 'Recovery', D ), value: 'recover' },
		{ label: __( 'Coaching', D ), value: 'coaching' },
		{ label: __( 'No icon', D ), value: 'none' },
	];

	p.section(
		'padlx/section-benefit-cards',
		'padlx-benefit-cards',
		function ( props ) {
			var cards = Array.isArray( props.attributes.cards ) ? props.attributes.cards : [];
			return el(
				'div',
				{ className: 'padlx-section__inner padlx-benefit-cards__inner' },
				el(
					'div',
					{ className: 'padlx-benefit-cards__intro' },
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-h1', placeholder: __( 'Heading', D ) } ),
					p.text( props, 'text', { className: 'padlx-lede', placeholder: __( 'A line under the heading (optional)', D ) } )
				),
				el(
					'ul',
					{ className: 'padlx-benefit-cards__cards' },
					cards.map( function ( card, i ) {
						return el(
							'li',
							{ key: i, className: 'padlx-benefit-card' },
							card.icon && 'none' !== card.icon ? el( 'img', { className: 'padlx-benefit-card__icon', src: assets + 'icon-' + card.icon + '.svg', alt: '' } ) : null,
							el( 'h3', { className: 'padlx-h3' }, card.title ),
							el( 'p', { className: 'padlx-small' }, card.text )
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
					max: 4,
					fields: [
						{ key: 'icon', label: __( 'Icon', D ), options: icons },
						{ key: 'title', label: __( 'Title', D ) },
						{ key: 'text', label: __( 'Text', D ), type: 'textarea' },
					],
				} ),
			];
		}
	);
}() );
