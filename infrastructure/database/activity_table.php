<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\infrastructure\database;

use kirakyuukyoku\antispam\domain\activity\activity;
use kirakyuukyoku\antispam\domain\activity\activity_store;
use kirakyuukyoku\antispam\domain\activity\activity_unavailable;
use kirakyuukyoku\antispam\domain\activity\daily_count;
use kirakyuukyoku\antispam\domain\activity\day;
use kirakyuukyoku\antispam\domain\submission\form_type;
use phpbb\db\driver\driver_interface;

/**
 * phpBB stops the page on any SQL error, and phpBB only creates the table when the extension is enabled again:
 * between the two, visitors must still be able to register.
 */
final readonly class activity_table implements activity_store
{
	public function __construct(private driver_interface $db, private string $table)
	{
	}

	public function increment(day $day, form_type $form, activity $activity): void
	{
		$key = ['activity_day' => $day->date, 'form_type' => $form->value, 'activity_type' => $activity->value];
		if (!$this->add_one($key) && !tolerant_insert::into($this->db, $this->table, $key + ['total' => 1]))
		{
			// Another request created the row in between.
			$this->add_one($key);
		}
	}

	public function since(day $day): array
	{
		$result = $this->tolerant_query('SELECT activity_day, form_type, activity_type, total
			FROM ' . $this->table . "
			WHERE activity_day >= '" . $this->db->sql_escape($day->date) . "'");
		if ($result === false)
		{
			throw new activity_unavailable('The table of the activity cannot be read.');
		}

		/** @var list<array{activity_day: string, form_type: string, activity_type: string, total: string|int}> $rows */
		$rows = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		$counts = [];
		foreach ($rows as $row)
		{
			$counts[] = new daily_count(
				new day($row['activity_day']),
				form_type::from($row['form_type']),
				activity::from($row['activity_type']),
				(int) $row['total'],
			);
		}

		return $counts;
	}

	public function purge_before(day $day): void
	{
		$this->tolerant_query('DELETE FROM ' . $this->table . " WHERE activity_day < '" . $this->db->sql_escape($day->date) . "'");
	}

	public function clear(): void
	{
		$this->tolerant_query('DELETE FROM ' . $this->table);
	}

	/** @param array<string, string> $key */
	private function add_one(array $key): bool
	{
		$updated = $this->tolerant_query('UPDATE ' . $this->table . '
			SET total = total + 1
			WHERE ' . $this->db->sql_build_array('SELECT', $key));

		return $updated !== false && $this->db->sql_affectedrows() > 0;
	}

	private function tolerant_query(string $sql): mixed
	{
		$this->db->sql_return_on_error(true);
		$result = $this->db->sql_query($sql);
		$this->db->sql_return_on_error(false);

		return $result;
	}
}
