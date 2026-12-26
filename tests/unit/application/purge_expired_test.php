<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\application;

use kirakyuukyoku\antispam\application\purge_expired;
use kirakyuukyoku\antispam\domain\throttle\token_bucket;
use kirakyuukyoku\antispam\tests\unit\fake\in_memory_bucket_store;
use kirakyuukyoku\antispam\tests\unit\fake\in_memory_used_challenge_store;
use kirakyuukyoku\antispam\tests\unit\fake\submissions;
use PHPUnit\Framework\TestCase;

final class purge_expired_test extends TestCase
{
	public function test_forgets_only_what_can_no_longer_matter(): void
	{
		$challenges = new in_memory_used_challenge_store();
		$challenges->spent = ['expired' => submissions::NOW - 1, 'still valid' => submissions::NOW];
		$buckets = new in_memory_bucket_store();
		$buckets->buckets = [
			'surely full again' => new token_bucket(0, submissions::NOW - 6001),
			'maybe not full yet' => new token_bucket(0, submissions::NOW - 6000),
		];

		(new purge_expired($challenges, $buckets))->execute(submissions::NOW);

		self::assertSame(['still valid'], array_keys($challenges->spent));
		self::assertSame(['maybe not full yet'], array_keys($buckets->buckets));
	}
}
