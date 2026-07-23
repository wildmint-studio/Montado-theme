<?php
/**
 * Natrul Theme Customizer.
 *
 * Keep the WordPress Customizer focused on the live homepage preview.
 * Broader page-specific settings remain on the separate theme settings screen.
 *
 * @package natrul
 */

declare( strict_types=1 );

add_action( 'customize_register', 'natrul_customize_register' );

function natrul_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_panel(
		'natrul',
		[
			'title'    => __( 'Montado homepage sections', 'natrul' ),
			'priority' => 30,
		]
	);

	$add_text = function( string $key, string $label, string $section, string $default = '', string $desc = '' ) use ( $wp_customize ): void {
		$wp_customize->add_setting( $key, [ 'default' => $default, 'type' => 'option', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'refresh' ] );
		$wp_customize->add_control( $key, [ 'label' => $label, 'description' => $desc, 'section' => $section, 'type' => 'text' ] );
	};

	$add_textarea = function( string $key, string $label, string $section, string $default = '', string $desc = '' ) use ( $wp_customize ): void {
		$wp_customize->add_setting( $key, [ 'default' => $default, 'type' => 'option', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'refresh' ] );
		$wp_customize->add_control( $key, [ 'label' => $label, 'description' => $desc, 'section' => $section, 'type' => 'textarea' ] );
	};

	$add_image = function( string $key, string $label, string $section, string $desc = '' ) use ( $wp_customize ): void {
		$wp_customize->add_setting( $key, [ 'default' => '', 'type' => 'option', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'refresh' ] );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, [ 'label' => $label, 'description' => $desc, 'section' => $section, 'settings' => $key ] ) );
	};

	$add_url = function( string $key, string $label, string $section, string $desc = '' ) use ( $wp_customize ): void {
		$wp_customize->add_setting( $key, [ 'default' => '', 'type' => 'option', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'refresh' ] );
		$wp_customize->add_control( $key, [ 'label' => $label, 'description' => $desc, 'section' => $section, 'type' => 'url' ] );
	};

	$wp_customize->add_section( 'natrul_general', [ 'title' => __( 'General', 'natrul' ), 'panel' => 'natrul', 'priority' => 10 ] );
	$add_image( 'natrul_logo_url', 'Logo', 'natrul_general' );
	$add_image( 'natrul_logo_scrolled_url', 'Logo - scrolled / dark version', 'natrul_general' );
	$add_image( 'natrul_favicon_url', 'Favicon', 'natrul_general' );
	$add_text( 'natrul_hero_height', 'Hero height', 'natrul_general', '92vh', 'Any valid CSS value, e.g. 92vh.' );
	$add_text( 'natrul_section_padding', 'Default vertical padding', 'natrul_general', '80px' );
	$add_text( 'natrul_section_padding_inline', 'Default side padding', 'natrul_general', '24px' );

	$wp_customize->add_section( 'natrul_section_hero', [ 'title' => '01 - Hero', 'panel' => 'natrul', 'priority' => 20 ] );
	$add_image( 'natrul_section_hero_image', 'Desktop background image', 'natrul_section_hero' );
	$add_image( 'natrul_section_hero_mobile_image', 'Mobile background image (optional)', 'natrul_section_hero' );
	$add_url( 'natrul_section_hero_video', 'Background video URL', 'natrul_section_hero', 'MP4 or Cloudflare Stream URL.' );
	$add_image( 'natrul_section_hero_video_thumb', 'Video thumbnail', 'natrul_section_hero' );
	$add_text( 'natrul_text_hero_eyebrow', 'Eyebrow', 'natrul_section_hero', 'Cork by Granorte' );
	$add_text( 'natrul_text_hero_headline', 'Headline', 'natrul_section_hero', 'This is cork flooring reimagined.' );
	$add_textarea( 'natrul_text_hero_sub', 'Subheading', 'natrul_section_hero', 'Beautifully made in Portugal. Naturally warm, quiet and comfortable.' );
	$add_text( 'natrul_hero_primary_cta_label', 'Primary button text', 'natrul_section_hero', 'Explore floors and walls' );
	$add_url( 'natrul_hero_primary_cta_url', 'Primary button URL', 'natrul_section_hero' );
	$add_text( 'natrul_hero_secondary_cta_label', 'Secondary button text', 'natrul_section_hero', 'Order a sample' );
	$add_url( 'natrul_hero_secondary_cta_url', 'Secondary button URL', 'natrul_section_hero' );

	$wp_customize->add_section( 'natrul_home_split', [ 'title' => '02 - Floors and walls split', 'panel' => 'natrul', 'priority' => 30 ] );
	$add_image( 'natrul_section_home_split_floors_image', 'Floors panel image', 'natrul_home_split' );
	$add_text( 'natrul_home_split_floors_eyebrow', 'Floors eyebrow', 'natrul_home_split', 'Floors' );
	$add_text( 'natrul_home_split_floors_heading', 'Floors heading', 'natrul_home_split', 'Cork Flooring' );
	$add_textarea( 'natrul_home_split_floors_body', 'Floors body', 'natrul_home_split', 'Natural cork has a warmth and character that is difficult to imitate. Soft and comfortable underfoot, naturally quiet and made for everyday living, our floors bring together the beauty of cork with finishes designed for modern homes. Explore natural cork, oak inspired tones and more expressive designs across floating floors and glue down tiles.' );
	$add_text( 'natrul_home_split_floors_link', 'Floors link text', 'natrul_home_split', 'See the floors' );
	$add_url( 'natrul_home_split_floors_url', 'Floors link URL', 'natrul_home_split' );
	$add_image( 'natrul_section_home_split_walls_image', 'Walls panel image', 'natrul_home_split' );
	$add_text( 'natrul_home_split_walls_eyebrow', 'Walls eyebrow', 'natrul_home_split', 'Walls' );
	$add_text( 'natrul_home_split_walls_heading', 'Walls heading', 'natrul_home_split', 'Cork Walls' );
	$add_textarea( 'natrul_home_split_walls_body', 'Walls body', 'natrul_home_split', 'A different way to bring natural material into a room. Cork wall tiles add warmth, texture and depth while helping to soften sound. From subtle natural finishes to more distinctive designs, each surface celebrates the character of cork in its own way.' );
	$add_text( 'natrul_home_split_walls_link', 'Walls link text', 'natrul_home_split', 'See the walls' );
	$add_url( 'natrul_home_split_walls_url', 'Walls link URL', 'natrul_home_split' );
	$add_text( 'natrul_home_split_strip_1', 'Fact strip item 1', 'natrul_home_split', 'Free UK samples' );
	$add_text( 'natrul_home_split_strip_2', 'Fact strip item 2', 'natrul_home_split', 'Made in Portugal' );
	$add_text( 'natrul_home_split_strip_3', 'Fact strip item 3', 'natrul_home_split', 'Floors and walls by Granorte' );

	$wp_customize->add_section( 'natrul_home_visualiser', [ 'title' => '03 - Room visualiser', 'panel' => 'natrul', 'priority' => 40 ] );
	$add_text( 'natrul_home_vis_eyebrow', 'Eyebrow', 'natrul_home_visualiser', 'Room visualiser' );
	$add_text( 'natrul_home_vis_heading', 'Heading', 'natrul_home_visualiser', 'See it in your room.' );
	$add_textarea( 'natrul_home_vis_body', 'Body', 'natrul_home_visualiser', 'Choose a floor or wall finish, upload a photograph and see how it could look in your own space. A simple way to explore colour, texture and tone before ordering a sample.' );
	$add_text( 'natrul_home_vis_button', 'Button text', 'natrul_home_visualiser', 'Try the visualiser' );
	$add_url( 'natrul_home_vis_url', 'Button URL', 'natrul_home_visualiser' );

	$wp_customize->add_section( 'natrul_home_why', [ 'title' => '04 - Why cork', 'panel' => 'natrul', 'priority' => 50 ] );
	$add_text( 'natrul_home_why_eyebrow', 'Eyebrow', 'natrul_home_why', 'The material' );
	$add_text( 'natrul_home_why_title', 'Heading', 'natrul_home_why', 'Why cork' );
	$add_text( 'natrul_home_why_b1_title', 'Block 1 title', 'natrul_home_why', 'Naturally comfortable' );
	$add_textarea( 'natrul_home_why_b1_body', 'Block 1 body', 'natrul_home_why', 'Cork has a softness and warmth that sets it apart from harder flooring materials. Comfortable underfoot and pleasant to live with, it brings a quieter feel to everyday spaces.' );
	$add_text( 'natrul_home_why_b2_title', 'Block 2 title', 'natrul_home_why', 'Naturally quieter' );
	$add_textarea( 'natrul_home_why_b2_body', 'Block 2 body', 'natrul_home_why', 'The unique structure of cork helps absorb sound and soften the noise of footsteps, creating a calmer and more comfortable environment.' );
	$add_text( 'natrul_home_why_b3_title', 'Block 3 title', 'natrul_home_why', 'Made for everyday life' );
	$add_textarea( 'natrul_home_why_b3_body', 'Block 3 body', 'natrul_home_why', 'Beautiful does not have to mean delicate. Granorte floors are made for real homes, with durable finishes and warranties suited to everyday use.' );
	$add_text( 'natrul_home_why_b4_title', 'Block 4 title', 'natrul_home_why', 'Naturally different' );
	$add_textarea( 'natrul_home_why_b4_body', 'Block 4 body', 'natrul_home_why', 'Cork is not made to look perfectly uniform. Its natural variation, texture and character are part of what makes every finished floor feel individual.' );
	$add_text( 'natrul_home_why_cta', 'CTA link text', 'natrul_home_why', 'Discover why cork' );
	$add_url( 'natrul_home_why_cta_url', 'CTA link URL', 'natrul_home_why' );

	$wp_customize->add_section( 'natrul_home_sustainability', [ 'title' => '05 - Sustainability', 'panel' => 'natrul', 'priority' => 60 ] );
	$add_text( 'natrul_home_sustain_eyebrow', 'Eyebrow', 'natrul_home_sustainability', 'Sustainability' );
	$add_text( 'natrul_home_sustain_heading', 'Heading', 'natrul_home_sustainability', 'Harvested from bark, not felled trees.' );
	$add_textarea( 'natrul_home_sustain_intro', 'Intro', 'natrul_home_sustainability', 'Cork comes from the bark of the cork oak tree. Once mature, the bark can be carefully harvested by hand without cutting the tree down. It then grows back naturally, ready to be harvested again around nine years later. It is a remarkable material built around renewal.' );
	$add_image( 'natrul_home_sustain_image', 'Section image', 'natrul_home_sustainability', 'Large editorial image displayed between the introduction and harvest steps.' );
	$add_text( 'natrul_home_sustain_s1_title', 'Step 1 title', 'natrul_home_sustainability', 'Grown' );
	$add_textarea( 'natrul_home_sustain_s1_body', 'Step 1 body', 'natrul_home_sustainability', 'Cork oak trees grow across the montado landscapes of Portugal.' );
	$add_text( 'natrul_home_sustain_s2_title', 'Step 2 title', 'natrul_home_sustainability', 'Harvested by hand' );
	$add_textarea( 'natrul_home_sustain_s2_body', 'Step 2 body', 'natrul_home_sustainability', 'Skilled harvesters carefully remove the outer bark while the tree remains standing and continues to grow.' );
	$add_text( 'natrul_home_sustain_s3_title', 'Step 3 title', 'natrul_home_sustainability', 'Renewed' );
	$add_textarea( 'natrul_home_sustain_s3_body', 'Step 3 body', 'natrul_home_sustainability', 'The bark slowly regenerates before the next harvest, beginning the cycle again.' );
	$add_text( 'natrul_home_sustain_s4_title', 'Step 4 title', 'natrul_home_sustainability', 'Made in Portugal' );
	$add_textarea( 'natrul_home_sustain_s4_body', 'Step 4 body', 'natrul_home_sustainability', 'Granorte transforms the harvested cork into beautifully finished floors and wall surfaces.' );
	$add_text( 'natrul_home_sustain_cta', 'CTA link text', 'natrul_home_sustainability', 'Discover the story of cork' );
	$add_url( 'natrul_home_sustain_cta_url', 'CTA link URL', 'natrul_home_sustainability' );

	$wp_customize->add_section( 'natrul_home_ranges', [ 'title' => '06 - Explore cork differently (room showcase)', 'panel' => 'natrul', 'priority' => 70 ] );
	$add_text( 'natrul_home_finder_heading', 'Section heading', 'natrul_home_ranges', 'Explore cork differently.' );
	$add_image( 'natrul_home_ranges_r1_image', 'Bedrooms image', 'natrul_home_ranges' );
	$add_text( 'natrul_home_finder_r1_name', 'Bedrooms title', 'natrul_home_ranges', 'Bedrooms' );
	$add_textarea( 'natrul_home_finder_r1_desc', 'Bedrooms description', 'natrul_home_ranges', 'Warm underfoot, quiet by design.' );
	$add_url( 'natrul_home_ranges_r1_url', 'Bedrooms link', 'natrul_home_ranges' );
	$add_image( 'natrul_home_ranges_r2_image', 'Lounge image', 'natrul_home_ranges' );
	$add_text( 'natrul_home_finder_r2_name', 'Lounge title', 'natrul_home_ranges', 'Lounge' );
	$add_textarea( 'natrul_home_finder_r2_desc', 'Lounge description', 'natrul_home_ranges', 'Everyday comfort with lasting character.' );
	$add_url( 'natrul_home_ranges_r2_url', 'Lounge link', 'natrul_home_ranges' );
	$add_image( 'natrul_home_ranges_r3_image', 'Hall image', 'natrul_home_ranges' );
	$add_text( 'natrul_home_finder_r3_name', 'Hall title', 'natrul_home_ranges', 'Hall' );
	$add_textarea( 'natrul_home_finder_r3_desc', 'Hall description', 'natrul_home_ranges', 'Durable enough for daily footfall.' );
	$add_url( 'natrul_home_ranges_r3_url', 'Hall link', 'natrul_home_ranges' );
	$add_image( 'natrul_home_ranges_r4_image', 'Study image', 'natrul_home_ranges' );
	$add_text( 'natrul_home_finder_r4_name', 'Study title', 'natrul_home_ranges', 'Study' );
	$add_textarea( 'natrul_home_finder_r4_desc', 'Study description', 'natrul_home_ranges', 'A calm surface for focused spaces.' );
	$add_url( 'natrul_home_ranges_r4_url', 'Study link', 'natrul_home_ranges' );
	$add_image( 'natrul_home_ranges_r5_image', 'Kitchen image', 'natrul_home_ranges' );
	$add_text( 'natrul_home_finder_r5_name', 'Kitchen title', 'natrul_home_ranges', 'Kitchen' );
	$add_textarea( 'natrul_home_finder_r5_desc', 'Kitchen description', 'natrul_home_ranges', 'Resilient warmth for busy rooms.' );
	$add_url( 'natrul_home_ranges_r5_url', 'Kitchen link', 'natrul_home_ranges' );
	$add_image( 'natrul_home_ranges_r6_image', 'Home Office image', 'natrul_home_ranges' );
	$add_text( 'natrul_home_finder_r6_name', 'Home Office title', 'natrul_home_ranges', 'Home office' );
	$add_textarea( 'natrul_home_finder_r6_desc', 'Home Office description', 'natrul_home_ranges', 'Grounded comfort for the working day.' );
	$add_url( 'natrul_home_ranges_r6_url', 'Home Office link', 'natrul_home_ranges' );

	$wp_customize->add_section( 'natrul_home_samples', [ 'title' => '07 - Samples close', 'panel' => 'natrul', 'priority' => 80 ] );
	$add_text( 'natrul_home_samples_heading', 'Heading', 'natrul_home_samples', 'Start with a sample.' );
	$add_textarea( 'natrul_home_samples_body', 'Body', 'natrul_home_samples', 'The best way to understand cork is to see it and feel it. Order free samples of any floor or wall finish and experience the colour, texture and natural character in your own home before deciding.' );
	$add_text( 'natrul_home_samples_button', 'Button text', 'natrul_home_samples', 'Order free samples' );
	$add_url( 'natrul_home_samples_url', 'Button URL', 'natrul_home_samples' );
}
