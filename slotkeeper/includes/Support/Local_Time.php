<?php
/**
 * Bookings and slots are stored as wall-clock time in the site's timezone.
 * WordPress runs PHP in UTC, so a bare strtotime() reads them as UTC and
 * wp_date() then shifts them by the site's offset. Always convert here.
 *
 * @package SlotKeeper
 */

namespace SlotKeeper\Support;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Local_Time {

	public static function timestamp( string $local_datetime ): int {
		return ( new \DateTimeImmutable( $local_datetime, wp_timezone() ) )->getTimestamp();
	}
}
