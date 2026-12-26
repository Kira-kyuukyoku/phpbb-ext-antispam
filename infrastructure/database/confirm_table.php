<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\infrastructure\database;

use kirakyuukyoku\antispam\application\solved_captcha_store;
use kirakyuukyoku\antispam\domain\submission\form_type;
use phpbb\db\driver\driver_interface;

/** phpBB's own table: one row for each captcha being shown. */
final readonly class confirm_table implements solved_captcha_store
{
	public function __construct(private driver_interface $db, private string $table)
	{
	}

	/** Only one of several simultaneous deletions finds the row. */
	public function claim(string $captcha_id, string $session_id, form_type $form): bool
	{
		$this->db->sql_query('DELETE FROM ' . $this->table . "
			WHERE confirm_id = '" . $this->db->sql_escape($captcha_id) . "'
				AND session_id = '" . $this->db->sql_escape($session_id) . "'
				AND confirm_type = " . self::confirm_type($form));

		return $this->db->sql_affectedrows() > 0;
	}

	private static function confirm_type(form_type $form): int
	{
		return match ($form)
		{
			form_type::Registration => CONFIRM_REG,
			form_type::Login => CONFIRM_LOGIN,
			form_type::Post => CONFIRM_POST,
			form_type::Report => CONFIRM_REPORT,
		};
	}
}
