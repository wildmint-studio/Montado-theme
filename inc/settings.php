<?php
/**
 * Montado Theme Settings
 * Admin options page for all homepage sections.
 * Each section gets editable layout controls and image/video media fields.
 *
 * @package natrul
 */

declare( strict_types=1 );

/**
 * Homepage sections and their editable fields.
 */
function natrul_get_sections_schema(): array {
        return [
                'hero' => [
                        'title'  => '01 - Hero: design statement',
                        'desc'   => 'Full-bleed hero with image/video and editable design statement copy.',
                        'fields' => [
                                'image'       => [ 'media', 'Desktop Background Image' ],
								'mobile_image'=> [ 'media', 'Mobile Background Image (optional)' ],
                                'video'       => [ 'video', 'Background Video (optional)' ],
                                'video_thumb' => [ 'media', 'Video Thumbnail' ],
                                'eyebrow'     => [ 'text', 'Eyebrow', 'Cork by Granorte', 'natrul_text_hero_eyebrow' ],
                                'headline'    => [ 'text', 'Headline', 'This is cork flooring reimagined.', 'natrul_text_hero_headline' ],
                                'sub'         => [ 'textarea', 'Subheading', 'Beautifully made in Portugal. Naturally warm, quiet and comfortable.', 'natrul_text_hero_sub' ],
                                'primary_cta_label' => [ 'text', 'Primary button text', 'Explore floors and walls', 'natrul_hero_primary_cta_label' ],
                                'primary_cta_url'   => [ 'text', 'Primary button URL', '', 'natrul_hero_primary_cta_url' ],
                                'secondary_cta_label' => [ 'text', 'Secondary button text', 'Order a sample', 'natrul_hero_secondary_cta_label' ],
                                'secondary_cta_url'   => [ 'text', 'Secondary button URL', '', 'natrul_hero_secondary_cta_url' ],
                                'height'      => [ 'text', 'Section Height (e.g. 92vh)', '92vh' ],
                        ],
                ],
                'home' => [
                        'title'  => '02 - Homepage sections (split panel structure)',
                        'desc'   => 'The six sections rendered on the homepage: split panel, visualiser, why cork, sustainability, range explorer, samples close.',
                        'fields' => [
                                'split_floors_eyebrow' => [ 'text', 'Floors eyebrow', 'Floors', 'natrul_home_split_floors_eyebrow' ],
                                'split_floors_heading' => [ 'text', 'Floors heading', 'Cork Flooring', 'natrul_home_split_floors_heading' ],
                                'split_floors_body'    => [ 'textarea', 'Floors body', 'Natural cork has a warmth and character that is difficult to imitate. Soft and comfortable underfoot, naturally quiet and made for everyday living, our floors bring together the beauty of cork with finishes designed for modern homes. Explore natural cork, oak inspired tones and more expressive designs across floating floors and glue down tiles.', 'natrul_home_split_floors_body' ],
                                'split_floors_link'    => [ 'text', 'Floors link text', 'See the floors', 'natrul_home_split_floors_link' ],
                                'split_floors_url'     => [ 'text', 'Floors link URL', '/product-category/cork-flooring/', 'natrul_home_split_floors_url' ],
                                'split_floors_image'   => [ 'media', 'Floors panel image', '', 'natrul_section_home_split_floors_image' ],
                                'split_walls_eyebrow'  => [ 'text', 'Walls eyebrow', 'Walls', 'natrul_home_split_walls_eyebrow' ],
                                'split_walls_heading'  => [ 'text', 'Walls heading', 'Cork Walls', 'natrul_home_split_walls_heading' ],
                                'split_walls_body'     => [ 'textarea', 'Walls body', 'A different way to bring natural material into a room. Cork wall tiles add warmth, texture and depth while helping to soften sound. From subtle natural finishes to more distinctive designs, each surface celebrates the character of cork in its own way.', 'natrul_home_split_walls_body' ],
                                'split_walls_link'     => [ 'text', 'Walls link text', 'See the walls', 'natrul_home_split_walls_link' ],
                                'split_walls_url'      => [ 'text', 'Walls link URL', '/product-category/wallcoverings/', 'natrul_home_split_walls_url' ],
                                'split_walls_image'    => [ 'media', 'Walls panel image', '', 'natrul_section_home_split_walls_image' ],
                                'split_strip_1'        => [ 'text', 'Fact strip item 1', 'Free UK samples', 'natrul_home_split_strip_1' ],
                                'split_strip_2'        => [ 'text', 'Fact strip item 2', 'Made in Portugal', 'natrul_home_split_strip_2' ],
                                'split_strip_3'        => [ 'text', 'Fact strip item 3', 'Floors and walls by Granorte', 'natrul_home_split_strip_3' ],

                                'vis_eyebrow' => [ 'text', 'Visualiser eyebrow', 'Room visualiser', 'natrul_home_vis_eyebrow' ],
                                'vis_heading' => [ 'text', 'Visualiser heading', 'See it in your room.', 'natrul_home_vis_heading' ],
                                'vis_body'    => [ 'textarea', 'Visualiser body', 'Choose a floor or wall finish, upload a photograph and see how it could look in your own space. A simple way to explore colour, texture and tone before ordering a sample.', 'natrul_home_vis_body' ],
                                'vis_button'  => [ 'text', 'Visualiser button text', 'Try the visualiser', 'natrul_home_vis_button' ],
                                'vis_url'     => [ 'text', 'Visualiser button URL', '/visualiser/', 'natrul_home_vis_url' ],

                                'why_eyebrow'  => [ 'text', 'Why cork eyebrow', 'The material', 'natrul_home_why_eyebrow' ],
                                'why_title'    => [ 'text', 'Why cork title', 'Why cork', 'natrul_home_why_title' ],
                                'why_b1_title' => [ 'text', 'Block 1 title', 'Naturally comfortable', 'natrul_home_why_b1_title' ],
                                'why_b1_body'  => [ 'textarea', 'Block 1 body', 'Cork has a softness and warmth that sets it apart from harder flooring materials. Comfortable underfoot and pleasant to live with, it brings a quieter feel to everyday spaces.', 'natrul_home_why_b1_body' ],
                                'why_b2_title' => [ 'text', 'Block 2 title', 'Naturally quieter', 'natrul_home_why_b2_title' ],
                                'why_b2_body'  => [ 'textarea', 'Block 2 body', 'The unique structure of cork helps absorb sound and soften the noise of footsteps, creating a calmer and more comfortable environment.', 'natrul_home_why_b2_body' ],
                                'why_b3_title' => [ 'text', 'Block 3 title', 'Made for everyday life', 'natrul_home_why_b3_title' ],
                                'why_b3_body'  => [ 'textarea', 'Block 3 body', 'Beautiful does not have to mean delicate. Granorte floors are made for real homes, with durable finishes and warranties suited to everyday use.', 'natrul_home_why_b3_body' ],
                                'why_b4_title' => [ 'text', 'Block 4 title', 'Naturally different', 'natrul_home_why_b4_title' ],
                                'why_b4_body'  => [ 'textarea', 'Block 4 body', 'Cork is not made to look perfectly uniform. Its natural variation, texture and character are part of what makes every finished floor feel individual.', 'natrul_home_why_b4_body' ],
                                'why_cta'      => [ 'text', 'CTA link text', 'Discover why cork', 'natrul_home_why_cta' ],
                                'why_cta_url'  => [ 'text', 'CTA link URL', '/why-cork/', 'natrul_home_why_cta_url' ],

                                'sustain_eyebrow'  => [ 'text', 'Sustainability eyebrow', 'Sustainability', 'natrul_home_sustain_eyebrow' ],
                                'sustain_heading'  => [ 'text', 'Sustainability heading', 'Harvested from bark, not felled trees.', 'natrul_home_sustain_heading' ],
                                'sustain_intro'    => [ 'textarea', 'Sustainability intro', 'Cork comes from the bark of the cork oak tree. Once mature, the bark can be carefully harvested by hand without cutting the tree down. It then grows back naturally, ready to be harvested again around nine years later. It is a remarkable material built around renewal.', 'natrul_home_sustain_intro' ],
                                'sustain_s1_title' => [ 'text', 'Step 1 title', 'Grown', 'natrul_home_sustain_s1_title' ],
                                'sustain_s1_body'  => [ 'textarea', 'Step 1 body', 'Cork oak trees grow across the montado landscapes of Portugal.', 'natrul_home_sustain_s1_body' ],
                                'sustain_s2_title' => [ 'text', 'Step 2 title', 'Harvested by hand', 'natrul_home_sustain_s2_title' ],
                                'sustain_s2_body'  => [ 'textarea', 'Step 2 body', 'Skilled harvesters carefully remove the outer bark while the tree remains standing and continues to grow.', 'natrul_home_sustain_s2_body' ],
                                'sustain_s3_title' => [ 'text', 'Step 3 title', 'Renewed', 'natrul_home_sustain_s3_title' ],
                                'sustain_s3_body'  => [ 'textarea', 'Step 3 body', 'The bark slowly regenerates before the next harvest, beginning the cycle again.', 'natrul_home_sustain_s3_body' ],
                                'sustain_s4_title' => [ 'text', 'Step 4 title', 'Made in Portugal', 'natrul_home_sustain_s4_title' ],
                                'sustain_s4_body'  => [ 'textarea', 'Step 4 body', 'Granorte transforms the harvested cork into beautifully finished floors and wall surfaces.', 'natrul_home_sustain_s4_body' ],
                                'sustain_cta'      => [ 'text', 'CTA link text', 'Discover the story of cork', 'natrul_home_sustain_cta' ],
                                'sustain_cta_url'  => [ 'text', 'CTA link URL', '/our-company/', 'natrul_home_sustain_cta_url' ],

                                'finder_heading' => [ 'text', 'Finder heading', 'Find your cork.', 'natrul_home_finder_heading' ],
                                'finder_intro'   => [ 'textarea', 'Finder intro', 'Start with the look, format or surface you need. We will take you to the collection that fits.', 'natrul_home_finder_intro' ],
                                'finder_r1_name' => [ 'text', 'Card 1 title', 'Natural cork', 'natrul_home_finder_r1_name' ],
                                'finder_r1_desc' => [ 'textarea', 'Card 1 description', 'Visible grain, natural texture and the unmistakable character of cork.', 'natrul_home_finder_r1_desc' ],
                                'finder_r1_cta'  => [ 'text', 'Card 1 link text', 'Explore Naturals', 'natrul_home_finder_r1_cta' ],
                                'ranges_r1_url'  => [ 'text', 'Card 1 link URL', '/product-category/naturals/', 'natrul_home_ranges_r1_url' ],
                                'finder_r2_name' => [ 'text', 'Card 2 title', 'Glue down cork', 'natrul_home_finder_r2_name' ],
                                'finder_r2_desc' => [ 'textarea', 'Card 2 description', 'Direct bonded cork tiles for a lower profile, seamless floor.', 'natrul_home_finder_r2_desc' ],
                                'finder_r2_cta'  => [ 'text', 'Card 2 link text', 'Explore Naturals Fix', 'natrul_home_finder_r2_cta' ],
                                'ranges_r2_url'  => [ 'text', 'Card 2 link URL', '/product-category/naturals-fix/', 'natrul_home_ranges_r2_url' ],
                                'finder_r3_name' => [ 'text', 'Card 3 title', 'Contemporary finishes', 'natrul_home_finder_r3_name' ],
                                'finder_r3_desc' => [ 'textarea', 'Card 3 description', 'Refined finishes that pair a contemporary look with the comfort of cork beneath.', 'natrul_home_finder_r3_desc' ],
                                'finder_r3_cta'  => [ 'text', 'Card 3 link text', 'Explore Designtrend', 'natrul_home_finder_r3_cta' ],
                                'ranges_r3_url'  => [ 'text', 'Card 3 link URL', '/product-category/designtrend/', 'natrul_home_ranges_r3_url' ],
                                'finder_r4_name' => [ 'text', 'Card 4 title', 'Cork for walls', 'natrul_home_finder_r4_name' ],
                                'finder_r4_desc' => [ 'textarea', 'Card 4 description', 'Textured cork surfaces designed to bring warmth, depth and natural character to walls.', 'natrul_home_finder_r4_desc' ],
                                'finder_r4_cta'  => [ 'text', 'Card 4 link text', 'Explore Walltrend', 'natrul_home_finder_r4_cta' ],
                                'ranges_r4_url'  => [ 'text', 'Card 4 link URL', '/product-category/walltrend/', 'natrul_home_ranges_r4_url' ],

                                'samples_heading' => [ 'text', 'Samples heading', 'Start with a sample.', 'natrul_home_samples_heading' ],
                                'samples_body'    => [ 'textarea', 'Samples body', 'The best way to understand cork is to see it and feel it. Order free samples of any floor or wall finish and experience the colour, texture and natural character in your own home before deciding.', 'natrul_home_samples_body' ],
                                'samples_button'  => [ 'text', 'Samples button text', 'Order free samples', 'natrul_home_samples_button' ],
                                'samples_url'     => [ 'text', 'Samples button URL', '/order-a-sample/', 'natrul_home_samples_url' ],
                        ],
                ],
                'naturals_editorial' => [
                        'title'  => '03 - Naturals collection',
                        'desc'   => 'Design-only collection editorial. Image left, copy right.',
                        'fields' => [
                                'image'      => [ 'media', 'Collection image' ],
                                'collection' => [ 'text', 'Collection label', 'Naturals collection', 'natrul_text_naturals_collection' ],
                                'headline'   => [ 'text', 'Headline', 'Grain drawn by the material.', 'natrul_text_naturals_headline' ],
                                'body'       => [ 'textarea', 'Body', 'Naturals is the restrained side of the collection: pale wash, smoked tone, raw grain, linear texture. Surfaces for rooms that want material character without visual noise.', 'natrul_text_naturals_body' ],
                                'link'       => [ 'text', 'Link text', 'Explore Naturals', 'natrul_text_naturals_link' ],
                        ],
                ],
                'recolour_editorial' => [
                        'title'  => '04 - Recolour collection',
                        'desc'   => 'Design-only collection editorial. Copy left, image right.',
                        'fields' => [
                                'image'      => [ 'media', 'Collection image' ],
                                'collection' => [ 'text', 'Collection label', 'Recolour collection', 'natrul_text_recolour_collection' ],
                                'headline'   => [ 'text', 'Headline', 'Colour inside the grain.', 'natrul_text_recolour_headline' ],
                                'body'       => [ 'textarea', 'Body', 'Recolour shifts cork into a richer palette: pearl, ash, clay, forest, graphite. The tone changes the room; the visible grain keeps the surface alive.', 'natrul_text_recolour_body' ],
                                'link'       => [ 'text', 'Link text', 'Explore Recolour', 'natrul_text_recolour_link' ],
                                'background' => [ 'text', 'Section background', 'var(--wp--preset--color--surface-warm)', 'natrul_recolour_background' ],
                        ],
                ],
        ];
}

// Register settings.

add_action( 'admin_init', 'natrul_register_settings' );
function natrul_register_settings(): void {
        $text_sanitize = 'sanitize_text_field';
        $url_sanitize  = 'esc_url_raw';

        // Global
        register_setting( 'natrul_settings', 'natrul_sample_page_id',         [ 'sanitize_callback' => 'absint' ] );
        register_setting( 'natrul_settings', 'natrul_logo_url',               [ 'sanitize_callback' => $url_sanitize ] );
        register_setting( 'natrul_settings', 'natrul_logo_scrolled_url',      [ 'sanitize_callback' => $url_sanitize ] );
        register_setting( 'natrul_settings', 'natrul_hero_height',            [ 'sanitize_callback' => $text_sanitize, 'default' => '92vh' ] );
        register_setting( 'natrul_settings', 'natrul_feature_height',         [ 'sanitize_callback' => $text_sanitize, 'default' => '420px' ] );
        register_setting( 'natrul_settings', 'natrul_section_padding',        [ 'sanitize_callback' => $text_sanitize, 'default' => '80px' ] );
        register_setting( 'natrul_settings', 'natrul_section_padding_inline', [ 'sanitize_callback' => $text_sanitize, 'default' => '24px' ] );
		register_setting( 'natrul_settings', 'natrul_home_seo_title',          [ 'sanitize_callback' => $text_sanitize, 'default' => 'Cork Floors and Wall Tiles | Warm, Quiet Cork by Granorte | Montado' ] );
		register_setting( 'natrul_settings', 'natrul_home_seo_description',    [ 'sanitize_callback' => 'sanitize_textarea_field', 'default' => 'Montado sells cork floors and wall tiles by Granorte, rooted in the cork oak landscapes of Portugal. Warm, quiet, and grounded interiors for homes and considered commercial spaces across the UK.' ] );

        // Legacy
        register_setting( 'natrul_settings', 'natrul_hero_image_url',   [ 'sanitize_callback' => $url_sanitize ] );
        register_setting( 'natrul_settings', 'natrul_warmth_image_url', [ 'sanitize_callback' => $url_sanitize ] );

        // Per-section
        foreach ( natrul_get_sections_schema() as $sid => $sec ) {
                foreach ( $sec['fields'] as $fid => $f ) {
                        $opt = $f[3] ?? "natrul_section_{$sid}_{$fid}";
                        $cb  = ( $f[0] === 'media' || $f[0] === 'video' ) ? $url_sanitize : ( $f[0] === 'textarea' ? 'sanitize_textarea_field' : $text_sanitize );
                        register_setting( 'natrul_settings', $opt, [ 'sanitize_callback' => $cb, 'default' => $f[2] ?? '' ] );
                }
        }

        // Contract niche page fields
        foreach ( natrul_get_contract_fields() as $key => $field ) {
                $cb = ( $field['type'] === 'media' || $field['type'] === 'url' ) ? $url_sanitize : ( $field['type'] === 'textarea' ? ( ! empty( $field['allow_html'] ) ? 'wp_kses_post' : 'sanitize_textarea_field' ) : $text_sanitize );
                register_setting( 'natrul_settings', $key, [ 'sanitize_callback' => $cb, 'default' => $field['default'] ?? '' ] );
        }

        // Hotels niche page fields
        foreach ( natrul_get_hotels_fields() as $key => $field ) {
                $cb = ( $field['type'] === 'media' || $field['type'] === 'url' ) ? $url_sanitize : ( $field['type'] === 'textarea' ? ( ! empty( $field['allow_html'] ) ? 'wp_kses_post' : 'sanitize_textarea_field' ) : $text_sanitize );
                register_setting( 'natrul_settings', $key, [ 'sanitize_callback' => $cb, 'default' => $field['default'] ?? '' ] );
        }

        // Yoga niche page fields
        foreach ( natrul_get_yoga_fields() as $key => $field ) {
                $cb = ( $field['type'] === 'media' || $field['type'] === 'url' ) ? $url_sanitize : ( $field['type'] === 'textarea' ? 'sanitize_textarea_field' : $text_sanitize );
                register_setting( 'natrul_settings', $key, [ 'sanitize_callback' => $cb, 'default' => $field['default'] ?? '' ] );
        }

        // Installation niche page fields
        foreach ( natrul_get_installation_fields() as $key => $field ) {
                $cb = ( $field['type'] === 'media' || $field['type'] === 'url' ) ? $url_sanitize : ( $field['type'] === 'textarea' ? ( ! empty( $field['allow_html'] ) ? 'wp_kses_post' : 'sanitize_textarea_field' ) : $text_sanitize );
                register_setting( 'natrul_settings', $key, [ 'sanitize_callback' => $cb, 'default' => $field['default'] ?? '' ] );
        }

        // Why Cork page images
        foreach ( natrul_get_why_cork_fields() as $key => $label ) {
                register_setting( 'natrul_settings', $key, [ 'sanitize_callback' => $url_sanitize ] );
        }
        foreach ( natrul_get_why_cork_text_fields() as $key => $field ) {
                $cb = ( $field['type'] === 'textarea' ) ? 'sanitize_textarea_field' : $text_sanitize;
                register_setting( 'natrul_settings', $key, [ 'sanitize_callback' => $cb, 'default' => $field['default'] ?? '' ] );
        }

        // Our Company page fields
        foreach ( natrul_get_company_fields() as $key => $field ) {
                $cb = ( $field['type'] === 'media' || $field['type'] === 'url' ) ? $url_sanitize : ( $field['type'] === 'textarea' ? 'sanitize_textarea_field' : $text_sanitize );
                register_setting( 'natrul_settings', $key, [ 'sanitize_callback' => $cb, 'default' => $field['default'] ?? '' ] );
        }
}

/**
 * Why Cork page image fields.
 */
function natrul_get_why_cork_fields(): array {
        return [
                'natrul_wc_hero_image'        => 'Hero Background Image - recommended 1920 × 1080px',
                'natrul_wc_comfort_image'      => 'Comfort Section Image - recommended 1200 × 900px',
                'natrul_wc_warmth_image'       => 'Warmth Section Image - recommended 1200 × 900px',
                'natrul_wc_sound_image'        => 'Sound Section Image - recommended 1200 × 900px',
                'natrul_wc_environment_image'  => 'Environment Section Image - recommended 1200 × 900px',
        ];
}

/**
 * Our Company page fields.
 */
function natrul_get_why_cork_text_fields(): array {
		return [
				'natrul_wc_seo_title'             => [ 'label' => 'SEO Title', 'type' => 'text', 'default' => 'Why Cork | Warm, Quiet Cork Floors and Walls | Montado' ],
				'natrul_wc_seo_description'       => [ 'label' => 'SEO Description', 'type' => 'textarea', 'default' => 'Why cork works for floors and walls: natural warmth, sound softening, Portuguese cork oak harvesting and product specific Granorte performance data.' ],
				'natrul_wc_comfort_image_alt'     => [ 'label' => 'Comfort Section Image Alt Text', 'type' => 'text', 'default' => 'Cork flooring underfoot comfort - cellular structure absorbs impact' ],
				'natrul_wc_warmth_image_alt'      => [ 'label' => 'Warmth Section Image Alt Text', 'type' => 'text', 'default' => 'Cork flooring thermal performance - warm to bare feet in winter' ],
				'natrul_wc_sound_image_alt'       => [ 'label' => 'Sound Section Image Alt Text', 'type' => 'text', 'default' => 'Cork flooring acoustic absorption - reduces impact noise between floors' ],
				'natrul_wc_environment_image_alt' => [ 'label' => 'Environment Section Image Alt Text', 'type' => 'text', 'default' => 'Cork oak forest - renewable and sustainable flooring source' ],
		];
}

function natrul_get_company_fields(): array {
        return [
                'natrul_co_hero_image'     => [ 'label' => 'Hero Background Image - recommended 1920 × 1080px',               'type' => 'media' ],
				'natrul_co_seo_title'      => [ 'label' => 'SEO Title',                                                       'type' => 'text', 'default' => 'Story | Cork Floors and Wall Tiles by Granorte | Montado' ],
				'natrul_co_seo_description'=> [ 'label' => 'SEO Description',                                                 'type' => 'textarea', 'default' => 'Montado selects cork floors and wall tiles by Granorte, founded by Steven Myers with around 30 years of commercial and residential flooring experience.' ],
                'natrul_co_landfill_image' => [ 'label' => 'Section 1 Image (flooring waste / landfill) - recommended 1200 × 900px', 'type' => 'media' ],
                'natrul_co_forest_image'   => [ 'label' => 'Section 2 Image (forest / ecosystem) - recommended 1200 × 900px',  'type' => 'media' ],
                'natrul_co_harvest_image'  => [ 'label' => 'Section 3 Image (cork bark harvesting) - recommended 1200 × 900px', 'type' => 'media' ],
                'natrul_co_founder_image'  => [ 'label' => 'Founder Photo - recommended 600 × 800px (portrait)',               'type' => 'media' ],
                'natrul_co_podcast_image'  => [ 'label' => 'Podcast Artwork - recommended 600 × 600px (square)',               'type' => 'media' ],
				'natrul_co_landfill_image_alt' => [ 'label' => 'Section 1 Image Alt Text',                                      'type' => 'text', 'default' => 'Flooring waste in landfill - the problem cork flooring solves' ],
				'natrul_co_forest_image_alt'   => [ 'label' => 'Section 2 Image Alt Text',                                      'type' => 'text', 'default' => 'Cork oak forest ecosystem - sustainable and renewable' ],
				'natrul_co_founder_image_alt'  => [ 'label' => 'Founder Photo Alt Text',                                        'type' => 'text', 'default' => 'Steven Myers - Montado founder and cork flooring specialist' ],
				'natrul_co_podcast_image_alt'  => [ 'label' => 'Podcast Artwork Alt Text',                                      'type' => 'text', 'default' => 'The Montado Podcast - conscious living and regenerative thinking' ],
                'natrul_co_instagram_url'  => [ 'label' => 'Instagram URL',                                                    'type' => 'url' ],
                'natrul_co_youtube_url'    => [ 'label' => 'YouTube URL',                                                      'type' => 'url' ],
                'natrul_co_tiktok_url'     => [ 'label' => 'TikTok URL',                                                       'type' => 'url' ],
        ];
}

/**
 * Contract page fields.
 */
function natrul_get_contract_fields(): array {
        $fields = [];
        foreach ( natrul_get_hotels_fields() as $key => $field ) {
                $fields[ str_replace( 'natrul_nh_', 'natrul_nc_', $key ) ] = $field;
        }

        foreach ( [ 'steven_direct', 'projects_eyebrow', 'projects_heading', 'projects_list' ] as $removed_field ) {
                unset( $fields[ "natrul_nc_{$removed_field}" ] );
        }

        $fields['natrul_nc_products_eyebrow'] = [ 'label' => 'Products Section Eyebrow', 'type' => 'text', 'default' => 'Floors we specify here' ];
        $fields['natrul_nc_products_heading'] = [ 'label' => 'Products Section Heading (use |)', 'type' => 'text', 'default' => 'Selected for |contract' ];
        $fields['natrul_nc_venue_eyebrow'] = [ 'label' => 'Venue List Eyebrow', 'type' => 'text', 'default' => 'Specified for' ];
        $fields['natrul_nc_venue_heading'] = [ 'label' => 'Venue List Heading', 'type' => 'text', 'default' => 'Spaces that |demand more.' ];
        $fields['natrul_nc_venue_list'] = [ 'label' => 'Venue List (one per line)', 'type' => 'textarea', 'default' => "Hotels\nWellness studios\nYoga and Pilates studios\nOffices\nRestaurants\nBoutique retail\nHealthcare environments\nEducation spaces" ];
        $fields['natrul_nc_quote_block_quote'] = [ 'label' => 'Standalone Quote', 'type' => 'textarea', 'default' => 'The spaces we inhabit influence how we feel. What surrounds us every day deserves the same consideration as every other choice we make about how we live.' ];
        $fields['natrul_nc_quote_block_attribution'] = [ 'label' => 'Standalone Quote Attribution', 'type' => 'text', 'default' => 'Steven Myers, Founder' ];

        // Contract page hero routes to the contract-only shop, not the domestic /shop/.
        $fields['natrul_nc_hero_cta1_url'] = [ 'label' => 'Hero Button 1 URL', 'type' => 'text', 'default' => '/contract/shop/' ];

        $defaults = [
                'natrul_nc_hero_image_alt'        => 'Cork flooring specified for a contract interior',
                'natrul_nc_split1_image_alt'      => 'Cork flooring provenance documentation',
                'natrul_nc_split2_image_alt'      => 'Cork oak forest in Portugal',
                'natrul_nc_steven_image_alt'      => 'Steven Myers, Montado founder and flooring specialist',
                'natrul_nc_close_image_alt'       => 'Contract cork flooring specification by Montado',
                'natrul_nc_gallery_1_alt'         => 'Contract cork flooring in a commercial interior',
                'natrul_nc_gallery_2_alt'         => 'Cork flooring in a hospitality space',
                'natrul_nc_gallery_3_alt'         => 'Cork flooring detail for contract specification',
                'natrul_nc_gallery_4_alt'         => 'Cork flooring installation in a commercial space',
                'natrul_nc_gallery_5_alt'         => 'Montado cork flooring in a contract setting',
                'natrul_nc_gallery_6_alt'         => 'Cork flooring texture for contract use',
                'natrul_nc_seo_title'             => 'Trade and Contract | Cork Floors and Walls by Granorte | Montado',
                'natrul_nc_seo_description'       => 'Cork floors and wall surfaces by Granorte for trade and contract projects. Acoustic figures, use classes, finishes and warranties shown by range, with samples and specification support from Montado.',
                'natrul_nc_hero_eyebrow'          => 'Trade and contract',
                'natrul_nc_hero_headline'         => 'Cork specified |clearly.',
                'natrul_nc_hero_sub'              => 'Cork floors and wall surfaces by Granorte, with product data, samples and installation guidance kept clear from the start.',
                'natrul_nc_manifesto_eyebrow'     => 'The specification',
                'natrul_nc_manifesto_statement'   => 'The right material is easier to |specify when the data is clear.',
                'natrul_nc_manifesto_body'        => 'Montado supports cork specification with samples, technical data and product guidance by range. Acoustic figures, use classes, finishes and warranties are shown specifically rather than turned into broad claims.',
                'natrul_nc_fact1_label'           => 'Acoustic',
                'natrul_nc_fact1_number'          => 'Up to 19dB',
                'natrul_nc_fact1_em'              => '',
                'natrul_nc_fact1_body'            => 'Impact sound reduction depends on the range: Naturals floating up to 19dB, Designtrend 17dB and Naturals Fix 14dB.',
                'natrul_nc_fact1_ghost'           => 'QUIET',
                'natrul_nc_fact2_label'           => 'Origin',
                'natrul_nc_fact2_number'          => 'Portugal',
                'natrul_nc_fact2_em'              => '',
                'natrul_nc_fact2_body'            => 'Cork bark is harvested from cork oak landscapes and manufactured by Granorte in Portugal.',
                'natrul_nc_fact2_ghost'           => 'ORIGIN',
                'natrul_nc_fact3_label'           => 'Warranty',
                'natrul_nc_fact3_number'          => 'By range',
                'natrul_nc_fact3_em'              => '',
                'natrul_nc_fact3_body'            => 'Warranty and use class are shown on each product page and technical sheet.',
                'natrul_nc_fact3_ghost'           => 'WARRANTY',
                'natrul_nc_split1_eyebrow'        => 'Material provenance',
                'natrul_nc_split1_heading'        => 'Shown clearly. |By range.',
                'natrul_nc_split1_body1'          => 'Our floors and wall surfaces are manufactured by Granorte in Portugal. Cork bark is harvested by stripping it from the living cork oak. The tree is not cut down. It regrows, and the same tree can be harvested for many decades.',
                'natrul_nc_split1_body2'          => 'Product certification, emissions and use class are shown by range on each product page and technical sheet, rather than turned into universal badges.',
                'natrul_nc_split1_pull'           => 'Cork does not just look considered. It is considered.',
                'natrul_nc_split2_eyebrow'        => 'The material',
                'natrul_nc_split2_heading'        => 'Grown once. |Harvested forever.',
                'natrul_nc_split2_body1'          => 'Cork oak bark is stripped by hand, every nine years, without cutting the tree. The same tree can be harvested for over a hundred years. The bark regrows. The forest remains.',
                'natrul_nc_split2_body2'          => 'Every square metre of Montado flooring begins in the forests of Portugal. It arrives in your project with a material story that no synthetic floor can match.',
                'natrul_nc_steven_projects'       => "Winchester Cathedral. Salisbury Cathedral.\nBeaulieu Hotel. Beaulieu Motor Museum.\nEnglish Heritage.\nBurley Manor. Bartley Lodge.\nMaster Builders House Hotel.\nPaultons Park.",
                'natrul_nc_steven_body'           => 'Steven Myers has thirty years in contract flooring, specifying, planning and overseeing projects from brief to completion. When you bring Montado into a project, that experience comes with it.',
                'natrul_nc_steven_quote'          => 'The spaces we inhabit influence how we feel. What surrounds us every day deserves the same consideration as every other choice we make about how we live.',
                'natrul_nc_steven_attribution'    => 'Steven Myers, Founder',
                'natrul_nc_product1_range'        => 'Naturals',
                'natrul_nc_product1_name'         => 'Natural cork floors.',
                'natrul_nc_product1_reason'       => 'Warm, quiet cork flooring in floating and glue down formats, with exact specification shown by product.',
                'natrul_nc_product1_url'          => '/product-category/cork-flooring/',
                'natrul_nc_product2_range'        => 'Walltrend',
                'natrul_nc_product2_name'         => 'Cork wall surfaces.',
                'natrul_nc_product2_reason'       => 'Textured cork wall tiles for dry interior walls, with finish and technical values shown by product.',
                'natrul_nc_product2_url'          => '/product-category/wallcoverings/',
                'natrul_nc_provide_title'         => 'What we provide',
                'natrul_nc_provide_item1'         => "<strong>Specification support</strong><br>\nSupport throughout the selection process, helping ensure the chosen floor aligns with the aesthetic, performance and practical requirements of the project.",
                'natrul_nc_provide_item2'         => "<strong>Product samples and technical documentation</strong><br>\nSupporting presentations, design approvals and project sign off with confidence.",
                'natrul_nc_provide_item3'         => "<strong>Project guidance</strong><br>\nAdvice informed by subfloor conditions, installation requirements and intended use, helping avoid costly issues later in the process.",
                'natrul_nc_provide_item4'         => "<strong>Contract installation</strong><br>\nWorking alongside trusted flooring professionals and specialist contractors, we can coordinate installation from specification through to final handover, providing a single point of contact throughout the project and helping ensure the floor specified is the floor successfully delivered.",
                'natrul_nc_quote_block_quote'     => 'The spaces we inhabit influence how we feel. What surrounds us every day deserves the same consideration as every other choice we make about how we live.',
                'natrul_nc_quote_block_attribution' => 'Steven Myers, Founder',
                'natrul_nc_close_heading'         => 'The right floor |changes a room.',
                'natrul_nc_close_body'            => 'Send the project brief. We will point you to the right range, samples and technical data.',
                'natrul_nc_close_cta'             => 'Send us the brief',
                'natrul_nc_close_cta_url'         => '/contact/',
        ];

        foreach ( $defaults as $key => $default ) {
                if ( isset( $fields[ $key ] ) ) {
                        $fields[ $key ]['default'] = $default;
                }
        }

        $fields['natrul_nc_steven_quote']       = [ 'label' => 'Steven Quote', 'type' => 'textarea', 'default' => $defaults['natrul_nc_steven_quote'] ];
        $fields['natrul_nc_steven_attribution'] = [ 'label' => 'Steven Quote Attribution', 'type' => 'text', 'default' => $defaults['natrul_nc_steven_attribution'] ];
        for ( $i = 1; $i <= 4; $i++ ) {
                $fields[ "natrul_nc_provide_item{$i}" ]['allow_html'] = true;
        }

        return $fields;
}
function natrul_get_hotels_fields(): array {
        return [
                // Images
                'natrul_nh_hero_image'       => [ 'label' => 'Hero Background Image - 1920x1080px recommended',     'type' => 'media' ],
                'natrul_nh_split1_image'     => [ 'label' => 'Provenance Split Image - 1200x900px recommended',     'type' => 'media' ],
                'natrul_nh_split2_image'     => [ 'label' => 'Cork Origin Split Image - 1200x900px recommended',    'type' => 'media' ],
                'natrul_nh_steven_image'     => [ 'label' => 'Steven Photo (black & white recommended)',            'type' => 'media' ],
                'natrul_nh_close_image'      => [ 'label' => 'Close CTA Background Image - 1920x1080px recommended','type' => 'media' ],
                'natrul_nh_product1_image'   => [ 'label' => 'Product Card 1 Image',                               'type' => 'media' ],
                'natrul_nh_product2_image'   => [ 'label' => 'Product Card 2 Image',                               'type' => 'media' ],
                'natrul_nh_gallery_1'        => [ 'label' => 'Gallery Image 1 (tall)',                             'type' => 'media' ],
                'natrul_nh_gallery_2'        => [ 'label' => 'Gallery Image 2',                                    'type' => 'media' ],
                'natrul_nh_gallery_3'        => [ 'label' => 'Gallery Image 3',                                    'type' => 'media' ],
                'natrul_nh_gallery_4'        => [ 'label' => 'Gallery Image 4',                                    'type' => 'media' ],
                'natrul_nh_gallery_5'        => [ 'label' => 'Gallery Image 5',                                    'type' => 'media' ],
                'natrul_nh_gallery_6'        => [ 'label' => 'Gallery Image 6',                                    'type' => 'media' ],
                'natrul_nh_hero_image_alt'   => [ 'label' => 'Hero Background Image Alt Text',                     'type' => 'text', 'default' => 'Cork flooring in a hotel corridor' ],
                'natrul_nh_split1_image_alt' => [ 'label' => 'Provenance Split Image Alt Text',                    'type' => 'text', 'default' => 'Cork flooring for hotels showing acoustic and thermal performance' ],
                'natrul_nh_split2_image_alt' => [ 'label' => 'Cork Origin Split Image Alt Text',                   'type' => 'text', 'default' => 'Cork oak forest - sustainable source material for hotel flooring' ],
                'natrul_nh_steven_image_alt' => [ 'label' => 'Steven Photo Alt Text',                              'type' => 'text', 'default' => 'Steven Myers - Montado founder and flooring specialist' ],
                'natrul_nh_close_image_alt'  => [ 'label' => 'Close CTA Background Image Alt Text',                 'type' => 'text', 'default' => 'Hotel flooring specification by Montado' ],
                'natrul_nh_gallery_1_alt'    => [ 'label' => 'Gallery Image 1 Alt Text',                           'type' => 'text', 'default' => 'Cork flooring in a hotel guest room' ],
                'natrul_nh_gallery_2_alt'    => [ 'label' => 'Gallery Image 2 Alt Text',                           'type' => 'text', 'default' => 'Cork flooring in a hotel corridor' ],
                'natrul_nh_gallery_3_alt'    => [ 'label' => 'Gallery Image 3 Alt Text',                           'type' => 'text', 'default' => 'Cork flooring detail - hospitality specification' ],
                'natrul_nh_gallery_4_alt'    => [ 'label' => 'Gallery Image 4 Alt Text',                           'type' => 'text', 'default' => 'Cork flooring installation in a hotel' ],
                'natrul_nh_gallery_5_alt'    => [ 'label' => 'Gallery Image 5 Alt Text',                           'type' => 'text', 'default' => 'Montado cork flooring in a hospitality setting' ],
                'natrul_nh_gallery_6_alt'    => [ 'label' => 'Gallery Image 6 Alt Text',                           'type' => 'text', 'default' => 'Cork flooring texture - hotel and hospitality grade' ],
                'natrul_nh_seo_title'        => [ 'label' => 'SEO Title',                                           'type' => 'text', 'default' => 'Cork Floors and Walls for Hotels and Hospitality | Montado' ],
                'natrul_nh_seo_description'  => [ 'label' => 'SEO Description',                                     'type' => 'textarea', 'default' => 'Cork floors and wall surfaces by Granorte for hospitality spaces where warmth, sound and texture matter. Acoustic figures and use classes shown by range.' ],
                // Hero
                'natrul_nh_hero_eyebrow'     => [ 'label' => 'Hero Eyebrow',           'type' => 'text',     'default' => 'Hotels and hospitality' ],
                'natrul_nh_hero_headline'    => [ 'label' => 'Hero Headline (use | before amber italic word)', 'type' => 'text', 'default' => 'Quiet floors with a |material story.' ],
                'natrul_nh_hero_sub'         => [ 'label' => 'Hero Subheading',         'type' => 'textarea', 'default' => 'Cork floors and wall surfaces for hospitality spaces where warmth, sound and texture matter.' ],
                'natrul_nh_hero_cta1'        => [ 'label' => 'Hero Button 1 Text',      'type' => 'text',     'default' => 'View the Collection' ],
                'natrul_nh_hero_cta1_url'    => [ 'label' => 'Hero Button 1 URL',       'type' => 'text',     'default' => '/product-category/cork-flooring/' ],
                'natrul_nh_hero_cta2'        => [ 'label' => 'Hero Button 2 Text',      'type' => 'text',     'default' => 'Order a Sample' ],
                'natrul_nh_hero_cta2_url'    => [ 'label' => 'Hero Button 2 URL',       'type' => 'text',     'default' => '/order-a-sample/' ],
                // Manifesto
                'natrul_nh_manifesto_eyebrow'    => [ 'label' => 'Manifesto Eyebrow',   'type' => 'text',     'default' => 'The challenge' ],
                'natrul_nh_manifesto_statement'  => [ 'label' => 'Manifesto Statement (use | before amber italic)', 'type' => 'text', 'default' => 'Different spaces ask different things |of a surface.' ],
                'natrul_nh_manifesto_body'       => [ 'label' => 'Manifesto Body',      'type' => 'textarea', 'default' => 'Corridors, rooms and shared spaces all ask different things from a surface. Cork can soften footstep impact, add warmth underfoot and bring a natural material story into the project.' ],
                // Fact panels
                'natrul_nh_fact1_label'      => [ 'label' => 'Fact 1 Label',            'type' => 'text',     'default' => 'Acoustic' ],
                'natrul_nh_fact1_number'     => [ 'label' => 'Fact 1 Number',           'type' => 'text',     'default' => 'Up to 19dB' ],
                'natrul_nh_fact1_em'         => [ 'label' => 'Fact 1 Italic Suffix',    'type' => 'text',     'default' => '' ],
                'natrul_nh_fact1_body'       => [ 'label' => 'Fact 1 Body',             'type' => 'textarea', 'default' => 'Up to 19dB depending on range. Use the exact product page figure for specification.' ],
                'natrul_nh_fact1_ghost'      => [ 'label' => 'Fact 1 Ghost Word',       'type' => 'text',     'default' => 'QUIET' ],
                'natrul_nh_fact2_label'      => [ 'label' => 'Fact 2 Label',            'type' => 'text',     'default' => 'Thermal' ],
                'natrul_nh_fact2_number'     => [ 'label' => 'Fact 2 Number',           'type' => 'text',     'default' => 'Warm' ],
                'natrul_nh_fact2_em'         => [ 'label' => 'Fact 2 Italic Suffix',    'type' => 'text',     'default' => ' underfoot' ],
                'natrul_nh_fact2_body'       => [ 'label' => 'Fact 2 Body',             'type' => 'textarea', 'default' => 'Cork feels naturally warmer underfoot than harder finishes.' ],
                'natrul_nh_fact2_ghost'      => [ 'label' => 'Fact 2 Ghost Word',       'type' => 'text',     'default' => 'WARMTH' ],
                'natrul_nh_fact3_label'      => [ 'label' => 'Fact 3 Label',            'type' => 'text',     'default' => 'Durability' ],
                'natrul_nh_fact3_number'     => [ 'label' => 'Fact 3 Number',           'type' => 'text',     'default' => 'By range' ],
                'natrul_nh_fact3_em'         => [ 'label' => 'Fact 3 Italic Suffix',    'type' => 'text',     'default' => '' ],
                'natrul_nh_fact3_body'       => [ 'label' => 'Fact 3 Body',             'type' => 'textarea', 'default' => 'Use class and warranty vary by range. Show the product specific data before specification.' ],
                'natrul_nh_fact3_ghost'      => [ 'label' => 'Fact 3 Ghost Word',       'type' => 'text',     'default' => 'ENDURE' ],
                // Split 1
                'natrul_nh_split1_eyebrow'   => [ 'label' => 'Split 1 Eyebrow',        'type' => 'text',     'default' => 'Material story' ],
                'natrul_nh_split1_heading'   => [ 'label' => 'Split 1 Heading (use |)', 'type' => 'text',     'default' => 'A surface with |provenance.' ],
                'natrul_nh_split1_body1'     => [ 'label' => 'Split 1 Para 1',          'type' => 'textarea', 'default' => 'Our floors and wall surfaces are manufactured by Granorte in Portugal, from cork harvested by stripping the bark from the living cork oak. The tree is not cut down. It regrows, and the same tree can be harvested for many decades.' ],
                'natrul_nh_split1_body2'     => [ 'label' => 'Split 1 Para 2',          'type' => 'textarea', 'default' => 'Emissions, certification and use class are shown by range on each product page and technical sheet, so the claims stay specific to the floor or wall tile being specified.' ],
                'natrul_nh_split1_pull'      => [ 'label' => 'Split 1 Pull Line',       'type' => 'text',     'default' => 'Cork does not just look considered. It is considered.' ],
                // Split 2
                'natrul_nh_split2_eyebrow'   => [ 'label' => 'Split 2 Eyebrow',        'type' => 'text',     'default' => 'The material' ],
                'natrul_nh_split2_heading'   => [ 'label' => 'Split 2 Heading (use |)', 'type' => 'text',     'default' => 'Grown once. |Harvested forever.' ],
                'natrul_nh_split2_body1'     => [ 'label' => 'Split 2 Para 1',          'type' => 'textarea', 'default' => 'Cork oak bark is stripped by hand, every nine years, without cutting the tree. The same tree can be harvested for over a hundred years. The bark regrows. The forest remains.' ],
                'natrul_nh_split2_body2'     => [ 'label' => 'Split 2 Para 2',          'type' => 'textarea', 'default' => 'Every square metre of Montado flooring begins in the forests of Portugal. It arrives in your project with a material story that no synthetic floor can match.' ],
                // Steven section
                'natrul_nh_steven_eyebrow'   => [ 'label' => 'Steven Section Eyebrow', 'type' => 'text',     'default' => 'The specification difference' ],
                'natrul_nh_steven_heading'   => [ 'label' => 'Steven Heading (use | before amber italic text)', 'type' => 'text', 'default' => 'Thirty years. |Hundreds of projects.' ],
                'natrul_nh_steven_projects'  => [ 'label' => 'Projects List (one per line)', 'type' => 'textarea', 'default' => "Winchester Cathedral. Salisbury Cathedral.\nBeaulieu Hotel. Beaulieu Motor Museum.\nEnglish Heritage.\nBurley Manor. Bartley Lodge.\nMaster Builders House Hotel.\nPaultons Park." ],
                'natrul_nh_steven_body'      => [ 'label' => 'Steven Body',             'type' => 'textarea', 'default' => 'Steven Myers has thirty years in contract flooring, specifying, planning and overseeing projects from brief to completion. When you bring Montado into a project, that experience comes with it.' ],
                'natrul_nh_steven_quote'     => [ 'label' => 'Steven Quote',            'type' => 'textarea', 'default' => 'The spaces we inhabit influence how we feel. What surrounds us every day deserves the same consideration as every other choice we make about how we live.' ],
                'natrul_nh_steven_attribution' => [ 'label' => 'Steven Quote Attribution', 'type' => 'text',     'default' => 'Steven Myers, Founder' ],
                // Product cards
                'natrul_nh_product1_range'   => [ 'label' => 'Product 1 Range',         'type' => 'text',     'default' => 'Naturals' ],
                'natrul_nh_product1_name'    => [ 'label' => 'Product 1 Name',          'type' => 'text',     'default' => 'Natural cork floors.' ],
                'natrul_nh_product1_reason'  => [ 'label' => 'Product 1 Reason',        'type' => 'textarea', 'default' => 'Warm, quiet cork flooring in floating and glue down formats, with exact specification shown by product.' ],
                'natrul_nh_product1_url'     => [ 'label' => 'Product 1 URL',           'type' => 'text',     'default' => '/product-category/cork-flooring/' ],
                'natrul_nh_product2_range'   => [ 'label' => 'Product 2 Range',         'type' => 'text',     'default' => 'Walltrend' ],
                'natrul_nh_product2_name'    => [ 'label' => 'Product 2 Name',          'type' => 'text',     'default' => 'Cork wall surfaces.' ],
                'natrul_nh_product2_reason'  => [ 'label' => 'Product 2 Reason',        'type' => 'textarea', 'default' => 'Textured cork wall tiles for dry interior walls, with finish and technical values shown by product.' ],
                'natrul_nh_product2_url'     => [ 'label' => 'Product 2 URL',           'type' => 'text',     'default' => '/product-category/wallcoverings/' ],
                // Projects section
                'natrul_nh_projects_eyebrow' => [ 'label' => 'Projects Eyebrow',        'type' => 'text',     'default' => 'Thirty years of project work' ],
                'natrul_nh_projects_heading' => [ 'label' => 'Projects Heading (use |)', 'type' => 'text',     'default' => 'Specified and |installed.' ],
                'natrul_nh_projects_list'    => [ 'label' => 'Projects List (one per line, paired in two columns)', 'type' => 'textarea', 'default' => "Winchester Cathedral\nSalisbury Cathedral\nEnglish Heritage\nBeaulieu Hotel\nBeaulieu Motor Museum\nBurley Manor\nBartley Lodge\nMaster Builders House Hotel" ],
                // Provide
                'natrul_nh_provide_title'    => [ 'label' => 'Provide Section Title',   'type' => 'text',     'default' => 'What we provide' ],
                'natrul_nh_provide_item1'    => [ 'label' => 'Provide Item 1',          'type' => 'textarea', 'allow_html' => true, 'default' => '<strong>Specification support</strong> from initial floor selection through to installation planning, helping ensure the right floor is chosen for the demands of the project.' ],
                'natrul_nh_provide_item2'    => [ 'label' => 'Provide Item 2',          'type' => 'textarea', 'allow_html' => true, 'default' => '<strong>Product samples and technical documentation</strong> to support specification, design approval and project delivery.' ],
                'natrul_nh_provide_item3'    => [ 'label' => 'Provide Item 3',          'type' => 'textarea', 'allow_html' => true, 'default' => '<strong>Site specific installation advice</strong> informed by subfloor conditions, project requirements and intended use.' ],
                'natrul_nh_provide_item4'    => [ 'label' => 'Provide Item 4',          'type' => 'textarea', 'allow_html' => true, 'default' => '<strong>Installation available, location dependent.</strong> <a href="/contract/">Learn more about our trade and contract services.</a> Working alongside trusted flooring professionals where required, we help ensure the floor specified is the floor successfully delivered.' ],
                // Founder note
                'natrul_nh_founder_note_title' => [ 'label' => 'Founder Note Title',     'type' => 'text',     'default' => 'A note from our founder' ],
                'natrul_nh_founder_note_quote' => [ 'label' => 'Founder Note Quote',     'type' => 'textarea', 'default' => '"The spaces we inhabit influence how we feel. What surrounds us every day deserves the same consideration as every other choice we make about how we live."' ],
                'natrul_nh_founder_note_name'  => [ 'label' => 'Founder Note Name',      'type' => 'text',     'default' => 'Steven Myers' ],
                // Close
                'natrul_nh_close_heading'    => [ 'label' => 'Close Heading (use |)',   'type' => 'text',     'default' => 'The right floor |changes a room.' ],
                'natrul_nh_close_body'       => [ 'label' => 'Close Body',              'type' => 'textarea', 'default' => 'Send the project brief. Montado will recommend the right cork range and provide samples and data for review.' ],
                'natrul_nh_close_cta'        => [ 'label' => 'Close Button Text',       'type' => 'text',     'default' => 'Send us the brief' ],
                'natrul_nh_close_cta_url'    => [ 'label' => 'Close Button URL',        'type' => 'text',     'default' => '/contact/' ],
        ];
}

function natrul_get_installation_fields(): array {
	return [
		'natrul_ni_hero_image'       => [ 'label' => 'Hero Background Image - 1920x1080px recommended', 'type' => 'media' ],
		'natrul_ni_split1_image'     => [ 'label' => 'Split 1 Image (left) - 1200x900px recommended', 'type' => 'media' ],
		'natrul_ni_split2_image'     => [ 'label' => 'Split 2 Image (right) - 1200x900px recommended', 'type' => 'media' ],
		'natrul_ni_steven_image'     => [ 'label' => 'Steven Photo (black and white recommended)', 'type' => 'media' ],
		'natrul_ni_close_image'      => [ 'label' => 'Close CTA Background Image - 1920x1080px recommended', 'type' => 'media' ],
		'natrul_ni_product1_image'   => [ 'label' => 'Residential Card Image', 'type' => 'media', 'default' => 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg' ],
		'natrul_ni_product2_image'   => [ 'label' => 'Commercial Card Image', 'type' => 'media', 'default' => 'https://natrul.co.uk/wp-content/uploads/2025/09/Essence-Wood-Effect-Cushion-Vinyl-Flooring-600x600-1.jpg' ],
		'natrul_ni_gallery_1'        => [ 'label' => 'Gallery Image 1 (tall)', 'type' => 'media' ],
		'natrul_ni_gallery_2'        => [ 'label' => 'Gallery Image 2', 'type' => 'media' ],
		'natrul_ni_gallery_3'        => [ 'label' => 'Gallery Image 3', 'type' => 'media' ],
		'natrul_ni_gallery_4'        => [ 'label' => 'Gallery Image 4', 'type' => 'media' ],
		'natrul_ni_gallery_5'        => [ 'label' => 'Gallery Image 5', 'type' => 'media' ],
		'natrul_ni_gallery_6'        => [ 'label' => 'Gallery Image 6', 'type' => 'media' ],
		'natrul_ni_hero_image_alt'   => [ 'label' => 'Hero Image Alt Text', 'type' => 'text', 'default' => 'Cork flooring installation by Montado' ],
		'natrul_ni_split1_image_alt' => [ 'label' => 'Split 1 Image Alt Text', 'type' => 'text', 'default' => 'Cork flooring installation experience' ],
		'natrul_ni_split2_image_alt' => [ 'label' => 'Split 2 Image Alt Text', 'type' => 'text', 'default' => 'Professional cork flooring installers at work' ],
		'natrul_ni_steven_image_alt' => [ 'label' => 'Steven Photo Alt Text', 'type' => 'text', 'default' => 'Steven Myers - Montado founder overseeing cork flooring installation' ],
		'natrul_ni_close_image_alt'  => [ 'label' => 'Close CTA Image Alt Text', 'type' => 'text', 'default' => 'Cork flooring installed by Montado' ],
		'natrul_ni_gallery_1_alt'    => [ 'label' => 'Gallery Image 1 Alt Text', 'type' => 'text', 'default' => 'Cork flooring installation in a residential home' ],
		'natrul_ni_gallery_2_alt'    => [ 'label' => 'Gallery Image 2 Alt Text', 'type' => 'text', 'default' => 'Cork flooring laid in a living room' ],
		'natrul_ni_gallery_3_alt'    => [ 'label' => 'Gallery Image 3 Alt Text', 'type' => 'text', 'default' => 'Cork flooring installation detail' ],
		'natrul_ni_gallery_4_alt'    => [ 'label' => 'Gallery Image 4 Alt Text', 'type' => 'text', 'default' => 'Cork flooring in a commercial space' ],
		'natrul_ni_gallery_5_alt'    => [ 'label' => 'Gallery Image 5 Alt Text', 'type' => 'text', 'default' => 'Montado cork flooring installation' ],
		'natrul_ni_gallery_6_alt'    => [ 'label' => 'Gallery Image 6 Alt Text', 'type' => 'text', 'default' => 'Cork flooring finish after installation' ],
		'natrul_ni_seo_title'        => [ 'label' => 'SEO Title', 'type' => 'text', 'default' => 'Cork Flooring Installation | Professional Installation Across Hampshire, Wiltshire and London | Montado' ],
		'natrul_ni_seo_description'  => [ 'label' => 'SEO Description', 'type' => 'textarea', 'default' => 'Professional cork flooring installation for residential and commercial projects across Hampshire, Wiltshire, Dorset, Surrey and London. Five year workmanship guarantee. Guide quotes from photographs.' ],
		'natrul_ni_hero_eyebrow'     => [ 'label' => 'Hero Eyebrow', 'type' => 'text', 'default' => 'Installation' ],
		'natrul_ni_hero_headline'    => [ 'label' => 'Hero Headline (use | before amber text)', 'type' => 'text', 'default' => 'A beautiful floor, |laid properly.' ],
		'natrul_ni_hero_sub'         => [ 'label' => 'Hero Subheading', 'type' => 'textarea', 'default' => 'Professional cork flooring installation for residential and commercial projects across Hampshire, Wiltshire, Dorset, Surrey and London.' ],
		'natrul_ni_hero_cta1'        => [ 'label' => 'Hero Button 1 Text', 'type' => 'text', 'default' => 'Discuss Your Project' ],
		'natrul_ni_hero_cta1_url'    => [ 'label' => 'Hero Button 1 URL', 'type' => 'text', 'default' => '/contact/' ],
		'natrul_ni_hero_cta2'        => [ 'label' => 'Hero Button 2 Text', 'type' => 'text', 'default' => 'Request a Guide Quote' ],
		'natrul_ni_hero_cta2_url'    => [ 'label' => 'Hero Button 2 URL', 'type' => 'text', 'default' => '/contact/' ],
		'natrul_ni_manifesto_eyebrow'   => [ 'label' => 'Manifesto Eyebrow', 'type' => 'text', 'default' => 'The standard' ],
		'natrul_ni_manifesto_statement' => [ 'label' => 'Manifesto Statement (use | before amber)', 'type' => 'text', 'default' => 'Installation is part of the floor, |or it isn\'t.' ],
		'natrul_ni_manifesto_body'      => [ 'label' => 'Manifesto Body', 'type' => 'textarea', 'default' => 'Professional cork flooring installation for residential and commercial projects. From initial advice and guide quotation through to site visit, preparation and completed installation. Five year workmanship guarantee as standard.' ],
		'natrul_ni_fact1_label'      => [ 'label' => 'Fact 1 Label', 'type' => 'text', 'default' => 'Experience' ],
		'natrul_ni_fact1_number'     => [ 'label' => 'Fact 1 Number', 'type' => 'text', 'default' => '20' ],
		'natrul_ni_fact1_em'         => [ 'label' => 'Fact 1 Italic Suffix', 'type' => 'text', 'default' => ' Years' ],
		'natrul_ni_fact1_body'       => [ 'label' => 'Fact 1 Body', 'type' => 'textarea', 'default' => 'Two decades specifying, planning and overseeing flooring projects across residential and commercial spaces.' ],
		'natrul_ni_fact1_ghost'      => [ 'label' => 'Fact 1 Ghost Word', 'type' => 'text', 'default' => 'EXPERIENCE' ],
		'natrul_ni_fact2_label'      => [ 'label' => 'Fact 2 Label', 'type' => 'text', 'default' => 'Workmanship' ],
		'natrul_ni_fact2_number'     => [ 'label' => 'Fact 2 Number', 'type' => 'text', 'default' => '5 Year' ],
		'natrul_ni_fact2_em'         => [ 'label' => 'Fact 2 Italic Suffix', 'type' => 'text', 'default' => ' guarantee' ],
		'natrul_ni_fact2_body'       => [ 'label' => 'Fact 2 Body', 'type' => 'textarea', 'default' => 'Every installation is backed by a five year guarantee on workmanship, carried out by Montado approved installers.' ],
		'natrul_ni_fact2_ghost'      => [ 'label' => 'Fact 2 Ghost Word', 'type' => 'text', 'default' => 'GUARANTEE' ],
		'natrul_ni_fact3_label'      => [ 'label' => 'Fact 3 Label', 'type' => 'text', 'default' => 'Underfloor heating' ],
		'natrul_ni_fact3_number'     => [ 'label' => 'Fact 3 Number', 'type' => 'text', 'default' => 'UFH' ],
		'natrul_ni_fact3_em'         => [ 'label' => 'Fact 3 Italic Suffix', 'type' => 'text', 'default' => ' compatible' ],
		'natrul_ni_fact3_body'       => [ 'label' => 'Fact 3 Body', 'type' => 'textarea', 'default' => 'Cork flooring installs cleanly over hot water and electric underfloor heating systems, floating or fixed.' ],
		'natrul_ni_fact3_ghost'      => [ 'label' => 'Fact 3 Ghost Word', 'type' => 'text', 'default' => 'COMPATIBLE' ],
		'natrul_ni_split1_eyebrow'   => [ 'label' => 'Split 1 Eyebrow', 'type' => 'text', 'default' => 'The experience behind it' ],
		'natrul_ni_split1_heading'   => [ 'label' => 'Split 1 Heading (use |)', 'type' => 'text', 'default' => 'Thirty years in flooring. |A decade understanding why it matters.' ],
		'natrul_ni_split1_body1'     => [ 'label' => 'Split 1 Para 1', 'type' => 'textarea', 'default' => 'Montado was founded by Steven Myers after two decades specifying, planning and overseeing flooring projects across residential homes and commercial spaces. Alongside that, a decade spent in health and wellness made one thing clear: the materials people live and work on directly affect how those spaces feel to be in every day.' ],
		'natrul_ni_split1_body2'     => [ 'label' => 'Split 1 Para 2', 'type' => 'textarea', 'default' => 'That background shapes how every Montado installation is approached. Not just whether the floor goes down correctly, but whether the right floor has been chosen for the space, the use and the people in it. Honest advice before the work starts. Careful preparation throughout. A standard of finish that holds.' ],
		'natrul_ni_split1_pull'      => [ 'label' => 'Split 1 Pull Line', 'type' => 'text', 'default' => 'The details that don\'t show are usually the ones that matter most.' ],
		'natrul_ni_split2_eyebrow'   => [ 'label' => 'Split 2 Eyebrow', 'type' => 'text', 'default' => 'The standard we work to' ],
		'natrul_ni_split2_heading'   => [ 'label' => 'Split 2 Heading (use |)', 'type' => 'text', 'default' => 'Installers who have worked at |the highest level.' ],
		'natrul_ni_split2_body1'     => [ 'label' => 'Split 2 Para 1', 'type' => 'textarea', 'default' => 'The installers we work with have carried out projects across some of the most demanding and high-profile venues in the country. Heritage buildings. Award-winning hotels. Spaces where the standard expected is non-negotiable and the margin for error is zero.' ],
		'natrul_ni_split2_body2'     => [ 'label' => 'Split 2 Para 2', 'type' => 'textarea', 'default' => 'That level of experience does not happen by chance. It comes from years of working on projects where quality is not optional and where the client\'s expectations are simply that the job is done properly. We bring that same standard to every project we take on, whether it is a single room in a private home or a full commercial fit-out.' ],
		'natrul_ni_venue_eyebrow'    => [ 'label' => 'Areas Eyebrow', 'type' => 'text', 'default' => 'Where we work' ],
		'natrul_ni_venue_heading'    => [ 'label' => 'Areas Heading (use | before amber)', 'type' => 'text', 'default' => 'Covering |the south of England' ],
		'natrul_ni_venue_list'       => [ 'label' => 'Areas List (one per line)', 'type' => 'textarea', 'default' => "Hampshire\nWiltshire\nDorset\nSurrey\nLondon" ],
		'natrul_ni_steven_eyebrow'   => [ 'label' => 'Steven Section Eyebrow', 'type' => 'text', 'default' => 'The person overseeing it' ],
		'natrul_ni_steven_heading'   => [ 'label' => 'Steven Heading (use | before amber)', 'type' => 'text', 'default' => 'Thirty years in flooring. |Overseen from start to finish.' ],
		'natrul_ni_steven_projects'  => [ 'label' => 'Steven Projects List (one per line)', 'type' => 'textarea', 'default' => '' ],
		'natrul_ni_steven_body'      => [ 'label' => 'Steven Body', 'type' => 'textarea', 'default' => 'Steven Myers oversees every Montado installation personally, drawing on two decades in flooring and a decade in health and wellness. He does not fit the floors himself. He makes sure the right floor is chosen, the preparation is right, and the standard holds from quote to completion.' ],
		'natrul_ni_steven_quote'     => [ 'label' => 'Steven Quote', 'type' => 'textarea', 'default' => 'Direct access. The person who answers knows the product, the trade, and your project.' ],
		'natrul_ni_steven_attribution' => [ 'label' => 'Steven Attribution', 'type' => 'text', 'default' => 'Steven Myers, Founder' ],
		'natrul_ni_products_eyebrow' => [ 'label' => 'Cards Section Eyebrow', 'type' => 'text', 'default' => 'Where we install' ],
		'natrul_ni_products_heading' => [ 'label' => 'Cards Section Heading (use |)', 'type' => 'text', 'default' => 'Residential and |commercial' ],
		'natrul_ni_product1_range'   => [ 'label' => 'Card 1 Range Label', 'type' => 'text', 'default' => 'Residential' ],
		'natrul_ni_product1_name'    => [ 'label' => 'Card 1 Name', 'type' => 'text', 'default' => 'Living rooms to whole homes.' ],
		'natrul_ni_product1_reason'  => [ 'label' => 'Card 1 Body', 'type' => 'textarea', 'default' => 'Living rooms, bedrooms, kitchens, dining spaces, home offices and whole home renovations. The same standard of preparation and finish regardless of room size.' ],
		'natrul_ni_product1_link_label' => [ 'label' => 'Card 1 Link Label', 'type' => 'text', 'default' => 'Discuss Your Project' ],
		'natrul_ni_product1_url'     => [ 'label' => 'Card 1 Link URL', 'type' => 'text', 'default' => '/contact/' ],
		'natrul_ni_product2_range'   => [ 'label' => 'Card 2 Range Label', 'type' => 'text', 'default' => 'Commercial' ],
		'natrul_ni_product2_name'    => [ 'label' => 'Card 2 Name', 'type' => 'text', 'default' => 'Boutique to large scale.' ],
		'natrul_ni_product2_reason'  => [ 'label' => 'Card 2 Body', 'type' => 'textarea', 'default' => 'Boutique hotels, wellness and yoga studios, offices, restaurants, retail environments and architect or interior designer specified projects.' ],
		'natrul_ni_product2_link_label' => [ 'label' => 'Card 2 Link Label', 'type' => 'text', 'default' => 'Discuss Your Project' ],
		'natrul_ni_product2_url'     => [ 'label' => 'Card 2 Link URL', 'type' => 'text', 'default' => '/contact/' ],
		'natrul_ni_provide_title'    => [ 'label' => 'Offer Section Title', 'type' => 'text', 'default' => 'What we offer' ],
		'natrul_ni_provide_item1'    => [ 'label' => 'Offer Item 1', 'type' => 'textarea', 'allow_html' => true, 'default' => "<strong>Guide quote</strong><br>\nFrom photographs and approximate measurements, so you have a clear sense of cost before committing to anything." ],
		'natrul_ni_provide_item2'    => [ 'label' => 'Offer Item 2', 'type' => 'textarea', 'allow_html' => true, 'default' => "<strong>Site visit</strong><br>\nWhere required, to assess the subfloor, confirm measurements and plan the project properly before work begins." ],
		'natrul_ni_provide_item3'    => [ 'label' => 'Offer Item 3', 'type' => 'textarea', 'allow_html' => true, 'default' => "<strong>Subfloor preparation</strong><br>\nCareful preparation as standard. The foundations of a good floor are largely invisible. We do not skip them." ],
		'natrul_ni_provide_item4'    => [ 'label' => 'Offer Item 4', 'type' => 'textarea', 'allow_html' => true, 'default' => "<strong>Five year guarantee</strong><br>\nCovering the quality of workmanship carried out by Montado approved installers." ],
		'natrul_ni_quote_block_quote' => [ 'label' => 'Quote Block Quote', 'type' => 'textarea', 'default' => 'The right floor deserves the same care as every other decision in the project.' ],
		'natrul_ni_quote_block_attribution' => [ 'label' => 'Quote Block Attribution', 'type' => 'text', 'default' => 'Steven Myers, Founder' ],
		'natrul_ni_diy_eyebrow'      => [ 'label' => 'DIY Callout Eyebrow', 'type' => 'text', 'default' => 'Prefer to fit it yourself?' ],
		'natrul_ni_diy_body'         => [ 'label' => 'DIY Callout Body', 'type' => 'textarea', 'default' => 'Full installation guides, technical data sheets and care instructions are available to download.' ],
		'natrul_ni_diy_link_label'   => [ 'label' => 'DIY Link Label', 'type' => 'text', 'default' => 'View Installation Guides' ],
		'natrul_ni_diy_link_url'     => [ 'label' => 'DIY Link URL', 'type' => 'url', 'default' => '/downloads/' ],
		'natrul_ni_faq_eyebrow'      => [ 'label' => 'FAQ Eyebrow', 'type' => 'text', 'default' => 'Common questions' ],
		'natrul_ni_faq_heading'      => [ 'label' => 'FAQ Heading (use |)', 'type' => 'text', 'default' => 'Before |you get in touch' ],
		'natrul_ni_faq1_q'           => [ 'label' => 'FAQ 1 Question', 'type' => 'text', 'default' => 'Can I install the floor myself?' ],
		'natrul_ni_faq1_a'           => [ 'label' => 'FAQ 1 Answer', 'type' => 'textarea', 'default' => 'Yes, for suitable projects. Floating floors are designed around a click system. Glue down tiles and Walltrend need more preparation and should only be fitted if you are confident following the Granorte guide exactly. Full installation guides, technical data sheets and care instructions are available to download.' ],
		'natrul_ni_faq2_q'           => [ 'label' => 'FAQ 2 Question', 'type' => 'text', 'default' => 'How do I get a quote?' ],
		'natrul_ni_faq2_a'           => [ 'label' => 'FAQ 2 Answer', 'type' => 'textarea', 'default' => 'Send photographs and approximate measurements. An initial guide quotation can usually be provided before arranging a site visit.' ],
		'natrul_ni_faq3_q'           => [ 'label' => 'FAQ 3 Question', 'type' => 'text', 'default' => 'Do you install nationwide?' ],
		'natrul_ni_faq3_a'           => [ 'label' => 'FAQ 3 Answer', 'type' => 'textarea', 'default' => 'Currently across Hampshire, Wiltshire, Dorset, Surrey and London. Outside those areas, get in touch and we will do what we can.' ],
		'natrul_ni_faq4_q'           => [ 'label' => 'FAQ 4 Question', 'type' => 'text', 'default' => 'What does the five year guarantee cover?' ],
		'natrul_ni_faq4_a'           => [ 'label' => 'FAQ 4 Answer', 'type' => 'textarea', 'default' => 'The workmanship of the installation itself, carried out by Montado approved installers.' ],
		'natrul_ni_faq5_q'           => [ 'label' => 'FAQ 5 Question', 'type' => 'text', 'default' => 'Can you advise on subfloor preparation?' ],
		'natrul_ni_faq5_a'           => [ 'label' => 'FAQ 5 Answer', 'type' => 'textarea', 'default' => 'Yes. Preparation is part of what is assessed during a site visit and everything needed will be confirmed honestly before the project starts.' ],
		'natrul_ni_close_heading'    => [ 'label' => 'Close Heading (use |)', 'type' => 'text', 'default' => 'The right floor deserves the right |installation.' ],
		'natrul_ni_close_body'       => [ 'label' => 'Close Body', 'type' => 'textarea', 'default' => 'Send the project brief. The right floor gets recommended, samples follow and installation is discussed from there.' ],
		'natrul_ni_close_cta'        => [ 'label' => 'Close Button Text', 'type' => 'text', 'default' => 'Send Us the Brief' ],
		'natrul_ni_close_cta_url'    => [ 'label' => 'Close Button URL', 'type' => 'text', 'default' => '/contact/' ],
	];
}

function natrul_get_yoga_fields(): array {
        $fields = [];
        foreach ( natrul_get_hotels_fields() as $key => $field ) {
                $fields[ str_replace( 'natrul_nh_', 'natrul_ny_', $key ) ] = $field;
        }

        $fields['natrul_ny_products_eyebrow'] = [ 'label' => 'Products Section Eyebrow', 'type' => 'text', 'default' => 'Floors we specify here' ];
        $fields['natrul_ny_products_heading'] = [ 'label' => 'Products Section Heading (use |)', 'type' => 'text', 'default' => 'Selected for |wellness' ];

        $defaults = [
                'natrul_ny_seo_title'           => 'Cork Floors for Yoga and Wellness Spaces | Montado',
				'natrul_ny_seo_description'     => 'Cork flooring for yoga studios and wellness spaces: warm, impact softening and quieter, with exact performance depending on the range.',
				'natrul_ny_split1_image_alt'     => 'Cork flooring for yoga studios showing warmth and acoustic performance',
				'natrul_ny_split2_image_alt'     => 'Cork oak forest - sustainable source material for studio flooring',
				'natrul_ny_steven_image_alt'     => 'Steven Myers - Montado founder and flooring specialist',
				'natrul_ny_hero_eyebrow'        => 'Yoga and wellness spaces',
                'natrul_ny_hero_headline'       => 'A quieter surface for |movement.',
                'natrul_ny_hero_sub'            => 'Cork flooring feels warm, softens impact and helps reduce sound, with exact performance depending on the range.',
                'natrul_ny_manifesto_statement' => 'A studio floor should support the room, |not fight it.',
                'natrul_ny_manifesto_body'      => 'Cork has a naturally resilient cellular structure, which makes it feel more forgiving than many hard floor finishes. For studios, the right choice still depends on use, cleaning, installation and the exact product rating.',
                'natrul_ny_fact1_body'          => 'Up to 19dB depending on range. Use the exact product page figure for specification.',
                'natrul_ny_fact2_body'          => 'Cork feels naturally warmer underfoot than harder finishes.',
                'natrul_ny_fact3_label'         => 'Cushioned response',
                'natrul_ny_fact3_number'        => 'By range',
                'natrul_ny_fact3_body'          => 'Cork\'s natural cell structure gives a resilient feel underfoot. Suitability still depends on the range, installation and use.',
                'natrul_ny_fact3_ghost'         => 'GROUND',
                'natrul_ny_split1_body1'        => 'Every Montado floor starts with cork harvested from Portuguese cork oak landscapes. The bark is stripped without felling the tree, and grows back over around nine years.',
                'natrul_ny_split1_body2'        => 'Granorte manufacture in Portugal, where the raw material and the production process remain close together.',
                'natrul_ny_split1_pull'         => 'The floor is made from bark. Nothing is cut down.',
                'natrul_ny_split2_body1'        => 'Cork is a natural cellular structure, not a composite approximation of one. Millions of air-filled cells give it acoustic absorption, thermal retention, and a cushioned response under load.',
                'natrul_ny_split2_body2'        => 'Emissions and certifications are shown by product range. For wellness spaces, Montado keeps those details specific so you can choose with confidence.',
                'natrul_ny_steven_projects'     => "Yoga studios.\nPilates spaces.\nWellness rooms.\nResidential gyms.\nTreatment rooms.\nCalm commercial interiors.",
                'natrul_ny_steven_body'         => 'Steven Myers has specified and installed cork floors across health, movement, and wellness spaces for three decades. When you contact Montado, you reach the person who knows the product and the context.',
                'natrul_ny_product1_reason'     => 'Warm, quiet cork flooring in floating and glue down formats, with exact specification shown by product.',
                'natrul_ny_product2_reason'     => 'Textured cork wall tiles for dry interior walls, with finish and technical values shown by product.',
                'natrul_ny_projects_list'       => "Yoga studios\nPilates spaces\nWellness rooms\nResidential gyms\nTreatment rooms\nCalm commercial interiors",
                'natrul_ny_provide_item1'       => 'Specification support. We advise on range selection for weighted, barefoot, and movement-intensive studio environments.',
                'natrul_ny_provide_item2'       => 'Sample service. Free samples dispatched so the material can be assessed in context.',
                'natrul_ny_provide_item3'       => 'The technical data. Data sheets, installation guidance and warranty documentation by range. Everything a contractor needs.',
                'natrul_ny_provide_item4'       => 'The aftercare guide. Maintenance instructions to keep the surface performing across years of daily use.',
                'natrul_ny_close_heading'       => 'The right floor |grounds a room.',
                'natrul_ny_close_body'          => 'Send the studio brief. We will recommend the right range, send samples and share the technical data you need.',
        ];

        foreach ( $defaults as $key => $default ) {
                if ( isset( $fields[ $key ] ) ) {
                        $fields[ $key ]['default'] = $default;
                }
        }

        return $fields;
}

// ── Menu page ────────────────────────────────────────────────────────────────

add_action( 'admin_menu', 'natrul_add_settings_page' );
function natrul_add_settings_page(): void {
        add_theme_page( 'Montado Settings', 'Montado', 'manage_options', 'natrul-settings', 'natrul_render_settings_page' );
}

// ── Admin assets ─────────────────────────────────────────────────────────────

add_action( 'admin_enqueue_scripts', 'natrul_admin_enqueue_scripts' );
function natrul_admin_enqueue_scripts( $hook ): void {
        if ( $hook !== 'appearance_page_natrul-settings' ) {
                return;
        }
        wp_enqueue_media();
}

// ── Render ───────────────────────────────────────────────────────────────────

function natrul_render_settings_page(): void {
        if ( ! current_user_can( 'manage_options' ) ) {
                return;
        }

        // Save
        if ( isset( $_POST['natrul_settings_nonce'] ) &&
                wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['natrul_settings_nonce'] ) ), 'natrul_save_settings' )
        ) {
                natrul_process_save();
                echo '<div class="notice notice-success is-dismissible"><p>Settings saved.</p></div>';
        }

        $sections = natrul_get_sections_schema();
        $tabs     = array_merge( [ 'general' => 'General' ], array_combine(
                array_keys( $sections ),
                array_column( $sections, 'title' )
        ), [ 'why_cork' => 'Why Cork Page', 'company' => 'Our Company Page', 'contract' => 'Contract Flooring', 'hotels' => 'Hotels Page', 'yoga' => 'Yoga Page', 'installation' => 'Installation Page', 'custom_css' => 'Custom CSS' ] );
        ?>
        <style>
                .natrul-wrap{max-width:960px}
                .natrul-wrap h1{margin-bottom:20px}
                .natrul-nav{display:flex;flex-wrap:wrap;gap:0;border-bottom:1px solid #c3c4c7;margin-bottom:0}
                .natrul-nav a{padding:10px 14px;font-size:13px;font-weight:500;color:#50575e;background:#f0f0f1;border:1px solid #c3c4c7;border-bottom:none;margin-bottom:-1px;margin-right:-1px;text-decoration:none;cursor:pointer}
                .natrul-nav a:hover{background:#fff;color:#135e96}
                .natrul-nav a.is-active{background:#fff;color:#1d2327;border-bottom-color:#fff;font-weight:600}
                .natrul-panel{display:none;background:#fff;border:1px solid #c3c4c7;border-top:none;padding:20px 24px 10px}
                .natrul-panel.is-active{display:block}
                .natrul-panel h2{font-size:1.2em;margin:0 0 4px;padding:0}
                .natrul-panel .description{color:#646970;margin-bottom:16px}
                .natrul-field{margin-bottom:20px}
                .natrul-field label{display:block;font-weight:500;margin-bottom:6px}
                .natrul-field input[type=text]{width:100%;max-width:400px}
                .natrul-media-row{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
                .natrul-media-row input[type=text]{flex:1;min-width:200px;max-width:400px}
                .natrul-thumb{margin-bottom:8px}
                .natrul-thumb img{max-width:280px;max-height:140px;border-radius:4px;border:1px solid #ddd}
                .natrul-thumb video{max-width:280px;max-height:140px;border-radius:4px}
                .natrul-btn-remove{color:#b32d2e !important;border-color:#b32d2e !important}
                .natrul-btn-upload{background:#2271b1 !important;border-color:#2271b1 !important;color:#fff !important}
                .natrul-submit{border-top:1px solid #e2e4e7;padding-top:16px;margin-top:10px}
        </style>

        <div class="wrap natrul-wrap">
                <h1>Montado Theme Settings</h1>

                <nav class="natrul-nav" id="natrulNav">
                        <?php $i = 0; foreach ( $tabs as $key => $label ) : ?>
                                <a href="#" data-tab="<?php echo esc_attr( $key ); ?>" class="<?php echo $i === 0 ? 'is-active' : ''; ?>">
                                        <?php echo esc_html( $label ); ?>
                                </a>
                        <?php $i++; endforeach; ?>
                </nav>

                <form method="post">
                        <?php wp_nonce_field( 'natrul_save_settings', 'natrul_settings_nonce' ); ?>

                        <!-- General tab -->
                        <div class="natrul-panel is-active" data-panel="general">
                                <h2>Site Configuration</h2>
                                <div class="natrul-field">
                                        <label for="natrul_sample_page_id">Sample Page</label>
                                        <?php wp_dropdown_pages( [
                                                'name'             => 'natrul_sample_page_id',
                                                'id'               => 'natrul_sample_page_id',
                                                'selected'         => (int) get_option( 'natrul_sample_page_id', 0 ),
                                                'show_option_none' => '- Select a page -',
                                        ] ); ?>
                                </div>

                                <h2>Site Logo</h2>
                                <p class="description">Upload your logo image. It will replace the default icon in the navigation header. Use a PNG or SVG with a transparent background for the best result. The image is always rendered at its natural sharpness (no upscaling).</p>
                                <?php
                                $logo_url = get_option( 'natrul_logo_url', '' );
                                $logo_url = is_string( $logo_url ) ? $logo_url : '';
                                ?>
                                <div class="natrul-field">
                                        <label>Logo Image</label>
                                        <div class="natrul-thumb" id="thumb_natrul_logo_url"
                                                <?php echo $logo_url ? '' : 'style="display:none"'; ?>>
                                                <?php if ( $logo_url ) : ?>
                                                        <img src="<?php echo esc_url( $logo_url ); ?>" alt="" style="max-width:280px;max-height:80px;border-radius:4px;border:1px solid #ddd;image-rendering:crisp-edges">
                                                <?php endif; ?>
                                        </div>
                                        <div class="natrul-media-row">
                                                <input type="text" name="natrul_logo_url" id="natrul_logo_url"
                                                           value="<?php echo esc_attr( $logo_url ); ?>"
                                                           placeholder="Paste image URL or use button →">
                                                <button type="button" class="button natrul-btn-upload"
                                                                data-input="natrul_logo_url"
                                                                data-thumb="thumb_natrul_logo_url"
                                                                data-kind="image">
                                                        Select Logo
                                                </button>
                                                <button type="button" class="button natrul-btn-remove"
                                                                data-input="natrul_logo_url"
                                                                data-thumb="thumb_natrul_logo_url"
                                                                <?php echo $logo_url ? '' : 'style="display:none"'; ?>>
                                                        Remove
                                                </button>
                                        </div>
                                </div>

                                <?php
                                $logo_scrolled_url = get_option( 'natrul_logo_scrolled_url', '' );
                                $logo_scrolled_url = is_string( $logo_scrolled_url ) ? $logo_scrolled_url : '';
                                ?>
                                <div class="natrul-field">
                                        <label>Logo (Scrolled / Dark version)</label>
                                        <p class="description" style="margin:0 0 6px">A dark version of your logo shown when the nav bar turns light on scroll. If left empty the main logo is used for both states.</p>
                                        <div class="natrul-thumb" id="thumb_natrul_logo_scrolled_url"
                                                <?php echo $logo_scrolled_url ? '' : 'style="display:none"'; ?>>
                                                <?php if ( $logo_scrolled_url ) : ?>
                                                        <img src="<?php echo esc_url( $logo_scrolled_url ); ?>" alt="" style="max-width:280px;max-height:80px;border-radius:4px;border:1px solid #ddd;image-rendering:crisp-edges">
                                                <?php endif; ?>
                                        </div>
                                        <div class="natrul-media-row">
                                                <input type="text" name="natrul_logo_scrolled_url" id="natrul_logo_scrolled_url"
                                                           value="<?php echo esc_attr( $logo_scrolled_url ); ?>"
                                                           placeholder="Paste image URL or use button →">
                                                <button type="button" class="button natrul-btn-upload"
                                                                data-input="natrul_logo_scrolled_url"
                                                                data-thumb="thumb_natrul_logo_scrolled_url"
                                                                data-kind="image">
                                                        Select Logo
                                                </button>
                                                <button type="button" class="button natrul-btn-remove"
                                                                data-input="natrul_logo_scrolled_url"
                                                                data-thumb="thumb_natrul_logo_scrolled_url"
                                                                <?php echo $logo_scrolled_url ? '' : 'style="display:none"'; ?>>
                                                        Remove
                                                </button>
                                        </div>
                                </div>

                                <h2>Favicon</h2>
                                <p class="description">Upload a square image (PNG or ICO, ideally 512&times;512px). This appears in browser tabs and bookmarks.</p>
                                <?php
                                $favicon_url = get_option( 'natrul_favicon_url', '' );
                                $favicon_url = is_string( $favicon_url ) ? $favicon_url : '';
                                ?>
                                <div class="natrul-field">
                                        <label>Favicon Image</label>
                                        <div class="natrul-thumb" id="thumb_natrul_favicon_url"
                                                <?php echo $favicon_url ? '' : 'style="display:none"'; ?>>
                                                <?php if ( $favicon_url ) : ?>
                                                        <img src="<?php echo esc_url( $favicon_url ); ?>" alt="" style="max-width:64px;max-height:64px;border-radius:4px;border:1px solid #ddd;">
                                                <?php endif; ?>
                                        </div>
                                        <div class="natrul-media-row">
                                                <input type="text" name="natrul_favicon_url" id="natrul_favicon_url"
                                                           value="<?php echo esc_attr( $favicon_url ); ?>"
                                                           placeholder="Paste image URL or use button →">
                                                <button type="button" class="button natrul-btn-upload"
                                                                data-input="natrul_favicon_url"
                                                                data-thumb="thumb_natrul_favicon_url"
                                                                data-kind="image">
                                                        Select Favicon
                                                </button>
                                                <button type="button" class="button natrul-btn-remove"
                                                                data-input="natrul_favicon_url"
                                                                data-thumb="thumb_natrul_favicon_url"
                                                                <?php echo $favicon_url ? '' : 'style="display:none"'; ?>>
                                                        Remove
                                                </button>
                                        </div>
                                </div>

                                <h2>Global Layout Defaults</h2>
                                <p class="description">Override per-section below. Any valid CSS value works.</p>

                                <?php
                                $globals = [
                                        [ 'natrul_hero_height',            'Hero Height (e.g. 92vh)',         '92vh' ],
                                        [ 'natrul_feature_height',         'Feature Image Height (px)',       '420px' ],
                                        [ 'natrul_section_padding',        'Section Vertical Padding (px)',   '80px' ],
                                        [ 'natrul_section_padding_inline',  'Section Side Padding (px)',      '24px' ],
                                ];
                                foreach ( $globals as $g ) :
                                        $val = get_option( $g[0], $g[2] );
                                ?>
                                        <div class="natrul-field">
                                                <label for="<?php echo esc_attr( $g[0] ); ?>"><?php echo esc_html( $g[1] ); ?></label>
                                                <input type="text" name="<?php echo esc_attr( $g[0] ); ?>" id="<?php echo esc_attr( $g[0] ); ?>"
                                                           value="<?php echo esc_attr( $val ); ?>" placeholder="<?php echo esc_attr( $g[2] ); ?>">
                                        </div>
                                <?php endforeach; ?>

                                <?php
                                $home_seo = [
                                        [ 'natrul_home_seo_title', 'Homepage SEO Title', 'Cork Flooring UK | Natural, Warm, and Quietly Beautiful | Montado' ],
                                        [ 'natrul_home_seo_description', 'Homepage SEO Description', 'Montado sells cork flooring made by Granorte in Portugal. Warm underfoot, acoustically absorbing, and genuinely renewable. Cork flooring for homes and commercial spaces across the UK.' ],
                                ];
                                foreach ( $home_seo as $field ) :
                                        $val = get_option( $field[0], $field[2] );
                                ?>
                                        <div class="natrul-field">
                                                <label for="<?php echo esc_attr( $field[0] ); ?>"><?php echo esc_html( $field[1] ); ?></label>
                                                <?php if ( 'natrul_home_seo_description' === $field[0] ) : ?>
                                                        <textarea name="<?php echo esc_attr( $field[0] ); ?>" id="<?php echo esc_attr( $field[0] ); ?>" rows="4" style="width:100%;max-width:600px"><?php echo esc_textarea( $val ); ?></textarea>
                                                <?php else : ?>
                                                        <input type="text" name="<?php echo esc_attr( $field[0] ); ?>" id="<?php echo esc_attr( $field[0] ); ?>" value="<?php echo esc_attr( $val ); ?>" placeholder="<?php echo esc_attr( $field[2] ); ?>">
                                                <?php endif; ?>
                                        </div>
                                <?php endforeach; ?>
                        </div>

                        <!-- Section tabs -->
                        <?php foreach ( $sections as $sid => $sec ) : ?>
                        <div class="natrul-panel" data-panel="<?php echo esc_attr( $sid ); ?>">
                                <h2><?php echo esc_html( $sec['title'] ); ?></h2>
                                <p class="description"><?php echo esc_html( $sec['desc'] ); ?></p>

                                <?php foreach ( $sec['fields'] as $fid => $f ) :
                                        $opt = $f[3] ?? "natrul_section_{$sid}_{$fid}";
                                        $val = get_option( $opt, '' );
                                        // Legacy fallback
                                        if ( $val === '' || $val === false ) {
                                                if ( $sid === 'hero'   && $fid === 'image' ) { $val = get_option( 'natrul_hero_image_url', '' ); }
                                                if ( $sid === 'warmth' && $fid === 'image' ) { $val = get_option( 'natrul_warmth_image_url', '' ); }
                                        }
                                        $val     = is_string( $val ) ? $val : '';
                                        $default = $f[2] ?? '';
                                ?>
                                        <div class="natrul-field">
                                                <label><?php echo esc_html( $f[1] ); ?></label>
                                                <?php if ( $f[0] === 'media' || $f[0] === 'video' ) : ?>
                                                        <div class="natrul-thumb" id="thumb_<?php echo esc_attr( $opt ); ?>"
                                                                <?php echo $val ? '' : 'style="display:none"'; ?>>
                                                                <?php if ( $f[0] === 'video' && $val ) : ?>
                                                                        <video src="<?php echo esc_url( $val ); ?>" muted></video>
                                                                <?php elseif ( $val ) : ?>
                                                                        <img src="<?php echo esc_url( $val ); ?>" alt="">
                                                                <?php endif; ?>
                                                        </div>
                                                        <div class="natrul-media-row">
                                                                <input type="text" name="<?php echo esc_attr( $opt ); ?>" id="<?php echo esc_attr( $opt ); ?>"
                                                                           value="<?php echo esc_attr( $val ); ?>"
                                                                           placeholder="Paste URL or use button →">
                                                                <button type="button" class="button natrul-btn-upload"
                                                                                data-input="<?php echo esc_attr( $opt ); ?>"
                                                                                data-thumb="thumb_<?php echo esc_attr( $opt ); ?>"
                                                                                data-kind="<?php echo esc_attr( $f[0] === 'video' ? 'video' : 'image' ); ?>">
                                                                        <?php echo $f[0] === 'video' ? 'Select Video' : 'Select Image'; ?>
                                                                </button>
                                                                <button type="button" class="button natrul-btn-remove"
                                                                                data-input="<?php echo esc_attr( $opt ); ?>"
                                                                                data-thumb="thumb_<?php echo esc_attr( $opt ); ?>"
                                                                                <?php echo $val ? '' : 'style="display:none"'; ?>>
                                                                        Remove
                                                                </button>
                                                        </div>
                                                <?php elseif ( $f[0] === 'textarea' ) : ?>
                                                        <textarea name="<?php echo esc_attr( $opt ); ?>" id="<?php echo esc_attr( $opt ); ?>" rows="4" placeholder="<?php echo esc_attr( $default ); ?>"><?php echo esc_textarea( $val ); ?></textarea>
                                                <?php else : ?>
                                                        <input type="text" name="<?php echo esc_attr( $opt ); ?>" id="<?php echo esc_attr( $opt ); ?>"
                                                                   value="<?php echo esc_attr( $val ); ?>" placeholder="<?php echo esc_attr( $default ); ?>">
                                                <?php endif; ?>
                                        </div>
                                <?php endforeach; ?>
                        </div>
                        <?php endforeach; ?>

                        <!-- Why Cork Page tab -->
                        <div class="natrul-panel" data-panel="why_cork">
                                <h2>Why Cork Page</h2>
                                <p class="description">Images for the Why Cork editorial page sections.</p>

                                <?php foreach ( natrul_get_why_cork_fields() as $key => $label ) :
                                        $val = get_option( $key, '' );
                                        $val = is_string( $val ) ? $val : '';
                                ?>
                                        <div class="natrul-field">
                                                <label><?php echo esc_html( $label ); ?></label>
                                                <div class="natrul-thumb" id="thumb_<?php echo esc_attr( $key ); ?>"
                                                        <?php echo $val ? '' : 'style="display:none"'; ?>>
                                                        <?php if ( $val ) : ?>
                                                                <img src="<?php echo esc_url( $val ); ?>" alt="">
                                                        <?php endif; ?>
                                                </div>
                                                <div class="natrul-media-row">
                                                        <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>"
                                                                   value="<?php echo esc_attr( $val ); ?>"
                                                                   placeholder="Paste URL or use button &rarr;">
                                                        <button type="button" class="button natrul-btn-upload"
                                                                        data-input="<?php echo esc_attr( $key ); ?>"
                                                                        data-thumb="thumb_<?php echo esc_attr( $key ); ?>"
                                                                        data-kind="image">
                                                                Select Image
                                                        </button>
                                                        <button type="button" class="button natrul-btn-remove"
                                                                        data-input="<?php echo esc_attr( $key ); ?>"
                                                                        data-thumb="thumb_<?php echo esc_attr( $key ); ?>"
                                                                        <?php echo $val ? '' : 'style="display:none"'; ?>>
                                                                Remove
                                                        </button>
                                                </div>
                                        </div>
                                <?php endforeach; ?>
                                <?php foreach ( natrul_get_why_cork_text_fields() as $key => $field ) :
                                        $val = get_option( $key, $field['default'] ?? '' );
                                        $val = is_string( $val ) ? $val : '';
                                ?>
                                        <div class="natrul-field">
                                                <label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                                <?php if ( $field['type'] === 'textarea' ) : ?>
                                                        <textarea name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" rows="4" style="width:100%;max-width:600px"><?php echo esc_textarea( $val ); ?></textarea>
                                                <?php else : ?>
                                                        <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $val ); ?>" style="width:100%;max-width:500px">
                                                <?php endif; ?>
                                        </div>
                                <?php endforeach; ?>
                        </div>

                        <!-- Our Company Page tab -->
                        <div class="natrul-panel" data-panel="company">
                                <h2>Our Company Page</h2>
                                <p class="description">Images and social links for the Our Company page.</p>

                                <?php foreach ( natrul_get_company_fields() as $key => $field ) :
                                        $val = get_option( $key, '' );
                                        $val = is_string( $val ) ? $val : '';
                                        $is_media = ( $field['type'] === 'media' );
                                ?>
                                        <div class="natrul-field">
                                                <label><?php echo esc_html( $field['label'] ); ?></label>
                                                <?php if ( $is_media ) : ?>
                                                        <div class="natrul-thumb" id="thumb_<?php echo esc_attr( $key ); ?>"
                                                                <?php echo $val ? '' : 'style="display:none"'; ?>>
                                                                <?php if ( $val ) : ?>
                                                                        <img src="<?php echo esc_url( $val ); ?>" alt="">
                                                                <?php endif; ?>
                                                        </div>
                                                        <div class="natrul-media-row">
                                                                <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>"
                                                                           value="<?php echo esc_attr( $val ); ?>"
                                                                           placeholder="Paste URL or use button &rarr;">
                                                                <button type="button" class="button natrul-btn-upload"
                                                                                data-input="<?php echo esc_attr( $key ); ?>"
                                                                                data-thumb="thumb_<?php echo esc_attr( $key ); ?>"
                                                                                data-kind="image">
                                                                        Select Image
                                                                </button>
                                                                <button type="button" class="button natrul-btn-remove"
                                                                                data-input="<?php echo esc_attr( $key ); ?>"
                                                                                data-thumb="thumb_<?php echo esc_attr( $key ); ?>"
                                                                                <?php echo $val ? '' : 'style="display:none"'; ?>>
                                                                        Remove
                                                                </button>
                                                        </div>
                                                <?php elseif ( $field['type'] === 'textarea' ) : ?>
                                                        <textarea name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" rows="4" style="width:100%;max-width:600px"><?php echo esc_textarea( $val ); ?></textarea>
                                                <?php else : ?>
                                                        <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>"
                                                                   value="<?php echo esc_attr( $val ); ?>"
                                                                   placeholder="<?php echo esc_attr( $field['default'] ?? 'https://...' ); ?>">
                                                <?php endif; ?>
                                        </div>
                                <?php endforeach; ?>
                        </div>

                        <!-- Contract Page tab -->
                        <div class="natrul-panel" data-panel="contract">
                                <h2>Contract Flooring Page</h2>
                                <p class="description">Images and text for the Contract Flooring page. Upload images first, then edit copy if needed.</p>

                                <?php foreach ( natrul_get_contract_fields() as $key => $field ) :
                                        $val = get_option( $key, $field['default'] ?? '' );
                                        $val = is_string( $val ) ? $val : '';
                                        $type = $field['type'];
                                ?>
                                        <div class="natrul-field">
                                                <label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                                <?php if ( $type === 'media' ) : ?>
                                                        <div class="natrul-thumb" id="thumb_<?php echo esc_attr( $key ); ?>"
                                                                <?php echo $val ? '' : 'style="display:none"'; ?>>
                                                                <?php if ( $val ) : ?>
                                                                        <img src="<?php echo esc_url( $val ); ?>" alt="">
                                                                <?php endif; ?>
                                                        </div>
                                                        <div class="natrul-media-row">
                                                                <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>"
                                                                           value="<?php echo esc_attr( $val ); ?>"
                                                                           placeholder="Paste URL or use button &rarr;">
                                                                <button type="button" class="button natrul-btn-upload"
                                                                                data-input="<?php echo esc_attr( $key ); ?>"
                                                                                data-thumb="thumb_<?php echo esc_attr( $key ); ?>"
                                                                                data-kind="image">
                                                                        Select Image
                                                                </button>
                                                                <button type="button" class="button natrul-btn-remove"
                                                                                data-input="<?php echo esc_attr( $key ); ?>"
                                                                                data-thumb="thumb_<?php echo esc_attr( $key ); ?>"
                                                                                <?php echo $val ? '' : 'style="display:none"'; ?>>
                                                                        Remove
                                                                </button>
                                                        </div>
                                                <?php elseif ( $type === 'textarea' ) : ?>
                                                        <textarea name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>"
                                                                rows="4"
                                                                style="width:100%;max-width:640px;font-size:13px;line-height:1.5;resize:vertical;"
                                                        ><?php echo esc_textarea( $val ); ?></textarea>
                                                <?php else : ?>
                                                        <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>"
                                                                   value="<?php echo esc_attr( $val ); ?>"
                                                                   placeholder="<?php echo esc_attr( $field['default'] ?? '' ); ?>">
                                                <?php endif; ?>
                                        </div>
                                <?php endforeach; ?>
                        </div>

                        <!-- Hotels niche tab -->
                        <div class="natrul-panel" data-panel="hotels">
                                <h2>Hotels &amp; Hospitality Page</h2>
                                <p class="description">Content and images for the Hotels niche landing page (<code>page-niche-hotels.php</code>).</p>
                                <?php
                                foreach ( natrul_get_hotels_fields() as $key => $field ) :
                                        $val = get_option( $key, $field['default'] ?? '' );
                                        $type = $field['type'] ?? 'text';
                                ?>
                                <div class="natrul-field">
                                        <label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                        <?php if ( $type === 'media' ) : ?>
                                        <div class="natrul-thumb" id="thumb_<?php echo esc_attr( $key ); ?>" <?php echo $val ? '' : 'style="display:none"'; ?>>
                                                <?php if ( $val ) : ?><img src="<?php echo esc_url( $val ); ?>" alt=""><?php endif; ?>
                                        </div>
                                        <div class="natrul-media-row">
                                                <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $val ); ?>" placeholder="Paste URL or use button">
                                                <button type="button" class="button natrul-btn-upload" data-input="<?php echo esc_attr( $key ); ?>" data-thumb="thumb_<?php echo esc_attr( $key ); ?>" data-kind="image">Select Image</button>
                                                <button type="button" class="button natrul-btn-remove" data-input="<?php echo esc_attr( $key ); ?>" data-thumb="thumb_<?php echo esc_attr( $key ); ?>" <?php echo $val ? '' : 'style="display:none"'; ?>>Remove</button>
                                        </div>
                                        <?php elseif ( $type === 'textarea' ) : ?>
                                        <textarea name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" rows="4" style="width:100%;max-width:600px"><?php echo esc_textarea( $val ); ?></textarea>
                                        <?php else : ?>
                                        <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $val ); ?>" style="width:100%;max-width:500px">
                                        <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                                <div class="natrul-submit"><input type="submit" class="button button-primary" value="Save Hotels Settings"></div>
                        </div>

                        <!-- Yoga niche tab -->
                        <div class="natrul-panel" data-panel="yoga">
                                <h2>Yoga Studios &amp; Wellness Spaces Page</h2>
                                <p class="description">Content and images for the Yoga niche landing page (<code>page-niche-yoga.php</code>).</p>
                                <?php
                                foreach ( natrul_get_yoga_fields() as $key => $field ) :
                                        $val = get_option( $key, $field['default'] ?? '' );
                                        $type = $field['type'] ?? 'text';
                                ?>
                                <div class="natrul-field">
                                        <label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                        <?php if ( $type === 'media' ) : ?>
                                        <div class="natrul-thumb" id="thumb_<?php echo esc_attr( $key ); ?>" <?php echo $val ? '' : 'style="display:none"'; ?>>
                                                <?php if ( $val ) : ?><img src="<?php echo esc_url( $val ); ?>" alt=""><?php endif; ?>
                                        </div>
                                        <div class="natrul-media-row">
                                                <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $val ); ?>" placeholder="Paste URL or use button">
                                                <button type="button" class="button natrul-btn-upload" data-input="<?php echo esc_attr( $key ); ?>" data-thumb="thumb_<?php echo esc_attr( $key ); ?>" data-kind="image">Select Image</button>
                                                <button type="button" class="button natrul-btn-remove" data-input="<?php echo esc_attr( $key ); ?>" data-thumb="thumb_<?php echo esc_attr( $key ); ?>" <?php echo $val ? '' : 'style="display:none"'; ?>>Remove</button>
                                        </div>
                                        <?php elseif ( $type === 'textarea' ) : ?>
                                        <textarea name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" rows="4" style="width:100%;max-width:600px"><?php echo esc_textarea( $val ); ?></textarea>
                                        <?php else : ?>
                                        <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $val ); ?>" style="width:100%;max-width:500px">
                                        <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                                <div class="natrul-submit"><input type="submit" class="button button-primary" value="Save Yoga Settings"></div>
                        </div>


                        <!-- Installation niche tab -->
                        <div class="natrul-panel" data-panel="installation">
                                <h2>Installation Page</h2>
                                <p class="description">Content and images for the Installation page (<code>page-installation.php</code>).</p>
                                <?php
                                foreach ( natrul_get_installation_fields() as $key => $field ) :
                                        $val = get_option( $key, $field['default'] ?? '' );
                                        $type = $field['type'] ?? 'text';
                                ?>
                                <div class="natrul-field">
                                        <label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
                                        <?php if ( $type === 'media' ) : ?>
                                        <div class="natrul-thumb" id="thumb_<?php echo esc_attr( $key ); ?>" <?php echo $val ? '' : 'style="display:none"'; ?>>
                                                <?php if ( $val ) : ?><img src="<?php echo esc_url( $val ); ?>" alt=""><?php endif; ?>
                                        </div>
                                        <div class="natrul-media-row">
                                                <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $val ); ?>" placeholder="Paste URL or use button">
                                                <button type="button" class="button natrul-btn-upload" data-input="<?php echo esc_attr( $key ); ?>" data-thumb="thumb_<?php echo esc_attr( $key ); ?>" data-kind="image">Select Image</button>
                                                <button type="button" class="button natrul-btn-remove" data-input="<?php echo esc_attr( $key ); ?>" data-thumb="thumb_<?php echo esc_attr( $key ); ?>" <?php echo $val ? '' : 'style="display:none"'; ?>>Remove</button>
                                        </div>
                                        <?php elseif ( $type === 'textarea' ) : ?>
                                        <textarea name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" rows="4" style="width:100%;max-width:600px"><?php echo esc_textarea( $val ); ?></textarea>
                                        <?php else : ?>
                                        <input type="text" name="<?php echo esc_attr( $key ); ?>" id="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $val ); ?>" style="width:100%;max-width:500px">
                                        <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                                <div class="natrul-submit"><input type="submit" class="button button-primary" value="Save Installation Settings"></div>
                        </div>

                        <!-- Custom CSS tab -->
                        <div class="natrul-panel" data-panel="custom_css">
                                <h2>Custom CSS</h2>
                                <p class="description">CSS entered here is output in the <code>&lt;head&gt;</code> on every page. Use it to fine-tune spacing, colours, or any style without editing theme files. Changes take effect immediately on save.</p>
                                <div class="natrul-field">
                                        <label for="natrul_custom_css">Your CSS</label>
                                        <textarea
                                                name="natrul_custom_css"
                                                id="natrul_custom_css"
                                                rows="24"
                                                style="width:100%;font-family:monospace;font-size:13px;line-height:1.6;resize:vertical;"
                                                placeholder="/* e.g. */&#10;.natrul-nav { background: red; }"
                                        ><?php echo esc_textarea( get_option( 'natrul_custom_css', '' ) ); ?></textarea>
                                </div>
                        </div>

                        <div class="natrul-submit">
                                <?php submit_button( 'Save Settings' ); ?>
                        </div>
                </form>
        </div>

        <script>
        jQuery(function($){
                // ── Tab switching ────────────────────────────────────────────
                $('#natrulNav a').on('click', function(e){
                        e.preventDefault();
                        var tab = $(this).data('tab');
                        $('#natrulNav a').removeClass('is-active');
                        $(this).addClass('is-active');
                        $('.natrul-panel').removeClass('is-active');
                        $('.natrul-panel[data-panel="'+tab+'"]').addClass('is-active');
                });

                // ── Media Library upload buttons ─────────────────────────────
                $('.natrul-btn-upload').on('click', function(e){
                        e.preventDefault();
                        var btn   = $(this);
                        var id    = btn.data('input');
                        var tid   = btn.data('thumb');
                        var kind  = btn.data('kind');
                        var frame = wp.media({
                                title:    kind === 'video' ? 'Select Video' : 'Select Image',
                                library:  { type: kind },
                                multiple: false,
                                button:   { text: 'Use this' }
                        });
                        frame.on('select', function(){
                                var url = frame.state().get('selection').first().toJSON().url;
                                $('#'+id).val(url);
                                var html = kind === 'video'
                                        ? '<video src="'+url+'" muted style="max-width:280px;max-height:140px;border-radius:4px"></video>'
                                        : '<img src="'+url+'" alt="" style="max-width:280px;max-height:140px;border-radius:4px;border:1px solid #ddd">';
                                $('#'+tid).html(html).show();
                                btn.siblings('.natrul-btn-remove').show();
                        });
                        frame.open();
                });

                // ── Remove buttons ───────────────────────────────────────────
                $('.natrul-btn-remove').on('click', function(e){
                        e.preventDefault();
                        var id  = $(this).data('input');
                        var tid = $(this).data('thumb');
                        $('#'+id).val('');
                        $('#'+tid).html('').hide();
                        $(this).hide();
                });
        });
        </script>
        <?php
}

// ── Save handler ─────────────────────────────────────────────────────────────

function natrul_process_save(): void {
        // Global settings
        $globals = [ 'natrul_sample_page_id', 'natrul_hero_height', 'natrul_feature_height', 'natrul_section_padding', 'natrul_section_padding_inline', 'natrul_home_seo_title', 'natrul_home_seo_description' ];
        foreach ( $globals as $key ) {
                if ( ! isset( $_POST[ $key ] ) ) { continue; }
                $val = wp_unslash( $_POST[ $key ] );
                if ( $key === 'natrul_sample_page_id' ) {
                        update_option( $key, absint( $val ) );
                } else {
                        update_option( $key, sanitize_text_field( $val ) );
                }
        }

        // Logo URL
        $logo_val = isset( $_POST['natrul_logo_url'] ) ? esc_url_raw( wp_unslash( $_POST['natrul_logo_url'] ) ) : '';
        update_option( 'natrul_logo_url', $logo_val );

        // Scrolled logo URL
        $logo_scrolled_val = isset( $_POST['natrul_logo_scrolled_url'] ) ? esc_url_raw( wp_unslash( $_POST['natrul_logo_scrolled_url'] ) ) : '';
        update_option( 'natrul_logo_scrolled_url', $logo_scrolled_val );

        // Favicon URL
        $favicon_val = isset( $_POST['natrul_favicon_url'] ) ? esc_url_raw( wp_unslash( $_POST['natrul_favicon_url'] ) ) : '';
        update_option( 'natrul_favicon_url', $favicon_val );

        // Section settings
        foreach ( natrul_get_sections_schema() as $sid => $sec ) {
                foreach ( $sec['fields'] as $fid => $f ) {
                        $opt = $f[3] ?? "natrul_section_{$sid}_{$fid}";
                        $val = isset( $_POST[ $opt ] ) ? wp_unslash( $_POST[ $opt ] ) : '';
                        if ( $f[0] === 'media' || $f[0] === 'video' ) {
                                update_option( $opt, esc_url_raw( $val ) );
                        } elseif ( $f[0] === 'textarea' ) {
                                update_option( $opt, sanitize_textarea_field( $val ) );
                        } else {
                                update_option( $opt, sanitize_text_field( $val ) );
                        }
                }
        }

        // Sync legacy options
        $hero_img = get_option( 'natrul_section_hero_image', '' );
        if ( $hero_img ) { update_option( 'natrul_hero_image_url', $hero_img ); }
        $warmth_img = get_option( 'natrul_section_warmth_image', '' );
        if ( $warmth_img ) { update_option( 'natrul_warmth_image_url', $warmth_img ); }

        // Clean up stale manifesto image option (field was renamed to "icon")
        delete_option( 'natrul_section_manifesto_image' );

        // Why Cork page images
        foreach ( natrul_get_why_cork_fields() as $key => $label ) {
                $val = isset( $_POST[ $key ] ) ? esc_url_raw( wp_unslash( $_POST[ $key ] ) ) : '';
                update_option( $key, $val );
        }
        foreach ( natrul_get_why_cork_text_fields() as $key => $field ) {
                $val = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
                update_option( $key, ( $field['type'] === 'textarea' ) ? sanitize_textarea_field( $val ) : sanitize_text_field( $val ) );
        }

        // Contract niche page fields
        foreach ( natrul_get_contract_fields() as $key => $field ) {
                $val  = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
                $type = $field['type'] ?? 'text';
                if ( $type === 'media' || $type === 'url' ) {
                        update_option( $key, esc_url_raw( $val ) );
                } elseif ( $type === 'textarea' ) {
                        update_option( $key, ! empty( $field['allow_html'] ) ? wp_kses_post( $val ) : sanitize_textarea_field( $val ) );
                } else {
                        update_option( $key, sanitize_text_field( $val ) );
                }
        }

        // Hotels niche page fields
        foreach ( natrul_get_hotels_fields() as $key => $field ) {
                $val  = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
                $type = $field['type'] ?? 'text';
                if ( $type === 'media' || $type === 'url' ) {
                        update_option( $key, esc_url_raw( $val ) );
                } elseif ( $type === 'textarea' ) {
                        update_option( $key, ! empty( $field['allow_html'] ) ? wp_kses_post( $val ) : sanitize_textarea_field( $val ) );
                } else {
                        update_option( $key, sanitize_text_field( $val ) );
                }
        }

        // Yoga niche page fields
        foreach ( natrul_get_yoga_fields() as $key => $field ) {
                $val  = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
                $type = $field['type'] ?? 'text';
                if ( $type === 'media' || $type === 'url' ) {
                        update_option( $key, esc_url_raw( $val ) );
                } elseif ( $type === 'textarea' ) {
                        update_option( $key, ! empty( $field['allow_html'] ) ? wp_kses_post( $val ) : sanitize_textarea_field( $val ) );
                } else {
                        update_option( $key, sanitize_text_field( $val ) );
                }
        }

        // Installation niche page fields
        foreach ( natrul_get_installation_fields() as $key => $field ) {
                $val  = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
                $type = $field['type'] ?? 'text';
                if ( $type === 'media' || $type === 'url' ) {
                        update_option( $key, esc_url_raw( $val ) );
                } elseif ( $type === 'textarea' ) {
                        update_option( $key, ! empty( $field['allow_html'] ) ? wp_kses_post( $val ) : sanitize_textarea_field( $val ) );
                } else {
                        update_option( $key, sanitize_text_field( $val ) );
                }
        }

        // Our Company page fields
        foreach ( natrul_get_company_fields() as $key => $field ) {
                $val = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
                if ( $field['type'] === 'media' || $field['type'] === 'url' ) {
                        update_option( $key, esc_url_raw( $val ) );
                } elseif ( $field['type'] === 'textarea' ) {
                        update_option( $key, sanitize_textarea_field( $val ) );
                } else {
                        update_option( $key, sanitize_text_field( $val ) );
                }
        }

        // Custom CSS
        $custom_css = isset( $_POST['natrul_custom_css'] ) ? wp_unslash( $_POST['natrul_custom_css'] ) : '';
        update_option( 'natrul_custom_css', wp_strip_all_tags( $custom_css ) );
}

// ── Public helper: get a section setting ─────────────────────────────────────

function natrul_get_section_setting( string $section_id, string $field_id, string $default = '' ): string {
        $val = get_option( "natrul_section_{$section_id}_{$field_id}", '' );
        if ( $val === '' || $val === false ) {
                if ( $section_id === 'hero'   && $field_id === 'image' ) { $val = get_option( 'natrul_hero_image_url', '' ); }
                if ( $section_id === 'warmth' && $field_id === 'image' ) { $val = get_option( 'natrul_warmth_image_url', '' ); }
        }
        return ( is_string( $val ) && $val !== '' ) ? $val : $default;
}

function natrul_get_section_padding( string $section_id ): array {
        $schema  = natrul_get_sections_schema();
        $sec     = $schema[ $section_id ] ?? [];
        $def_top = $sec['fields']['padding_top'][2]    ?? '';
        $def_bot = $sec['fields']['padding_bottom'][2] ?? '';
        $top     = natrul_get_section_setting( $section_id, 'padding_top',    $def_top );
        $bottom  = natrul_get_section_setting( $section_id, 'padding_bottom', $def_bot );
        $global  = get_option( 'natrul_section_padding', '80px' );
        return [
                'top'    => $top ?: $global,
                'bottom' => $bottom ?: $global,
        ];
}

