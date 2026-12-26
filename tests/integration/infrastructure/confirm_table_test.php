<?php

namespace kirakyuukyoku\antispam\tests\integration\infrastructure;

use kirakyuukyoku\antispam\domain\submission\form_type;
use kirakyuukyoku\antispam\infrastructure\database\confirm_table;
use kirakyuukyoku\antispam\tests\integration\extension_database_test_case;

class confirm_table_test extends extension_database_test_case
{
	public function test_a_solved_captcha_is_claimed_once_by_its_own_session_and_form()
	{
		$this->db->sql_query('DELETE FROM phpbb_confirm');
		$this->db->sql_query('INSERT INTO phpbb_confirm ' . $this->db->sql_build_array('INSERT', [
			'confirm_id' => 'captcha', 'session_id' => 'session', 'confirm_type' => CONFIRM_POST, 'code' => 'CODE', 'seed' => 1,
		]));
		$table = new confirm_table($this->db, 'phpbb_confirm');

		$this->assertFalse($table->claim('captcha', 'other session', form_type::Post));
		$this->assertFalse($table->claim('captcha', 'session', form_type::Registration));
		$this->assertTrue($table->claim('captcha', 'session', form_type::Post));
		$this->assertFalse($table->claim('captcha', 'session', form_type::Post));
	}
}
