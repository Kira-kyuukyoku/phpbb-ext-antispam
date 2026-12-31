<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\infrastructure\config;

use kirakyuukyoku\antispam\application\calendar;
use kirakyuukyoku\antispam\domain\activity\day;
use phpbb\config\config;

final readonly class board_calendar implements calendar
{
	public function __construct(private config $config)
	{
	}

	public function today(): day
	{
		return new day((new \DateTimeImmutable('now', $this->timezone()))->format('Y-m-d'));
	}

	/** Read on every form: an old board may hold a timezone that PHP no longer knows. */
	private function timezone(): \DateTimeZone
	{
		try
		{
			return new \DateTimeZone((string) $this->config['board_timezone']);
		}
		catch (\Exception)
		{
			return new \DateTimeZone('UTC');
		}
	}
}
