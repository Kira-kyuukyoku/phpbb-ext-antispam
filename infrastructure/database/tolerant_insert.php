<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\infrastructure\database;

use phpbb\db\driver\driver_interface;

final class tolerant_insert
{
	/**
	 * phpBB stops the page on any SQL error, and a duplicate key is an expected answer here.
	 *
	 * @param array<string, string|int> $row
	 * @return bool false when the row already exists
	 */
	public static function into(driver_interface $db, string $table, array $row): bool
	{
		$db->sql_return_on_error(true);
		$inserted = $db->sql_query('INSERT INTO ' . $table . ' ' . $db->sql_build_array('INSERT', $row));
		$db->sql_return_on_error(false);

		return $inserted !== false;
	}
}
