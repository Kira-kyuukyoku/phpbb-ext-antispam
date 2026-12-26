<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\challenge;

use kirakyuukyoku\antispam\domain\challenge\invalid_secret_key;
use kirakyuukyoku\antispam\domain\challenge\secret_key;
use PHPUnit\Framework\TestCase;

final class secret_key_test extends TestCase
{
	/** @return iterable<string, array{string}> */
	public static function unusable_keys(): iterable
	{
		yield 'empty' => [''];
		yield 'one character short' => [str_repeat('a', 63)];
		yield 'not hexadecimal' => [str_repeat('z', 64)];
		yield 'trailing line feed' => [str_repeat('a', 64) . "\n"];
	}

	#[\PHPUnit\Framework\Attributes\DataProvider('unusable_keys')]
	public function test_refuses_a_key_that_is_too_weak_or_malformed(string $key): void
	{
		$this->expectException(invalid_secret_key::class);

		secret_key::from_string($key);
	}

	public function test_a_generated_key_can_be_stored_and_read_back(): void
	{
		$key = secret_key::generate();

		self::assertSame($key->sign('message'), secret_key::from_string($key->to_string())->sign('message'));
	}

	public function test_two_generated_keys_sign_differently(): void
	{
		self::assertNotSame(secret_key::generate()->sign('message'), secret_key::generate()->sign('message'));
	}
}
