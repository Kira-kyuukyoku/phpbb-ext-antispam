<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\activity;

use kirakyuukyoku\antispam\domain\activity\day;
use PHPUnit\Framework\TestCase;

final class day_test extends TestCase
{
	public function test_goes_back_across_months_and_years(): void
	{
		self::assertSame('2026-12-29', (new day('2027-01-04'))->minus(6)->date);
	}

	public function test_is_before_a_later_day_only(): void
	{
		self::assertTrue((new day('2026-12-31'))->is_before(new day('2027-01-01')));
		self::assertFalse((new day('2026-12-31'))->is_before(new day('2026-12-31')));
	}
}
