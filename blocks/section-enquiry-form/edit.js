/**
 * The enquiry form in the block editor. The intro and button words are typed in place; the
 * choices, where it sends and the thank-you message sit in the sidebar. The form here is a preview:
 * it can't be sent from the editor.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	function field( label, placeholder ) {
		return el( 'div', { className: 'padlx-form__field' }, el( 'span', { className: 'padlx-form__label' }, label ), el( 'span', { className: 'padlx-form__input' }, placeholder ) );
	}

	p.section(
		'padlx/section-enquiry-form',
		'padlx-enquiry-form',
		function ( props ) {
			var a = props.attributes;
			var words = function ( v ) { return Array.isArray( v ) ? v : []; };
			return el(
				'div',
				{ className: 'padlx-section__inner padlx-enquiry-form__inner' },
				el(
					'div',
					{ className: 'padlx-enquiry-form__intro' },
					p.text( props, 'eyebrow', { className: 'padlx-eyebrow padlx-muted', placeholder: __( 'Eyebrow', D ) } ),
					p.text( props, 'heading', { tag: 'h2', className: 'padlx-h2', placeholder: __( 'Heading', D ) } ),
					p.text( props, 'text', { className: 'padlx-body padlx-muted', placeholder: __( 'Who will get back to them, and when', D ) } )
				),
				el(
					'div',
					{ className: 'padlx-enquiry-form__card padlx-form' },
					el( 'div', { className: 'padlx-form__row' }, field( __( 'Name', D ), __( 'Your full name', D ) ), field( __( 'Mobile', D ), '04XX XXX XXX' ) ),
					el(
						'div',
						{ className: a.companyLabel ? 'padlx-form__row' : 'padlx-form__single' },
						field( a.emailRequired ? __( 'Email', D ) : __( 'Email (optional)', D ), 'you@email.com' ),
						a.companyLabel ? field( a.companyLabel, __( 'Company name', D ) ) : null
					),
					words( a.locations ).length ? el(
						'div',
						{ className: 'padlx-form__field' },
						el( 'span', { className: 'padlx-form__label' }, a.locationLabel || __( 'Preferred location', D ) ),
						el( 'div', { className: 'padlx-form__chips' }, words( a.locations ).map( function ( w, i ) { return el( 'span', { key: i, className: 'padlx-form__chip' }, w ); } ) )
					) : null,
					words( a.levels ).length ? el(
						'div',
						{ className: 'padlx-form__field' },
						el( 'span', { className: 'padlx-form__label' }, a.levelLabel || __( 'Player level', D ) ),
						el( 'span', { className: 'padlx-form__input padlx-form__select' }, __( 'Select your Playtomic level', D ) ),
						a.levelHelp ? el( 'p', { className: 'padlx-small padlx-muted' }, a.levelHelp ) : null
					) : null,
					words( a.choices ).length ? el(
						'div',
						{ className: 'padlx-form__field' },
						el( 'span', { className: 'padlx-form__label' }, a.choiceLabel || __( 'What are you interested in?', D ) ),
						el( 'div', { className: 'padlx-form__cards' }, words( a.choices ).map( function ( choice, i ) {
							return el( 'span', { key: i, className: 'padlx-form__choice' }, el( 'span', { className: 'padlx-form__choice-title' }, choice.title ), el( 'span', { className: 'padlx-form__choice-hint' }, choice.hint ) );
						} ) )
					) : null,
					words( a.groupSizes ).length || a.dateLabel ? el(
						'div',
						{ className: words( a.groupSizes ).length && a.dateLabel ? 'padlx-form__row' : 'padlx-form__single' },
						words( a.groupSizes ).length ? el(
							'div',
							{ className: 'padlx-form__field' },
							el( 'span', { className: 'padlx-form__label' }, a.groupLabel || __( 'Group size', D ) ),
							el( 'span', { className: 'padlx-form__input padlx-form__select' }, __( 'Select group size', D ) )
						) : null,
						a.dateLabel ? field( a.dateLabel, 'DD / MM / YYYY' ) : null
					) : null,
					a.messageLabel ? el(
						'div',
						{ className: 'padlx-form__field' },
						el( 'span', { className: 'padlx-form__label' }, a.messageLabel ),
						el( 'span', { className: 'padlx-form__input padlx-form__textarea' }, a.messagePlaceholder || '' )
					) : null,
					el(
						'div',
						{ className: 'padlx-form__submit' },
						p.text( props, 'submitLabel', { tag: 'span', className: 'padlx-button', placeholder: __( 'Send', D ) } ),
						p.text( props, 'finePrint', { className: 'padlx-small padlx-muted', placeholder: __( 'What their details are used for', D ) } )
					)
				)
			);
		},
		function ( props ) {
			var a = props.attributes;
			function wordList( key, label, itemLabel ) {
				return p.listControl( {
					label: label,
					itemLabel: itemLabel,
					addLabel: __( 'Add an option', D ),
					max: 8,
					items: ( Array.isArray( a[ key ] ) ? a[ key ] : [] ).map( function ( w ) { return { text: w }; } ),
					fields: [ { key: 'text', label: __( 'Option', D ) } ],
					onChange: function ( rows ) {
						var next = {};
						next[ key ] = rows.map( function ( r ) { return r.text; } );
						props.setAttributes( next );
					},
				} );
			}
			return [
				p.fieldsPanel( props, __( 'Where it sends', D ), [
					{ key: 'sendTo', label: __( 'Send enquiries to (email)', D ), help: __( 'Empty sends them to the notification email under Users > Founding Members.', D ) },
					{ key: 'formName', label: __( 'Name of this form, for the email subject', D ) },
					{ key: 'replyName', label: __( 'Who replies, for the thank-you email (e.g. Ryan, our Head of Coaching)', D ) },
				] ),
				p.fieldsPanel( props, __( 'Question names', D ), [
					{ key: 'locationLabel', label: __( 'Location question', D ) },
					{ key: 'levelLabel', label: __( 'Level question', D ) },
					{ key: 'levelHelp', label: __( 'Help under the level question', D ), multiline: true },
					{ key: 'choiceLabel', label: __( 'Programme question', D ) },
				] ),
				p.fieldsPanel( props, __( 'Event questions', D ), [
					{ key: 'companyLabel', label: __( 'Company question, e.g. Company (optional)', D ), help: __( 'Leave a question empty to leave it off the form.', D ) },
					{ key: 'groupLabel', label: __( 'Group size question', D ), help: __( 'Shown once group sizes are added below.', D ) },
					{ key: 'dateLabel', label: __( 'Date question, e.g. Preferred date', D ) },
					{ key: 'messageLabel', label: __( 'Message question, e.g. Tell us about your event', D ) },
					{ key: 'messagePlaceholder', label: __( 'Hint inside the message box', D ) },
				] ),
				el( wp.components.PanelBody, { title: __( 'Email address', D ), initialOpen: false }, el( wp.components.ToggleControl, {
					__nextHasNoMarginBottom: true,
					label: __( 'Email is required', D ),
					help: __( 'On for events, so options and pricing can be sent.', D ),
					checked: !! a.emailRequired,
					onChange: function ( v ) { props.setAttributes( { emailRequired: v } ); },
				} ) ),
				wordList( 'locations', __( 'Locations', D ), __( 'Location', D ) ),
				wordList( 'levels', __( 'Levels', D ), __( 'Level', D ) ),
				wordList( 'groupSizes', __( 'Group sizes', D ), __( 'Group size', D ) ),
				p.blockList( props, 'choices', {
					label: __( 'Programmes', D ),
					itemLabel: __( 'Programme', D ),
					addLabel: __( 'Add a programme', D ),
					max: 6,
					fields: [
						{ key: 'title', label: __( 'Name', D ) },
						{ key: 'hint', label: __( 'Short hint', D ) },
					],
				} ),
				p.fieldsPanel( props, __( 'After sending', D ), [
					{ key: 'thanksHeading', label: __( 'Thank-you heading', D ) },
					{ key: 'thanksText', label: __( 'Thank-you text', D ), multiline: true },
					{ key: 'thanksNote', label: __( 'Second paragraph (optional)', D ), multiline: true },
				] ),
				p.linkControl( { label: __( 'Thank-you button', D ), text: a.thanksButtonLabel, url: a.thanksButtonUrl, onChange: function ( v ) { props.setAttributes( { thanksButtonLabel: v.text, thanksButtonUrl: v.url } ); } } ),
			];
		}
	);
}() );
