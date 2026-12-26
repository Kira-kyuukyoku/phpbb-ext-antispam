<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\throttle;

final readonly class token_bucket
{
	private const int SECONDS_PER_MINUTE = 60;

	public function __construct(public float $tokens, public int $updated_at)
	{
	}

	public static function full(quota $quota, int $now): self
	{
		return new self($quota->burst, $now);
	}

	public function refill(quota $quota, int $now): self
	{
		$elapsed = max(0, $now - $this->updated_at);
		$earned = $elapsed * $quota->per_minute / self::SECONDS_PER_MINUTE;

		return new self(min($quota->burst, $this->tokens + $earned), $now);
	}

	public function is_empty(): bool
	{
		return $this->tokens < 1;
	}

	public function take(): self
	{
		return new self($this->tokens - 1, $this->updated_at);
	}
}
