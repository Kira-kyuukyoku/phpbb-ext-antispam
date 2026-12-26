<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\submission;

use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\submission\delay_check;
use kirakyuukyoku\antispam\domain\submission\form_token;
use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\domain\submission\submission;
use kirakyuukyoku\antispam\domain\submission\verdict;
use kirakyuukyoku\antispam\tests\unit\fake\settings;
use kirakyuukyoku\antispam\tests\unit\fake\submissions;
use PHPUnit\Framework\TestCase;

final class delay_check_test extends TestCase
{
	private const int TWELVE_HOURS = 43_200;

	/** @return iterable<string, array{int, verdict}> */
	public static function delays(): iterable
	{
		yield 'one second too early' => [2, verdict::TooFast];
		yield 'exactly the minimum' => [3, verdict::Accepted];
		yield 'twelve hours later' => [self::TWELVE_HOURS, verdict::Accepted];
		yield 'more than twelve hours later' => [self::TWELVE_HOURS + 1, verdict::TokenExpired];
		yield 'sent before being issued' => [-1, verdict::TooFast];
	}

	#[\PHPUnit\Framework\Attributes\DataProvider('delays')]
	public function test_judges_the_time_spent_on_the_form(int $seconds, verdict $expected): void
	{
		$token = form_token::issue(secret_key::from_string(settings::KEY), submissions::SESSION, submissions::NOW - $seconds);

		self::assertSame($expected, $this->check(submissions::with(token: $token)));
	}

	#[\PHPUnit\Framework\Attributes\TestWith([''])]
	#[\PHPUnit\Framework\Attributes\TestWith(['1700000000'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['1700000000.forged'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['.'])]
	public function test_refuses_a_token_the_forum_did_not_sign(string $token): void
	{
		self::assertSame(verdict::TokenInvalid, $this->check(submissions::with(token: $token)));
	}

	public function test_refuses_a_token_issued_to_another_visitor(): void
	{
		$token = form_token::issue(secret_key::from_string(settings::KEY), 'another session', submissions::NOW - 10);

		self::assertSame(verdict::TokenInvalid, $this->check(submissions::with(token: $token)));
	}

	#[\PHPUnit\Framework\Attributes\TestWith([form_type::Login])]
	#[\PHPUnit\Framework\Attributes\TestWith([form_type::Post])]
	#[\PHPUnit\Framework\Attributes\TestWith([form_type::Report])]
	public function test_only_times_the_registration_form(form_type $form): void
	{
		self::assertSame(verdict::Accepted, $this->check(submissions::with(form: $form)));
	}

	private function check(submission $submission): verdict
	{
		return (new delay_check())->check($submission, settings::with());
	}
}
