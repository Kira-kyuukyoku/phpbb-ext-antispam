<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\submission;

use kirakyuukyoku\antispam\domain\setting\protection_settings;

final readonly class delay_check implements submission_check
{
	private const int TOKEN_LIFETIME = 43_200;

	public function check(submission $submission, protection_settings $settings): verdict
	{
		if ($submission->form !== form_type::Registration)
		{
			return verdict::Accepted;
		}

		try
		{
			$elapsed = $submission->received_at - form_token::issued_at($submission->token, $settings->key, $submission->session_id);
		}
		catch (invalid_token)
		{
			return verdict::TokenInvalid;
		}

		return match (true)
		{
			$elapsed < $settings->minimum_delay->seconds => verdict::TooFast,
			$elapsed > self::TOKEN_LIFETIME => verdict::TokenExpired,
			default => verdict::Accepted,
		};
	}
}
