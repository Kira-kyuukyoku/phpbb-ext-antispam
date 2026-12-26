<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\challenge;

enum complexity: string
{
	case Low = 'low';
	case Medium = 'medium';
	case High = 'high';

	/** PBKDF2 iterations for a single attempt; the browser needs several hundred attempts. */
	public function cost(): int
	{
		return match ($this)
		{
			self::Low => 5_000,
			self::Medium => 50_000,
			self::High => 200_000,
		};
	}
}
