<?php

declare(strict_types=1);

namespace kirakyuukyoku\antispam\tests\unit\fake;

use kirakyuukyoku\antispam\domain\throttle\bucket_store;
use kirakyuukyoku\antispam\domain\throttle\quota;
use kirakyuukyoku\antispam\domain\throttle\token_bucket;

final class in_memory_bucket_store implements bucket_store
{
	/** @var array<string, token_bucket> */
	public array $buckets = [];

	/** Runs once, right after a load: stands for a request that slips in between. */
	public ?\Closure $concurrent_request = null;

	public function load(string $fingerprint, quota $quota, int $now): token_bucket
	{
		$bucket = $this->buckets[$fingerprint] ?? token_bucket::full($quota, $now);
		$concurrent_request = $this->concurrent_request;
		$this->concurrent_request = null;
		if ($concurrent_request instanceof \Closure)
		{
			$concurrent_request();
		}

		return $bucket;
	}

	public function replace(string $fingerprint, token_bucket $current, token_bucket $next): bool
	{
		if (isset($this->buckets[$fingerprint]) && $this->buckets[$fingerprint] != $current)
		{
			return false;
		}
		$this->buckets[$fingerprint] = $next;

		return true;
	}

	public function purge_untouched_since(int $time): void
	{
		$this->buckets = array_filter($this->buckets, static fn (token_bucket $bucket): bool => $bucket->updated_at >= $time);
	}
}
