<?php
/**
 * Pattern: Three Fact Panels
 *
 * @package natrul
 */
$panel_1_img = '';
$panel_2_img = '';
$panel_3_img = '';
if ( function_exists( 'natrul_get_section_setting' ) ) {
	$panel_1_img = natrul_get_section_setting( 'icon_list', 'panel_1_image', '' );
	$panel_2_img = natrul_get_section_setting( 'icon_list', 'panel_2_image', '' );
	$panel_3_img = natrul_get_section_setting( 'icon_list', 'panel_3_image', '' );
}
if ( function_exists( 'natrul_resolved_image_url' ) ) {
	$panel_1_img = $panel_1_img ? natrul_resolved_image_url( $panel_1_img ) : '';
	$panel_2_img = $panel_2_img ? natrul_resolved_image_url( $panel_2_img ) : '';
	$panel_3_img = $panel_3_img ? natrul_resolved_image_url( $panel_3_img ) : '';
}
if ( ! function_exists( 'natrul_fact_panel_bg' ) ) {
	function natrul_fact_panel_bg( string $img_url, string $base_color = '#141210' ): string {
		if ( $img_url ) {
			return 'background-color:' . esc_attr( $base_color ) . ';background-image:url(\'' . esc_url( $img_url ) . '\');background-size:cover;background-position:center;';
		}
		return 'background-color:' . esc_attr( $base_color ) . ';';
	}
}

$facts = [
	[
		'label' => natrul_option( 'natrul_text_panel_1_label', 'Acoustic' ),
		'title' => natrul_option( 'natrul_text_panel_1_title', 'Up to 19dB' ),
		'em'    => natrul_option( 'natrul_text_panel_1_em', '' ),
		'body'  => natrul_option( 'natrul_text_panel_1_body', 'Cork helps soften impact sound. The exact figure depends on the range, shown on each product page.' ),
		'ghost' => '19',
		'img'   => $panel_1_img,
		'color' => '#141210',
	],
	[
		'label' => natrul_option( 'natrul_text_panel_2_label', 'Thermal' ),
		'title' => natrul_option( 'natrul_text_panel_2_title', 'Insulating' ),
		'em'    => natrul_option( 'natrul_text_panel_2_em', ' cells' ),
		'body'  => natrul_option( 'natrul_text_panel_2_body', 'Millions of closed cork cells help the floor feel warmer and more comfortable underfoot.' ),
		'ghost' => 'AIR',
		'img'   => $panel_2_img,
		'color' => '#1a1610',
	],
	[
		'label' => natrul_option( 'natrul_text_panel_3_label', 'Care' ),
		'title' => natrul_option( 'natrul_text_panel_3_title', 'Easy' ),
		'em'    => natrul_option( 'natrul_text_panel_3_em', ' to clean' ),
		'body'  => natrul_option( 'natrul_text_panel_3_body', 'The sealed surface is simple to look after with regular sweeping and damp cleaning.' ),
		'ghost' => 'CLEAN',
		'img'   => $panel_3_img,
		'color' => '#141210',
	],
];
?>

<style>
.natrul-fact-panels{display:block;width:100vw;max-width:100vw;position:relative;left:50%;transform:translateX(-50%);margin-left:0;margin-right:0;}
.natrul-fact-panel{position:relative;width:100%;min-height:420px;display:flex;flex-direction:column;justify-content:flex-end;padding:clamp(3rem,6vw,4rem) clamp(1.5rem,6vw,5rem);box-sizing:border-box;overflow:hidden;}
.natrul-fact-panel__overlay{position:absolute;inset:0;background:rgba(0,0,0,0.65);mix-blend-mode:multiply;}
.natrul-fact-panel__content{position:relative;z-index:1;max-width:720px;}
.natrul-fact-panel__section-label{font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:300;letter-spacing:0.2em;text-transform:uppercase;color:var(--wp--preset--color--ink-muted);margin:0 0 0.5rem 0;display:block;}
.natrul-fact-panel__label{font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:300;letter-spacing:0.2em;text-transform:uppercase;color:var(--wp--preset--color--peach);opacity:0.7;margin:0 0 1.5rem 0;display:block;}
.natrul-fact-panel__number{font-family:var(--wp--preset--font-family--serif);font-size:var(--natrul-type-fact-title,clamp(2rem,4vw,3rem));font-weight:300;line-height:1;color:var(--wp--preset--color--surface);letter-spacing:0;margin:0 0 1.25rem 0;}
.natrul-fact-panel__number em{color:var(--wp--preset--color--amber);font-style:italic;}
.natrul-fact-panel__rule{width:36px;height:1px;background:var(--wp--preset--color--amber);margin:0 0 1.25rem 0;}
.natrul-fact-panel__body{font-family:var(--wp--preset--font-family--serif);font-size:clamp(1rem,1.8vw,1.3rem);font-weight:300;line-height:1.65;color:var(--wp--preset--color--peach);margin:0;}
.natrul-fact-panel__bg-ghost{position:absolute;bottom:-0.15em;right:-0.05em;font-family:var(--wp--preset--font-family--serif);font-size:clamp(10rem,30vw,24rem);font-weight:300;line-height:1;color:rgba(255,255,255,0.025);pointer-events:none;user-select:none;letter-spacing:0;z-index:0;}
@media(min-width:900px){
.natrul-fact-panels{display:block;}
.natrul-fact-panel{min-height:300px;padding:clamp(2.25rem,4vw,3.25rem) clamp(1.5rem,6vw,5rem);}
.natrul-fact-panel__content{max-width:720px;}
.natrul-fact-panel__label{margin-bottom:1rem;}
.natrul-fact-panel__number{margin-bottom:0.9rem;}
.natrul-fact-panel__rule{margin-bottom:1rem;}
.natrul-fact-panel__bg-ghost{font-size:clamp(8rem,24vw,18rem);}
}
@media(max-width:600px){.natrul-fact-panel{min-height:300px;padding:2.5rem 1.5rem;}.natrul-fact-panel__number{font-size:clamp(2.1rem,11vw,3.2rem);}.natrul-fact-panel__bg-ghost{display:none;}}
/* visible inline section override */
@media(min-width:900px){
.natrul-fact-panels{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;min-height:430px!important;background:#0b0a08!important;border-top:1px solid rgba(250,248,244,.13)!important;border-bottom:1px solid rgba(250,248,244,.13)!important;}
.natrul-fact-panel{min-height:430px!important;padding:clamp(3.1rem,4vw,4.25rem) clamp(2rem,3.7vw,4.5rem)!important;justify-content:center!important;border-right:1px solid rgba(250,248,244,.14)!important;}
.natrul-fact-panel:last-child{border-right:0!important;}
.natrul-fact-panel__body{font-family:var(--wp--preset--font-family--sans)!important;font-size:clamp(.98rem,1.05vw,1.12rem)!important;line-height:1.9!important;color:rgba(250,248,244,.66)!important;}
}
</style>

<div class="natrul-fact-panels" role="region" aria-label="<?php esc_attr_e( 'Living with cork flooring facts', 'natrul' ); ?>">
	<?php foreach ( $facts as $index => $fact ) : ?>
	<div class="natrul-fact-panel" style="<?php echo natrul_fact_panel_bg( $fact['img'], $fact['color'] ); ?>">
		<div class="natrul-fact-panel__overlay"></div>
		<span class="natrul-fact-panel__bg-ghost" aria-hidden="true"><?php echo esc_html( $fact['ghost'] ); ?></span>
		<div class="natrul-fact-panel__content">
			<?php if ( 0 === $index ) : ?>
			<span class="natrul-fact-panel__section-label"><?php esc_html_e( 'Living with it', 'natrul' ); ?></span>
			<?php else : ?>
			<span class="natrul-fact-panel__section-label natrul-fact-panel__section-label--spacer" aria-hidden="true"><?php esc_html_e( 'Living with it', 'natrul' ); ?></span>
			<?php endif; ?>
			<span class="natrul-fact-panel__label"><?php echo esc_html( $fact['label'] ); ?></span>
			<h2 class="natrul-fact-panel__number"><?php echo esc_html( $fact['title'] ); ?><em><?php echo esc_html( $fact['em'] ); ?></em></h2>
			<div class="natrul-fact-panel__rule"></div>
			<p class="natrul-fact-panel__body"><?php echo esc_html( $fact['body'] ); ?></p>
		</div>
	</div>
	<?php endforeach; ?>
</div>

