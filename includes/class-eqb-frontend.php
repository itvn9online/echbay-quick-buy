<?php
/**
 * Frontend: button, assets, popup shell.
 */

defined( 'ABSPATH' ) || exit;

class EQB_Frontend {

	public static function init() {
		if ( ! EQB_Settings::is_enabled() ) {
			return;
		}

		add_action( 'woocommerce_after_add_to_cart_form', array( __CLASS__, 'render_button' ), 15 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
		add_action( 'wp_footer', array( __CLASS__, 'render_popup_shell' ) );
		add_action( 'wp_footer', array( __CLASS__, 'render_sticky_bar' ), 20 );
	}

	public static function body_class( $classes ) {
		if ( EQB_Settings::is_sticky_bar_enabled() && self::get_eligible_product() ) {
			$classes[] = 'eqb-has-sticky-bar';
		}
		return $classes;
	}

	/**
	 * Whether the current product can show Quick Buy UI.
	 *
	 * @return WC_Product|null
	 */
	private static function get_eligible_product() {
		if ( ! is_product() ) {
			return null;
		}

		global $product;
		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			$product = wc_get_product( get_queried_object_id() );
		}

		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			return null;
		}

		if ( ! $product->is_purchasable() || ! $product->is_in_stock() ) {
			return null;
		}

		if ( ! $product->is_type( 'simple' ) && ! $product->is_type( 'variable' ) ) {
			return null;
		}

		return $product;
	}

	public static function render_button() {
		$product = self::get_eligible_product();
		if ( ! $product ) {
			return;
		}

		$options = EQB_Settings::get_all();
		include EQB_PATH . 'templates/button.php';
	}

	public static function render_sticky_bar() {
		if ( ! EQB_Settings::is_sticky_bar_enabled() ) {
			return;
		}

		$product = self::get_eligible_product();
		if ( ! $product ) {
			return;
		}

		$options = EQB_Settings::get_all();
		include EQB_PATH . 'templates/sticky-bar.php';
	}

	/**
	 * Inject CSS custom properties when admin set custom colors / text mode.
	 */
	private static function enqueue_color_overrides() {
		$vars = array();

		$color_buy = EQB_Settings::sanitize_color( EQB_Settings::get( 'color_buy', '' ) );
		if ( $color_buy ) {
			$vars[] = '--eqb-color-buy:' . $color_buy;
			$vars[] = '--eqb-color-buy-end:' . $color_buy;
		}

		$color_sticky = EQB_Settings::sanitize_color( EQB_Settings::get( 'color_sticky', '' ) );
		if ( $color_sticky ) {
			$vars[] = '--eqb-color-sticky:' . $color_sticky;
		}

		$text_buy = EQB_Settings::sanitize_text_mode( EQB_Settings::get( 'text_buy', 'light' ) );
		if ( 'dark' === $text_buy ) {
			$vars[] = '--eqb-text-buy:' . EQB_Settings::text_mode_color( $text_buy );
		}

		$text_sticky = EQB_Settings::sanitize_text_mode( EQB_Settings::get( 'text_sticky', 'light' ) );
		if ( 'dark' === $text_sticky ) {
			$vars[] = '--eqb-text-sticky:' . EQB_Settings::text_mode_color( $text_sticky );
		}

		if ( empty( $vars ) ) {
			return;
		}

		wp_add_inline_style( 'eqb-quick-buy', ':root{' . implode( ';', $vars ) . ';}' );
	}

	public static function enqueue_assets() {
		if ( ! is_product() ) {
			return;
		}

		global $product;
		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			$product = wc_get_product( get_queried_object_id() );
		}

		wp_enqueue_style(
			'eqb-quick-buy',
			EQB_URL . 'assets/css/quick-buy.css',
			array(),
			EQB_VERSION
		);

		self::enqueue_color_overrides();

		$deps = array( 'jquery' );
		if ( $product && is_a( $product, 'WC_Product' ) && $product->is_type( 'variable' ) ) {
			wp_enqueue_script( 'wc-add-to-cart-variation' );
			$deps[] = 'wc-add-to-cart-variation';
		}

		EQB_Captcha::enqueue_scripts();

		$captcha_deps = array();
		if ( EQB_Captcha::is_enabled() ) {
			$provider = EQB_Captcha::get_provider();
			if ( EQB_Captcha::PROVIDER_RECAPTCHA === $provider ) {
				$captcha_deps[] = 'google-recaptcha';
			} elseif ( EQB_Captcha::PROVIDER_RECAPTCHA_V3 === $provider ) {
				$captcha_deps[] = 'google-recaptcha-v3';
			} elseif ( EQB_Captcha::PROVIDER_TURNSTILE === $provider ) {
				$captcha_deps[] = 'cloudflare-turnstile';
			}
		}

		wp_enqueue_script(
			'eqb-quick-buy',
			EQB_URL . 'assets/js/quick-buy.js',
			array_merge( $deps, $captcha_deps ),
			EQB_VERSION,
			true
		);

		wp_localize_script(
			'eqb-quick-buy',
			'eqb_vars',
			array(
				'ajax_url'   => admin_url( 'admin-ajax.php' ),
				'nonce'      => wp_create_nonce( 'eqb_quick_buy' ),
				'debug_note'       => '1' === EQB_Settings::get( 'debug_order_note', '0' ) ? '1' : '0',
				'address_optional' => EQB_Settings::is_address_optional() ? '1' : '0',
				'email_optional'   => EQB_Settings::is_email_optional() ? '1' : '0',
				'captcha'          => EQB_Captcha::get_frontend_config(),
				'i18n'       => array(
					'loading'       => __( 'Đang tải...', 'echbay-quick-buy' ),
					'loadingWards'  => __( 'Đang tải phường/xã...', 'echbay-quick-buy' ),
					'submitting'    => __( 'Đang xử lý...', 'echbay-quick-buy' ),
					'error'         => EQB_Settings::get( 'error_message' ),
					'required'      => __( 'Vui lòng điền đầy đủ thông tin bắt buộc.', 'echbay-quick-buy' ),
					'selectWard'    => __( 'Phường/Xã *', 'echbay-quick-buy' ),
					'selectVariant' => __( 'Vui lòng chọn phân loại sản phẩm.', 'echbay-quick-buy' ),
					'consentRequired' => __( 'Vui lòng đồng ý với Điều khoản & Điều kiện trước khi đặt hàng.', 'echbay-quick-buy' ),
					'captchaRequired' => __( 'Vui lòng hoàn thành xác minh CAPTCHA trước khi đặt hàng.', 'echbay-quick-buy' ),
					'recaptchaV3Notice' => __( 'Trang web được bảo vệ bởi reCAPTCHA. Áp dụng Chính sách bảo mật và Điều khoản dịch vụ của Google.', 'echbay-quick-buy' ),
				),
			)
		);
	}

	public static function render_popup_shell() {
		if ( ! is_product() ) {
			return;
		}
		?>
		<div id="eqb-overlay" class="eqb-overlay eqb-hidden" aria-hidden="true">
			<div class="eqb-popup-wrap" role="dialog" aria-modal="true" aria-labelledby="eqb-popup-title">
				<div class="eqb-popup-loading eqb-hidden">
					<span class="eqb-spinner"></span>
					<span><?php esc_html_e( 'Đang tải...', 'echbay-quick-buy' ); ?></span>
				</div>
				<div id="eqb-popup-content"></div>
			</div>
		</div>
		<?php
	}
}
