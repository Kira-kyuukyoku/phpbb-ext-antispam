<?php

/**
 * Anti-Spam Guard (with ALTCHA), an extension for phpBB.
 *
 * @copyright (c) 2026 Kira-kyuukyoku <https://www.nekoro.fr/>
 * @license GPL-2.0-only
 */

declare(strict_types=1);

namespace kirakyuukyoku\altcha\migrations;

use kirakyuukyoku\altcha\domain\challenge\secret_key;
use phpbb\db\migration\migration;

class install_settings extends migration
{
	public static function depends_on()
	{
		return ['\kirakyuukyoku\altcha\migrations\install_schema'];
	}

	public function effectively_installed()
	{
		return isset($this->config['kk_altcha_key']);
	}

	public function update_data()
	{
		return [
			['config.add', ['kk_altcha_key', secret_key::generate()->to_string()]],
			['config.add', ['kk_altcha_complexity', 'low']],
			['config.add', ['kk_altcha_lifetime', 300]],
			['config.add', ['kk_altcha_minimum_delay', 3]],
			['config.add', ['kk_altcha_burst', 10]],
			['config.add', ['kk_altcha_refill', 5]],
			['config.add', ['kk_altcha_block_disposable', 1]],
			['config.add', ['kk_altcha_last_purge', 0, true]],
		];
	}
}
