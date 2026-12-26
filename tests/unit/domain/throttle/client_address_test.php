<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\throttle;

use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\throttle\client_address;
use kirakyuukyoku\antispam\domain\throttle\throttle_scope;

final class client_address_test extends \PHPUnit\Framework\TestCase
{
	#[\PHPUnit\Framework\Attributes\TestWith(['2001:4860:4860:1::1', '2001:4860:4860:1:ffff:ffff:ffff:ffff'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['8.8.8.8', '::ffff:8.8.8.8'])]
	public function test_addresses_of_one_subscriber_are_one_client(string $address, string $same_client): void
	{
		$key = secret_key::generate();

		self::assertSame(self::fingerprint($address, $key), self::fingerprint($same_client, $key));
	}

	#[\PHPUnit\Framework\Attributes\TestWith(['2001:4860:4860:1::1', '2001:4860:4860:2::1'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['8.8.8.8', '8.8.8.9'])]
	public function test_neighbours_are_distinct_clients(string $address, string $neighbour): void
	{
		$key = secret_key::generate();

		self::assertNotSame(self::fingerprint($address, $key), self::fingerprint($neighbour, $key));
	}

	public function test_the_limits_on_challenges_and_submissions_are_separate(): void
	{
		$key = secret_key::generate();

		self::assertSame($key->sign(throttle_scope::Submission->value . '.08080808'), self::fingerprint('8.8.8.8', $key));
		self::assertNotSame(throttle_scope::Submission->value, throttle_scope::Challenge->value);
	}

	private static function fingerprint(string $address, secret_key $key): string
	{
		return client_address::from_string($address)->fingerprint($key, throttle_scope::Submission);
	}
}
