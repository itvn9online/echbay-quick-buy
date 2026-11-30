<?php
/**
 * Plugin settings.
 */

defined( 'ABSPATH' ) || exit;

class EQB_Settings {

	const OPTION_KEY = 'echbay_quickbuy_options';

	public static function init() {
		if ( is_admin() ) {
			add_action( 'admin_menu', array( __CLASS__, 'add_menu' ) );
			add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
			add_action( 'admin_init', array( __CLASS__, 'handle_flush_cache' ) );
			add_filter( 'plugin_action_links_' . EQB_BASENAME, array( __CLASS__, 'add_plugin_action_links' ) );
		}
	}

	public static function add_plugin_action_links( $links ) {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'options-general.php?page=echbay-quick-buy' ) ),
			esc_html__( 'Cài đặt', 'echbay-quick-buy' )
		);

		array_unshift( $links, $settings_link );

		return $links;
	}

	public static function defaults() {
		return array(
			'enable'            => '1',
			'button_title'      => 'MUA NGAY',
			'button_subtitle'   => 'Gọi điện xác nhận và giao hàng tận nơi',
			'popup_prefix'      => 'ĐẶT MUA',
			'phone_notice'      => 'Bạn vui lòng nhập đúng số điện thoại để chúng tôi sẽ gọi xác nhận đơn hàng trước khi giao hàng. Xin cảm ơn!',
			'success_message'   => 'Đặt hàng thành công! Mã đơn: %order_id%',
			'error_message'     => 'Đặt hàng thất bại, vui lòng thử lại.',
			'sticky_bar'        => '1',
			'chat_url'          => '',
			'chat_label'        => 'Chat ngay',
			'cart_label'        => 'Thêm vào Giỏ hàng',
			'color_buy'         => '',
			'color_sticky'      => '',
			'text_buy'          => 'light',
			'text_sticky'       => 'light',
			'redirect_thankyou' => '1',
			'checkout_vn_form'  => '1',
			'address_optional'  => '1',
			'cancel_no_address' => '1',
			'email_optional'    => '1',
			'debug_order_note'  => '0',
			'captcha_provider'  => 'off',
			'recaptcha_site_key'   => '',
			'recaptcha_secret_key' => '',
			'recaptcha_v3_site_key'   => '',
			'recaptcha_v3_secret_key' => '',
			'recaptcha_v3_score'      => '0.5',
			'turnstile_site_key'   => '',
			'turnstile_secret_key' => '',
		);
	}

	public static function get_all() {
		$stored = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}
		return array_merge( self::defaults(), $stored );
	}

	public static function get( $key, $default = '' ) {
		$options = self::get_all();
		return isset( $options[ $key ] ) ? $options[ $key ] : $default;
	}

	public static function is_enabled() {
		return '1' === (string) self::get( 'enable', '1' );
	}

	public static function is_sticky_bar_enabled() {
		return '1' === (string) self::get( 'sticky_bar', '1' );
	}

	/**
	 * Default hardcoded colors (CSS fallbacks).
	 *
	 * @return array{buy:string,buy_end:string,sticky:string}
	 */
	public static function default_colors() {
		return array(
			'buy'     => '#ff9800',
			'buy_end' => '#f57c00',
			'sticky'  => '#009688',
		);
	}

	/**
	 * @param string $value Raw color input.
	 * @return string Sanitized hex or empty string.
	 */
	public static function sanitize_color( $value ) {
		$value = trim( (string) $value );
		if ( '' === $value ) {
			return '';
		}
		if ( '#' !== $value[0] ) {
			$value = '#' . $value;
		}
		$sanitized = sanitize_hex_color( $value );
		return $sanitized ? $sanitized : '';
	}

	/**
	 * @param string $value light|dark.
	 * @return string
	 */
	public static function sanitize_text_mode( $value ) {
		$value = sanitize_text_field( (string) $value );
		return in_array( $value, array( 'light', 'dark' ), true ) ? $value : 'light';
	}

	/**
	 * Resolve Light/Dark text mode to hex for CSS.
	 *
	 * @param string $mode light|dark.
	 * @return string
	 */
	public static function text_mode_color( $mode ) {
		return 'dark' === self::sanitize_text_mode( $mode ) ? '#212121' : '#ffffff';
	}

	public static function is_address_optional() {
		return '1' === (string) self::get( 'address_optional', '1' );
	}

	public static function is_cancel_no_address_enabled() {
		return '1' === (string) self::get( 'cancel_no_address', '1' );
	}

	public static function is_email_optional() {
		return '1' === (string) self::get( 'email_optional', '1' );
	}

	public static function add_menu() {
		add_options_page(
			__( 'Echbay Quick Buy', 'echbay-quick-buy' ),
			__( 'Echbay Quick Buy', 'echbay-quick-buy' ),
			'manage_options',
			'echbay-quick-buy',
			array( __CLASS__, 'render_page' )
		);
	}

	public static function register_settings() {
		register_setting(
			'eqb_options_group',
			self::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
			)
		);
	}

	public static function sanitize( $input ) {
		if ( ! is_array( $input ) ) {
			return self::get_all();
		}

		$out     = self::get_all();
		$texts   = array( 'button_title', 'button_subtitle', 'popup_prefix', 'phone_notice', 'success_message', 'error_message', 'chat_label', 'cart_label' );
		$checks  = array( 'enable', 'sticky_bar', 'redirect_thankyou', 'checkout_vn_form', 'address_optional', 'cancel_no_address', 'email_optional', 'debug_order_note' );

		foreach ( $checks as $key ) {
			$out[ $key ] = ! empty( $input[ $key ] ) ? '1' : '0';
		}

		foreach ( $texts as $key ) {
			if ( isset( $input[ $key ] ) ) {
				$out[ $key ] = sanitize_text_field( wp_unslash( $input[ $key ] ) );
			}
		}

		if ( isset( $input['chat_url'] ) ) {
			$out['chat_url'] = esc_url_raw( wp_unslash( $input['chat_url'] ) );
		}

		$out['color_buy']    = isset( $input['color_buy'] ) ? self::sanitize_color( wp_unslash( $input['color_buy'] ) ) : '';
		$out['color_sticky'] = isset( $input['color_sticky'] ) ? self::sanitize_color( wp_unslash( $input['color_sticky'] ) ) : '';
		$out['text_buy']     = isset( $input['text_buy'] ) ? self::sanitize_text_mode( wp_unslash( $input['text_buy'] ) ) : 'light';
		$out['text_sticky']  = isset( $input['text_sticky'] ) ? self::sanitize_text_mode( wp_unslash( $input['text_sticky'] ) ) : 'light';

		if ( isset( $input['phone_notice'] ) ) {
			$out['phone_notice'] = sanitize_textarea_field( wp_unslash( $input['phone_notice'] ) );
		}
		if ( isset( $input['success_message'] ) ) {
			$out['success_message'] = sanitize_textarea_field( wp_unslash( $input['success_message'] ) );
		}
		if ( isset( $input['error_message'] ) ) {
			$out['error_message'] = sanitize_textarea_field( wp_unslash( $input['error_message'] ) );
		}

		$provider = isset( $input['captcha_provider'] ) ? sanitize_text_field( wp_unslash( $input['captcha_provider'] ) ) : EQB_Captcha::PROVIDER_OFF;
		if ( ! in_array( $provider, EQB_Captcha::get_providers(), true ) ) {
			$provider = EQB_Captcha::PROVIDER_OFF;
		}
		$out['captcha_provider'] = $provider;

		$captcha_keys = array(
			'recaptcha_site_key',
			'recaptcha_secret_key',
			'recaptcha_v3_site_key',
			'recaptcha_v3_secret_key',
			'turnstile_site_key',
			'turnstile_secret_key',
		);
		foreach ( $captcha_keys as $key ) {
			if ( isset( $input[ $key ] ) ) {
				$out[ $key ] = sanitize_text_field( wp_unslash( $input[ $key ] ) );
			}
		}

		if ( isset( $input['recaptcha_v3_score'] ) ) {
			$score = (float) wp_unslash( $input['recaptcha_v3_score'] );
			if ( $score < 0.0 ) {
				$score = 0.0;
			}
			if ( $score > 1.0 ) {
				$score = 1.0;
			}
			$out['recaptcha_v3_score'] = (string) $score;
		}

		return $out;
	}

	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$options       = self::get_all();
		$address_ready = EQB_Install::is_installed();
		include EQB_PATH . 'templates/admin-settings.php';
	}

	public static function handle_flush_cache() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( empty( $_GET['eqb_flush_cache'] ) || empty( $_GET['_wpnonce'] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'eqb_flush_cache' ) ) {
			return;
		}

		EQB_Address::flush_cache();

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'             => 'echbay-quick-buy',
					'eqb_cache_flushed' => '1',
				),
				admin_url( 'options-general.php' )
			)
		);
		exit;
	}
}
