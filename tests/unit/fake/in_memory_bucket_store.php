<?php

declare(strict_types=1);

namespace kirakyuukyoku\altcha\tests\unit\fake;

use kirakyuukyoku\altcha\domain\throttle\bucket_store;
use kirakyuukyoku\altcha\domain\throttle\quota;
use kirakyuukyoku\altcha\domain\throttle\token_bucket;

final class in_memory_bucket_store implements bucket_store
{
	/** @var array<string, token_bucket> */
	public array $buckets = [];

	public function load(string $fingerprint, quota $quota, int $now): token_bucket
	{
		return $this->buckets[$fingerprint] ?? token_bucket::full($quota, $now);
	}

	public function save(string $fingerprint, token_bucket $bucket): void
	{
		$this->buckets[$fingerprint] = $bucket;
	}

	public function purge_untouched_since(int $time): void
	{
		$this->buckets = array_filter($this->buckets, static fn (token_bucket $bucket): bool => $bucket->updated_at >= $time);
	}
}
