<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\application;

use kirakyuukyoku\antispam\domain\email\disposable_email_policy;

final readonly class screen_email
{
	public function __construct(private disposable_email_policy $policy, private settings_store $settings_store)
	{
	}

	public function allows(string $email): bool
	{
		return !$this->settings_store->load()->block_disposable_emails || !$this->policy->is_disposable($email);
	}
}
