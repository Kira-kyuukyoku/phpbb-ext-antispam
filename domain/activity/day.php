<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\activity;

final readonly class day
{
	/** @param string $date YYYY-MM-DD, whose alphabetical order is the order of time */
	public function __construct(public string $date)
	{
	}

	public function minus(int $days): self
	{
		return new self((new \DateTimeImmutable($this->date))->modify('-' . $days . ' days')->format('Y-m-d'));
	}

	public function is_before(self $other): bool
	{
		return $this->date < $other->date;
	}
}
