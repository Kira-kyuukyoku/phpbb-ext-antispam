<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\application;

use kirakyuukyoku\antispam\application\guard_submission;
use kirakyuukyoku\antispam\application\record_activity;
use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\domain\submission\submission_check;
use kirakyuukyoku\antispam\domain\submission\verdict;
use kirakyuukyoku\antispam\tests\unit\fake\fixed_calendar;
use kirakyuukyoku\antispam\tests\unit\fake\fixed_settings_store;
use kirakyuukyoku\antispam\tests\unit\fake\in_memory_activity_store;
use kirakyuukyoku\antispam\tests\unit\fake\settings;
use kirakyuukyoku\antispam\tests\unit\fake\submissions;
use PHPUnit\Framework\TestCase;

final class guard_submission_test extends TestCase
{
	private in_memory_activity_store $activities;

	protected function setUp(): void
	{
		$this->activities = new in_memory_activity_store();
	}

	public function test_accepts_when_every_check_accepts(): void
	{
		self::assertSame(verdict::Accepted, $this->guard($this->check_answering(verdict::Accepted), $this->check_answering(verdict::Accepted)));
	}

	public function test_the_first_refusal_stops_the_chain(): void
	{
		$never_called = $this->createMock(submission_check::class);
		$never_called->expects(self::never())->method('check');

		self::assertSame(verdict::TooFast, $this->guard($this->check_answering(verdict::TooFast), $never_called));
	}

	public function test_the_verdict_is_counted_once_for_its_form(): void
	{
		$this->guard($this->check_answering(verdict::Accepted), $this->check_answering(verdict::TooFast));
		$this->guard($this->check_answering(verdict::Accepted));

		self::assertSame([
			[form_type::Registration, activity::TooFast],
			[form_type::Registration, activity::Accepted],
		], $this->activities->recorded());
	}

	private function guard(submission_check ...$checks): verdict
	{
		return (new guard_submission($checks, new fixed_settings_store(settings::with()), new record_activity($this->activities, new fixed_calendar())))->execute(submissions::with());
	}

	private function check_answering(verdict $verdict): submission_check
	{
		$check = self::createStub(submission_check::class);
		$check->method('check')->willReturn($verdict);

		return $check;
	}
}
