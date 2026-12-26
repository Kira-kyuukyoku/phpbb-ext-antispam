<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\altcha\application;

use kirakyuukyoku\altcha\domain\submission\submission;
use kirakyuukyoku\altcha\domain\submission\verdict;

final readonly class guard_submission
{
	/** @param iterable<\kirakyuukyoku\altcha\domain\submission\submission_check> $checks cheapest first: the first refusal ends the chain */
	public function __construct(private iterable $checks, private settings_store $settings_store)
	{
	}

	public function execute(submission $submission): verdict
	{
		$settings = $this->settings_store->load();
		foreach ($this->checks as $check)
		{
			$verdict = $check->check($submission, $settings);
			if (!$verdict->is_accepted())
			{
				return $verdict;
			}
		}

		return verdict::Accepted;
	}
}
