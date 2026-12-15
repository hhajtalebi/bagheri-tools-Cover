<?php
/**
 * Site header.
 *
 * @package Bagheri_Tools
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="theme-color" content="#0f172a">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="bt-skip-link" href="#bt-content"><?php esc_html_e( 'رفتن به محتوای اصلی', 'bagheri-tools' ); ?></a>

<div id="page" class="bt-site">

	<?php
	get_template_part( 'template-parts/header/topbar' );
	get_template_part( 'template-parts/header/main-header' );
	get_template_part( 'template-parts/header/nav' );
	get_template_part( 'template-parts/header/mobile-nav' );
	?>

	<main id="bt-content" class="bt-site-main">
