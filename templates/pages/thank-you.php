<?php
/**
 * The thank-you page's starting content, shown after paying for a pass.
 *
 * @package BlueWorx_Client_PadlX
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

$steps = array(
	array( '01', 'Check your inbox', 'Your tax invoice is on its way to the email you paid with. Can’t see it? Check your junk folder.' ),
	array( '02', 'Book your court', 'Book on Playtomic with the same email you joined with, so your court time lands in the right place.' ),
	array( '03', 'Need a hand?', 'Email <a href="mailto:info@padlx.com.au">info@padlx.com.au</a> and we’ll sort it out.' ),
);
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Thank you"},"align":"full","className":"padlx-section padlx-page-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull padlx-section padlx-page-hero"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"padlx-page-hero__photo"} -->
<figure class="wp-block-image size-full padlx-page-hero__photo"><img src="<?php echo esc_url( asset( 'welcome-photo.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"padlx-section__inner padlx-page-hero__inner","layout":{"type":"default"}} -->
<div class="wp-block-group padlx-section__inner padlx-page-hero__inner"><!-- wp:group {"className":"padlx-page-hero__content","layout":{"type":"default"}} -->
<div class="wp-block-group padlx-page-hero__content"><!-- wp:paragraph {"className":"padlx-tag"} -->
<p class="padlx-tag">PAYMENT RECEIVED</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"padlx-display"} -->
<h1 class="wp-block-heading padlx-display">Thank you</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"padlx-intro"} -->
<p class="padlx-intro">You’re in. We can’t wait to see you on court.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","metadata":{"name":"What happens next"},"align":"full","className":"padlx-section padlx-pathway","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull padlx-section padlx-pathway"><!-- wp:group {"className":"padlx-section__inner","layout":{"type":"default"}} -->
<div class="wp-block-group padlx-section__inner"><!-- wp:group {"className":"padlx-pathway__intro","layout":{"type":"default"}} -->
<div class="wp-block-group padlx-pathway__intro"><!-- wp:heading {"className":"padlx-h2"} -->
<h2 class="wp-block-heading padlx-h2">What happens next</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"padlx-pathway__steps","layout":{"type":"default"}} -->
<div class="wp-block-group padlx-pathway__steps"><?php foreach ( $steps as list( $number, $heading, $text ) ) : ?><!-- wp:group {"className":"padlx-pathway__step","layout":{"type":"default"}} -->
<div class="wp-block-group padlx-pathway__step"><!-- wp:paragraph {"className":"padlx-display padlx-pathway__number"} -->
<p class="padlx-display padlx-pathway__number"><?php echo esc_html( $number ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"padlx-h3"} -->
<h3 class="wp-block-heading padlx-h3"><?php echo esc_html( $heading ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"padlx-small"} -->
<p class="padlx-small"><?php echo $text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed wording above. ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><?php echo "\n\n"; ?><?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"padlx-buttons"} -->
<div class="wp-block-buttons padlx-buttons"><!-- wp:button {"className":"padlx-button--light"} -->
<div class="wp-block-button padlx-button--light"><a class="wp-block-button__link wp-element-button" href="https://playtomic.com/clubs/padlx-burleigh" target="_blank" rel="noreferrer noopener">Book on Playtomic</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
