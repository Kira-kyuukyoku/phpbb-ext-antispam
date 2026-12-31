<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\challenge;

use kirakyuukyoku\antispam\domain\setting\protection_settings;
use kirakyuukyoku\antispam\domain\submission\submission;
use kirakyuukyoku\antispam\domain\submission\submission_check;
use kirakyuukyoku\antispam\domain\submission\verdict;

final readonly class proof_check implements submission_check
{
	public function __construct(private proof_of_work $proof_of_work, private used_challenge_store $used_challenges)
	{
	}

	public function check(submission $submission, protection_settings $settings): verdict
	{
		if ($submission->payload === '')
		{
			return verdict::ProofMissing;
		}

		try
		{
			$solution = solution::from_payload($submission->payload);
		}
		catch (invalid_solution)
		{
			return verdict::ProofRefused;
		}

		$accepted = !$solution->is_expired($submission->received_at)
			&& $this->proof_of_work->accepts($solution, $settings->key)
			&& $this->used_challenges->spend($solution->fingerprint(), $solution->expires_at);

		return $accepted ? verdict::Accepted : verdict::ProofRefused;
	}
}
