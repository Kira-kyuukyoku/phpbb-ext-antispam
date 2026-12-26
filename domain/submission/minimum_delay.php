<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\submission;

use kirakyuukyoku\antispam\domain\setting\bounded;
use kirakyuukyoku\antispam\domain\setting\invalid_setting;
use kirakyuukyoku\antispam\domain\setting\setting_name;

final readonly class minimum_delay
{
	public const int MAX_SECONDS = 60;

	private function __construct(public int $seconds)
	{
	}

	/** @throws invalid_setting */
	public static function from_seconds(int $seconds): self
	{
		return new self(bounded::between($seconds, 0, self::MAX_SECONDS, setting_name::MinimumDelay));
	}
}
