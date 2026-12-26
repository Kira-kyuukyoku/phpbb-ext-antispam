<?php

namespace kirakyuukyoku\antispam\tests\integration\infrastructure;

use kirakyuukyoku\antispam\infrastructure\database\used_challenge_table;
use kirakyuukyoku\antispam\tests\integration\extension_database_test_case;

class used_challenge_table_test extends extension_database_test_case
{
	public function test_a_challenge_can_be_spent_only_once()
	{
		$table = new used_challenge_table($this->db, 'phpbb_kk_antispam_used');

		$this->assertTrue($table->spend('first', 1000));
		$this->assertFalse($table->spend('first', 1000));
		$this->assertTrue($table->spend('second', 1000));
	}

	public function test_phpbb_error_handling_is_restored_after_a_refusal()
	{
		$db = $this->createMock('\phpbb\db\driver\driver_interface');
		$db->method('sql_query')->willReturn(false);
		$db->expects($this->exactly(2))->method('sql_return_on_error')->withConsecutive([true], [false]);

		$this->assertFalse((new used_challenge_table($db, 'phpbb_kk_antispam_used'))->spend('first', 1000));
	}

	public function test_a_purged_challenge_is_one_that_has_expired()
	{
		$table = new used_challenge_table($this->db, 'phpbb_kk_antispam_used');
		$table->spend('expired', 999);
		$table->spend('valid', 1000);

		$table->purge_expired(1000);

		$this->assertTrue($table->spend('expired', 999));
		$this->assertFalse($table->spend('valid', 1000));
	}
}
