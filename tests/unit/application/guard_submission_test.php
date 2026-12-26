<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\application;

use kirakyuukyoku\antispam\application\guard_submission;
use kirakyuukyoku\antispam\domain\submission\submission_check;
use kirakyuukyoku\antispam\domain\submission\verdict;
use kirakyuukyoku\antispam\tests\unit\fake\fixed_settings_store;
use kirakyuukyoku\antispam\tests\unit\fake\settings;
use kirakyuukyoku\antispam\tests\unit\fake\submissions;
use PHPUnit\Framework\TestCase;

final class guard_submission_test extends TestCase
{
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

	private function guard(submission_check ...$checks): verdict
	{
		return (new guard_submission($checks, new fixed_settings_store(settings::with())))->execute(submissions::with());
	}

	private function check_answering(verdict $verdict): submission_check
	{
		$check = self::createStub(submission_check::class);
		$check->method('check')->willReturn($verdict);

		return $check;
	}
}
