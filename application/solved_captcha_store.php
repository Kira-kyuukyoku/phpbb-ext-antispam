<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\application;

use kirakyuukyoku\antispam\domain\submission\form_type;

/** phpBB keeps a captcha solved until the form succeeds: whoever claims it is the only one to use it. */
interface solved_captcha_store
{
	/** @return bool false when another request already claimed this captcha; must be atomic */
	public function claim(string $captcha_id, string $session_id, form_type $form): bool;
}
