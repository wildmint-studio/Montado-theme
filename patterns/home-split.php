<?php
/**
 * Pattern: Home Split Panel — Floors / Walls
 *
 * Montado homepage lead section. Two rows, each a 50/50 split between a pure
 * image panel and a text panel on a cream background. Rows alternate sides.
 *
 * @package natrul
 */

$floors_img = function_exists( 'natrul_get_section_setting' ) ? natrul_get_section_setting( 'home_split', 'floors_image', '' ) : '';
$walls_img  = function_exists( 'natrul_get_section_setting' ) ? natrul_get_section_setting( 'home_split', 'walls_image', '' ) : '';
if ( ! $floors_img ) {
	$floors_img = natrul_option( 'natrul_section_home_split_floors_image', '' );
}
if ( ! $walls_img ) {
	$walls_img = natrul_option( 'natrul_section_home_split_walls_image', '' );
}
if ( function_exists( 'natrul_resolved_image_url' ) ) {
	$floors_img = $floors_img ? natrul_resolved_image_url( $floors_img ) : '';
	$walls_img  = $walls_img ? natrul_resolved_image_url( $walls_img ) : '';
}
?>
<style>
.montado-split{width:100vw;max-width:100vw;position:relative;left:50%;transform:translateX(-50%);}
.montado-split__row{display:flex;flex-direction:row;min-height:clamp(380px,46vw,540px);}
.montado-split__row--reverse{flex-direction:row-reverse;}
.montado-split__image{flex:0 0 50%;background-size:cover;background-position:center;}
.montado-split__image--floors{background-color:#3d3020;}
.montado-split__image--walls{background-color:#5a4a38;}
.montado-split__content{flex:1;background:var(--wp--preset--color--surface);padding:clamp(2.5rem,5vw,4.5rem) clamp(2.5rem,5vw,4.5rem);display:flex;flex-direction:column;justify-content:center;}
.montado-split__eyebrow{font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:400;letter-spacing:0.22em;text-transform:uppercase;color:var(--wp--preset--color--amber);margin:0 0 1rem;display:block;}
.montado-split__heading{font-family:var(--wp--preset--font-family--serif);font-size:clamp(2rem,3.8vw,3rem);font-weight:300;line-height:1.1;color:var(--wp--preset--color--ink);margin:0 0 1rem;letter-spacing:-0.01em;}
.montado-split__accent{width:36px;height:1px;background:var(--wp--preset--color--amber);margin:0 0 1.4rem;}
.montado-split__body{font-family:var(--wp--preset--font-family--sans);font-size:clamp(0.92rem,1vw,1rem);font-weight:300;line-height:1.8;color:var(--wp--preset--color--ink-muted);margin:0 0 1.75rem;max-width:420px;}
.montado-split__link{display:inline-flex;align-items:center;gap:0.75rem;font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--micro);font-weight:600;letter-spacing:0.14em;text-transform:uppercase;color:var(--wp--preset--color--ink);text-decoration:none;}
.montado-split__link::after{content:"";width:34px;height:1px;background:var(--wp--preset--color--amber);transition:width 0.3s var(--wp--custom--motion--ease-out-expo,ease);}
.montado-split__link:hover::after{width:52px;}
.montado-strip{width:100vw;max-width:100vw;position:relative;left:50%;transform:translateX(-50%);background:var(--wp--preset--color--ink);color:var(--wp--preset--color--surface);text-align:center;padding:1.15rem 1.5rem;font-family:var(--wp--preset--font-family--sans);font-size:var(--wp--preset--font-size--small);font-weight:300;letter-spacing:0.06em;}
.montado-strip span{color:var(--wp--preset--color--peach);margin:0 0.6rem;}
@media(max-width:767px){.montado-split__row,.montado-split__row--reverse{flex-direction:column;}.montado-split__image{flex:0 0 260px;height:260px;}.montado-split__content{padding:clamp(2rem,6vw,2.5rem);}.montado-split__body{max-width:none;}}
</style>

<section class="montado-split" aria-label="<?php esc_attr_e( 'Cork floors and cork walls', 'natrul' ); ?>">

	<!-- Floors row: image left, text right -->
	<div class="montado-split__row">
		<div class="montado-split__image montado-split__image--floors"<?php echo $floors_img ? ' style="background-image:url(\'' . esc_url( $floors_img ) . '\');"' : ''; ?>></div>
		<div class="montado-split__content">
			<span class="montado-split__eyebrow"><?php echo esc_html( natrul_option( 'natrul_home_split_floors_eyebrow', 'Floors' ) ); ?></span>
			<h2 class="montado-split__heading"><?php echo esc_html( natrul_option( 'natrul_home_split_floors_heading', 'Cork Flooring' ) ); ?></h2>
			<div class="montado-split__accent" aria-hidden="true"></div>
			<p class="montado-split__body"><?php echo esc_html( natrul_option( 'natrul_home_split_floors_body', 'Natural cork has a warmth and character that is difficult to imitate. Soft and comfortable underfoot, naturally quiet and made for everyday living, our floors bring together the beauty of cork with finishes designed for modern homes.' ) ); ?></p>
			<a class="montado-split__link" href="<?php echo esc_url( natrul_option( 'natrul_home_split_floors_url', '/product-category/cork-flooring/' ) ); ?>"><?php echo esc_html( natrul_option( 'natrul_home_split_floors_link', 'See the floors' ) ); ?></a>
		</div>
	</div>

	<!-- Walls row: text left, image right -->
	<div class="montado-split__row montado-split__row--reverse">
		<div class="montado-split__image montado-split__image--walls"<?php echo $walls_img ? ' style="background-image:url(\'' . esc_url( $walls_img ) . '\');"' : ''; ?>></div>
		<div class="montado-split__content">
			<span class="montado-split__eyebrow"><?php echo esc_html( natrul_option( 'natrul_home_split_walls_eyebrow', 'Walls' ) ); ?></span>
			<h2 class="montado-split__heading"><?php echo esc_html( natrul_option( 'natrul_home_split_walls_heading', 'Cork Walls' ) ); ?></h2>
			<div class="montado-split__accent" aria-hidden="true"></div>
			<p class="montado-split__body"><?php echo esc_html( natrul_option( 'natrul_home_split_walls_body', 'A different way to bring natural material into a room. Cork wall tiles add warmth, texture and depth while helping to soften sound. From subtle natural finishes to more distinctive designs, each surface celebrates the character of cork in its own way.' ) ); ?></p>
			<a class="montado-split__link" href="<?php echo esc_url( natrul_option( 'natrul_home_split_walls_url', '/product-category/wallcoverings/' ) ); ?>"><?php echo esc_html( natrul_option( 'natrul_home_split_walls_link', 'See the walls' ) ); ?></a>
		</div>
	</div>

</section>
<p class="montado-strip"><?php echo esc_html( natrul_option( 'natrul_home_split_strip_1', 'Free UK samples' ) ); ?><span aria-hidden="true">&middot;</span><?php echo esc_html( natrul_option( 'natrul_home_split_strip_2', 'Made in Portugal' ) ); ?><span aria-hidden="true">&middot;</span><?php echo esc_html( natrul_option( 'natrul_home_split_strip_3', 'Floors and walls by Granorte' ) ); ?></p>
