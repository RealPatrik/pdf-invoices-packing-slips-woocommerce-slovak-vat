<?php
/**
 * Plugin Name: Slovenská PDF faktúra pre WooCommerce
 * Description: Šablóna faktúry s jednotkovou cenou bez DPH a rekapituláciou DPH podľa sadzieb pre PDF Invoices & Packing Slips.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce, woocommerce-pdf-invoices-packing-slips
 * License: GPL-3.0-or-later
 */

namespace WCPDF_Slovenska_Faktura;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'wpo_wcpdf_template_paths', static function ( array $paths ): array {
	$paths['slovenska-faktura'] = __DIR__ . '/templates/';
	return $paths;
} );

add_action( 'wpo_wcpdf_custom_styles', static function ( string $type, $document ): void {
	$template_path = __DIR__ . '/templates/Slovenska-faktura';
	if ( 'invoice' === $type && wp_normalize_path( $document->get_template_path() ) === wp_normalize_path( $template_path ) ) {
		readfile( $template_path . '/invoice.css' );
	}
}, 10, 2 );
