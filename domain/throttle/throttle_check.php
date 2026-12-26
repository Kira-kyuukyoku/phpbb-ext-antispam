<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\throttle;

use kirakyuukyoku\antispam\domain\setting\protection_settings;
use kirakyuukyoku\antispam\domain\submission\submission;
use kirakyuukyoku\antispam\domain\submission\submission_check;
use kirakyuukyoku\antispam\domain\submission\verdict;

final readonly class throttle_check implements submission_check
{
	public function __construct(private throttle $throttle)
	{
	}

	public function check(submission $submission, protection_settings $settings): verdict
	{
		$allowed = $this->throttle->allows(
			throttle_scope::Submission,
			$submission->client,
			$settings->key,
			$settings->quota,
			$submission->received_at,
		);

		return $allowed ? verdict::Accepted : verdict::Throttled;
	}
}
