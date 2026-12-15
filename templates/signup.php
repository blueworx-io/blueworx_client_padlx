<?php
/**
 * Membership sign-up page (Figma: PadlX / Membership sign-up). People choose XPass or Family and
 * peak or off-peak, tell us about themselves, then go on to the SureCart checkout for that pass.
 * Premier shows as coming soon until its prices are set.
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

part( 'document-start', array( 'secure' => true ) );
?>

<div class="bwpx-photo">
	<img src="<?php echo esc_url( asset( 'signup-photo.jpg' ) ); ?>" alt="" style="object-position: 50% 50%">
</div>

<section class="bwpx-intro">
	<p class="bwpx-tag">MEMBERSHIPS</p>
	<h1 class="bwpx-h1 bwpx-intro__title">Join PADLX</h1>
	<p class="bwpx-intro__text">Choose your membership, pick how you’d like to play, and you’re in. We can’t wait to see you on court.</p>
	<p class="bwpx-small bwpx-muted">Takes about 4 minutes. All prices include GST.</p>
</section>

<?php
part( 'join-form' );
part( 'document-end' );
