<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\throttle;

use kirakyuukyoku\antispam\domain\challenge\secret_key;

final readonly class throttle
{
	/** Losing the race this many times in a row means a flood, not a coincidence. */
	private const int ATTEMPTS = 3;

	public function __construct(private bucket_store $store)
	{
	}

	public function allows(throttle_scope $scope, client_address $client, secret_key $key, quota $quota, int $now): bool
	{
		if (!$client->is_public())
		{
			return true;
		}

		$fingerprint = $client->fingerprint($key, $scope);
		for ($i = 0; $i < self::ATTEMPTS; $i++)
		{
			$current = $this->store->load($fingerprint, $quota, $now);
			$refilled = $current->refill($quota, $now);
			if ($refilled->is_empty())
			{
				return false;
			}
			if ($this->store->replace($fingerprint, $current, $refilled->take()))
			{
				return true;
			}
		}

		return false;
	}
}
