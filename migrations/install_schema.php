<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\antispam\migrations;

use phpbb\db\migration\migration;

class install_schema extends migration
{
	public static function depends_on()
	{
		return ['\phpbb\db\migration\data\v330\v330'];
	}

	public function effectively_installed()
	{
		return $this->db_tools->sql_table_exists($this->table_prefix . 'kk_antispam_used');
	}

	public function update_schema()
	{
		return [
			'add_tables' => [
				$this->table_prefix . 'kk_antispam_used' => [
					'COLUMNS' => [
						'fingerprint' => ['VCHAR:64', ''],
						'expires_at' => ['TIMESTAMP', 0],
					],
					'PRIMARY_KEY' => 'fingerprint',
					'KEYS' => ['expires_at' => ['INDEX', 'expires_at']],
				],
				$this->table_prefix . 'kk_antispam_bucket' => [
					'COLUMNS' => [
						'fingerprint' => ['VCHAR:64', ''],
						'tokens' => ['PDECIMAL', 0],
						'updated_at' => ['TIMESTAMP', 0],
					],
					'PRIMARY_KEY' => 'fingerprint',
					'KEYS' => ['updated_at' => ['INDEX', 'updated_at']],
				],
			],
		];
	}

	public function revert_schema()
	{
		return [
			'drop_tables' => [
				$this->table_prefix . 'kk_antispam_used',
				$this->table_prefix . 'kk_antispam_bucket',
			],
		];
	}
}
