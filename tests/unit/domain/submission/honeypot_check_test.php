<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\submission;

use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\submission\honeypot_check;
use kirakyuukyoku\antispam\domain\submission\verdict;
use kirakyuukyoku\antispam\tests\unit\fake\settings;
use kirakyuukyoku\antispam\tests\unit\fake\submissions;
use PHPUnit\Framework\TestCase;

final class honeypot_check_test extends TestCase
{
	public function test_refuses_a_submission_that_filled_the_trap(): void
	{
		$verdict = (new honeypot_check())->check(submissions::with(honeypot: 'https://spam.example'), settings::with());

		self::assertSame(verdict::HoneypotFilled, $verdict);
	}

	public function test_accepts_a_submission_that_left_the_trap_empty(): void
	{
		self::assertSame(verdict::Accepted, (new honeypot_check())->check(submissions::with(), settings::with()));
	}

	public function test_each_forum_has_its_own_stable_trap_name(): void
	{
		$key = secret_key::from_string(settings::KEY);

		self::assertSame(honeypot_check::field_name($key), honeypot_check::field_name($key));
		self::assertNotSame(honeypot_check::field_name($key), honeypot_check::field_name(secret_key::generate()));
		self::assertMatchesRegularExpression('/^[a-z][a-z0-9_]+$/', honeypot_check::field_name($key));
	}
}
