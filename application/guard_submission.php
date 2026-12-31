<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\application;

use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\submission\submission;
use kirakyuukyoku\antispam\domain\submission\verdict;

final readonly class guard_submission
{
	/** @param iterable<\kirakyuukyoku\antispam\domain\submission\submission_check> $checks cheapest first: the first refusal ends the chain */
	public function __construct(
		private iterable $checks,
		private settings_store $settings_store,
		private record_activity $record_activity,
	)
	{
	}

	public function execute(submission $submission): verdict
	{
		$verdict = $this->judge($submission);
		$this->record_activity->execute($submission->form, activity::of($verdict));

		return $verdict;
	}

	private function judge(submission $submission): verdict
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
