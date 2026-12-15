<?php
/**
 * Jalali (Shamsi) calendar integration.
 *
 * WordPress and WooCommerce build their dates through date_i18n(). This file
 * converts the formatted output to the Jalali calendar and Persian digits, so
 * every date on the site (orders, posts, comments, admin lists) stays consistent.
 * The behaviour can be switched off from تنظیمات پوسته → عمومی.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Persian month names, index 1 = فروردین.
 *
 * @return string[]
 */
function bt_jalali_months() {
	return array( 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند' );
}

/**
 * Short Persian month names.
 *
 * @return string[]
 */
function bt_jalali_months_short() {
	return array( 'فرو', 'ارد', 'خرد', 'تیر', 'مرد', 'شهر', 'مهر', 'آبا', 'آذر', 'دی', 'بهم', 'اسف' );
}

/**
 * Persian weekday names keyed by date( 'w' ) (0 = Sunday).
 *
 * @return string[]
 */
function bt_jalali_weekdays() {
	return array( 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه', 'شنبه' );
}

/**
 * Short Persian weekday names keyed by date( 'w' ).
 *
 * @return string[]
 */
function bt_jalali_weekdays_short() {
	return array( 'یک', 'دو', 'سه', 'چهار', 'پنج', 'جمعه', 'شنبه' );
}

/**
 * Format a timestamp with a PHP date format string, in the Jalali calendar.
 *
 * Date tokens are converted to Jalali; time tokens are passed to wp_date() so
 * the site timezone keeps working exactly as before.
 *
 * @param int    $timestamp Unix timestamp.
 * @param string $format    PHP date format string.
 * @return string
 */
function bt_jalali_format( $timestamp, $format ) {
	$timestamp = (int) $timestamp;

	if ( ! $timestamp ) {
		return '';
	}

	$timezone = wp_timezone();
	$gy       = (int) wp_date( 'Y', $timestamp, $timezone );
	$gm       = (int) wp_date( 'n', $timestamp, $timezone );
	$gd       = (int) wp_date( 'j', $timestamp, $timezone );
	$weekday  = (int) wp_date( 'w', $timestamp, $timezone );

	$jal = bt_gregorian_to_jalali( $gy, $gm, $gd );

	$months       = bt_jalali_months();
	$months_short = bt_jalali_months_short();
	$weekdays     = bt_jalali_weekdays();
	$weekdays_sh  = bt_jalali_weekdays_short();

	$out    = '';
	$length = strlen( $format );

	for ( $i = 0; $i < $length; $i++ ) {
		$char = $format[ $i ];

		if ( '\\' === $char ) {
			$i++;
			$out .= isset( $format[ $i ] ) ? $format[ $i ] : '';
			continue;
		}

		switch ( $char ) {
			case 'd':
				$out .= sprintf( '%02d', $jal[2] );
				break;
			case 'j':
				$out .= (string) $jal[2];
				break;
			case 'D':
				$out .= $weekdays_sh[ $weekday ];
				break;
			case 'l':
				$out .= $weekdays[ $weekday ];
				break;
			case 'm':
				$out .= sprintf( '%02d', $jal[1] );
				break;
			case 'n':
				$out .= (string) $jal[1];
				break;
			case 'M':
				$out .= $months_short[ $jal[1] - 1 ];
				break;
			case 'F':
				$out .= $months[ $jal[1] - 1 ];
				break;
			case 'Y':
				$out .= (string) $jal[0];
				break;
			case 'y':
				$out .= substr( (string) $jal[0], -2 );
				break;
			case 'S':
				$out .= '';
				break;
			default:
				$out .= wp_date( $char, $timestamp, $timezone );
				break;
		}
	}

	return bt_persian_digits( $out );
}

/**
 * Convert date_i18n() output to the Jalali calendar.
 *
 * @param string $i18n_date Formatted date.
 * @param string $format    Format string used.
 * @param int    $timestamp Unix timestamp.
 * @return string
 */
function bt_filter_date_i18n( $i18n_date, $format = '', $timestamp = 0 ) {
	if ( ! bt_opt( 'jalali_dates' ) || ! $format || ! $timestamp ) {
		return $i18n_date;
	}

	// Only touch strings that actually contain a date part.
	if ( ! preg_match( '/[djDlmnMFYy]/', $format ) ) {
		return $i18n_date;
	}

	if ( is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || wp_doing_cron() ) {
		return $i18n_date;
	}

	return bt_jalali_format( $timestamp, $format );
}
add_filter( 'date_i18n', 'bt_filter_date_i18n', 10, 3 );
