<?php

namespace kirakyuukyoku\antispam\tests\integration\infrastructure;

use kirakyuukyoku\antispam\infrastructure\config\board_calendar;

class board_calendar_test extends \phpbb_test_case
{
	public function test_the_day_changes_at_midnight_on_the_board()
	{
		$this->assertSame($this->date_in('Pacific/Kiritimati'), $this->today('Pacific/Kiritimati'));
		$this->assertSame($this->date_in('Pacific/Pago_Pago'), $this->today('Pacific/Pago_Pago'));
		$this->assertNotSame($this->today('Pacific/Kiritimati'), $this->today('Pacific/Pago_Pago'));
	}

	/** An old board may hold a timezone PHP no longer knows: a visitor must not pay for it. */
	public function test_an_unknown_timezone_counts_as_utc()
	{
		$this->assertSame($this->date_in('UTC'), $this->today('Nowhere/Land'));
		$this->assertSame($this->date_in('UTC'), $this->today(''));
	}

	private function today(string $timezone): string
	{
		return (new board_calendar(new \phpbb\config\config(['board_timezone' => $timezone])))->today()->date;
	}

	private function date_in(string $timezone): string
	{
		return (new \DateTimeImmutable('now', new \DateTimeZone($timezone)))->format('Y-m-d');
	}
}
