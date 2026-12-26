<?php

/**
 * ALTCHA extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\altcha\domain\throttle;

interface bucket_store
{
	/** @return token_bucket a full bucket for a client seen for the first time */
	public function load(string $fingerprint, quota $quota, int $now): token_bucket;

	public function save(string $fingerprint, token_bucket $bucket): void;

	public function purge_untouched_since(int $time): void;
}
