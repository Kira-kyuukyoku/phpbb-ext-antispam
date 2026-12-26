<?php

/**
 * ALTCHA extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\altcha\domain\challenge;

final readonly class lifetime
{
	public const int MIN_SECONDS = 60;
	public const int MAX_SECONDS = 3600;

	private function __construct(public int $seconds)
	{
	}

	/** @throws invalid_lifetime */
	public static function from_seconds(int $seconds): self
	{
		if ($seconds < self::MIN_SECONDS || $seconds > self::MAX_SECONDS)
		{
			throw new invalid_lifetime(sprintf('A challenge must last %d to %d seconds.', self::MIN_SECONDS, self::MAX_SECONDS));
		}

		return new self($seconds);
	}

	public function ends_at(int $start): int
	{
		return $start + $this->seconds;
	}
}
