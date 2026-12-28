<?php
/**
 * Ancient Indian Stories — Direct Razorpay Donation Engine & Checkout Modal
 * Collects Royal Patronage donations directly on ancientindianstories.com (Game & About pages)
 * with server-side Razorpay Order creation, HMAC-SHA256 signature verification, and lazy-loaded Checkout.js (0 CLS).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve Razorpay configuration securely (wp-config constants -> env -> WP options -> gitignored local file).
 * Never exposes key_secret to frontend output.
 */
function ais_get_razorpay_config() {
	static $cached = null;
	if ( null !== $cached ) {
		return $cached;
	}

	$cfg = array(
		'account_email' => 'sales@techcognia.com',
		'key_id'        => '',
		'key_secret'    => '',
	);

	// 1. Gitignored local secrets file (base fallback on deployed server)
	$local_file = __DIR__ . '/razorpay-secrets.local.php';
	if ( file_exists( $local_file ) && is_readable( $local_file ) ) {
		$loaded = include $local_file;
		if ( is_array( $loaded ) ) {
			if ( ! empty( $loaded['account_email'] ) ) {
				$cfg['account_email'] = sanitize_email( $loaded['account_email'] );
			}
			if ( ! empty( $loaded['key_id'] ) ) {
				$cfg['key_id'] = trim( (string) $loaded['key_id'] );
			}
			if ( ! empty( $loaded['key_secret'] ) ) {
				$cfg['key_secret'] = trim( (string) $loaded['key_secret'] );
			}
		}
	}

	// 2. WordPress options override (if configured in WP Admin)
	$opt_id  = trim( (string) get_option( 'ais_razorpay_key_id', '' ) );
	$opt_sec = trim( (string) get_option( 'ais_razorpay_key_secret', '' ) );
	$opt_eml = sanitize_email( (string) get_option( 'ais_razorpay_account_email', '' ) );
	if ( $opt_id && $opt_sec ) {
		$cfg['key_id']     = $opt_id;
		$cfg['key_secret'] = $opt_sec;
	}
	if ( $opt_eml ) {
		$cfg['account_email'] = $opt_eml;
	}

	// 3. Environment variables override
	$env_id  = getenv( 'RAZORPAY_KEY_ID' );
	$env_sec = getenv( 'RAZORPAY_KEY_SECRET' );
	$env_eml = getenv( 'RAZORPAY_ACCOUNT_EMAIL' );
	if ( $env_id && $env_sec ) {
		$cfg['key_id']     = trim( (string) $env_id );
		$cfg['key_secret'] = trim( (string) $env_sec );
	}
	if ( $env_eml ) {
		$cfg['account_email'] = sanitize_email( (string) $env_eml );
	}

	// 4. wp-config.php constants override (highest precedence)
	if ( defined( 'AIS_RAZORPAY_KEY_ID' ) && defined( 'AIS_RAZORPAY_KEY_SECRET' ) ) {
		$cfg['key_id']     = trim( (string) AIS_RAZORPAY_KEY_ID );
		$cfg['key_secret'] = trim( (string) AIS_RAZORPAY_KEY_SECRET );
	} elseif ( defined( 'RAZORPAY_KEY_ID' ) && defined( 'RAZORPAY_KEY_SECRET' ) ) {
		$cfg['key_id']     = trim( (string) RAZORPAY_KEY_ID );
		$cfg['key_secret'] = trim( (string) RAZORPAY_KEY_SECRET );
	}
	if ( defined( 'AIS_RAZORPAY_ACCOUNT_EMAIL' ) ) {
		$cfg['account_email'] = sanitize_email( (string) AIS_RAZORPAY_ACCOUNT_EMAIL );
	} elseif ( defined( 'RAZORPAY_ACCOUNT_EMAIL' ) ) {
		$cfg['account_email'] = sanitize_email( (string) RAZORPAY_ACCOUNT_EMAIL );
	}

	$cached = $cfg;
	return $cached;
}

/**
 * Register REST API endpoints for Direct Razorpay Donations
 */
add_action( 'rest_api_init', function() {
	register_rest_route( 'ais/v1', '/donate/create-order', array(
		'methods'             => 'POST',
		'callback'            => 'ais_rest_donate_create_order',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( 'ais/v1', '/donate/verify', array(
		'methods'             => 'POST',
		'callback'            => 'ais_rest_donate_verify_payment',
		'permission_callback' => '__return_true',
	) );
} );

/**
 * POST /wp-json/ais/v1/donate/create-order
 */
function ais_rest_donate_create_order( WP_REST_Request $request ) {
	$params = $request->get_json_params();
	if ( ! is_array( $params ) ) {
		$params = $request->get_params();
	}

	// Honeypot check
	if ( ! empty( $params['website_hp'] ) ) {
		return new WP_REST_Response( array(
			'success' => false,
			'message' => 'Invalid request.',
		), 400 );
	}

	// Per-IP rate limiting (max 20 order attempts per 10 minutes)
	$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key = 'ais_don_rl_' . md5( $ip );
	$hits     = intval( get_transient( $rate_key ) );
	if ( $hits >= 20 ) {
		return new WP_REST_Response( array(
			'success' => false,
			'message' => 'Too many payment attempts. Please wait a few minutes and try again.',
		), 429 );
	}
	set_transient( $rate_key, $hits + 1, 10 * MINUTE_IN_SECONDS );

	$cfg = ais_get_razorpay_config();
	if ( empty( $cfg['key_id'] ) || empty( $cfg['key_secret'] ) ) {
		return new WP_REST_Response( array(
			'success' => false,
			'message' => 'Payment gateway is temporarily unavailable. Please contact sales@techcognia.com.',
		), 503 );
	}

	$raw_amount = isset( $params['amount_usd'] ) ? floatval( $params['amount_usd'] ) : 0;
	$amount_usd = round( $raw_amount, 2 );
	if ( $amount_usd < 1 || $amount_usd > 10000 ) {
		return new WP_REST_Response( array(
			'success' => false,
			'message' => 'Please enter a valid donation amount between $1 and $10,000 USD.',
		), 400 );
	}

	$amount_subunits = intval( round( $amount_usd * 100 ) );
	$donor_name      = isset( $params['donor_name'] ) ? substr( sanitize_text_field( (string) $params['donor_name'] ), 0, 120 ) : '';
	$donor_email     = isset( $params['donor_email'] ) ? sanitize_email( (string) $params['donor_email'] ) : '';
	$note            = isset( $params['note'] ) ? substr( sanitize_textarea_field( (string) $params['note'] ), 0, 450 ) : '';
	$source          = isset( $params['source'] ) ? sanitize_key( (string) $params['source'] ) : 'website';

	$receipt_id = 'ais_don_' . gmdate( 'YmdHis' ) . '_' . wp_rand( 1000, 9999 );
	$payload    = array(
		'amount'   => $amount_subunits,
		'currency' => 'USD',
		'receipt'  => $receipt_id,
		'notes'    => array(
			'site'        => 'ancientindianstories.com',
			'source_page' => $source,
			'donor_name'  => $donor_name ? $donor_name : 'Anonymous Patron',
			'donor_email' => $donor_email,
			'patron_note' => $note,
		),
	);

	$response = wp_remote_post( 'https://api.razorpay.com/v1/orders', array(
		'timeout' => 15,
		'headers' => array(
			'Authorization' => 'Basic ' . base64_encode( $cfg['key_id'] . ':' . $cfg['key_secret'] ),
			'Content-Type'  => 'application/json',
		),
		'body'    => wp_json_encode( $payload ),
	) );

	if ( is_wp_error( $response ) ) {
		return new WP_REST_Response( array(
			'success' => false,
			'message' => 'Could not reach Razorpay payment gateway. Please try again in a moment.',
		), 502 );
	}

	$code = intval( wp_remote_retrieve_response_code( $response ) );
	$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );

	if ( $code < 200 || $code >= 300 || empty( $body['id'] ) ) {
		$err_msg = isset( $body['error']['description'] ) ? sanitize_text_field( (string) $body['error']['description'] ) : 'Unable to initialize donation order.';
		return new WP_REST_Response( array(
			'success' => false,
			'message' => $err_msg,
		), 502 );
	}

	return new WP_REST_Response( array(
		'success'     => true,
		'key_id'      => $cfg['key_id'],
		'order_id'    => sanitize_text_field( (string) $body['id'] ),
		'amount'      => intval( $body['amount'] ),
		'amount_usd'  => $amount_usd,
		'currency'    => sanitize_text_field( (string) ( $body['currency'] ?? 'USD' ) ),
		'receipt'     => $receipt_id,
		'name'        => 'Ancient Indian Stories',
		'description' => 'Royal Patronage — Ancient Indian Stories & Kingdoms of Jambudvipa',
	), 200 );
}

/**
 * POST /wp-json/ais/v1/donate/verify
 * Verifies Razorpay HMAC-SHA256 payment signature server-side and records the patronage.
 */
function ais_rest_donate_verify_payment( WP_REST_Request $request ) {
	$params = $request->get_json_params();
	if ( ! is_array( $params ) ) {
		$params = $request->get_params();
	}

	$order_id   = isset( $params['razorpay_order_id'] ) ? sanitize_text_field( (string) $params['razorpay_order_id'] ) : '';
	$payment_id = isset( $params['razorpay_payment_id'] ) ? sanitize_text_field( (string) $params['razorpay_payment_id'] ) : '';
	$signature  = isset( $params['razorpay_signature'] ) ? sanitize_text_field( (string) $params['razorpay_signature'] ) : '';

	if ( ! $order_id || ! $payment_id || ! $signature ) {
		return new WP_REST_Response( array(
			'success' => false,
			'message' => 'Missing Razorpay verification parameters.',
		), 400 );
	}

	$cfg = ais_get_razorpay_config();
	if ( empty( $cfg['key_secret'] ) ) {
		return new WP_REST_Response( array(
			'success' => false,
			'message' => 'Payment verification configuration unavailable.',
		), 503 );
	}

	// Server-side HMAC-SHA256 signature verification
	$expected = hash_hmac( 'sha256', $order_id . '|' . $payment_id, $cfg['key_secret'] );
	if ( ! hash_equals( $expected, $signature ) ) {
		return new WP_REST_Response( array(
			'success' => false,
			'message' => 'Payment signature verification failed. If your card was charged, contact sales@techcognia.com with Payment ID ' . $payment_id . '.',
		), 400 );
	}

	$amount_usd  = isset( $params['amount_usd'] ) ? round( floatval( $params['amount_usd'] ), 2 ) : 0;
	$currency    = 'USD';
	$donor_name  = isset( $params['donor_name'] ) ? substr( sanitize_text_field( (string) $params['donor_name'] ), 0, 120 ) : '';
	$donor_email = isset( $params['donor_email'] ) ? sanitize_email( (string) $params['donor_email'] ) : '';
	$note        = isset( $params['note'] ) ? substr( sanitize_textarea_field( (string) $params['note'] ), 0, 450 ) : '';
	$source      = isset( $params['source'] ) ? sanitize_key( (string) $params['source'] ) : 'website';
	$method      = '';

	// Best-effort live fetch of payment record from Razorpay for exact settled amount & method
	if ( ! empty( $cfg['key_id'] ) ) {
		$fetch = wp_remote_get( 'https://api.razorpay.com/v1/payments/' . rawurlencode( $payment_id ), array(
			'timeout' => 10,
			'headers' => array(
				'Authorization' => 'Basic ' . base64_encode( $cfg['key_id'] . ':' . $cfg['key_secret'] ),
			),
		) );
		if ( ! is_wp_error( $fetch ) && intval( wp_remote_retrieve_response_code( $fetch ) ) === 200 ) {
			$pdata = json_decode( (string) wp_remote_retrieve_body( $fetch ), true );
			if ( is_array( $pdata ) ) {
				if ( ! empty( $pdata['amount'] ) ) {
					$amount_usd = round( intval( $pdata['amount'] ) / 100, 2 );
				}
				if ( ! empty( $pdata['currency'] ) ) {
					$currency = sanitize_text_field( (string) $pdata['currency'] );
				}
				if ( ! empty( $pdata['email'] ) && empty( $donor_email ) ) {
					$donor_email = sanitize_email( (string) $pdata['email'] );
				}
				if ( ! empty( $pdata['method'] ) ) {
					$method = sanitize_text_field( (string) $pdata['method'] );
				}
			}
		}
	}

	$verified_at = gmdate( 'Y-m-d H:i:s' ) . ' UTC';
	$entry       = array(
		'payment_id'  => $payment_id,
		'order_id'    => $order_id,
		'amount'      => $amount_usd,
		'currency'    => $currency,
		'method'      => $method,
		'donor_name'  => $donor_name ? $donor_name : 'Anonymous Patron',
		'donor_email' => $donor_email,
		'note'        => $note,
		'source'      => $source,
		'verified_at' => $verified_at,
	);

	// Persist verified donation log (keep latest 500 entries, prevent duplicates)
	$log = get_option( 'ais_verified_donations', array() );
	if ( ! is_array( $log ) ) {
		$log = array();
	}
	$already = false;
	foreach ( $log as $existing ) {
		if ( isset( $existing['payment_id'] ) && $existing['payment_id'] === $payment_id ) {
			$already = true;
			break;
		}
	}
	if ( ! $already ) {
		array_unshift( $log, $entry );
		$log = array_slice( $log, 0, 500 );
		update_option( 'ais_verified_donations', $log, false );

		// Notify account email
		$notify_to = ! empty( $cfg['account_email'] ) ? $cfg['account_email'] : 'sales@techcognia.com';
		$subject   = sprintf( '[Ancient Indian Stories] New Royal Patronage: $%s %s (%s)', number_format( $amount_usd, 2 ), $currency, $entry['donor_name'] );
		$mail_body = "A new Royal Patronage donation was verified via Razorpay on ancientindianstories.com.\n\n"
			. "Amount: $" . number_format( $amount_usd, 2 ) . " {$currency}\n"
			. "Payment ID: {$payment_id}\n"
			. "Order ID: {$order_id}\n"
			. "Method: " . ( $method ? $method : 'Razorpay' ) . "\n"
			. "Patron Name: {$entry['donor_name']}\n"
			. "Patron Email: " . ( $donor_email ? $donor_email : 'Not provided' ) . "\n"
			. "Source Page: {$source}\n"
			. "Verified At: {$verified_at}\n\n"
			. "Patron Note:\n" . ( $note ? $note : '(None)' ) . "\n";
		@wp_mail( $notify_to, $subject, $mail_body );

		// Optional thank-you receipt to donor if email provided
		if ( $donor_email && is_email( $donor_email ) ) {
			$donor_subj = 'Thank You for Supporting Ancient Indian Stories (Receipt ' . $payment_id . ')';
			$donor_body = "Namaste " . ( $donor_name ? $donor_name : 'Royal Patron' ) . ",\n\n"
				. "Thank you for your generous patronage of $" . number_format( $amount_usd, 2 ) . " {$currency} to Ancient Indian Stories & Kingdoms of Jambudvipa.\n\n"
				. "Verified Receipt Details:\n"
				. "- Payment ID: {$payment_id}\n"
				. "- Order ID: {$order_id}\n"
				. "- Date: {$verified_at}\n"
				. "- Processed by: TechCognia (OPC) Private Limited (Razorpay)\n\n"
				. "Your support directly keeps our chronicles, interactive genealogy mind map, sacred atlas, and multiplayer servers fast and open to readers and strategists worldwide.\n\n"
				. "With gratitude,\nAncient Indian Stories\nhttps://ancientindianstories.com/\n";
			@wp_mail( $donor_email, $donor_subj, $donor_body );
		}
	}

	return new WP_REST_Response( array(
		'success'      => true,
		'payment_id'   => $payment_id,
		'order_id'     => $order_id,
		'amount_usd'   => $amount_usd,
		'currency'     => $currency,
		'verified_at'  => $verified_at,
		'message'      => 'Thank you! Your Royal Patronage contribution has been verified.',
	), 200 );
}

/**
 * Output the reusable, zero-CLS Direct Razorpay Checkout Modal & Lazy Script
 * Triggered by any element with [data-ais-donate-open] (and optional data-ais-donate-amount="5").
 */
function ais_render_razorpay_donate_modal( $source = 'website' ) {
	$create_url = rest_url( 'ais/v1/donate/create-order' );
	$verify_url = rest_url( 'ais/v1/donate/verify' );
	$logo_url   = function_exists( 'ais_get_official_logo_url' ) ? ais_get_official_logo_url() : home_url( '/wp-content/uploads/2022/11/cropped-20221119_145455_0000-1.jpg' );
	?>
	<style id="ais-donate-modal-css">
		.ais-don-backdrop {
			position: fixed;
			inset: 0;
			z-index: 999999;
			background: rgba(4, 6, 12, 0.78);
			-webkit-backdrop-filter: blur(10px);
			backdrop-filter: blur(10px);
			display: none;
			align-items: center;
			justify-content: center;
			padding: 18px;
		}
		.ais-don-backdrop.is-open {
			display: flex;
		}
		.ais-don-dialog {
			position: relative;
			width: 100%;
			max-width: 480px;
			max-height: 92vh;
			overflow-y: auto;
			background: #0b101d;
			border: 1px solid rgba(246, 216, 137, 0.28);
			border-top: 2px solid #eab84b;
			border-radius: 14px;
			padding: 28px 26px 24px;
			color: #e6dfd1;
			box-shadow: 0 32px 72px rgba(0, 0, 0, 0.85);
			font-family: var(--bp-font-sans, 'Plus Jakarta Sans', system-ui, sans-serif);
		}
		.ais-don-head {
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 12px;
			margin-bottom: 18px;
		}
		.ais-don-kicker {
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.14em;
			color: #eab84b;
			margin-bottom: 4px;
		}
		.ais-don-title {
			font-family: var(--bp-font-display, 'Cinzel', Georgia, serif);
			font-size: 21px;
			font-weight: 800;
			color: #fffdf5;
			margin: 0;
			line-height: 1.2;
		}
		.ais-don-close {
			appearance: none;
			background: transparent;
			border: none;
			color: #9ba5b7;
			cursor: pointer;
			padding: 4px;
			margin: -4px -4px 0 0;
			border-radius: 6px;
			display: inline-flex;
			transition: color 0.16s ease, background 0.16s ease;
		}
		.ais-don-close:hover {
			color: #fffdf5;
			background: rgba(255, 255, 255, 0.08);
		}
		.ais-don-presets {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 8px;
			margin-bottom: 16px;
		}
		.ais-don-preset {
			appearance: none;
			background: rgba(255, 255, 255, 0.03);
			border: 1px solid rgba(246, 216, 137, 0.22);
			border-radius: 8px;
			padding: 10px 6px;
			color: #d8d0c0;
			font-family: var(--bp-font-display, 'Cinzel', Georgia, serif);
			font-size: 15px;
			font-weight: 700;
			cursor: pointer;
			text-align: center;
			transition: border-color 0.16s ease, background 0.16s ease, color 0.16s ease;
		}
		.ais-don-preset:hover {
			border-color: rgba(246, 216, 137, 0.55);
			color: #fffdf5;
		}
		.ais-don-preset.is-active {
			background: rgba(234, 184, 75, 0.18);
			border-color: #f6d889;
			color: #f6d889;
		}
		.ais-don-field {
			margin-bottom: 14px;
		}
		.ais-don-field label {
			display: block;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.1em;
			color: #9ba5b7;
			margin-bottom: 5px;
		}
		.ais-don-input-row {
			display: flex;
			align-items: center;
			gap: 8px;
			border-bottom: 1px solid rgba(246, 216, 137, 0.28);
			padding-bottom: 6px;
		}
		.ais-don-currency-prefix {
			font-family: var(--bp-font-display, 'Cinzel', Georgia, serif);
			font-size: 18px;
			font-weight: 800;
			color: #f6d889;
		}
		.ais-don-input,
		.ais-don-textarea {
			width: 100%;
			background: transparent;
			border: none;
			border-bottom: 1px solid rgba(246, 216, 137, 0.24);
			color: #fffdf5;
			font-family: var(--bp-font-sans, 'Plus Jakarta Sans', system-ui, sans-serif);
			font-size: 14px;
			padding: 7px 0;
			outline: none;
			transition: border-color 0.16s ease;
		}
		.ais-don-input--amt {
			border-bottom: none;
			padding: 2px 0;
			font-size: 20px;
			font-weight: 700;
			font-variant-numeric: tabular-nums;
		}
		.ais-don-input:focus,
		.ais-don-textarea:focus {
			border-bottom-color: #f6d889;
		}
		.ais-don-input-row:focus-within {
			border-bottom-color: #f6d889;
		}
		.ais-don-textarea {
			resize: vertical;
			min-height: 54px;
		}
		.ais-don-two-col {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 14px;
		}
		.ais-don-submit {
			width: 100%;
			margin-top: 8px;
			appearance: none;
			border: none;
			border-radius: 999px;
			padding: 13px 20px;
			background: linear-gradient(135deg, #fbe097 0%, #e4b243 48%, #c48a1e 100%);
			color: #140b05;
			font-family: var(--bp-font-display, 'Cinzel', Georgia, serif);
			font-size: 13.5px;
			font-weight: 800;
			letter-spacing: 0.06em;
			text-transform: uppercase;
			cursor: pointer;
			box-shadow: inset 0 1px 0 rgba(255, 253, 240, 0.7), 0 10px 26px -6px rgba(234, 184, 75, 0.45);
			transition: transform 0.18s ease, filter 0.18s ease, opacity 0.18s ease;
		}
		.ais-don-submit:hover:not(:disabled) {
			transform: translateY(-1px);
			filter: brightness(1.05);
		}
		.ais-don-submit:disabled {
			opacity: 0.65;
			cursor: wait;
		}
		.ais-don-status {
			margin-top: 12px;
			font-size: 12.5px;
			line-height: 1.5;
			min-height: 18px;
		}
		.ais-don-status.is-err {
			color: #fda4af;
		}
		.ais-don-status.is-info {
			color: #f6d889;
		}
		.ais-don-foot {
			margin-top: 14px;
			padding-top: 12px;
			border-top: 1px solid rgba(246, 216, 137, 0.12);
			font-size: 11.5px;
			color: #8c96a8;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.ais-don-receipt {
			display: none;
			text-align: left;
		}
		.ais-don-receipt.is-visible {
			display: block;
		}
		.ais-don-receipt-badge {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.12em;
			color: #34d399;
			margin-bottom: 10px;
		}
		.ais-don-receipt-rows {
			margin: 16px 0 20px;
			border-top: 1px solid rgba(246, 216, 137, 0.16);
		}
		.ais-don-receipt-row {
			display: flex;
			justify-content: space-between;
			gap: 12px;
			padding: 10px 0;
			border-bottom: 1px solid rgba(246, 216, 137, 0.12);
			font-size: 13px;
		}
		.ais-don-receipt-row span:first-child {
			color: #9ba5b7;
		}
		.ais-don-receipt-row strong {
			color: #fffdf5;
			font-variant-numeric: tabular-nums;
			word-break: break-all;
			text-align: right;
		}
		.ais-don-hp {
			position: absolute;
			left: -9999px;
			opacity: 0;
			pointer-events: none;
		}
		@media (max-width: 520px) {
			.ais-don-dialog { padding: 22px 18px 20px; }
			.ais-don-two-col { grid-template-columns: 1fr; gap: 0; }
		}
	</style>

	<div id="ais-don-backdrop" class="ais-don-backdrop" role="dialog" aria-modal="true" aria-labelledby="ais-don-modal-title" aria-hidden="true">
		<div class="ais-don-dialog">
			<div class="ais-don-head">
				<div>
					<div class="ais-don-kicker">Royal Patronage &middot; Direct Checkout</div>
					<h3 id="ais-don-modal-title" class="ais-don-title">Support Ancient Indian Stories</h3>
				</div>
				<button type="button" id="ais-don-close" class="ais-don-close" aria-label="Close donation dialog">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
				</button>
			</div>

			<form id="ais-don-form" novalidate>
				<div class="ais-don-presets" role="group" aria-label="Select patronage amount">
					<button type="button" class="ais-don-preset" data-ais-preset="1">$1</button>
					<button type="button" class="ais-don-preset is-active" data-ais-preset="5">$5</button>
					<button type="button" class="ais-don-preset" data-ais-preset="10">$10</button>
					<button type="button" class="ais-don-preset" data-ais-preset="custom">Custom</button>
				</div>

				<div class="ais-don-field">
					<label for="ais-don-amount">Contribution Amount (USD &middot; $1 &ndash; $10,000)</label>
					<div class="ais-don-input-row">
						<span class="ais-don-currency-prefix">$</span>
						<input type="number" id="ais-don-amount" class="ais-don-input ais-don-input--amt" min="1" max="10000" step="1" value="5" required>
						<span style="font-size:12px;font-weight:700;color:#9ba5b7;">USD</span>
					</div>
				</div>

				<div class="ais-don-two-col">
					<div class="ais-don-field">
						<label for="ais-don-name">Your Name (Optional)</label>
						<input type="text" id="ais-don-name" class="ais-don-input" placeholder="e.g. Arjun Sharma" maxlength="120">
					</div>
					<div class="ais-don-field">
						<label for="ais-don-email">Email for Receipt (Optional)</label>
						<input type="email" id="ais-don-email" class="ais-don-input" placeholder="you@example.com" maxlength="160">
					</div>
				</div>

				<div class="ais-don-field">
					<label for="ais-don-note">Patron Note / Dedication (Optional)</label>
					<textarea id="ais-don-note" class="ais-don-textarea" placeholder="Optional message for the team or dedication..." maxlength="450"></textarea>
				</div>

				<input type="text" id="ais-don-hp" class="ais-don-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

				<button type="submit" id="ais-don-submit" class="ais-don-submit">
					Donate $5 USD via Razorpay &rarr;
				</button>

				<div id="ais-don-status" class="ais-don-status" aria-live="polite"></div>

				<div class="ais-don-foot">
					<span>Secured by <strong>Razorpay</strong></span>
					<span>TechCognia (OPC) Private Limited</span>
				</div>
			</form>

			<div id="ais-don-receipt" class="ais-don-receipt" aria-live="polite">
				<div class="ais-don-receipt-badge">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
					<span>Payment Verified</span>
				</div>
				<p style="font-size:14px;color:#d6dce6;margin:0;line-height:1.6;">
					Thank you for your generous Royal Patronage! Your contribution directly supports <em>Ancient Indian Stories</em> &amp; <em>Kingdoms of Jambudvipa</em>.
				</p>
				<div class="ais-don-receipt-rows">
					<div class="ais-don-receipt-row"><span>Amount</span><strong id="ais-rcpt-amt">—</strong></div>
					<div class="ais-don-receipt-row"><span>Payment ID</span><strong id="ais-rcpt-pid">—</strong></div>
					<div class="ais-don-receipt-row"><span>Order ID</span><strong id="ais-rcpt-oid">—</strong></div>
					<div class="ais-don-receipt-row"><span>Verified At</span><strong id="ais-rcpt-date">—</strong></div>
				</div>
				<button type="button" id="ais-don-done" class="ais-don-submit">Done</button>
			</div>
		</div>
	</div>

	<script>
	(function() {
		'use strict';
		var CREATE_URL = <?php echo wp_json_encode( $create_url ); ?>;
		var VERIFY_URL = <?php echo wp_json_encode( $verify_url ); ?>;
		var LOGO_URL   = <?php echo wp_json_encode( $logo_url ); ?>;
		var SOURCE     = <?php echo wp_json_encode( sanitize_key( (string) $source ) ); ?>;

		var backdrop  = document.getElementById('ais-don-backdrop');
		var closeBtn  = document.getElementById('ais-don-close');
		var doneBtn   = document.getElementById('ais-don-done');
		var form      = document.getElementById('ais-don-form');
		var receiptEl = document.getElementById('ais-don-receipt');
		var amtInput  = document.getElementById('ais-don-amount');
		var nameInput = document.getElementById('ais-don-name');
		var emailInput= document.getElementById('ais-don-email');
		var noteInput = document.getElementById('ais-don-note');
		var hpInput   = document.getElementById('ais-don-hp');
		var submitBtn = document.getElementById('ais-don-submit');
		var statusEl  = document.getElementById('ais-don-status');
		var presets   = document.querySelectorAll('[data-ais-preset]');
		var rzpPromise = null;

		if (!backdrop || !form) return;

		function loadRazorpaySdk() {
			if (window.Razorpay) return Promise.resolve(window.Razorpay);
			if (rzpPromise) return rzpPromise;
			rzpPromise = new Promise(function(resolve, reject) {
				var s = document.createElement('script');
				s.src = 'https://checkout.razorpay.com/v1/checkout.js';
				s.async = true;
				s.onload = function() {
					if (window.Razorpay) resolve(window.Razorpay);
					else reject(new Error('Razorpay SDK unavailable.'));
				};
				s.onerror = function() {
					rzpPromise = null;
					reject(new Error('Could not load Razorpay Checkout script.'));
				};
				document.head.appendChild(s);
			});
			return rzpPromise;
		}

		function updateSubmitLabel() {
			var v = parseFloat(amtInput.value);
			if (!isNaN(v) && v >= 1) {
				var fmt = (Math.round(v * 100) % 100 === 0) ? String(Math.round(v)) : v.toFixed(2);
				submitBtn.textContent = 'Donate $' + fmt + ' USD via Razorpay \u2192';
			} else {
				submitBtn.textContent = 'Donate via Razorpay \u2192';
			}
		}

		function selectPreset(val) {
			presets.forEach(function(btn) {
				btn.classList.toggle('is-active', btn.getAttribute('data-ais-preset') === String(val));
			});
			if (val !== 'custom') {
				amtInput.value = String(val);
				updateSubmitLabel();
			} else {
				amtInput.focus();
				amtInput.select();
			}
		}

		function openModal(initialAmount) {
			form.style.display = '';
			receiptEl.classList.remove('is-visible');
			statusEl.className = 'ais-don-status';
			statusEl.textContent = '';
			submitBtn.disabled = false;

			if (initialAmount === 'custom') {
				selectPreset('custom');
			} else if (initialAmount) {
				var num = parseFloat(initialAmount);
				if (!isNaN(num) && num >= 1) {
					var matched = (num === 1 || num === 5 || num === 10) ? String(num) : 'custom';
					presets.forEach(function(b) {
						b.classList.toggle('is-active', b.getAttribute('data-ais-preset') === matched);
					});
					amtInput.value = String(num);
				}
			}
			updateSubmitLabel();
			backdrop.classList.add('is-open');
			backdrop.setAttribute('aria-hidden', 'false');
			// Preload Razorpay SDK silently as soon as user opens modal
			loadRazorpaySdk().catch(function() {});
			if (initialAmount === 'custom') {
				setTimeout(function() { amtInput.focus(); amtInput.select(); }, 60);
			}
		}

		function closeModal() {
			backdrop.classList.remove('is-open');
			backdrop.setAttribute('aria-hidden', 'true');
		}

		document.querySelectorAll('[data-ais-donate-open]').forEach(function(trigger) {
			trigger.addEventListener('click', function(ev) {
				ev.preventDefault();
				var amt = trigger.getAttribute('data-ais-donate-amount') || '5';
				openModal(amt);
			});
		});

		presets.forEach(function(btn) {
			btn.addEventListener('click', function() {
				selectPreset(btn.getAttribute('data-ais-preset'));
			});
		});

		amtInput.addEventListener('input', function() {
			var v = parseFloat(amtInput.value);
			var match = (v === 1 || v === 5 || v === 10) ? String(v) : 'custom';
			presets.forEach(function(b) {
				b.classList.toggle('is-active', b.getAttribute('data-ais-preset') === match);
			});
			updateSubmitLabel();
		});

		if (closeBtn) closeBtn.addEventListener('click', closeModal);
		if (doneBtn) doneBtn.addEventListener('click', closeModal);
		backdrop.addEventListener('click', function(ev) {
			if (ev.target === backdrop) closeModal();
		});
		document.addEventListener('keydown', function(ev) {
			if (ev.key === 'Escape' && backdrop.classList.contains('is-open')) closeModal();
		});

		form.addEventListener('submit', function(ev) {
			ev.preventDefault();
			var amountUsd = parseFloat(amtInput.value);
			if (isNaN(amountUsd) || amountUsd < 1 || amountUsd > 10000) {
				statusEl.className = 'ais-don-status is-err';
				statusEl.textContent = 'Please enter a valid amount between $1 and $10,000 USD.';
				amtInput.focus();
				return;
			}

			var donorName  = (nameInput.value || '').trim();
			var donorEmail = (emailInput.value || '').trim();
			var note       = (noteInput.value || '').trim();
			var hp         = hpInput ? hpInput.value : '';

			submitBtn.disabled = true;
			statusEl.className = 'ais-don-status is-info';
			statusEl.textContent = 'Initializing secure Razorpay checkout...';

			Promise.all([
				loadRazorpaySdk(),
				fetch(CREATE_URL, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify({
						amount_usd: amountUsd,
						donor_name: donorName,
						donor_email: donorEmail,
						note: note,
						source: SOURCE,
						website_hp: hp
					})
				}).then(function(r) {
					return r.json().then(function(d) { return { ok: r.ok, data: d }; });
				})
			]).then(function(results) {
				var RazorpayCtor = results[0];
				var res = results[1];
				if (!res.ok || !res.data || !res.data.success) {
					throw new Error((res.data && res.data.message) ? res.data.message : 'Unable to start Razorpay checkout.');
				}

				var order = res.data;
				statusEl.textContent = '';

				var rzp = new RazorpayCtor({
					key: order.key_id,
					amount: order.amount,
					currency: order.currency || 'USD',
					name: order.name || 'Ancient Indian Stories',
					description: order.description || 'Royal Patronage Contribution',
					image: LOGO_URL,
					order_id: order.order_id,
					prefill: {
						name: donorName || undefined,
						email: donorEmail || undefined
					},
					notes: {
						source: SOURCE,
						patron_note: note
					},
					theme: {
						color: '#c89128'
					},
					modal: {
						ondismiss: function() {
							submitBtn.disabled = false;
							updateSubmitLabel();
						}
					},
					handler: function(paymentResp) {
						statusEl.className = 'ais-don-status is-info';
						statusEl.textContent = 'Verifying your contribution...';
						fetch(VERIFY_URL, {
							method: 'POST',
							headers: { 'Content-Type': 'application/json' },
							body: JSON.stringify({
								razorpay_order_id: paymentResp.razorpay_order_id,
								razorpay_payment_id: paymentResp.razorpay_payment_id,
								razorpay_signature: paymentResp.razorpay_signature,
								amount_usd: order.amount_usd,
								donor_name: donorName,
								donor_email: donorEmail,
								note: note,
								source: SOURCE
							})
						})
						.then(function(vr) { return vr.json().then(function(vd) { return { ok: vr.ok, data: vd }; }); })
						.then(function(vres) {
							if (!vres.ok || !vres.data || !vres.data.success) {
								throw new Error((vres.data && vres.data.message) ? vres.data.message : 'Signature verification failed.');
							}
							var d = vres.data;
							form.style.display = 'none';
							document.getElementById('ais-rcpt-amt').textContent = '$' + Number(d.amount_usd).toFixed(2) + ' ' + (d.currency || 'USD');
							document.getElementById('ais-rcpt-pid').textContent = d.payment_id || '';
							document.getElementById('ais-rcpt-oid').textContent = d.order_id || '';
							document.getElementById('ais-rcpt-date').textContent = d.verified_at || '';
							receiptEl.classList.add('is-visible');
						})
						.catch(function(err) {
							statusEl.className = 'ais-don-status is-err';
							statusEl.textContent = err.message || 'Verification failed. Contact sales@techcognia.com.';
							submitBtn.disabled = false;
						});
					}
				});

				rzp.on('payment.failed', function(failResp) {
					var desc = (failResp && failResp.error && failResp.error.description) ? failResp.error.description : 'Payment could not be completed.';
					statusEl.className = 'ais-don-status is-err';
					statusEl.textContent = desc;
					submitBtn.disabled = false;
				});

				rzp.open();
			}).catch(function(err) {
				statusEl.className = 'ais-don-status is-err';
				statusEl.textContent = (err && err.message) ? err.message : 'Unable to reach Razorpay. Please try again.';
				submitBtn.disabled = false;
			});
		});
	})();
	</script>
	<?php
}
