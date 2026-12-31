<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\application;

use kirakyuukyoku\antispam\domain\activity\activity_store;

final readonly class clear_activity
{
	public function __construct(private activity_store $activities)
	{
	}

	public function execute(): void
	{
		$this->activities->clear();
	}
}
