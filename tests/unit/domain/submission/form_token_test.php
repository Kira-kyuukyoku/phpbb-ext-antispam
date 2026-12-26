<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\submission;

use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\submission\form_token;
use kirakyuukyoku\antispam\domain\submission\honeypot_check;

final class form_token_test extends \PHPUnit\Framework\TestCase
{
	public function test_the_signature_states_its_purpose_its_time_and_its_session(): void
	{
		$key = secret_key::generate();

		self::assertSame('1000.' . $key->sign('form_token.1000.session'), form_token::issue($key, 'session', 1000));
	}

	public function test_each_forum_has_its_own_trap_field(): void
	{
		$name = honeypot_check::field_name(secret_key::generate());

		self::assertMatchesRegularExpression('/^contact_[0-9a-f]{8}$/', $name);
		self::assertNotSame($name, honeypot_check::field_name(secret_key::generate()));
	}
}
