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
use kirakyuukyoku\antispam\domain\activity\activity_store;
use kirakyuukyoku\antispam\domain\submission\form_type;

final readonly class record_activity
{
	public function __construct(private activity_store $activities, private calendar $calendar)
	{
	}

	public function execute(form_type $form, activity $activity): void
	{
		$this->activities->increment($this->calendar->today(), $form, $activity);
	}
}
