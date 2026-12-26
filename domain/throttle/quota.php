<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\throttle;

use kirakyuukyoku\antispam\domain\setting\bounded;
use kirakyuukyoku\antispam\domain\setting\invalid_setting;
use kirakyuukyoku\antispam\domain\setting\setting_name;

final readonly class quota
{
	public const int MAX = 100;

	private function __construct(public int $burst, public int $per_minute)
	{
	}

	/** @throws invalid_setting */
	public static function of(int $burst, int $per_minute): self
	{
		return new self(
			bounded::between($burst, 1, self::MAX, setting_name::Burst),
			bounded::between($per_minute, 1, self::MAX, setting_name::Refill),
		);
	}
}
