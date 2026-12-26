<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\challenge;

use kirakyuukyoku\antispam\domain\setting\bounded;
use kirakyuukyoku\antispam\domain\setting\invalid_setting;
use kirakyuukyoku\antispam\domain\setting\setting_name;

final readonly class lifetime
{
	public const int MIN_SECONDS = 60;
	public const int MAX_SECONDS = 3600;

	private function __construct(public int $seconds)
	{
	}

	/** @throws invalid_setting */
	public static function from_seconds(int $seconds): self
	{
		return new self(bounded::between($seconds, self::MIN_SECONDS, self::MAX_SECONDS, setting_name::Lifetime));
	}

	public function ends_at(int $start): int
	{
		return $start + $this->seconds;
	}
}
