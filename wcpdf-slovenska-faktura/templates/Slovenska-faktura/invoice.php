<?php
// Adapted from WP Overnight's Simple invoice template, version 4.9.1 (GPL-3.0-or-later).
// Last modified 2026-12-10 to display the stored VAT total for incomplete breakdowns.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
require_once dirname( __DIR__, 2 ) . '/vat-summary.php';
$vat           = \WCPDF_Slovenska_Faktura\get_vat_summary( $this->order );
$shipping_rows = $this->order->get_items( 'shipping' );
$total_vat     = (float) $this->order->get_total_tax();
?>

<?php do_action( 'wpo_wcpdf_before_document', $this->get_type(), $this->order ); ?>

<table class="head container">
	<tr>
		<td class="header">
			<?php if ( $this->has_header_logo() ) : ?>
				<?php do_action( 'wpo_wcpdf_before_shop_logo', $this->get_type(), $this->order ); ?>
				<?php $this->header_logo(); ?>
				<?php do_action( 'wpo_wcpdf_after_shop_logo', $this->get_type(), $this->order ); ?>
			<?php else : ?>
				<?php $this->title(); ?>
			<?php endif; ?>
		</td>
		<td class="shop-info">
			<?php do_action( 'wpo_wcpdf_before_shop_name', $this->get_type(), $this->order ); ?>
			<div class="shop-name"><h3><?php $this->shop_name(); ?></h3></div>
			<?php do_action( 'wpo_wcpdf_after_shop_name', $this->get_type(), $this->order ); ?>
			<?php do_action( 'wpo_wcpdf_before_shop_address', $this->get_type(), $this->order ); ?>
			<div class="shop-address"><?php $this->shop_address(); ?></div>
			<?php do_action( 'wpo_wcpdf_after_shop_address', $this->get_type(), $this->order ); ?>
			<?php do_action( 'wpo_wcpdf_before_shop_phone_number', $this->get_type(), $this->order ); ?>
			<?php if ( ! empty( $this->get_shop_phone_number() ) ) : ?>
				<div class="shop-phone-number"><?php $this->shop_phone_number(); ?></div>
			<?php endif; ?>
			<?php do_action( 'wpo_wcpdf_after_shop_phone_number', $this->get_type(), $this->order ); ?>
			<?php if ( ! empty( $this->get_shop_email_address() ) ) : ?>
				<div class="shop-email-address"><?php $this->shop_email_address(); ?></div>
			<?php endif; ?>
			<?php do_action( 'wpo_wcpdf_after_shop_email_address', $this->get_type(), $this->order ); ?>
		</td>
	</tr>
</table>

<?php do_action( 'wpo_wcpdf_before_document_label', $this->get_type(), $this->order ); ?>

<?php if ( $this->has_header_logo() ) : ?>
	<h1 class="document-type-label"><?php $this->title(); ?></h1>
<?php endif; ?>

<?php do_action( 'wpo_wcpdf_after_document_label', $this->get_type(), $this->order ); ?>

<table class="order-data-addresses">
	<tr>
		<td class="address billing-address">
			<?php do_action( 'wpo_wcpdf_before_billing_address', $this->get_type(), $this->order ); ?>
			<p><?php $this->billing_address(); ?></p>
			<?php do_action( 'wpo_wcpdf_after_billing_address', $this->get_type(), $this->order ); ?>
			<?php if ( isset( $this->settings['display_email'] ) ) : ?>
				<div class="billing-email"><?php $this->billing_email(); ?></div>
			<?php endif; ?>
			<?php if ( isset( $this->settings['display_phone'] ) ) : ?>
				<div class="billing-phone"><?php $this->billing_phone(); ?></div>
			<?php endif; ?>
		</td>
		<td class="address shipping-address">
			<?php if ( $this->show_shipping_address() ) : ?>
				<h3><?php $this->shipping_address_title(); ?></h3>
				<?php do_action( 'wpo_wcpdf_before_shipping_address', $this->get_type(), $this->order ); ?>
				<p><?php $this->shipping_address(); ?></p>
				<?php do_action( 'wpo_wcpdf_after_shipping_address', $this->get_type(), $this->order ); ?>
				<?php if ( isset( $this->settings['display_phone'] ) ) : ?>
					<div class="shipping-phone"><?php $this->shipping_phone(); ?></div>
				<?php endif; ?>
			<?php endif; ?>
		</td>
		<td class="order-data">
			<table>
				<?php do_action( 'wpo_wcpdf_before_order_data', $this->get_type(), $this->order ); ?>
				<?php if ( isset( $this->settings['display_number'] ) ) : ?>
					<tr class="invoice-number">
						<th><?php $this->number_title(); ?></th>
						<td><?php $this->number( $this->get_type() ); ?></td>
					</tr>
				<?php endif; ?>
				<?php if ( isset( $this->settings['display_date'] ) ) : ?>
					<tr class="invoice-date">
						<th><?php $this->date_title(); ?></th>
						<td><?php $this->date( $this->get_type() ); ?></td>
					</tr>
				<?php endif; ?>
				<?php if ( $this->show_due_date() ) : ?>
					<tr class="due-date">
						<th><?php $this->due_date_title(); ?></th>
						<td><?php $this->due_date(); ?></td>
					</tr>
				<?php endif; ?>
				<tr class="order-number">
					<th><?php $this->order_number_title(); ?></th>
					<td><?php $this->order_number(); ?></td>
				</tr>
				<tr class="order-date">
					<th><?php $this->order_date_title(); ?></th>
					<td><?php $this->order_date(); ?></td>
				</tr>
				<?php if ( $this->get_payment_method() ) : ?>
					<tr class="payment-method">
						<th><?php $this->payment_method_title(); ?></th>
						<td><?php $this->payment_method(); ?></td>
					</tr>
				<?php endif; ?>
				<?php do_action( 'wpo_wcpdf_after_order_data', $this->get_type(), $this->order ); ?>
			</table>
		</td>
	</tr>
</table>

<?php do_action( 'wpo_wcpdf_before_order_details', $this->get_type(), $this->order ); ?>

<table class="order-details sk-invoice-items">
	<thead>
		<tr>
			<?php foreach ( wpo_wcpdf_get_simple_template_default_table_headers( $this ) as $column_class => $column_title ) : ?>
				<?php if ( 'price' === $column_class ) : ?>
					<th class="sk-unit-net">Jedn. cena bez DPH</th>
					<th class="sk-item-rate">Sadzba DPH</th>
					<?php $column_title = 'Cena s DPH'; ?>
				<?php endif; ?>
				<th class="<?php echo esc_attr( $column_class ); ?>"><?php echo esc_html( $column_title ); ?></th>
			<?php endforeach; ?>
		</tr>
	</thead>
	<tbody>
		<?php foreach ( $this->get_order_items() as $item_id => $item ) : ?>
			<tr class="<?php echo esc_html( $item['row_class'] ); ?>">
				<td class="product">
					<p class="item-name"><?php echo esc_html( $item['name'] ); ?></p>
					<?php do_action( 'wpo_wcpdf_before_item_meta', $this->get_type(), $item, $this->order ); ?>
					<div class="item-meta">
						<?php if ( ! empty( $item['sku'] ) ) : ?>
							<p class="sku"><span class="label"><?php $this->sku_title(); ?></span> <?php echo esc_attr( $item['sku'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $item['weight'] ) ) : ?>
							<p class="weight"><span class="label"><?php $this->weight_title(); ?></span> <?php echo esc_attr( $item['weight'] ); ?><?php echo esc_attr( get_option( 'woocommerce_weight_unit' ) ); ?></p>
						<?php endif; ?>
						<!-- ul.wc-item-meta -->
						<?php if ( ! empty( $item['meta'] ) ) : ?>
							<?php echo wp_kses_post( $item['meta'] ); ?>
						<?php endif; ?>
						<!-- / ul.wc-item-meta -->
					</div>
					<?php do_action( 'wpo_wcpdf_after_item_meta', $this->get_type(), $item, $this->order ); ?>
				</td>
				<td class="quantity"><?php echo esc_html( $item['quantity'] ); ?></td>
				<td class="sk-unit-net"><?php echo wp_kses_post( $item['ex_single_price'] ); ?></td>
				<td class="sk-item-rate"><?php echo esc_html( $vat['item_rates'][ $item_id ] ?? '—' ); ?></td>
				<td class="price"><?php echo wp_kses_post( $item['price'] ); ?></td>
			</tr>
		<?php endforeach; ?>
		<?php foreach ( $shipping_rows as $item_id => $shipping ) : ?>
			<?php $shipping_net = (float) $shipping->get_total(); ?>
			<tr class="sk-shipping-item">
				<td class="product"><?php echo esc_html( $shipping->get_name() ? 'Doprava - ' . $shipping->get_name() : 'Doprava' ); ?></td>
				<td class="quantity">1</td>
				<td class="sk-unit-net"><?php echo wp_kses_post( $this->format_price( $shipping_net ) ); ?></td>
				<td class="sk-item-rate"><?php echo esc_html( $vat['item_rates'][ $item_id ] ?? '—' ); ?></td>
				<td class="price"><?php echo wp_kses_post( $this->format_price( $shipping_net + (float) $shipping->get_total_tax() ) ); ?></td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>

<?php
// Keep adjustments from the WooCommerce totals, alongside the item and VAT tables.
$totals = $this->get_woocommerce_totals();
unset( $totals['cart_subtotal'], $totals['order_total'], $totals['tax'], $totals['payment_method'] );
foreach ( array_keys( $this->order->get_tax_totals() ) as $tax_code ) {
	unset( $totals[ sanitize_title( $tax_code ) ] );
}
if ( $shipping_rows ) {
	unset( $totals['shipping'] );
}
if ( isset( $totals['discount'] ) ) {
	$totals['discount']['value'] = $this->format_price( -$this->order->get_total_discount( false ) );
}
foreach ( $this->get_order_fees( 'incl' ) as $fee_id => $fee ) {
	if ( isset( $totals[ 'fee_' . $fee_id ] ) ) {
		$totals[ 'fee_' . $fee_id ]['value'] = $fee['value'];
	}
}
?>

<table class="notes-totals sk-invoice-totals">
	<tbody>
		<tr class="no-borders">
			<td class="no-borders notes-cell">
				<?php do_action( 'wpo_wcpdf_before_document_notes', $this->get_type(), $this->order ); ?>
				<?php if ( $this->get_document_notes() ) : ?>
					<div class="document-notes">
						<h3><?php $this->notes_title(); ?></h3>
						<?php $this->document_notes(); ?>
					</div>
				<?php endif; ?>
				<?php do_action( 'wpo_wcpdf_after_document_notes', $this->get_type(), $this->order ); ?>
				<?php do_action( 'wpo_wcpdf_before_customer_notes', $this->get_type(), $this->order ); ?>
				<?php if ( $this->get_shipping_notes() ) : ?>
					<div class="customer-notes">
						<h3><?php $this->customer_notes_title(); ?></h3>
						<?php $this->shipping_notes(); ?>
					</div>
				<?php endif; ?>
				<?php do_action( 'wpo_wcpdf_after_customer_notes', $this->get_type(), $this->order ); ?>
			</td>
			<td class="no-borders totals-cell">
				<table class="sk-tax-summary">
					<colgroup>
						<col class="sk-rate-column">
						<col class="sk-base-column">
						<col class="sk-tax-column">
					</colgroup>
					<tbody>
						<?php foreach ( $totals as $key => $total ) : ?>
							<tr class="<?php echo esc_attr( $key ); ?>">
								<th scope="row" colspan="2"><?php echo esc_html( $total['label'] ); ?></th>
								<td class="sk-summary-amount"><?php echo wp_kses_post( $total['value'] ); ?></td>
							</tr>
						<?php endforeach; ?>
						<?php if ( $vat['rows'] ) : ?>
							<tr class="sk-tax-header">
								<th scope="col">Sadzba DPH</th>
								<th scope="col" class="sk-summary-amount">Základ dane</th>
								<th scope="col" class="sk-summary-amount">DPH</th>
							</tr>
							<?php foreach ( $vat['rows'] as $row ) : ?>
								<tr>
									<td><?php echo esc_html( $row['label'] ); ?></td>
									<td class="sk-summary-amount"><?php echo null === $row['base'] ? '—' : wp_kses_post( $this->format_price( $row['base'] ) ); ?></td>
									<td class="sk-summary-amount"><?php echo wp_kses_post( $this->format_price( $row['tax'] ) ); ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
						<?php if ( count( $vat['rows'] ) > 1 || ( $vat['has_missing_tax'] && 0.0 !== $total_vat ) ) : ?>
							<tr class="sk-total-vat">
								<th scope="row" colspan="2">DPH spolu</th>
								<td class="sk-summary-amount"><?php echo wp_kses_post( $this->format_price( $total_vat ) ); ?></td>
							</tr>
						<?php endif; ?>
						<tr class="sk-summary-gap" aria-hidden="true"><td colspan="3"></td></tr>
						<tr class="sk-grand-total">
							<th scope="row" colspan="2"><?php echo $vat['rows'] || 0.0 !== $total_vat ? 'Celkom s DPH' : 'Celkom'; ?></th>
							<td class="sk-summary-amount"><?php echo wp_kses_post( $this->format_price( $this->order->get_total() ) ); ?></td>
						</tr>
					</tbody>
				</table>
				<?php if ( $vat['has_missing_tax'] ) : ?>
					<p class="sk-tax-note">Rozpis DPH je neúplný. Skontrolujte daňové údaje objednávky.</p>
				<?php endif; ?>
			</td>
		</tr>
	</tbody>
</table>

<?php do_action( 'wpo_wcpdf_after_order_details', $this->get_type(), $this->order ); ?>

<div class="bottom-spacer"></div>

<?php if ( $this->get_footer() ) : ?>
	<htmlpagefooter name="docFooter"><!-- required for mPDF engine -->
		<div id="footer">
			<!-- hook available: wpo_wcpdf_before_footer -->
			<?php $this->footer(); ?>
			<!-- hook available: wpo_wcpdf_after_footer -->
		</div>
	</htmlpagefooter><!-- required for mPDF engine -->
<?php endif; ?>

<?php do_action( 'wpo_wcpdf_after_document', $this->get_type(), $this->order ); ?>
