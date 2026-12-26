<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\infrastructure\database;

use kirakyuukyoku\antispam\domain\challenge\used_challenge_store;
use phpbb\db\driver\driver_interface;

final readonly class used_challenge_table implements used_challenge_store
{
	public function __construct(private driver_interface $db, private string $table)
	{
	}

	/** The primary key arbitrates between simultaneous requests: the second insert fails. */
	public function spend(string $fingerprint, int $expires_at): bool
	{
		$row = ['fingerprint' => $fingerprint, 'expires_at' => $expires_at];

		return tolerant_insert::into($this->db, $this->table, $row);
	}

	public function purge_expired(int $now): void
	{
		$this->db->sql_query('DELETE FROM ' . $this->table . ' WHERE expires_at < ' . (int) $now);
	}
}
