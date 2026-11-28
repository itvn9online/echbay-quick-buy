<?php
defined( 'ABSPATH' ) || exit;

$chat_url = isset( $options['chat_url'] ) ? trim( (string) $options['chat_url'] ) : '';
$has_chat = '' !== $chat_url;
$product_id = $product->get_id();
?>
<div class="eqb-sticky-bar" id="eqb-sticky-bar" role="navigation" aria-label="<?php esc_attr_e( 'Thanh mua nhanh', 'echbay-quick-buy' ); ?>">
	<div class="eqb-sticky-bar__inner">
		<div class="eqb-sticky-bar__actions<?php echo $has_chat ? '' : ' eqb-sticky-bar__actions--no-chat'; ?>">
			<?php if ( $has_chat ) : ?>
				<a class="eqb-sticky-bar__btn eqb-sticky-bar__btn--chat"
					href="<?php echo esc_url( $chat_url ); ?>"
					target="_blank"
					rel="noopener noreferrer">
					<span class="eqb-sticky-bar__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
							<path d="M8.5 14.5c-2.8 0-5-1.8-5-4.2S5.7 6 8.5 6c2.1 0 3.9 1 4.6 2.4"/>
							<path d="M15.5 18.5c2.8 0 5-1.7 5-4s-2.2-4-5-4c-2.8 0-5 1.7-5 4 0 1.1.5 2.1 1.4 2.8L11 19.5l2.2-1.2c.7.1 1.5.2 2.3.2z"/>
						</svg>
					</span>
					<span class="eqb-sticky-bar__label"><?php esc_html_e( 'Chat ngay', 'echbay-quick-buy' ); ?></span>
				</a>
			<?php endif; ?>

			<button type="button"
				class="eqb-sticky-bar__btn eqb-sticky-bar__btn--cart"
				data-eqb-sticky-cart>
				<span class="eqb-sticky-bar__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="9" cy="20" r="1.2" fill="currentColor" stroke="none"/>
						<circle cx="17" cy="20" r="1.2" fill="currentColor" stroke="none"/>
						<path d="M3 4h2l2.2 11h10.3l1.8-7.5H7.2"/>
						<path d="M12 8v5M9.5 10.5h5"/>
					</svg>
				</span>
				<span class="eqb-sticky-bar__label"><?php esc_html_e( 'Thêm vào Giỏ hàng', 'echbay-quick-buy' ); ?></span>
			</button>
		</div>

		<button type="button"
			class="eqb-sticky-bar__btn eqb-sticky-bar__btn--buy"
			data-eqb-quick-buy
			data-product-id="<?php echo esc_attr( (string) $product_id ); ?>">
			<span class="eqb-sticky-bar__buy-text"><?php esc_html_e( 'Mua ngay', 'echbay-quick-buy' ); ?></span>
		</button>
	</div>
</div>
