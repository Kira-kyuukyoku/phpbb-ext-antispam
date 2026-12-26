<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\throttle;

interface bucket_store
{
	/** @return token_bucket a full bucket for a client seen for the first time */
	public function load(string $fingerprint, quota $quota, int $now): token_bucket;

	/** @return bool false when another request changed the bucket since $current was loaded; must be atomic */
	public function replace(string $fingerprint, token_bucket $current, token_bucket $next): bool;

	public function purge_untouched_since(int $time): void;
}
