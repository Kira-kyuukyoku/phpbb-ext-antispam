<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\application;

use kirakyuukyoku\antispam\domain\challenge\proof_of_work;
use kirakyuukyoku\antispam\domain\throttle\client_address;
use kirakyuukyoku\antispam\domain\throttle\quota;
use kirakyuukyoku\antispam\domain\throttle\throttle;
use kirakyuukyoku\antispam\domain\throttle\throttle_scope;

final readonly class issue_challenge
{
	private const int CHALLENGES_PER_MINUTE = 10;

	public function __construct(
		private proof_of_work $proof_of_work,
		private throttle $throttle,
		private settings_store $settings_store,
	)
	{
	}

	/**
	 * @return array<string, mixed>
	 * @throws challenge_limit_reached
	 */
	public function execute(client_address $client, int $now): array
	{
		$settings = $this->settings_store->load();
		$quota = quota::of(self::CHALLENGES_PER_MINUTE, self::CHALLENGES_PER_MINUTE);
		if (!$this->throttle->allows(throttle_scope::Challenge, $client, $settings->key, $quota, $now))
		{
			throw new challenge_limit_reached('This client asked for too many challenges.');
		}

		return $this->proof_of_work->issue($settings->complexity, $settings->lifetime->ends_at($now), $settings->key);
	}
}
