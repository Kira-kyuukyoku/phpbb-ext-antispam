<?php

namespace kirakyuukyoku\altcha\tests\integration\infrastructure;

use kirakyuukyoku\altcha\domain\challenge\complexity;
use kirakyuukyoku\altcha\domain\challenge\lifetime;
use kirakyuukyoku\altcha\domain\challenge\secret_key;
use kirakyuukyoku\altcha\domain\setting\protection_settings;
use kirakyuukyoku\altcha\domain\submission\minimum_delay;
use kirakyuukyoku\altcha\domain\throttle\quota;
use kirakyuukyoku\altcha\infrastructure\config\config_settings_store;

class config_settings_store_test extends \phpbb_test_case
{
	public function test_saved_settings_are_read_back()
	{
		$settings = new protection_settings(
			secret_key::generate(),
			complexity::High,
			lifetime::from_seconds(120),
			minimum_delay::from_seconds(0),
			quota::of(20, 7),
			false
		);
		$store = new config_settings_store(new \phpbb\config\config([]));

		$store->save($settings);

		$this->assertEquals($settings, $store->load());
	}
}
