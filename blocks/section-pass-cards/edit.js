/**
 * The pass cards in the block editor. The intro is typed in place; the cards and the background are in the sidebar.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;
	var rich = [ 'core/bold', 'core/italic', 'core/link' ];

	p.section(
		'padlx/section-pass-cards',
		function ( props ) { return 'padlx-pass-cards padlx-pass-cards--' + ( 'bg' === props.attributes.tone ? 'bg' : 'surface' ); },
		function ( props ) {
			var cards = Array.isArray( props.attributes.cards ) ? props.attributes.cards : [];
			return el(
				'div',
				{ className: 'padlx-section__inner padlx-pass-cards__inner' },
				el(
					'div',
					{ className: 'padlx-pass-cards__intro' },
					p.text( props, 'eyebrow', { className: 'padlx-eyebrow', placeholder: __( 'A small line above (optional)', D ) } ),
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-h2', placeholder: __( 'Heading', D ) } ),
					p.text( props, 'text', { className: 'padlx-body', placeholder: __( 'A paragraph', D ), formats: rich } ),
					p.text( props, 'note', { className: 'padlx-small padlx-muted', placeholder: __( 'Small print (optional)', D ), formats: rich } )
				),
				el(
					'ul',
					{ className: 'padlx-pass-cards__cards' },
					cards.map( function ( card, i ) {
						return el(
							'li',
							{ key: i, className: 'padlx-pass-card' },
							card.tag ? el( 'p', { className: 'padlx-tag' }, card.tag ) : null,
							el( 'h3', { className: 'padlx-h3' }, card.title ),
							el(
								'p',
								{ className: 'padlx-pass-card__price' },
								el( 'span', { className: 'padlx-h2' }, card.price ),
								el( 'span', { className: 'padlx-small padlx-muted' }, card.priceNote )
							),
							el(
								'dl',
								{ className: 'padlx-pass-card__rows' },
								( Array.isArray( card.rows ) ? card.rows : [] ).map( function ( row, n ) {
									return el( 'div', { key: n, className: 'padlx-pass-card__row' }, el( 'dt', null, row.label ), el( 'dd', { className: 'padlx-muted' }, row.value ) );
								} )
							),
							p.button( card.buttonLabel, card.buttonUrl, 'padlx-button padlx-pass-card__button' )
						);
					} )
				)
			);
		},
		function ( props ) {
			return [
				p.fieldsPanel( props, __( 'Background', D ), [
					{
						key: 'tone',
						label: __( 'Background', D ),
						options: [
							{ label: __( 'Darker cream', D ), value: 'surface' },
							{ label: __( 'Cream', D ), value: 'bg' },
						],
					},
				] ),
				p.blockList( props, 'cards', {
					label: __( 'Cards', D ),
					open: true,
					itemLabel: __( 'Card', D ),
					addLabel: __( 'Add a card', D ),
					min: 1,
					max: 3,
					fields: [
						{ key: 'tag', label: __( 'Label', D ), help: __( 'For example PEAK.', D ) },
						{ key: 'title', label: __( 'Title', D ) },
						{ key: 'price', label: __( 'Price', D ) },
						{ key: 'priceNote', label: __( 'Beside the price', D ) },
						{
							key: 'rows',
							type: 'list',
							label: __( 'Details', D ),
							itemLabel: __( 'Detail', D ),
							addLabel: __( 'Add a detail', D ),
							max: 6,
							fields: [
								{ key: 'label', label: __( 'Label', D ) },
								{ key: 'value', label: __( 'Value', D ) },
							],
						},
						{ key: 'buttonLabel', label: __( 'Button words', D ) },
						{ key: 'buttonUrl', label: __( 'Button address', D ) },
					],
				} ),
			];
		}
	);
}() );
