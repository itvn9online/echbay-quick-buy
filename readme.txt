=== Echbay Quick Buy ===
Contributors: echbay
Tags: woocommerce, quick buy, mua nhanh, cod
Requires at least: 6.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 1.1.27
License: GPLv2 or later

Nút Mua ngay trên trang sản phẩm WooCommerce — popup đặt hàng nhanh qua AJAX.

== Description ==

Phase 2: biến thể, địa chỉ 2 cấp (Tỉnh → Phường/Xã), chọn payment gateway, form đầy đủ.

== Installation ==

Upload thư mục vào wp-content/plugins/ và kích hoạt. Cần WooCommerce. Bảng địa chỉ import tự động lúc activate.

== Changelog ==

= 1.1.27 =
* Cài đặt màu: thêm chế độ chữ Light | Dark cho nút Mua ngay và vùng Chat/Giỏ (tương phản khi đổi nền sáng).
* Sticky bar: nhãn Mua ngay dùng chung Dòng 1 nút; thêm tùy chỉnh nhãn Chat ngay và Thêm vào Giỏ hàng.

= 1.1.26 =
* Hạ z-index sticky bar (99990 → 998) để tránh đè UI theme/plugin khác.

= 1.1.25 =
* Sửa CSS: background transparent chỉ áp dụng Chat/Giỏ, không đè gradient nút Mua ngay trên sticky bar.

= 1.1.24 =
* Màu vùng Chat/Giỏ: ưu tiên --eqb-color-sticky → --primary-color (theme) → #009688.
* Gộp CSS màu nền nút Mua ngay (nút chính + sticky bar).

= 1.1.23 =
* Đồng bộ màu nền nút Mua ngay trên thanh cố định với nút Mua ngay chính (gradient #ff9800 → #f57c00).
* Cài đặt: tùy chọn màu nút Mua ngay và màu vùng Chat/Giỏ — để trống dùng màu CSS mặc định.

= 1.1.22 =
* Thêm thanh hành động cố định dưới trang sản phẩm (Chat ngay / Thêm vào giỏ / Mua ngay), max-width 555px, căn giữa — dùng chung mobile và desktop.
* Cài đặt: bật/tắt thanh (mặc định bật) và URL Chat ngay (ẩn nút nếu để trống).

= 1.1.21 =
* Mobile: đặt font-size 16px cho input/select/textarea trong popup để iOS Safari không tự zoom khi focus.

= 1.1.20 =
* Sửa lỗi cập nhật tự động từ GitHub: đổi tên thư mục zip thiếu trailing slash khiến WordPress báo incompatible_archive_no_plugins.

= 1.1.19 =
* Tối ưu giao diện mobile popup Mua ngay (≤588px): nút đặt hàng cố định đáy màn hình, Tỉnh/Thành và Phường/Xã cùng một hàng 50/50, thu nhỏ ảnh sản phẩm, thêm khoảng trống cho checkbox đồng ý.

= 1.1.18 =
* Tích hợp CAPTCHA chống spam trên form Mua ngay: Google reCAPTCHA v2 (Checkbox), reCAPTCHA v3 (vô hình, cấu hình ngưỡng score), Cloudflare Turnstile.
* Trang Cài đặt: chọn nhà cung cấp CAPTCHA, nhập Site Key / Secret Key kèm hướng dẫn; nút Hiện/Ẩn cho Secret Key.
* Khi bật CAPTCHA, checkbox đồng ý Điều khoản mặc định được tick; xác minh token phía server trước khi tạo đơn.
* Tương thích WordPress 7.0.

= 1.1.17 =
* Sửa lỗi checkout: Tỉnh/Thành phố (billing_state) không được chọn dù đã có eqb_ma_tinh trong localStorage — do danh sách tỉnh/SelectWoo của WooCommerce chưa kịp load khi script khôi phục địa chỉ chạy.
* Thêm retry tự động, đồng bộ SelectWoo sau khi set giá trị, và lắng nghe sự kiện country_to_state_changed.

= 1.1.16 =
* Tùy chọn không bắt buộc billing_address_1 và billing_email (checkout + popup Mua ngay).

= 1.1.15 =
* Cập nhật plugin tự động từ GitHub Releases (itvn9online/echbay-quick-buy).

= 1.1.2 =
* New update

= 1.1.0 =
* Phase 2: biến thể, địa chỉ cache PHP, payment gateway

= 1.0.0 =
* Phase 1 MVP
