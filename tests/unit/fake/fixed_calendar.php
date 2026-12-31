<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\fake;

use kirakyuukyoku\antispam\application\calendar;
use kirakyuukyoku\antispam\domain\activity\day;

final class fixed_calendar implements calendar
{
	public const string TODAY = '2026-12-31';

	public function today(): day
	{
		return new day(self::TODAY);
	}
}
