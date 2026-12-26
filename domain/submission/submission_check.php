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

interface submission_check
{
	public function check(submission $submission, protection_settings $settings): verdict;
}
