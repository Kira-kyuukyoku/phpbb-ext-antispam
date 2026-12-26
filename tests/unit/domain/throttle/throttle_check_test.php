<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\throttle;

use kirakyuukyoku\antispam\domain\submission\verdict;
use kirakyuukyoku\antispam\domain\throttle\throttle;
use kirakyuukyoku\antispam\domain\throttle\throttle_check;
use kirakyuukyoku\antispam\tests\unit\fake\in_memory_bucket_store;
use kirakyuukyoku\antispam\tests\unit\fake\settings;
use kirakyuukyoku\antispam\tests\unit\fake\submissions;
use PHPUnit\Framework\TestCase;

final class throttle_check_test extends TestCase
{
	private const string CLIENT = '8.8.8.8';

	private in_memory_bucket_store $store;
	private throttle_check $check;

	protected function setUp(): void
	{
		$this->store = new in_memory_bucket_store();
		$this->check = new throttle_check(new throttle($this->store));
	}

	public function test_refuses_the_submission_that_exceeds_the_burst(): void
	{
		self::assertSame(10, $this->accepted_out_of(11, self::CLIENT));
		self::assertSame(verdict::Throttled, $this->submit(self::CLIENT));
	}

	public function test_gives_submissions_back_as_time_passes(): void
	{
		$this->accepted_out_of(10, self::CLIENT);

		self::assertSame(5, $this->accepted_out_of(6, self::CLIENT, submissions::NOW + 60));
	}

	public function test_never_gives_back_more_than_the_burst(): void
	{
		$this->accepted_out_of(10, self::CLIENT);

		self::assertSame(10, $this->accepted_out_of(11, self::CLIENT, submissions::NOW + 86_400));
	}

	public function test_counts_each_client_separately(): void
	{
		$this->accepted_out_of(11, self::CLIENT);

		self::assertSame(verdict::Accepted, $this->submit('8.8.4.4'));
	}

	public function test_counts_a_whole_ipv6_network_as_one_client(): void
	{
		$this->accepted_out_of(10, '2a01:e0a:1:2::1');

		self::assertSame(verdict::Throttled, $this->submit('2a01:e0a:1:2:ffff::9'));
		self::assertSame(verdict::Accepted, $this->submit('2a01:e0a:1:3::1'));
	}

	#[\PHPUnit\Framework\Attributes\TestWith(['10.0.0.1'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['192.168.1.1'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['127.0.0.1'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['::1'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['fd00::1'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['::ffff:10.0.0.1'])]
	#[\PHPUnit\Framework\Attributes\TestWith(['not an address'])]
	public function test_never_limits_an_address_that_visitors_may_share(string $address): void
	{
		self::assertSame(20, $this->accepted_out_of(20, $address));
	}

	public function test_simultaneous_submissions_cannot_share_the_last_token(): void
	{
		$this->accepted_out_of(9, self::CLIENT);
		$first = null;
		$this->store->concurrent_request = function () use (&$first): void
		{
			$first = $this->submit(self::CLIENT);
		};

		$second = $this->submit(self::CLIENT);

		self::assertSame(verdict::Accepted, $first);
		self::assertSame(verdict::Throttled, $second);
	}

	public function test_simultaneous_submissions_both_pass_while_tokens_remain(): void
	{
		$first = null;
		$this->store->concurrent_request = function () use (&$first): void
		{
			$first = $this->submit(self::CLIENT);
		};

		self::assertSame(verdict::Accepted, $this->submit(self::CLIENT));
		self::assertSame(verdict::Accepted, $first);
	}

	public function test_does_not_store_the_address_in_clear(): void
	{
		$this->submit(self::CLIENT);

		self::assertCount(1, $this->store->buckets);
		self::assertStringNotContainsString(self::CLIENT, (string) array_key_first($this->store->buckets));
	}

	private function submit(string $client, int $at = submissions::NOW): verdict
	{
		return $this->check->check(submissions::with(client: $client, received_at: $at), settings::with());
	}

	private function accepted_out_of(int $attempts, string $client, int $at = submissions::NOW): int
	{
		$accepted = 0;
		for ($i = 0; $i < $attempts; $i++)
		{
			$accepted += $this->submit($client, $at)->is_accepted() ? 1 : 0;
		}

		return $accepted;
	}
}
