<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\migrations;

use kirakyuukyoku\antispam\ext;
use phpbb\db\migration\migration;

class add_activity extends migration
{
	public static function depends_on()
	{
		return ['\kirakyuukyoku\antispam\migrations\install_settings'];
	}

	public function effectively_installed()
	{
		return $this->db_tools->sql_table_exists($this->table_prefix . 'kk_antispam_activity');
	}

	public function update_schema()
	{
		return [
			'add_tables' => [
				$this->table_prefix . 'kk_antispam_activity' => [
					'COLUMNS' => [
						'activity_day' => ['VCHAR:10', ''],
						'form_type' => ['VCHAR:20', ''],
						'activity_type' => ['VCHAR:20', ''],
						'total' => ['UINT', 0],
					],
					'PRIMARY_KEY' => ['activity_day', 'form_type', 'activity_type'],
				],
			],
		];
	}

	public function update_data()
	{
		return [['config.add', [ext::REPLACED_BY, '']]];
	}

	public function revert_schema()
	{
		return ['drop_tables' => [$this->table_prefix . 'kk_antispam_activity']];
	}
}
