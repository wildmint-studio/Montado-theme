<?php
/**
 * Email Footer — Natrul
 *
 * @package natrul
 */
defined( 'ABSPATH' ) || exit;

// TODO Montado social accounts: links left as working Natrul accounts until Montado accounts are live
$instagram     = 'https://www.instagram.com/natrul_official';
$facebook      = 'https://www.facebook.com/natrulofficial';
$apple_podcast = 'https://podcasts.apple.com/gb/podcast/the-natrul-podcast/id1814542017';
$spotify       = 'https://open.spotify.com/show/4FzPeWLbQ3GrEWMRuvjlSE';
$youtube       = get_option( 'natrul_co_youtube_url', '' );
$tiktok        = get_option( 'natrul_co_tiktok_url', '' );
?>

			</div>
		</td>
	</tr>

	<!-- Divider -->
	<tr>
		<td style="padding:48px 0 32px;">
			<div style="height:1px; background:#1a1610; opacity:0.1; width:100%;"></div>
		</td>
	</tr>

	<!-- Sign off -->
	<tr>
		<td style="padding:0 0 28px;">
			<p style="font-family:'Georgia',Georgia,serif; font-size:15px; font-style:italic; color:#1a1610; margin:0; line-height:1.6;">
				The Montado Team
			</p>
			<p style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:12px; color:#7a6a50; margin:6px 0 0; letter-spacing:0.04em;">
				Cork floors and wall tiles by Granorte, made in Portugal.
			</p>
		</td>
	</tr>

	<!-- Social + Podcast -->
	<tr>
		<td style="padding:0 0 20px;">
			<table border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td style="padding:0 24px 0 0;">
						<a href="<?php echo esc_url( $instagram ); ?>" target="_blank"
							style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:0.1em; text-transform:uppercase; color:#7a6a50; text-decoration:none;">Instagram</a>
					</td>
					<td style="padding:0 24px 0 0;">
						<a href="<?php echo esc_url( $facebook ); ?>" target="_blank"
							style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:0.1em; text-transform:uppercase; color:#7a6a50; text-decoration:none;">Facebook</a>
					</td>
					<?php if ( $youtube ) : ?>
					<td style="padding:0 24px 0 0;">
						<a href="<?php echo esc_url( $youtube ); ?>" target="_blank"
							style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:0.1em; text-transform:uppercase; color:#7a6a50; text-decoration:none;">YouTube</a>
					</td>
					<?php endif; ?>
					<?php if ( $tiktok ) : ?>
					<td style="padding:0 24px 0 0;">
						<a href="<?php echo esc_url( $tiktok ); ?>" target="_blank"
							style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:0.1em; text-transform:uppercase; color:#7a6a50; text-decoration:none;">TikTok</a>
					</td>
					<?php endif; ?>
				</tr>
			</table>
		</td>
	</tr>

	<!-- Podcast -->
	<?php if ( false ) : // TODO Montado podcast — hidden until a real Montado podcast (The Montado Journal) is live ?>
	<tr>
		<td style="padding:0 0 0;">
			<p style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; color:#7a6a50; margin:0 0 6px; letter-spacing:0.04em;">
				Listen to The Montado Journal —
			</p>
			<table border="0" cellpadding="0" cellspacing="0">
				<tr>
					<td style="padding:0 16px 0 0;">
						<a href="<?php echo esc_url( $apple_podcast ); ?>" target="_blank"
							style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:0.1em; text-transform:uppercase; color:#92743a; text-decoration:none;">Apple Podcasts</a>
					</td>
					<td>
						<a href="<?php echo esc_url( $spotify ); ?>" target="_blank"
							style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:0.1em; text-transform:uppercase; color:#92743a; text-decoration:none;">Spotify</a>
					</td>
				</tr>
			</table>
		</td>
	</tr>
	<?php endif; ?>

	<!-- Legal -->
	<tr>
		<td style="padding:28px 0 0;">
			<p style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; color:#b0a090; line-height:1.7; margin:0;">
				<?php echo wp_kses_post( apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ) ) ); ?>
			</p>
		</td>
	</tr>

</table>
</td></tr>
</table>
</div>

</body>
</html>
