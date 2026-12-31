<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\application;

use kirakyuukyoku\antispam\domain\activity\activity_store;
use kirakyuukyoku\antispam\domain\challenge\used_challenge_store;
use kirakyuukyoku\antispam\domain\throttle\bucket_store;
use kirakyuukyoku\antispam\domain\throttle\quota;

final readonly class purge_expired
{
	/** The largest burst refilled at the slowest rate, one per minute: after that, any bucket is full again. */
	private const int LONGEST_REFILL = quota::MAX * 60;

	private const int ACTIVITY_DAYS = 90;

	public function __construct(
		private used_challenge_store $used_challenges,
		private bucket_store $buckets,
		private activity_store $activities,
		private calendar $calendar,
	)
	{
	}

	public function execute(int $now): void
	{
		$this->used_challenges->purge_expired($now);
		$this->buckets->purge_untouched_since($now - self::LONGEST_REFILL);
		$this->activities->purge_before($this->calendar->today()->minus(self::ACTIVITY_DAYS));
	}
}
