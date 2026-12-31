<?php

namespace kirakyuukyoku\antispam\tests\integration;

use kirakyuukyoku\antispam\application\calendar;
use kirakyuukyoku\antispam\application\record_activity;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\activity\activity_store;
use kirakyuukyoku\antispam\domain\activity\day;
use kirakyuukyoku\antispam\domain\submission\form_type;

/** Remembers what the entry points report. */
class recorded_activity implements activity_store, calendar
{
	/** @var array<int, array{form_type, activity}> */
	public $recorded = [];

	public function recorder(): record_activity
	{
		return new record_activity($this, $this);
	}

	public function today(): day
	{
		return new day('2026-12-31');
	}

	public function increment(day $day, form_type $form, activity $activity): void
	{
		$this->recorded[] = [$form, $activity];
	}

	public function since(day $day): array
	{
		return [];
	}

	public function purge_before(day $day): void
	{
	}

	public function clear(): void
	{
	}
}
