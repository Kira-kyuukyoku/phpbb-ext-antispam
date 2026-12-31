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

interface activity_store
{
	/** Never stops a visitor: a count that cannot be saved is lost. */
	public function increment(day $day, form_type $form, activity $activity): void;

	/**
	 * @return list<daily_count>
	 * @throws activity_unavailable
	 */
	public function since(day $day): array;

	public function purge_before(day $day): void;

	public function clear(): void;
}
