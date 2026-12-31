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

final readonly class activity_report
{
	/** @param list<daily_count> $counts */
	public function __construct(private day $today, private array $counts)
	{
	}

	public function total(form_type $form, activity $activity, period $period): int
	{
		$first_day = $period->first_day($this->today);
		$total = 0;
		foreach ($this->counts as $count)
		{
			if ($count->form === $form && $count->activity === $activity && !$count->day->is_before($first_day))
			{
				$total += $count->total;
			}
		}

		return $total;
	}

	public function is_active(form_type $form): bool
	{
		return array_any($this->counts, static fn (daily_count $count): bool => $count->form === $form);
	}
}
