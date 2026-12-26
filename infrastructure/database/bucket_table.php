<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\infrastructure\database;

use kirakyuukyoku\antispam\domain\throttle\bucket_store;
use kirakyuukyoku\antispam\domain\throttle\quota;
use kirakyuukyoku\antispam\domain\throttle\token_bucket;
use phpbb\db\driver\driver_interface;

final readonly class bucket_table implements bucket_store
{
	public function __construct(private driver_interface $db, private string $table)
	{
	}

	public function load(string $fingerprint, quota $quota, int $now): token_bucket
	{
		$result = $this->db->sql_query('SELECT tokens, updated_at
			FROM ' . $this->table . "
			WHERE fingerprint = '" . $this->db->sql_escape($fingerprint) . "'");
		/** @var array{tokens: string|float|int, updated_at: string|int}|false $row */
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return $row === false
			? token_bucket::full($quota, $now)
			: new token_bucket((float) $row['tokens'], (int) $row['updated_at']);
	}

	public function replace(string $fingerprint, token_bucket $current, token_bucket $next): bool
	{
		$values = ['tokens' => $this->decimal($next), 'updated_at' => $next->updated_at];
		$this->db->sql_query('UPDATE ' . $this->table . '
			SET ' . $this->db->sql_build_array('UPDATE', $values) . "
			WHERE fingerprint = '" . $this->db->sql_escape($fingerprint) . "'
				AND tokens = " . $this->decimal($current) . '
				AND updated_at = ' . $current->updated_at);
		if ($this->db->sql_affectedrows() > 0)
		{
			return true;
		}

		return tolerant_insert::into($this->db, $this->table, ['fingerprint' => $fingerprint] + $values);
	}

	public function purge_untouched_since(int $time): void
	{
		$this->db->sql_query('DELETE FROM ' . $this->table . ' WHERE updated_at < ' . (int) $time);
	}

	/** Same precision as the column, or the bucket just read would not match itself. */
	private function decimal(token_bucket $bucket): string
	{
		return number_format($bucket->tokens, 3, '.', '');
	}
}
