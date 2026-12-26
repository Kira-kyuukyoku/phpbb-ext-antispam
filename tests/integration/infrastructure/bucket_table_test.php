<?php

namespace kirakyuukyoku\antispam\tests\integration\infrastructure;

use kirakyuukyoku\antispam\domain\throttle\quota;
use kirakyuukyoku\antispam\domain\throttle\token_bucket;
use kirakyuukyoku\antispam\infrastructure\database\bucket_table;
use kirakyuukyoku\antispam\tests\integration\extension_database_test_case;

class bucket_table_test extends extension_database_test_case
{
	/** @var bucket_table */
	private $table;

	protected function setUp(): void
	{
		parent::setUp();
		$this->table = new bucket_table($this->db, 'phpbb_kk_antispam_bucket');
	}

	public function test_an_unknown_client_starts_with_a_full_bucket()
	{
		$this->assertEquals(new token_bucket(10, 1000), $this->load('client'));
	}

	public function test_the_last_saved_bucket_is_read_back()
	{
		$this->assertTrue($this->table->replace('client', new token_bucket(10, 1000), new token_bucket(9, 1000)));
		$this->assertTrue($this->table->replace('client', new token_bucket(9, 1000), new token_bucket(4.25, 1010)));
		$this->assertTrue($this->table->replace('other', new token_bucket(10, 1000), new token_bucket(100, 1010)));

		$this->assertEquals(new token_bucket(4.25, 1010), $this->load('client'));
		$this->assertEquals(new token_bucket(100, 1010), $this->load('other'));
	}

	public function test_a_bucket_changed_meanwhile_is_not_replaced()
	{
		$seen = new token_bucket(10, 1000);
		$this->table->replace('client', $seen, new token_bucket(9, 1000));

		$this->assertFalse($this->table->replace('client', $seen, new token_bucket(9, 1000)));
	}

	public function test_a_bucket_read_back_can_always_be_replaced()
	{
		$this->table->replace('client', new token_bucket(10, 1000), new token_bucket(10 / 3, 1010));

		$this->assertTrue($this->table->replace('client', $this->load('client'), new token_bucket(1, 1011)));
	}

	public function test_only_buckets_untouched_since_the_given_time_are_purged()
	{
		$this->table->replace('old', new token_bucket(10, 999), new token_bucket(1, 999));
		$this->table->replace('recent', new token_bucket(10, 999), new token_bucket(1, 1000));

		$this->table->purge_untouched_since(1000);

		$this->assertEquals(10, $this->load('old')->tokens);
		$this->assertEquals(1, $this->load('recent')->tokens);
	}

	private function load(string $fingerprint): token_bucket
	{
		return $this->table->load($fingerprint, quota::of(10, 5), 1000);
	}
}
