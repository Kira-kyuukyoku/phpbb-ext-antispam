<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\domain\throttle;

use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\throttle\bucket_store;
use kirakyuukyoku\antispam\domain\throttle\client_address;
use kirakyuukyoku\antispam\domain\throttle\quota;
use kirakyuukyoku\antispam\domain\throttle\throttle;
use kirakyuukyoku\antispam\domain\throttle\throttle_scope;
use kirakyuukyoku\antispam\domain\throttle\token_bucket;

final class contended_throttle_test extends \PHPUnit\Framework\TestCase
{
	#[\PHPUnit\Framework\Attributes\TestWith([2, true])]
	#[\PHPUnit\Framework\Attributes\TestWith([3, false])]
	public function test_a_client_losing_three_races_in_a_row_is_refused(int $lost_races, bool $allowed): void
	{
		$store = new class($lost_races) implements bucket_store
		{
			public function __construct(private int $lost_races)
			{
			}

			public function load(string $fingerprint, quota $quota, int $now): token_bucket
			{
				return token_bucket::full($quota, $now);
			}

			public function replace(string $fingerprint, token_bucket $current, token_bucket $next): bool
			{
				return $this->lost_races-- <= 0;
			}

			public function purge_untouched_since(int $time): void
			{
			}
		};

		$client = client_address::from_string('8.8.8.8');

		self::assertSame($allowed, (new throttle($store))->allows(throttle_scope::Submission, $client, secret_key::generate(), quota::of(10, 5), 1000));
	}
}
