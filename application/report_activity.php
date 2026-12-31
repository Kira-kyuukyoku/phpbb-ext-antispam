<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\application;

use kirakyuukyoku\antispam\domain\activity\activity_report;
use kirakyuukyoku\antispam\domain\activity\activity_store;
use kirakyuukyoku\antispam\domain\activity\activity_unavailable;
use kirakyuukyoku\antispam\domain\activity\period;

final readonly class report_activity
{
	public function __construct(private activity_store $activities, private calendar $calendar)
	{
	}

	/** @throws activity_unavailable */
	public function execute(): activity_report
	{
		$today = $this->calendar->today();

		return new activity_report($today, $this->activities->since(period::Month->first_day($today)));
	}
}
