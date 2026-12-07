/**
 * The gift voucher section in the block editor. The heading, card words and button are typed in
 * place; the amounts, where requests go and the thank-you message sit in the sidebar. The form here
 * is a preview: it can't be sent from the editor.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	function field( label, placeholder, className ) {
		return el( 'div', { className: 'padlx-form__field' }, el( 'span', { className: 'padlx-form__label' }, label ), el( 'span', { className: 'padlx-form__input ' + ( className || '' ) }, placeholder ) );
	}

	function chips( label, words, chosen ) {
		return el(
			'div',
			{ className: 'padlx-form__field' },
			el( 'span', { className: 'padlx-form__label' }, label ),
			el( 'div', { className: 'padlx-form__chips' }, words.map( function ( w, i ) {
				return el( 'span', { key: i, className: 'padlx-form__chip' + ( w === chosen ? ' is-chosen' : '' ) }, w );
			} ) )
		);
	}

	p.section(
		'padlx/section-gift-voucher',
		'padlx-gift-voucher',
		function ( props ) {
			var a = props.attributes;
			var amounts = ( Array.isArray( a.amounts ) ? a.amounts : [] ).map( function ( w ) { return '$' + String( w ).replace( /[^0-9]/g, '' ); } );
			var chosen = a.defaultAmount ? '$' + String( a.defaultAmount ).replace( /[^0-9]/g, '' ) : amounts[ 0 ];
			return el(
				'div',
				{ className: 'padlx-section__inner padlx-gift-voucher__inner' },
				el(
					'div',
					{ className: 'padlx-gift-voucher__preview' },
					el(
						'div',
						{ className: 'padlx-gift-voucher__card' },
						el( 'img', { className: 'padlx-gift-voucher__logo', src: window.padlxBlocksData.assets + 'logo-light.svg', alt: '' } ),
						p.text( props, 'cardLabel', { className: 'padlx-eyebrow', placeholder: __( 'GIFT VOUCHER', D ) } ),
						el( 'p', { className: 'padlx-gift-voucher__amount' }, chosen || '$0' ),
						p.text( props, 'cardText', { className: 'padlx-small', placeholder: __( 'A line under the amount', D ) } )
					),
					p.text( props, 'note', { className: 'padlx-small padlx-muted', placeholder: __( 'How it is delivered and where it can be used', D ) } )
				),
				el(
					'div',
					{ className: 'padlx-gift-voucher__form padlx-form' },
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-h3', placeholder: __( 'Heading', D ) } ),
					amounts.length ? chips( __( 'Choose an amount', D ), amounts, chosen ) : null,
					field( __( 'Or enter an amount', D ), '$' ),
					el( 'div', { className: 'padlx-form__row' }, field( __( 'Recipient’s name', D ), __( 'Their name', D ) ), field( __( 'Recipient’s email', D ), 'their@email.com' ) ),
					el( 'div', { className: 'padlx-form__row' }, field( __( 'From', D ), __( 'Your name', D ) ), field( __( 'Your email', D ), 'you@email.com' ) ),
					field( __( 'Message (optional)', D ), __( 'Add a personal message', D ), 'padlx-form__textarea' ),
					chips( __( 'When should we send it?', D ), [ __( 'Now', D ), __( 'On a date', D ) ], __( 'Now', D ) ),
					el(
						'div',
						{ className: 'padlx-gift-voucher__submit' },
						el( 'p', { className: 'padlx-gift-voucher__total' }, el( 'span', null, __( 'Total', D ) ), el( 'strong', null, chosen || '$0' ) ),
						p.text( props, 'submitLabel', { tag: 'span', className: 'padlx-button', placeholder: __( 'Request gift voucher', D ) } ),
						p.text( props, 'finePrint', { className: 'padlx-small padlx-muted', placeholder: __( 'Voucher terms', D ) } )
					)
				)
			);
		},
		function ( props ) {
			var a = props.attributes;
			return [
				p.fieldsPanel( props, __( 'Amounts', D ), [
					{ key: 'defaultAmount', label: __( 'Amount chosen to start with, e.g. 100', D ) },
				] ),
				p.listControl( {
					label: __( 'Amounts on offer', D ),
					itemLabel: __( 'Amount', D ),
					addLabel: __( 'Add an amount', D ),
					max: 6,
					items: ( Array.isArray( a.amounts ) ? a.amounts : [] ).map( function ( w ) { return { text: w }; } ),
					fields: [ { key: 'text', label: __( 'Whole dollars, $20 to $1,000', D ) } ],
					onChange: function ( rows ) { props.setAttributes( { amounts: rows.map( function ( r ) { return r.text; } ) } ); },
				} ),
				p.fieldsPanel( props, __( 'Where it sends', D ), [
					{ key: 'sendTo', label: __( 'Send requests to (email)', D ), help: __( 'Empty sends them to the notification email under Users > Founding Members.', D ) },
					{ key: 'formName', label: __( 'Name of this form, for the enquiries list', D ) },
				] ),
				p.fieldsPanel( props, __( 'After sending', D ), [
					{ key: 'thanksHeading', label: __( 'Thank-you heading', D ) },
					{ key: 'thanksText', label: __( 'Thank-you text', D ), multiline: true },
				] ),
			];
		}
	);
}() );
