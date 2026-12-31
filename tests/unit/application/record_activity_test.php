<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\application;

use kirakyuukyoku\antispam\application\record_activity;
use kirakyuukyoku\antispam\application\report_activity;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\activity\daily_count;
use kirakyuukyoku\antispam\domain\activity\day;
use kirakyuukyoku\antispam\domain\activity\period;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\tests\unit\fake\fixed_calendar;
use kirakyuukyoku\antispam\tests\unit\fake\in_memory_activity_store;
use PHPUnit\Framework\TestCase;

final class record_activity_test extends TestCase
{
	public function test_what_is_recorded_today_is_reported_today(): void
	{
		$store = new in_memory_activity_store();
		$record = new record_activity($store, new fixed_calendar());

		$record->execute(form_type::Post, activity::FormShown);
		$record->execute(form_type::Post, activity::FormShown);

		$report = (new report_activity($store, new fixed_calendar()))->execute();
		self::assertSame(2, $report->total(form_type::Post, activity::FormShown, period::Today));
	}

	public function test_the_report_reaches_back_to_the_first_day_of_the_longest_period(): void
	{
		$store = new in_memory_activity_store();
		$store->counts = [new daily_count(new day('2026-12-02'), form_type::Login, activity::Accepted, 3)];

		$report = (new report_activity($store, new fixed_calendar()))->execute();

		self::assertSame(3, $report->total(form_type::Login, activity::Accepted, period::Month));
	}
}
