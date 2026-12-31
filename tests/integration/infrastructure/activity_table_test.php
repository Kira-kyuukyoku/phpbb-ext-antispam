<?php

namespace kirakyuukyoku\antispam\tests\integration\infrastructure;

use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\activity\activity_unavailable;
use kirakyuukyoku\antispam\domain\activity\daily_count;
use kirakyuukyoku\antispam\domain\activity\day;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\infrastructure\database\activity_table;
use kirakyuukyoku\antispam\tests\integration\extension_database_test_case;

class activity_table_test extends extension_database_test_case
{
	public function test_counts_are_added_up_by_day_form_and_activity()
	{
		$table = $this->table();
		$table->increment(new day('2026-12-31'), form_type::Login, activity::Accepted);
		$table->increment(new day('2026-12-31'), form_type::Login, activity::Accepted);
		$table->increment(new day('2026-12-31'), form_type::Login, activity::TooFast);
		$table->increment(new day('2026-12-31'), form_type::Post, activity::Accepted);
		$table->increment(new day('2026-12-30'), form_type::Login, activity::Accepted);

		$counts = array_map(static fn (daily_count $count): string => implode(' ', [$count->day->date, $count->form->value, $count->activity->value, $count->total]), $table->since(new day('2026-12-30')));
		sort($counts);
		$this->assertSame(['2026-12-30 login accepted 1', '2026-12-31 login accepted 2', '2026-12-31 login too_fast 1', '2026-12-31 post accepted 1'], $counts);
		$this->assertCount(3, $table->since(new day('2026-12-31')));
	}

	public function test_only_older_days_are_purged()
	{
		$table = $this->table();
		$table->increment(new day('2026-10-01'), form_type::Login, activity::Accepted);
		$table->increment(new day('2026-10-02'), form_type::Login, activity::Accepted);

		$table->purge_before(new day('2026-10-02'));

		$this->assertEquals([new daily_count(new day('2026-10-02'), form_type::Login, activity::Accepted, 1)], $table->since(new day('2026-01-01')));
	}

	public function test_everything_can_be_cleared()
	{
		$table = $this->table();
		$table->increment(new day('2026-12-30'), form_type::Login, activity::Accepted);
		$table->increment(new day('2026-12-31'), form_type::Post, activity::TooFast);

		$table->clear();

		$this->assertSame([], $table->since(new day('2026-01-01')));
	}

	public function test_a_missing_table_stops_neither_the_visitor_nor_the_cron()
	{
		$table = new activity_table($this->db, 'phpbb_not_created_yet');
		$table->increment(new day('2026-12-31'), form_type::Login, activity::Accepted);
		$table->purge_before(new day('2026-12-31'));
		$table->clear();

		$this->expectException(activity_unavailable::class);
		$table->since(new day('2026-12-31'));
	}

	private function table(): activity_table
	{
		return new activity_table($this->db, 'phpbb_kk_antispam_activity');
	}
}
