<?php
/**
 * Pattern: Router Cards
 * @package natrul
 */
$eyebrow  = get_option( 'natrul_text_router_eyebrow',  'Continue exploring' );
$headline = get_option( 'natrul_text_router_headline', 'Find your next step.' );
?>
<!-- wp:group {"className":"is-style-natrul-dark-olive","style":{"spacing":{"padding":{"top":"112px","bottom":"112px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-natrul-dark-olive">


<section class="natrul-router-section" aria-label="<?php esc_attr_e( 'Explore Natrul', 'natrul' ); ?>">

	<div class="natrul-router-header">
		<p class="natrul-eyebrow natrul-eyebrow--light"><?php echo esc_html( $eyebrow ); ?></p>
		<h2 class="natrul-section-heading natrul-section-heading--light" data-animate="fade-up">
			<?php echo esc_html( $headline ); ?>
		</h2>
	</div>

	<div class="natrul-router-grid">
		<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>" class="natrul-router-card">
			<div class="natrul-router-card__icon"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="24" cy="24" r="20" stroke="currentColor" stroke-width="1.2" fill="none"/><path d="M24 8c0 0-8 6-8 14s4 12 8 14c4-2 8-6 8-14S24 8 24 8Z" stroke="currentColor" stroke-width="1.2" fill="none" stroke-linejoin="round"/><path d="M18 22c2-4 6-6 6-6" stroke="currentColor" stroke-width="1" stroke-linecap="round" opacity=".5"/><circle cx="24" cy="28" r="1.8" fill="currentColor" opacity=".4"/></svg></div>
			<span class="natrul-router-card__title"><?php esc_html_e( 'The Collection', 'natrul' ); ?></span>
			<span class="natrul-router-card__label"><?php esc_html_e( 'Browse', 'natrul' ); ?></span>
		</a>
		<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="natrul-router-card">
			<div class="natrul-router-card__icon"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M24 6c-6 4-10 10-10 18 0 6 4 12 10 18 6-6 10-12 10-18 0-8-4-14-10-18Z" stroke="currentColor" stroke-width="1.2" fill="none" stroke-linejoin="round"/><path d="M24 14v20" stroke="currentColor" stroke-width="1" stroke-linecap="round" opacity=".3"/><path d="M20 20c2 2 4 4 4 8" stroke="currentColor" stroke-width="1" stroke-linecap="round" opacity=".4"/><path d="M28 18c-2 3-4 6-4 10" stroke="currentColor" stroke-width="1" stroke-linecap="round" opacity=".4"/></svg></div>
			<span class="natrul-router-card__title"><?php esc_html_e( 'Why Cork?', 'natrul' ); ?></span>
			<span class="natrul-router-card__label"><?php esc_html_e( 'Learn', 'natrul' ); ?></span>
		</a>
		<a href="<?php echo esc_url( home_url( '/questions/' ) ); ?>" class="natrul-router-card">
			<div class="natrul-router-card__icon"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><circle cx="24" cy="20" r="12" stroke="currentColor" stroke-width="1.2" fill="none"/><path d="M24 32c-3 2-6 4-8 8h16c-2-4-5-6-8-8Z" stroke="currentColor" stroke-width="1.2" fill="none" stroke-linejoin="round"/><path d="M20 18c0-2 2-4 4-4s4 2 4 4c0 2-2 3-4 4v2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" fill="none"/><circle cx="24" cy="27" r="1" fill="currentColor" opacity=".5"/></svg></div>
			<span class="natrul-router-card__title"><?php esc_html_e( 'Questions', 'natrul' ); ?></span>
			<span class="natrul-router-card__label"><?php esc_html_e( 'Help', 'natrul' ); ?></span>
		</a>
		<a href="https://natrul.co.uk/order-a-sample/" class="natrul-router-card natrul-router-card--highlight">
			<div class="natrul-router-card__icon"><svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M14 36h20l-4-12H18Z" stroke="currentColor" stroke-width="1.2" fill="none" stroke-linejoin="round"/><path d="M18 24c2-6 4-12 6-14 2 2 4 8 6 14" stroke="currentColor" stroke-width="1.2" fill="none" stroke-linecap="round"/><path d="M20 30c1-2 3-3 4-3s3 1 4 3" stroke="currentColor" stroke-width="1" stroke-linecap="round" opacity=".4"/><path d="M22 36v-4" stroke="currentColor" stroke-width="1" stroke-linecap="round" opacity=".3"/><path d="M26 36v-3" stroke="currentColor" stroke-width="1" stroke-linecap="round" opacity=".3"/></svg></div>
			<span class="natrul-router-card__title"><?php esc_html_e( 'Order a Sample', 'natrul' ); ?></span>
			<span class="natrul-router-card__label"><?php esc_html_e( 'Free', 'natrul' ); ?></span>
		</a>
	</div>

</section>


</div>
<!-- /wp:group -->
