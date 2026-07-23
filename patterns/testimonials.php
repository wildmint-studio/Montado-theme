<?php
/**
 * Pattern: Testimonials
 *
 * @package natrul
 */
$headline = natrul_option( 'natrul_text_testimonials_headline', 'Voices from finished rooms.' );

$testimonials = [
	[
		'initial'  => natrul_option( 'natrul_text_testimonial_1_initial', 'H' ),
		'name'     => natrul_option( 'natrul_text_testimonial_1_name', 'Hannah W.' ),
		'location' => natrul_option( 'natrul_text_testimonial_1_location', 'Winchester' ),
		'quote'    => natrul_option( 'natrul_text_testimonial_1_quote', '"We put it in the living room mainly for the look but honestly the warmth underfoot is what\'s won us over. No cold shock walking in from the kitchen tiles anymore, even in December."' ),
		'stars'    => natrul_option( 'natrul_text_testimonial_1_stars', '*****' ),
		'detail'   => natrul_option( 'natrul_text_testimonial_1_detail', 'Living room' ),
	],
	[
		'initial'  => natrul_option( 'natrul_text_testimonial_2_initial', 'D' ),
		'name'     => natrul_option( 'natrul_text_testimonial_2_name', 'Dan & Louise P.' ),
		'location' => natrul_option( 'natrul_text_testimonial_2_location', 'Bristol' ),
		'quote'    => natrul_option( 'natrul_text_testimonial_2_quote', '"Our son is on the go from 6am and the noise through the ceiling was driving us mad. Did his room in this and it\'s made a real difference downstairs, you barely hear him now. Should\'ve done it years ago."' ),
		'stars'    => natrul_option( 'natrul_text_testimonial_2_stars', '*****' ),
		'detail'   => natrul_option( 'natrul_text_testimonial_2_detail', "Kids' bedroom" ),
	],
	[
		'initial'  => natrul_option( 'natrul_text_testimonial_3_initial', 'F' ),
		'name'     => natrul_option( 'natrul_text_testimonial_3_name', 'Fiona M.' ),
		'location' => natrul_option( 'natrul_text_testimonial_3_location', 'Surrey' ),
		'quote'    => natrul_option( 'natrul_text_testimonial_3_quote', '"My daughter\'s allergies got so much better after we ripped out the old carpet and put this down. It doesn\'t hold onto dust the way carpet did and it\'s easy enough to keep on top of. Wish we\'d switched sooner."' ),
		'stars'    => natrul_option( 'natrul_text_testimonial_3_stars', '****' ),
		'detail'   => natrul_option( 'natrul_text_testimonial_3_detail', 'Bedroom renovation' ),
	],
];
?>
<!-- wp:group {"className":"is-style-natrul-dark","style":{"spacing":{"padding":{"top":"80px","bottom":"80px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-natrul-dark">


<div>
	<h2 class="natrul-testi-headline natrul-section-headline natrul-section-headline--dark" data-animate="fade-up">
		<?php echo wp_kses_post( function_exists( 'natrul_accent_heading' ) ? natrul_accent_heading( $headline, 2 ) : esc_html( $headline ) ); ?>
	</h2>
	<div class="natrul-testi-cards">
		<?php foreach ( $testimonials as $t ) : ?>
		<div class="natrul-testi-card">
			<div class="natrul-testi-card__top">
				<div class="natrul-testi-card__avatar" aria-hidden="true"><?php echo esc_html( $t['initial'] ); ?></div>
				<div>
					<div class="natrul-testi-card__name"><?php echo esc_html( $t['name'] ); ?></div>
					<div class="natrul-testi-card__role"><?php echo esc_html( $t['location'] ); ?></div>
				</div>
			</div>
			<p class="natrul-testi-card__body"><?php echo esc_html( $t['quote'] ); ?></p>
			<div class="natrul-testi-card__date"><?php echo esc_html( $t['stars'] ); ?> / <?php echo esc_html( $t['detail'] ); ?></div>
		</div>
		<?php endforeach; ?>
	</div>
</div>


</div>
<!-- /wp:group -->
