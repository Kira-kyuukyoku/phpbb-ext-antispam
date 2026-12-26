<?php

namespace kirakyuukyoku\antispam\tests\integration\captcha;

use kirakyuukyoku\antispam\captcha\settings_form;
use kirakyuukyoku\antispam\domain\challenge\complexity;
use kirakyuukyoku\antispam\domain\challenge\secret_key;
use kirakyuukyoku\antispam\domain\setting\invalid_setting;
use kirakyuukyoku\antispam\domain\setting\setting_name;

class settings_form_test extends \phpbb_test_case
{
	private const VALID = [
		'altcha_complexity' => 'high',
		'altcha_lifetime' => 600,
		'altcha_minimum_delay' => 5,
		'altcha_burst' => 20,
		'altcha_refill' => 10,
		'altcha_block_disposable' => false,
	];

	public function test_the_posted_values_become_settings_and_the_key_is_kept()
	{
		$key = secret_key::generate();

		$settings = $this->read(self::VALID, $key);

		$this->assertEquals($key, $settings->key);
		$this->assertSame(complexity::High, $settings->complexity);
		$this->assertSame(600, $settings->lifetime->seconds);
		$this->assertSame(5, $settings->minimum_delay->seconds);
		$this->assertSame([20, 10], [$settings->quota->burst, $settings->quota->per_minute]);
		$this->assertFalse($settings->block_disposable_emails);
	}

	/** @dataProvider invalid_values */
	public function test_a_value_outside_its_limits_names_its_field(string $field, $value, setting_name $expected)
	{
		try
		{
			$this->read([$field => $value] + self::VALID, secret_key::generate());
			$this->fail('The value was accepted.');
		}
		catch (invalid_setting $e)
		{
			$this->assertSame($expected, $e->setting);
		}
	}

	public static function invalid_values(): array
	{
		return [
			['altcha_complexity', 'impossible', setting_name::Complexity],
			['altcha_lifetime', 59, setting_name::Lifetime],
			['altcha_minimum_delay', 61, setting_name::MinimumDelay],
			['altcha_burst', 0, setting_name::Burst],
			['altcha_refill', 101, setting_name::Refill],
		];
	}

	private function read(array $post, secret_key $key)
	{
		return (new settings_form(new \phpbb_mock_request([], $post)))->read($key);
	}
}
