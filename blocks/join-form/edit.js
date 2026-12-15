/**
 * The sign-up form in the block editor: a marker only, because its questions and prices live in the plugin.
 */
( function () {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;

	wp.blocks.registerBlockType( 'padlx/join-form', {
		edit: function () {
			return el(
				'div',
				wp.blockEditor.useBlockProps(),
				el( wp.components.Placeholder, {
					icon: 'id-alt',
					label: __( 'Membership sign-up form', 'blueworx-client-padlx' ),
					instructions: __( 'Visitors see the passes, the questions and the button to checkout here.', 'blueworx-client-padlx' ),
				} )
			);
		},
		save: function () {
			return null;
		},
	} );
} )();
