<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\altcha\domain\throttle;

use kirakyuukyoku\altcha\domain\setting\protection_settings;
use kirakyuukyoku\altcha\domain\submission\submission;
use kirakyuukyoku\altcha\domain\submission\submission_check;
use kirakyuukyoku\altcha\domain\submission\verdict;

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
