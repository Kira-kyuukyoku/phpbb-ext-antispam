<?php

namespace kirakyuukyoku\altcha\tests\integration\controller;

use kirakyuukyoku\altcha\application\issue_challenge;
use kirakyuukyoku\altcha\controller\challenge_controller;
use kirakyuukyoku\altcha\domain\throttle\throttle;
use kirakyuukyoku\altcha\infrastructure\altcha\pbkdf2_proof_of_work;
use kirakyuukyoku\altcha\infrastructure\config\config_settings_store;
use kirakyuukyoku\altcha\infrastructure\database\bucket_table;
use kirakyuukyoku\altcha\tests\integration\extension_database_test_case;

class challenge_controller_test extends extension_database_test_case
{
	public function test_the_challenge_is_fresh_json()
	{
		$response = $this->controller()->handle();

		$this->assertSame(200, $response->getStatusCode());
		$this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
		$challenge = json_decode($response->getContent(), true);
		$this->assertSame('PBKDF2/SHA-256', $challenge['parameters']['algorithm']);
		$this->assertNotEmpty($challenge['signature']);
	}

	public function test_a_client_asking_too_often_gets_a_429()
	{
		for ($i = 0; $i < 10; $i++)
		{
			$this->assertSame(200, $this->controller()->handle()->getStatusCode());
		}

		$this->assertSame(429, $this->controller()->handle()->getStatusCode());
	}

	private function controller(): challenge_controller
	{
		$user = $this->createMock('\phpbb\user');
		$user->ip = '8.8.8.8';
		$settings_store = new config_settings_store(new \phpbb\config\config([
			'kk_altcha_key' => str_repeat('ab', 32),
			'kk_altcha_complexity' => 'low',
			'kk_altcha_lifetime' => 300,
			'kk_altcha_minimum_delay' => 3,
			'kk_altcha_burst' => 10,
			'kk_altcha_refill' => 5,
			'kk_altcha_block_disposable' => 1,
		]));
		$throttle = new throttle(new bucket_table($this->db, 'phpbb_kk_altcha_bucket'));

		return new challenge_controller(new issue_challenge(new pbkdf2_proof_of_work(), $throttle, $settings_store), $user);
	}
}
