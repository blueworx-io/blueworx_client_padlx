<?php
/**
 * Welcome page, shown after payment (Figma: PadlX / Membership · Confirmation).
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

$member   = welcome_member();
$email    = $member ? $member->user_email : '';
$number   = $member ? member_number( $member->ID ) : 0;
$founding = $member && is_founding_member( $member->ID ) && ! is_joiner( $member->ID );

// The card shows what they bought: a pass, or their founding membership.
$label = 'PADLX MEMBER';
if ( $founding ) {
	$label = 'FOUNDING MEMBER';
} elseif ( $member ) {
	$choice = (string) get_user_meta( $member->ID, META_JOIN_CHOICE, true );
	foreach ( array_keys( pass_times() ) as $times ) {
		$suffix = '-' . $times;
		if ( substr( $choice, -strlen( $suffix ) ) === $suffix ) {
			$bought = pass_label( substr( $choice, 0, -strlen( $suffix ) ), $times );
			$label  = '' !== $bought ? strtoupper( $bought ) : $label;
		}
	}
}

// Founding members were promised 20% off at Mohr; everyone else gets 10%.
$perk = $founding ? '20%' : '10%';

part( 'document-start', array( 'secure' => false ) );
?>

<div class="bwpx-photo">
	<img src="<?php echo esc_url( asset( 'welcome-photo.jpg' ) ); ?>" alt="">
</div>

<section class="bwpx-hero">
	<div class="bwpx-hero__text">
		<p class="bwpx-tag">PAYMENT RECEIVED</p>
		<h1 class="bwpx-display">Welcome to PADLX.</h1>
		<p class="bwpx-lede">You’re officially a PADLX member. Your welcome email is on its way, and we can’t wait to see you on court.</p>
	</div>
	<div class="bwpx-member-card">
		<img src="<?php echo esc_url( asset( 'logo.svg' ) ); ?>" width="130" height="26" alt="PADLX">
		<div class="bwpx-member-card__number">
			<p class="bwpx-eyebrow"><?php echo esc_html( $label ); ?></p>
			<?php if ( $number ) : ?>
				<p class="bwpx-h2"><?php echo esc_html( format_number( $number ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="bwpx-next">
	<div class="bwpx-next__card">
		<span class="bwpx-num bwpx-eyebrow" aria-hidden="true">01</span>
		<h2 class="bwpx-h3">Check your inbox</h2>
		<p class="bwpx-body bwpx-muted">
			<?php if ( $email ) : ?>
				Your tax invoice and membership details are on their way to <?php echo esc_html( $email ); ?>.
			<?php else : ?>
				Your tax invoice and membership details are on their way to your inbox.
			<?php endif; ?>
		</p>
	</div>
	<div class="bwpx-next__card">
		<span class="bwpx-num bwpx-eyebrow" aria-hidden="true">02</span>
		<h2 class="bwpx-h3">Get set up on Playtomic</h2>
		<p class="bwpx-body bwpx-muted">Sign in with the same email so your member rates, booking window and any wallet credit land in the right place.</p>
		<?php welcome_button( setting( 'playtomic_url' ), 'Get the Playtomic app', 'Playtomic app link' ); ?>
	</div>
	<div class="bwpx-next__card">
		<span class="bwpx-num bwpx-eyebrow" aria-hidden="true">03</span>
		<h2 class="bwpx-h3">Join the members' group</h2>
		<p class="bwpx-body bwpx-muted">Member news, events and games, straight to your phone.</p>
		<?php welcome_button( setting( 'whatsapp_url' ), 'Join on WhatsApp', 'WhatsApp group link' ); ?>
	</div>
</section>

<section class="bwpx-band bwpx-band--perk">
	<p class="bwpx-display bwpx-band__value"><?php echo esc_html( $perk ); ?> OFF</p>
	<div class="bwpx-band__perk-text">
		<h2 class="bwpx-h3">Your first perk starts now: Mohr</h2>
		<p class="bwpx-body">Mohr, located on Hibiscus Avenue in Burleigh, is curating the menus at PADLX: chef-prepared, fresh, delicious, healthy food, so the quality carries from the courts straight through to our cafe and bar. As a member you get an exclusive <?php echo esc_html( $perk ); ?> off food and drinks at Mohr, Hibiscus Avenue, Burleigh, every time you visit. Excludes fresh and frozen take-home meals.</p>
	</div>
</section>

<section class="bwpx-note">
	<p class="bwpx-lede">Your welcome box is being packed. We'll be in touch about collection before opening.</p>
</section>

<?php
part( 'document-end' );
