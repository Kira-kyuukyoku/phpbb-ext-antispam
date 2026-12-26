<?php

/**
 * ALTCHA extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\altcha\domain\throttle;

use kirakyuukyoku\altcha\domain\challenge\secret_key;

final readonly class throttle
{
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
		$bucket = $this->store->load($fingerprint, $quota, $now)->refill($quota, $now);
		$allowed = !$bucket->is_empty();
		$this->store->save($fingerprint, $allowed ? $bucket->take() : $bucket);

		return $allowed;
	}
}
