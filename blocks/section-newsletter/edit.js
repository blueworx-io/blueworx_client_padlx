/**
 * The newsletter section in the block editor. The heading and line are typed in place; the Klaviyo
 * list, the words on the form and the buttons are in the sidebar. The form is a preview only.
 */
( function () {
	'use strict';

	var p = window.padlxBlocks;
	var el = p.el;
	var __ = p.__;
	var D = p.D;

	p.section(
		'padlx/section-newsletter',
		'padlx-newsletter',
		function ( props ) {
			var a = props.attributes;
			var links = Array.isArray( a.links ) ? a.links : [];
			return el(
				'div',
				{ className: 'padlx-section__inner padlx-newsletter__inner' },
				p.text( props, 'heading', { tag: 'h2', className: 'padlx-h1', placeholder: __( 'Heading', D ) } ),
				p.text( props, 'text', { className: 'padlx-lede', placeholder: __( 'A line under the heading (optional)', D ) } ),
				el(
					'div',
					{ className: 'padlx-newsletter__fields' },
					el( 'span', { className: 'padlx-newsletter__field padlx-newsletter__field--name padlx-newsletter__input' }, __( 'First Name', D ) ),
					el( 'span', { className: 'padlx-newsletter__field padlx-newsletter__field--email padlx-newsletter__input' }, __( 'Enter email address', D ) ),
					el( 'span', { className: 'padlx-button' }, a.submitLabel || __( 'Submit', D ) )
				),
				a.listId ? null : el( 'p', { className: 'padlx-small' }, __( 'No Klaviyo list is set, so sign-ups will be emailed to the team instead. Add the list in the sidebar.', D ) ),
				el(
					'div',
					{ className: 'padlx-buttons padlx-newsletter__links' },
					links.map( function ( l, i ) {
						return el( 'span', { key: i, className: 'padlx-button padlx-button--outline' }, l.label );
					} )
				)
			);
		},
		function ( props ) {
			return [
				p.fieldsPanel( props, __( 'Sign-up', D ), [
					{ key: 'listId', label: __( 'Klaviyo list ID', D ), help: __( 'In Klaviyo: Lists & segments, open the list, Settings. A six-character ID such as AbC123.', D ) },
					{ key: 'submitLabel', label: __( 'Button words', D ), help: __( 'Leave empty for “Submit”.', D ) },
					{ key: 'thanks', label: __( 'Thank-you message', D ), help: __( 'Shown in place of the form after someone signs up.', D ), multiline: true },
				] ),
				p.blockList( props, 'links', {
					label: __( 'Buttons', D ),
					itemLabel: __( 'Button', D ),
					addLabel: __( 'Add a button', D ),
					max: 4,
					fields: [
						{ key: 'label', label: __( 'Words', D ) },
						{ key: 'url', label: __( 'Address', D ) },
					],
				} ),
			];
		}
	);
}() );
