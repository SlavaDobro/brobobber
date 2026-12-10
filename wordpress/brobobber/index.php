<?php
/**
 * Every page of the site: what to show is decided in inc/render.php.
 *
 * @package Brobobber
 */

defined( 'ABSPATH' ) || exit;

$bb_page = bb_render_page();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#131313">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="bb-app" style="display:contents"><?php echo $bb_page['html']; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered by the templates, every value is escaped there. ?></div>
<script type="application/json" id="bb-data"><?php echo wp_json_encode( $bb_page['data'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
<?php wp_footer(); ?>
</body>
</html>
