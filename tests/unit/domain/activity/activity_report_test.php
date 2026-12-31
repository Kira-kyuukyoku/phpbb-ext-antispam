<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\activity;

use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\activity\activity_report;
use kirakyuukyoku\antispam\domain\activity\daily_count;
use kirakyuukyoku\antispam\domain\activity\day;
use kirakyuukyoku\antispam\domain\activity\period;
use kirakyuukyoku\antispam\domain\submission\form_type;
use PHPUnit\Framework\TestCase;

final class activity_report_test extends TestCase
{
	#[\PHPUnit\Framework\Attributes\TestWith([period::Today, 1])]
	#[\PHPUnit\Framework\Attributes\TestWith([period::Week, 11])]
	#[\PHPUnit\Framework\Attributes\TestWith([period::Month, 1111])]
	public function test_each_period_ends_today_and_includes_it(period $period, int $expected): void
	{
		self::assertSame($expected, $this->report()->total(form_type::Registration, activity::TooFast, $period));
	}

	public function test_forms_and_activities_are_not_mixed(): void
	{
		self::assertSame(5, $this->report()->total(form_type::Login, activity::TooFast, period::Month));
		self::assertSame(7, $this->report()->total(form_type::Registration, activity::Accepted, period::Month));
		self::assertSame(0, $this->report()->total(form_type::Login, activity::Accepted, period::Month));
	}

	public function test_tells_which_forms_saw_something(): void
	{
		self::assertTrue($this->report()->is_active(form_type::Login));
		self::assertFalse($this->report()->is_active(form_type::Report));
	}

	private function report(): activity_report
	{
		$count = static fn (string $day, int $total): daily_count => new daily_count(new day($day), form_type::Registration, activity::TooFast, $total);

		return new activity_report(new day('2026-12-31'), [
			$count('2026-12-31', 1),
			$count('2026-12-25', 10),
			$count('2026-12-24', 100),
			$count('2026-12-02', 1000),
			$count('2026-12-01', 10000),
			new daily_count(new day('2026-12-31'), form_type::Login, activity::TooFast, 5),
			new daily_count(new day('2026-12-31'), form_type::Registration, activity::Accepted, 7),
		]);
	}
}
