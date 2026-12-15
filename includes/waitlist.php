<?php
/**
 * The founding waitlist, now closed. Kept so the team can still see who left their details.
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

const WAITLIST_OPTION = 'bwpx_waitlist';

function waitlist() {
	$list = get_option( WAITLIST_OPTION, array() );
	return is_array( $list ) ? $list : array();
}

function render_waitlist_admin() {
	$list  = waitlist();
	?>
	<h2><?php esc_html_e( 'Founding waitlist', 'blueworx-client-padlx' ); ?></h2>
	<p><?php esc_html_e( 'Founding sales closed on 30 November 2026. These people left their details.', 'blueworx-client-padlx' ); ?></p>
	<?php if ( ! $list ) : ?>
		<p><?php esc_html_e( 'Nobody is on the waitlist yet.', 'blueworx-client-padlx' ); ?></p>
	<?php else : ?>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Joined', 'blueworx-client-padlx' ); ?></th><th><?php esc_html_e( 'Name', 'blueworx-client-padlx' ); ?></th><th><?php esc_html_e( 'Email', 'blueworx-client-padlx' ); ?></th><th><?php esc_html_e( 'Mobile', 'blueworx-client-padlx' ); ?></th></tr></thead>
			<tbody>
			<?php foreach ( $list as $email => $row ) : ?>
				<tr>
					<td><?php echo esc_html( wp_date( 'j M Y, g:i a', (int) $row['time'] ) ); ?></td>
					<td><?php echo esc_html( $row['first_name'] . ' ' . $row['last_name'] ); ?></td>
					<td><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></td>
					<td><?php echo esc_html( $row['mobile'] ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<?php
}
