<?php

declare(strict_types=1);

namespace kirakyuukyoku\altcha\tests\unit\application;

use kirakyuukyoku\altcha\application\screen_registration_email;
use kirakyuukyoku\altcha\domain\email\disposable_domain_list;
use kirakyuukyoku\altcha\domain\email\disposable_email_policy;
use kirakyuukyoku\altcha\tests\unit\fake\fixed_settings_store;
use kirakyuukyoku\altcha\tests\unit\fake\settings;
use PHPUnit\Framework\TestCase;

final class screen_registration_email_test extends TestCase
{
	#[\PHPUnit\Framework\Attributes\TestWith(['a@mailinator.com'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['a@inbox.eu.mailinator.com'])]
	#[\PHPUnit\Framework\Attributes\TestWith([' A@MAILINATOR.COM. '])]
	public function test_refuses_a_disposable_address(string $email): void
	{
		self::assertFalse($this->allows($email));
	}

	#[\PHPUnit\Framework\Attributes\TestWith(['a@gmail.com'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['a@notmailinator.com'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['mailinator.com@gmail.com'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['not an address'])]
	#[\PHPUnit\Framework\Attributes\TestWith([''])]
	public function test_leaves_any_other_address_to_phpbb(string $email): void
	{
		self::assertTrue($this->allows($email));
	}

	public function test_allows_everything_when_the_option_is_off(): void
	{
		self::assertTrue($this->allows('a@mailinator.com', option: false));
	}

	private function allows(string $email, bool $option = true): bool
	{
		$list = self::createStub(disposable_domain_list::class);
		$list->method('contains')->willReturnCallback(static fn (string $domain): bool => $domain === 'mailinator.com');

		return (new screen_registration_email(
			new disposable_email_policy($list),
			new fixed_settings_store(settings::with(block_disposable_emails: $option)),
		))->allows($email);
	}
}
