<?php
/**
 * Template Name: Warranty
 * Template Post Type: page
 *
 * Montado Warranty — plain-English explanation of the Granorte guarantee.
 *
 * @package natrul
 */

defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
	<style>
	.natrul-legal-page {
		background: #faf8f4;
		min-height: 100vh;
	}
	.natrul-legal__hero {
		background: #1a1610;
		padding: clamp(5rem, 12vw, 9rem) clamp(1.5rem, 5vw, 3rem) clamp(3rem, 6vw, 5rem);
		position: relative;
		overflow: hidden;
	}
	.natrul-legal__hero::after {
		content: '';
		position: absolute;
		bottom: 0; left: 50%;
		transform: translateX(-50%);
		width: 180%; height: 60%;
		background: radial-gradient(ellipse at bottom, rgba(146,116,58,0.15) 0%, transparent 70%);
		pointer-events: none;
	}
	.natrul-legal__hero-inner {
		max-width: 760px;
		margin: 0 auto;
		position: relative; z-index: 1;
	}
	.natrul-legal__eyebrow {
		font-family: 'Jost', sans-serif;
		font-size: 11px;
		letter-spacing: 0.22em;
		text-transform: uppercase;
		color: #92743a;
		margin-bottom: 1.25rem;
	}
	.natrul-legal__hero h1 {
		font-family: 'Cormorant Garamond', Georgia, serif;
		font-size: clamp(2.4rem, 5vw, 3.8rem);
		font-weight: 300;
		color: #faf8f4;
		line-height: 1.1;
		margin: 0 0 1.5rem;
	}
	.natrul-legal__hero-meta {
		font-family: 'Jost', sans-serif;
		font-size: 13px;
		color: rgba(250,248,244,0.45);
		letter-spacing: 0.04em;
	}
	.natrul-legal__body {
		max-width: 760px;
		margin: 0 auto;
		padding: clamp(3rem, 7vw, 6rem) clamp(1.5rem, 5vw, 3rem);
	}
	.natrul-legal__body h2 {
		font-family: 'Cormorant Garamond', Georgia, serif;
		font-size: clamp(1.4rem, 2.5vw, 1.9rem);
		font-weight: 300;
		color: #1a1610;
		margin: 3rem 0 1rem;
		padding-top: 2rem;
		border-top: 1px solid rgba(26,22,16,0.1);
	}
	.natrul-legal__body h2:first-child {
		margin-top: 0;
		padding-top: 0;
		border-top: none;
	}
	.natrul-legal__body p {
		font-family: 'Jost', sans-serif;
		font-size: 15px;
		line-height: 1.8;
		color: #4a3f30;
		margin-bottom: 1.2rem;
	}
	.natrul-legal__body ul,
	.natrul-legal__body ol {
		font-family: 'Jost', sans-serif;
		font-size: 15px;
		line-height: 1.8;
		color: #4a3f30;
		margin: 0 0 1.2rem 1.5rem;
	}
	.natrul-legal__body li {
		margin-bottom: 0.5rem;
	}
	.natrul-legal__body a {
		color: #92743a;
		text-decoration: none;
	}
	.natrul-legal__body a:hover {
		text-decoration: underline;
	}
	.natrul-legal__body strong {
		font-weight: 500;
		color: #1a1610;
	}
	.natrul-legal__contact-block {
		background: #1a1610;
		padding: 2rem 2.5rem;
		margin: 3rem 0;
	}
	.natrul-legal__contact-block p {
		color: rgba(250,248,244,0.75);
		margin-bottom: 0.5rem;
	}
	.natrul-legal__contact-block p:last-child {
		margin-bottom: 0;
	}
	.natrul-legal__contact-block a {
		color: #92743a;
	}
	</style>
</head>
<body <?php body_class( 'natrul-legal-page' ); ?>>
<?php wp_body_open(); ?>
<?php block_template_part( 'header' ); ?>

<main id="main">

	<div class="natrul-legal__hero">
		<div class="natrul-legal__hero-inner">
			<p class="natrul-legal__eyebrow">Guarantee</p>
			<h1>What the warranty covers.</h1>
			<p class="natrul-legal__hero-meta">Warranty varies by product range and use.</p>
		</div>
	</div>

	<div class="natrul-legal__body">

		<h2>Warranty by range</h2>
		<p>Montado sells Granorte cork floors and wall tiles. Warranty periods vary by range, construction and intended use, so this page explains the headline terms and points you back to the product page for the exact figure.</p>
		<ul>
			<li><strong>Naturals floating</strong> &mdash; 15 years residential, 5 years commercial</li>
			<li><strong>Naturals Fix</strong> &mdash; 15 years residential, 5 years commercial</li>
			<li><strong>Designtrend</strong> &mdash; 10 years residential, 5 years commercial</li>
			<li><strong>Walltrend</strong> &mdash; <!-- TODO add exact Walltrend warranty from granorte-spec-reference.md; do not show a year figure until confirmed -->see the product page and technical data sheet</li>
		</ul>

		<h2>What "wear" means</h2>
		<p>The guarantee covers <strong>wear-through</strong> &mdash; the point where the protective wear layer has worn away completely (100% wear) across roughly <strong>10% or more of the floor area</strong>, under normal domestic or commercial use. This is a structural failure of the surface, not cosmetic marking.</p>
		<p>It does not cover normal signs of a floor being lived on or worked on. Specifically excluded:</p>
		<ul>
			<li><strong>Gloss reduction.</strong> All varnished floors dull slightly with use and foot traffic over time. This is expected wear, not a defect.</li>
			<li><strong>Micro-scratches.</strong> Fine surface scratches from grit, footwear, and daily use are normal and are not covered.</li>
			<li><strong>Indentation from furniture or heels</strong> where felt pads or appropriate protection were not used.</li>
		</ul>
		<p>In short: the guarantee protects you against the floor failing structurally, not against it looking like it has been walked on for a decade.</p>

		<h2>What can void the guarantee</h2>
		<p>The guarantee is tied to the floor being installed and used correctly. It can be voided by:</p>
		<ul>
			<li><strong>Incorrect installation</strong> &mdash; not following Granorte's laying instructions, including acclimatisation, expansion gaps, and subfloor preparation.</li>
			<li><strong>Missing or incorrect moisture barrier</strong> on floating floors laid over concrete, where one is required.</li>
			<li><strong>Installation in an excluded space</strong> &mdash; see Wet areas, below.</li>
			<li><strong>Failure to maintain the floor</strong> as described in Granorte's Care and Maintenance guidance.</li>
		</ul>
		<p>This is exactly why we ask questions before you order, rather than after something has gone wrong.</p>

		<h2>Wet areas are excluded</h2>
		<p>Floating cork floors are not suitable for bathrooms, wet rooms, saunas or spaces with standing water or persistent damp. Glue down cork tiles and wall tiles have their own installation requirements and should only be used in moisture sensitive areas where the exact Granorte guide confirms suitability and the required sealing method is followed.</p>

		<h2>Making a claim</h2>
		<p>If you believe your floor has failed within its warranty period, contact us with photographs and your order details. Straightforward cases are usually resolved directly with us. Where the cause of the issue is not clear-cut, Granorte may need to inspect the floor or request further evidence before a claim is confirmed.</p>

		<h2>Any questions</h2>
		<div class="natrul-legal__contact-block">
			<p><strong style="color:#faf8f4;">Not sure whether something is covered?</strong></p>
			<p>Ask us before you order, or before you make a claim. We would rather give you an honest answer up front than let you find out the hard way.</p>
			<!-- TODO Montado contact details: email left as working Natrul address until Montado email is live -->
			<p><a href="mailto:hello@natrul.co.uk">hello@natrul.co.uk</a></p>
		</div>

	</div>

</main>

<?php block_template_part( 'footer' ); ?>
<?php wp_footer(); ?>
</body>
</html>
