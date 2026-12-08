<?php
/**
 * Membership sign-up page (Figma: PadlX / Membership sign-up). People choose XPass or Family and
 * peak or off-peak, tell us about themselves, then go on to the SureCart checkout for that pass.
 * Premier shows as coming soon until its prices are set.
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

require_once DIR . 'templates/parts/form-fields.php';

$state      = form_state();
$passes     = passes();
$times      = pass_times();
$membership = isset( $passes[ Form\value( $state, 'membership' ) ] ) ? Form\value( $state, 'membership' ) : 'xpass';
$time       = isset( $times[ Form\value( $state, 'times' ) ] ) ? Form\value( $state, 'times' ) : 'peak';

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

<div class="bwpx-main">
	<form class="bwpx-steps" id="bwpx-form" method="post" action="<?php echo esc_url( get_permalink( get_queried_object_id() ) ); ?>">
		<input type="hidden" name="bwpx_action" value="<?php echo esc_attr( ACTION ); ?>">
		<?php wp_nonce_field( ACTION, '_bwpx_nonce' ); ?>
		<div class="bwpx-hp" aria-hidden="true">
			<label>Leave this empty <input type="text" name="bwpx_website" tabindex="-1" autocomplete="off"></label>
		</div>

		<?php if ( $state['message'] ) : ?>
			<div class="bwpx-notice bwpx-body" role="alert"><?php echo esc_html( $state['message'] ); ?></div>
		<?php endif; ?>

		<section class="bwpx-step">
			<?php Form\step_header( '01', 'Choose your membership', 'Not sure which is right for you? Email info@padlx.com.au and we’ll help.' ); ?>
			<fieldset class="bwpx-plans bwpx-plans--three">
				<legend class="screen-reader-text">Membership</legend>
				<div class="bwpx-plan bwpx-plan--soon" aria-disabled="true">
					<span class="bwpx-plan__box">
						<span class="bwpx-plan__top">
							<span class="bwpx-plan__radio" aria-hidden="true">
								<img class="bwpx-plan__radio-off" src="<?php echo esc_url( asset( 'radio.svg' ) ); ?>" width="22" height="22" alt="">
							</span>
							<span class="bwpx-plan__name bwpx-eyebrow">Premier</span>
						</span>
						<span class="bwpx-plan__price"><span class="bwpx-h3">Coming soon</span></span>
						<span class="bwpx-small bwpx-muted">Our full membership at Burleigh Heads, with member court rates and more.</span>
					</span>
				</div>
				<?php foreach ( $passes as $key => $pass ) : ?>
					<label class="bwpx-plan">
						<input class="bwpx-choice__input" type="radio" name="bwpx[membership]" value="<?php echo esc_attr( $key ); ?>" id="bwpx-membership-<?php echo esc_attr( $key ); ?>" <?php checked( $membership, $key ); ?> required>
						<span class="bwpx-plan__box">
							<span class="bwpx-plan__top">
								<span class="bwpx-plan__radio" aria-hidden="true">
									<img class="bwpx-plan__radio-off" src="<?php echo esc_url( asset( 'radio.svg' ) ); ?>" width="22" height="22" alt="">
									<img class="bwpx-plan__radio-on" src="<?php echo esc_url( asset( 'radio-selected.svg' ) ); ?>" width="22" height="22" alt="">
								</span>
								<span class="bwpx-plan__name bwpx-eyebrow"><?php echo esc_html( $pass['name'] ); ?></span>
							</span>
							<span class="bwpx-plan__price">
								<span class="bwpx-h2"><?php echo esc_html( $pass['prices']['off-peak'][0] ); ?></span>
								<span class="bwpx-small bwpx-muted">from, for <?php echo esc_html( $pass['hours'] ); ?> hours</span>
							</span>
							<span class="bwpx-small bwpx-muted"><?php echo esc_html( $pass['blurb'] ); ?></span>
						</span>
					</label>
				<?php endforeach; ?>
			</fieldset>
			<?php echo Form\error( $state, 'membership' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

			<fieldset class="bwpx-group">
				<legend class="bwpx-body">Peak or off-peak?</legend>
				<div class="bwpx-cards bwpx-cards--two">
					<?php foreach ( $times as $key => $about ) : ?>
						<label class="bwpx-choice">
							<input class="bwpx-choice__input" type="radio" name="bwpx[times]" value="<?php echo esc_attr( $key ); ?>" id="bwpx-times-<?php echo esc_attr( $key ); ?>" <?php checked( $time, $key ); ?> required>
							<span class="bwpx-card">
								<span class="bwpx-card__title bwpx-body"><?php echo esc_html( $about[0] ); ?></span>
								<span class="bwpx-card__hint bwpx-small"><?php echo esc_html( $about[1] ); ?></span>
							</span>
						</label>
					<?php endforeach; ?>
				</div>
				<?php echo Form\error( $state, 'times' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</fieldset>

			<ul class="bwpx-terms">
				<li><span class="bwpx-check" aria-hidden="true">✓</span><span class="bwpx-label">Compare everything that’s included on the <a href="<?php echo esc_url( home_url( '/#passes' ) ); ?>">home page</a></span></li>
				<li><span class="bwpx-check" aria-hidden="true">✓</span><span class="bwpx-label">Change or upgrade later. Just get in touch</span></li>
			</ul>
		</section>

		<section class="bwpx-step">
			<?php Form\step_header( '02', 'About you' ); ?>
			<div class="bwpx-row">
				<?php Form\input( $state, 'first_name', array( 'autocomplete' => 'given-name' ) ); ?>
				<?php Form\input( $state, 'last_name', array( 'autocomplete' => 'family-name' ) ); ?>
			</div>
			<?php
			Form\input(
				$state,
				'email',
				array(
					'type'         => 'email',
					'autocomplete' => 'email',
					'helper'       => "Already on Playtomic? Use the same email so your court time matches up. Not yet? All good, we'll help you sign up later.",
				)
			);
			?>
			<div class="bwpx-row">
				<?php Form\input( $state, 'mobile', array( 'type' => 'tel', 'autocomplete' => 'tel' ) ); ?>
				<?php
				Form\input(
					$state,
					'dob',
					array(
						'placeholder'  => 'DD / MM / YYYY',
						'inputmode'    => 'numeric',
						'autocomplete' => 'bday',
						'helper'       => 'Just type the numbers, e.g. 14031990. So we can celebrate with you.',
					)
				);
				?>
			</div>
			<div class="bwpx-row bwpx-row--half">
				<?php Form\select( $state, 'gender', array( 'label' => 'Gender (optional)', 'helper' => "Helps us plan women's, men's and mixed comps." ) ); ?>
			</div>
			<div class="bwpx-group">
				<p class="bwpx-body">Your address</p>
				<?php Form\input( $state, 'street', array( 'autocomplete' => 'street-address' ) ); ?>
				<div class="bwpx-row">
					<?php Form\input( $state, 'suburb', array( 'autocomplete' => 'address-level2' ) ); ?>
					<?php Form\select( $state, 'state', array( 'autocomplete' => 'address-level1' ) ); ?>
					<?php Form\input( $state, 'postcode', array( 'autocomplete' => 'postal-code', 'inputmode' => 'numeric', 'maxlength' => 4 ) ); ?>
				</div>
			</div>
			<div class="bwpx-group">
				<p class="bwpx-body">Emergency contact</p>
				<p class="bwpx-small bwpx-muted">Someone we can call if you need a hand on court.</p>
				<div class="bwpx-row">
					<?php Form\input( $state, 'ec_name', array( 'label' => 'Name' ) ); ?>
					<?php Form\input( $state, 'ec_relationship', array( 'label' => 'Relationship to you' ) ); ?>
					<?php Form\input( $state, 'ec_mobile', array( 'label' => 'Mobile', 'type' => 'tel' ) ); ?>
				</div>
			</div>
			<?php Form\textarea( $state, 'notes', array( 'label' => 'Anything we should know? (optional)', 'helper' => 'Injuries or medical conditions our coaches and staff should be aware of. Kept confidential.' ) ); ?>
			<?php Form\choices( $state, 'venue' ); ?>
		</section>

		<section class="bwpx-step">
			<?php Form\step_header( '03', 'Your game', 'The fun bit. No wrong answers, and first-timers are very welcome.' ); ?>
			<?php Form\choices( $state, 'level' ); ?>
			<div class="bwpx-row bwpx-row--half">
				<?php Form\input( $state, 'rating', array( 'label' => 'Know your Playtomic rating? (optional)', 'placeholder' => 'e.g. 2.5', 'inputmode' => 'decimal' ) ); ?>
			</div>
			<?php Form\choices( $state, 'shot', 'card' ); ?>
			<?php Form\choices( $state, 'tshirt', 'chip', 'For your member welcome pack.' ); ?>
			<?php Form\choices( $state, 'drink', 'chip', 'So the bar team knows your order.' ); ?>
		</section>

		<section class="bwpx-step">
			<?php Form\step_header( '04', 'Review and pay', 'Check your pass in the summary, then continue to our secure checkout to pay by card or bank account.' ); ?>
			<p class="bwpx-small bwpx-muted">Payment is processed securely by Stripe. Your details never touch the PADLX website.</p>
			<p class="bwpx-small">No card fees. No direct debit fees. The price you see is the price you pay.</p>
			<?php human_check_fields(); ?>
			<button type="submit" class="bwpx-btn bwpx-btn--full">Continue to secure checkout</button>
			<p class="bwpx-small bwpx-muted">A tax invoice will be emailed to you for your payment. PADLX is a trading name of Padel 365 Pty Ltd, ABN 13 689 919 079.</p>
		</section>
	</form>

	<aside class="bwpx-summary" aria-label="Your membership" aria-live="polite">
		<img class="bwpx-ball" src="<?php echo esc_url( asset( 'padel-ball-32.svg' ) ); ?>" width="32" height="32" alt="">
		<p class="bwpx-eyebrow">YOUR MEMBERSHIP</p>
		<?php foreach ( $passes as $key => $pass ) : ?>
			<?php foreach ( $times as $time_key => $about ) : ?>
				<?php list( $price, $saving ) = $pass['prices'][ $time_key ]; ?>
				<div class="bwpx-sumpass bwpx-sumpass--<?php echo esc_attr( $key . '-' . $time_key ); ?>">
					<p class="bwpx-h3"><?php echo esc_html( pass_label( $key, $time_key ) ); ?></p>
					<p class="bwpx-small">Updates with the membership you choose. All prices include GST.</p>
					<div class="bwpx-sumplan">
						<p class="bwpx-body">One payment, today</p>
						<dl class="bwpx-sumplan__rows bwpx-small">
							<div><dt>Court time</dt><dd><?php echo esc_html( $pass['hours'] . ' ' . strtolower( $about[0] ) . ' hours' ); ?></dd></div>
							<?php foreach ( $pass['rows'] as $label => $value ) : ?>
								<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
							<?php endforeach; ?>
							<div><dt>You pay</dt><dd><?php echo esc_html( $price ); ?> (<?php echo esc_html( $saving ); ?>)</dd></div>
						</dl>
						<p class="bwpx-small"><?php echo esc_html( $pass['note'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		<?php endforeach; ?>

		<div class="bwpx-summary__fees bwpx-small"><span>Card or bank fees</span><span>$0.00</span></div>

		<p class="bwpx-small">Questions? Email <a href="mailto:info@padlx.com.au">info@padlx.com.au</a></p>
	</aside>
</div>

<?php
part( 'document-end' );
