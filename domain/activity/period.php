<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\activity;

/** In days, today included. */
enum period: int
{
	case Today = 1;
	case Week = 7;
	case Month = 30;

	public function first_day(day $today): day
	{
		return $today->minus($this->value - 1);
	}
}
