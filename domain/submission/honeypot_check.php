<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\submission;

use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\setting\protection_settings;

final readonly class honeypot_check implements submission_check
{
	/** Derived from the key: a bot that learnt one forum's trap cannot skip it everywhere. */
	public static function field_name(secret_key $key): string
	{
		return 'contact_' . substr($key->sign('honeypot'), 0, 8);
	}

	public function check(submission $submission, protection_settings $settings): verdict
	{
		return $submission->honeypot === '' ? verdict::Accepted : verdict::HoneypotFilled;
	}
}
