<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\fake;

use kirakyuukyoku\antispam\domain\challenge\used_challenge_store;

final class in_memory_used_challenge_store implements used_challenge_store
{
	/** @var array<string, int> */
	public array $spent = [];

	public function spend(string $fingerprint, int $expires_at): bool
	{
		if (isset($this->spent[$fingerprint]))
		{
			return false;
		}
		$this->spent[$fingerprint] = $expires_at;

		return true;
	}

	public function purge_expired(int $now): void
	{
		$this->spent = array_filter($this->spent, static fn (int $expires_at): bool => $expires_at >= $now);
	}
}
