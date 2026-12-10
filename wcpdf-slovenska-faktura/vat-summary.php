<?php

namespace WCPDF_Slovenska_Faktura;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Group saved WooCommerce tax amounts and net line totals by the rate applied to the order.
 */
function get_vat_summary( \WC_Order $order ): array {
	$rates_by_id     = array();
	$rows            = array();
	$item_rates      = array();
	$has_missing_tax = false;

	foreach ( $order->get_items( 'tax' ) as $tax_item ) {
		$rate_id = $tax_item->get_rate_id( 'edit' );
		$tax     = (float) $tax_item->get_tax_total( 'edit' ) + (float) $tax_item->get_shipping_tax_total( 'edit' );
		$percent = is_callable( array( $tax_item, 'get_rate_percent' ) ) ? $tax_item->get_rate_percent( 'edit' ) : null;

		if ( is_numeric( $percent ) && ( (float) $percent > 0 || ( (float) $percent === 0.0 && 0.0 === $tax ) ) ) {
			$key   = wc_format_decimal( $percent, false, true );
			$label = wc_format_localized_decimal( $key ) . ' %';
		} else {
			$key   = 'unknown-' . $rate_id;
			$label = 'Neurčená sadzba';
			$has_missing_tax = true;
		}

		$rates_by_id[ $rate_id ] = $key;
		if ( ! isset( $rows[ $key ] ) ) {
			$rows[ $key ] = array(
				'label'        => $label,
				'base'         => 0.0,
				'tax'          => 0.0,
				'has_base'     => false,
				'base_unknown' => false,
			);
		}
		$rows[ $key ]['tax'] += $tax;
	}

	foreach ( $order->get_items( array( 'line_item', 'shipping', 'fee' ) ) as $item ) {
		$taxes    = $item->get_taxes( 'edit' );
		// Subtotal data preserves the rate for items fully discounted by a coupon.
		$tax_ids  = array_keys(
			array_filter( $taxes['total'] ?? array(), 'is_numeric' )
			+ array_filter( $taxes['subtotal'] ?? array(), 'is_numeric' )
		);
		$keys     = array();
		foreach ( $tax_ids as $id ) {
			if ( isset( $rates_by_id[ $id ] ) ) {
				$keys[] = $rates_by_id[ $id ];
			}
		}

		$labels = array();
		foreach ( $keys as $key ) {
			$labels[] = $rows[ $key ]['label'];
		}
		$missing_rate = count( $tax_ids ) !== count( $keys ) || ( empty( $tax_ids ) && 0.0 !== (float) $item->get_total_tax( 'edit' ) );
		if ( $missing_rate ) {
			$labels[]        = 'Neurčená sadzba';
			$has_missing_tax = true;
		}
		if ( $labels ) {
			$item_rates[ $item->get_id() ] = implode( ', ', array_unique( $labels ) );
		}

		if ( 1 !== count( $tax_ids ) ) {
			// WooCommerce stores one net total per line. Several rate IDs do not identify separate bases.
			foreach ( $keys as $key ) {
				$rows[ $key ]['base_unknown'] = true;
			}
			continue;
		}

		if ( $keys ) {
			$key   = $keys[0];
			$total = (float) $item->get_total( 'edit' );
			$rows[ $key ]['has_base'] = true;
			$rows[ $key ]['base'] += $total;
		}
	}

	foreach ( $rows as &$row ) {
		if ( $row['base_unknown'] || ! $row['has_base'] ) {
			$row['base']     = null;
			$has_missing_tax = true;
		}
	}
	unset( $row );

	// Imported orders may retain a tax total without a complete breakdown.
	$decimals     = wc_get_price_decimals();
	$recorded_tax = array_sum( array_column( $rows, 'tax' ) );
	if ( wc_format_decimal( $recorded_tax, $decimals ) !== wc_format_decimal( $order->get_total_tax( 'edit' ), $decimals ) ) {
		$has_missing_tax = true;
	}

	return array(
		'rows'            => $rows,
		'item_rates'      => $item_rates,
		'has_missing_tax' => $has_missing_tax,
	);
}
