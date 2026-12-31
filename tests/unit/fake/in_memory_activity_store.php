<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\fake;

use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\activity\activity_store;
use kirakyuukyoku\antispam\domain\activity\daily_count;
use kirakyuukyoku\antispam\domain\activity\day;
use kirakyuukyoku\antispam\domain\submission\form_type;

final class in_memory_activity_store implements activity_store
{
	/** @var list<daily_count> */
	public array $counts = [];

	public function increment(day $day, form_type $form, activity $activity): void
	{
		$this->counts[] = new daily_count($day, $form, $activity, 1);
	}

	public function since(day $day): array
	{
		return array_values(array_filter($this->counts, static fn (daily_count $count): bool => !$count->day->is_before($day)));
	}

	public function purge_before(day $day): void
	{
		$this->counts = $this->since($day);
	}

	public function clear(): void
	{
		$this->counts = [];
	}

	/** @return list<array{form_type, activity}> */
	public function recorded(): array
	{
		return array_map(static fn (daily_count $count): array => [$count->form, $count->activity], $this->counts);
	}
}
