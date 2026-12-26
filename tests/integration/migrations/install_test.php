<?php

namespace kirakyuukyoku\altcha\tests\integration\migrations;

use kirakyuukyoku\altcha\domain\challenge\complexity;
use kirakyuukyoku\altcha\infrastructure\config\config_settings_store;
use kirakyuukyoku\altcha\migrations\install_settings;

class install_test extends \phpbb_test_case
{
	public function test_a_fresh_install_has_the_documented_defaults()
	{
		$settings = (new config_settings_store($this->installed_config()))->load();

		$this->assertSame(complexity::Low, $settings->complexity);
		$this->assertSame(300, $settings->lifetime->seconds);
		$this->assertSame(3, $settings->minimum_delay->seconds);
		$this->assertSame(10, $settings->quota->burst);
		$this->assertSame(5, $settings->quota->per_minute);
		$this->assertTrue($settings->block_disposable_emails);
	}

	public function test_each_forum_gets_its_own_key()
	{
		$this->assertNotSame($this->installed_config()['kk_altcha_key'], $this->installed_config()['kk_altcha_key']);
	}

	private function installed_config(): \phpbb\config\config
	{
		$config = new \phpbb\config\config([]);
		$migration = new install_settings($config, $this->createMock('\phpbb\db\driver\driver_interface'), $this->createMock('\phpbb\db\tools\tools_interface'), '', 'php', 'phpbb_', []);
		foreach ($migration->update_data() as [$tool, $arguments])
		{
			$this->assertSame('config.add', $tool);
			$config->set($arguments[0], $arguments[1]);
		}

		return $config;
	}
}
