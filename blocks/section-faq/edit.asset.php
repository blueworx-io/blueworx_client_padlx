<?php
/**
 * What edit.js needs loaded first. Hand-written because there is no build step.
 *
 * @package BlueWorx_Client_PadlX
 */

return array(
	'dependencies' => array( 'padlx-blocks-editor', 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n' ),
	'version'      => \BlueWorx\PadlX\VERSION,
);
