<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\domain\activity;

use kirakyuukyoku\antispam\domain\submission\form_type;

final readonly class daily_count
{
	public function __construct(public day $day, public form_type $form, public activity $activity, public int $total)
	{
	}
}
