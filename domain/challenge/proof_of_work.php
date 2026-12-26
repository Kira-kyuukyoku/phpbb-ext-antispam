<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\challenge;

interface proof_of_work
{
	/** @return array<string, mixed> the signed challenge, as the browser widget expects it */
	public function issue(complexity $complexity, int $expires_at, secret_key $key): array;

	public function accepts(solution $solution, secret_key $key): bool;
}
