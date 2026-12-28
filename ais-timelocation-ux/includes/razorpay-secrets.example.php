<?php
/**
 * Example Razorpay credentials file.
 * Copy to razorpay-secrets.local.php (gitignored) OR define AIS_RAZORPAY_KEY_ID / AIS_RAZORPAY_KEY_SECRET in wp-config.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'account_email' => 'sales@techcognia.com',
	'key_id'        => 'rzp_live_REPLACE_ME',
	'key_secret'    => 'REPLACE_WITH_SECRET',
);
