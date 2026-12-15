<?php
/**
 * Class AnalyticsTest
 *
 * @package vip-block-data-api
 */

namespace WPCOMVIP\BlockDataApi;

use WP_Error;

/**
 * Tests for which errors Analytics::record_error() skips.
 */
class AnalyticsTest extends RegistryTestCase {
	public function test_record_error__skips_no_blocks_error() {
		$logged_warnings = [];

		// Capture the warning instead of letting PHPUnit convert it into a test error.
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- Used for catching errors in tests.
		set_error_handler(
			static function ( int $errno, string $errstr ) use ( &$logged_warnings ): bool {
				$logged_warnings[] = $errstr;
				return true;
			},
			E_USER_WARNING
		);

		try {
			Analytics::record_error( new WP_Error( 'vip-block-data-api-no-blocks', 'No blocks' ) );
		} finally {
			restore_error_handler();
		}

		$this->assertSame( [], $logged_warnings );
	}
}
