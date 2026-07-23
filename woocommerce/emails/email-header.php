<?php
/**
 * Email Header — Natrul
 * Letterhead. No box. No dark panel.
 *
 * @package natrul
 */
defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<title><?php echo esc_html( get_bloginfo( 'name' ) ); ?></title>
</head>
<body style="background:#faf8f4; margin:0; padding:0;">

<div style="background:#faf8f4; width:100%; padding:0; margin:0;">
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background:#faf8f4;">
<tr><td align="center" style="padding:40px 20px;">
<table border="0" cellpadding="0" cellspacing="0" width="560" style="background:#faf8f4; max-width:560px;">

	<!-- Letterhead -->
	<tr>
		<td style="background:#faf8f4; padding:0 0 48px 0;">
			<table border="0" cellpadding="0" cellspacing="0" width="100%">
				<tr>
					<td style="padding:0;">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" style="text-decoration:none; display:block;">
							<!-- TODO Montado brand asset: replace logo image with Montado logo when available -->
							<img src="https://natrul.co.uk/wp-content/uploads/2026/04/Natrul-Logo-Revamp-Final-400px.png"
								alt="Montado"
								width="90"
								style="display:block; width:90px; height:auto; border:0;"
							/>
						</a>
					</td>
					<td align="right" style="vertical-align:bottom;">
						<!-- TODO Montado contact details: update domain wordmark when the Montado domain is live -->
						<span style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:0.12em; text-transform:uppercase; color:#7a6a50;">natrul.co.uk</span>
					</td>
				</tr>
				<tr>
					<td colspan="2" style="padding-top:24px;">
						<div style="height:1px; background:#92743a; opacity:0.4; width:100%;"></div>
					</td>
				</tr>
			</table>
		</td>
	</tr>

	<!-- Body opens -->
	<tr>
		<td style="background:#faf8f4; padding:0;">
			<div style="color:#1a1610; font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:15px; line-height:1.8;">
