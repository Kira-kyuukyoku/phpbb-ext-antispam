<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\challenge;

interface used_challenge_store
{
	/** @return bool false when the challenge had already been spent; must be atomic */
	public function spend(string $fingerprint, int $expires_at): bool;

	public function purge_expired(int $now): void;
}
